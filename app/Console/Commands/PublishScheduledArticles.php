<?php

namespace App\Console\Commands;

use App\Models\Article;
use Illuminate\Console\Command;

class PublishScheduledArticles extends Command
{
    protected $signature = 'articles:publish-scheduled {--dry-run : Tampilkan jumlah artikel yang akan dipublikasikan tanpa mengubah data}';

    protected $description = 'Publikasikan artikel berstatus scheduled yang waktu terbitnya sudah tiba';

    public function handle(): int
    {
        $now = now();

        $query = Article::query()
            ->where('status', 'scheduled')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $now);

        $count = (clone $query)->count();

        if ($this->option('dry-run')) {
            $this->info("Dry run: {$count} artikel scheduled siap dipublikasikan.");
            return self::SUCCESS;
        }

        if ($count === 0) {
            $this->info('Tidak ada artikel scheduled yang siap dipublikasikan.');
            return self::SUCCESS;
        }

        $updated = $query->update([
            'status' => 'published',
            'updated_at' => $now,
        ]);

        $this->info("Berhasil mempublikasikan {$updated} artikel scheduled.");

        return self::SUCCESS;
    }
}
