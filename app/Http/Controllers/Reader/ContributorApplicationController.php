<?php

namespace App\Http\Controllers\Reader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reader\SubmitContributorApplicationRequest;
use App\Models\ContributorApplication;
use App\Support\AuditLogger;
use App\Support\Rbac;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

class ContributorApplicationController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $application = $this->latestApplication($user->id);

        return view('reader.account.contributor.index', [
            'title' => 'Kontributor — LANTANG.COM',
            'user' => $user,
            'application' => $application,
            'isContributor' => $this->isContributor($user),
            'consentVersion' => ContributorApplication::CONSENT_VERSION,
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if ($this->isContributor($user)) {
            return redirect()->route('reader.contributor.index')->with('status', 'Akun Anda sudah memiliki peran kontributor.');
        }

        $latest = $this->latestApplication($user->id);
        if ($latest && $latest->isPending()) {
            return redirect()->route('reader.contributor.status')->with('status', 'Pengajuan Anda masih menunggu peninjauan.');
        }

        return view('reader.account.contributor.apply', [
            'title' => 'Ajukan Diri sebagai Kontributor — LANTANG.COM',
            'user' => $user,
            'latest' => $latest,
            'consentVersion' => ContributorApplication::CONSENT_VERSION,
            'consentText' => $this->consentText(),
        ]);
    }

    public function store(SubmitContributorApplicationRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($this->isContributor($user)) {
            return redirect()->route('reader.contributor.index')->withErrors(['application' => 'Akun Anda sudah memiliki peran kontributor.']);
        }

        $key = 'contributor-apply:'.$user->id;
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->withErrors(['application' => 'Terlalu banyak percobaan pengajuan. Coba lagi nanti.'])->withInput();
        }
        RateLimiter::hit($key, 60 * 30);

        $existingPending = ContributorApplication::query()
            ->where('user_id', $user->id)
            ->where('status', ContributorApplication::STATUS_PENDING)
            ->exists();
        if ($existingPending) {
            return redirect()->route('reader.contributor.status')->withErrors(['application' => 'Anda sudah memiliki pengajuan yang sedang menunggu peninjauan.']);
        }

        $data = $request->validated();
        $consentText = $this->consentText();

        try {
            DB::transaction(function () use ($user, $data, $consentText, $request) {
                $application = ContributorApplication::query()->create([
                    'user_id' => $user->id,
                    'status' => ContributorApplication::STATUS_PENDING,
                    'full_name' => $data['full_name'],
                    'phone' => $data['phone'] ?? null,
                    'occupation' => $data['occupation'] ?? null,
                    'organization' => $data['organization'] ?? null,
                    'bio' => $data['bio'] ?? null,
                    'motivation' => $data['motivation'],
                    'expertise_topics' => $data['expertise_topics'] ?? null,
                    'portfolio_url' => $data['portfolio_url'] ?? null,
                    'social_links' => null,
                    'consent_accepted_at' => now(),
                    'consent_version' => ContributorApplication::CONSENT_VERSION,
                    'consent_text_hash' => hash('sha256', $consentText),
                    'consent_originality' => true,
                    'consent_sources' => true,
                    'consent_no_plagiarism' => true,
                    'consent_editorial_process' => true,
                    'consent_no_publish_guarantee' => true,
                    'submitted_at' => now(),
                ]);

                AuditLogger::log(
                    action: 'contributor.application_submitted',
                    subject: $application,
                    oldValues: null,
                    newValues: [
                        'status' => $application->status,
                        'consent_version' => $application->consent_version,
                        'consent_text_hash' => $application->consent_text_hash,
                    ],
                    description: 'Pengajuan kontributor dikirim',
                    request: $request,
                    metadata: [
                        'reason' => 'Pengajuan kontributor baru',
                        'actor_id' => $user->id,
                        'target_user_id' => $user->id,
                        'result' => 'submitted',
                    ],
                    logName: 'contributor'
                );

                AuditLogger::log(
                    action: 'contributor.consent_accepted',
                    subject: $application,
                    oldValues: null,
                    newValues: [
                        'consent_version' => $application->consent_version,
                        'consent_accepted_at' => $application->consent_accepted_at?->toIso8601String(),
                        'consent_text_hash' => $application->consent_text_hash,
                    ],
                    description: 'Consent kontributor disetujui',
                    request: $request,
                    metadata: [
                        'reason' => 'Persetujuan consent pengajuan kontributor',
                        'actor_id' => $user->id,
                        'target_user_id' => $user->id,
                        'result' => 'accepted',
                    ],
                    logName: 'contributor'
                );
            });
        } catch (\Throwable $e) {
            report($e);
            $msg = str_contains(strtolower($e->getMessage()), 'contributor_applications')
                ? 'Fitur pengajuan kontributor belum aktif karena schema database belum tersedia (BLOCKED — NEEDS OWNER APPROVAL).'
                : 'Pengajuan gagal diproses. Silakan coba lagi.';
            return back()->withErrors(['application' => $msg])->withInput();
        }

        RateLimiter::clear($key);
        return redirect()->route('reader.contributor.status')->with('status', 'Pengajuan kontributor berhasil dikirim dan menunggu peninjauan.');
    }

    public function status(Request $request): View
    {
        $user = $request->user();
        $applications = collect();
        try {
            $applications = ContributorApplication::query()
                ->where('user_id', $user->id)
                ->orderByDesc('created_at')
                ->limit(10)
                ->get();
        } catch (\Throwable $e) {
            // schema may not exist yet
        }

        return view('reader.account.contributor.status', [
            'title' => 'Status Pengajuan Kontributor — LANTANG.COM',
            'user' => $user,
            'applications' => $applications,
            'isContributor' => $this->isContributor($user),
        ]);
    }

    private function latestApplication(int $userId): ?ContributorApplication
    {
        try {
            return ContributorApplication::query()->where('user_id', $userId)->latest('id')->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function isContributor($user): bool
    {
        return $user->hasRole(Rbac::ROLE_CONTRIBUTOR) || $user->hasRole('penulis');
    }

    private function consentText(): string
    {
        return implode("\n", [
            'DRAFT TEKNIS (BUTUH PERSETUJUAN PEMILIK / PENINJAUAN HUKUM) — Syarat & Ketentuan Kontributor LANTANG.COM v'.ContributorApplication::CONSENT_VERSION,
            '1. Saya menyatakan bahwa konten yang saya ajukan adalah karya yang saya miliki hak penggunaannya atau saya berwenang menyampaikannya.',
            '2. Saya akan mencantumkan sumber dan kutipan secara benar dan dapat diverifikasi.',
            '3. Saya menyatakan tidak menjiplak karya pihak lain.',
            '4. Saya menyetujui proses pemeriksaan fakta, penyuntingan, dan keputusan redaksi oleh tim LANTANG.COM.',
            '5. Saya memahami bahwa pengajuan tidak menjamin konten akan diterbitkan.',
            '6. Saya memahami bahwa pelanggaran dapat menyebabkan penolakan pengajuan, pencabutan peran kontributor, atau tindakan lain sesuai kebijakan.',
        ]);
    }
}
