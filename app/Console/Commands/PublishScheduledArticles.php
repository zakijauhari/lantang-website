<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Support\AuditLogger;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PublishScheduledArticles extends Command
{
    protected $signature = 'articles:publish-scheduled {--dry-run : Tampilkan jumlah artikel yang akan dipublikasikan tanpa mengubah data}';

    protected $description = 'Publikasikan artikel berstatus scheduled yang waktu terbitnya sudah tiba';

    public function handle(): int
    {
        // `now()` follows config('app.timezone'); the production cron/timezone
        // decision still requires owner + infrastructure approval.
        $now = now();

        $eligible = function () use ($now) {
            return Article::query()
                ->where('status', 'scheduled')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', $now)
                // Final approval by the Editor-in-Chief is mandatory.
                ->whereNotNull('approved_by')
                ->whereNotNull('approved_at');
        };

        $count = (clone $eligible())->count();

        if ($this->option('dry-run')) {
            $this->info("Dry run: {$count} artikel scheduled siap dipublikasikan.");
            return self::SUCCESS;
        }

        if ($count === 0) {
            $this->info('Tidak ada artikel scheduled yang siap dipublikasikan.');
            return self::SUCCESS;
        }

        $updated = 0;

        try {
            DB::transaction(function () use ($eligible, $now, &$updated) {
                foreach ($eligible()->pluck('id')->all() as $id) {
                    // Re-check every row inside the transaction: idempotent and
                    // safe if another worker published the same article first.
                    $changed = Article::query()
                        ->whereKey($id)
                        ->where('status', 'scheduled')
                        ->whereNotNull('published_at')
                        ->where('published_at', '<=', $now)
                        ->whereNotNull('approved_by')
                        ->whereNotNull('approved_at')
                        ->update([
                            'status' => 'published',
                            'updated_at' => $now,
                        ]);

                    if ($changed !== 1) {
                        continue;
                    }

                    $updated++;
                    $article = Article::query()->find($id);
                    Log::info('Scheduled article published', ['article_id' => $id, 'timezone' => config('app.timezone')]);

                    try {
                        AuditLogger::log(
                            action: 'editorial.scheduled_published',
                            subject: $article,
                            oldValues: ['status' => 'scheduled'],
                            newValues: ['status' => 'published', 'article_id' => $id],
                            description: 'Publikasi otomatis artikel scheduled',
                            metadata: [
                                'reason' => 'Waktu publikasi tercapai dan persetujuan akhir (EIC) tersedia',
                                'result' => 'published',
                                'actor_id' => null,
                            ],
                            logName: 'editorial'
                        );
                    } catch (\Throwable $e) {
                        Log::warning('Scheduled publish audit log unavailable: '.$e->getMessage());
                    }
                }
            });
        } catch (\Throwable $e) {
            report($e);
            Log::error('Scheduled publish failed: '.$e->getMessage());
            $this->error('Publikasi scheduled gagal. Tidak ada perubahan yang dijamin tersimpan.');
            return self::FAILURE;
        }

        $this->info("Berhasil mempublikasikan {$updated} artikel scheduled.");

        return self::SUCCESS;
    }
}
