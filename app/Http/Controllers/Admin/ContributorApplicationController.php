<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewContributorApplicationRequest;
use App\Models\ContributorApplication;
use App\Models\Role;
use App\Models\User;
use App\Support\AuditLogger;
use App\Support\Rbac;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContributorApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeReview($request);

        $status = trim((string) $request->query('status', ''));
        $q = trim((string) $request->query('q', ''));
        $allowed = [ContributorApplication::STATUS_PENDING, ContributorApplication::STATUS_APPROVED, ContributorApplication::STATUS_REJECTED];

        try {
            $applications = ContributorApplication::query()
                ->with(['user:id,name,email,status', 'reviewer:id,name'])
                ->when(in_array($status, $allowed, true), fn ($query) => $query->where('status', $status))
                ->when($q !== '', function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('full_name', 'like', '%'.$q.'%')
                            ->orWhereHas('user', fn ($u) => $u->where('name', 'like', '%'.$q.'%')->orWhere('email', 'like', '%'.$q.'%'));
                    });
                })
                ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
                ->orderByDesc('submitted_at')
                ->orderByDesc('id')
                ->paginate(20)
                ->withQueryString();
        } catch (\Throwable $e) {
            report($e);
            $applications = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
            session()->now('error', 'Tabel pengajuan kontributor belum tersedia di database. Fitur BLOCKED — NEEDS OWNER APPROVAL (schema).');
        }

        return view('admin.contributor-applications.index', [
            'title' => 'Pengajuan Kontributor — Admin LANTANG.COM',
            'applications' => $applications,
            'status' => $status,
            'q' => $q,
            'statuses' => $allowed,
        ]);
    }

    public function show(Request $request, ContributorApplication $contributorApplication): View
    {
        $this->authorizeReview($request);
        $contributorApplication->load(['user.roles:id,name', 'reviewer:id,name']);

        return view('admin.contributor-applications.show', [
            'title' => 'Detail Pengajuan Kontributor — Admin LANTANG.COM',
            'application' => $contributorApplication,
            'consentText' => $this->consentText(),
        ]);
    }

    public function review(ReviewContributorApplicationRequest $request, ContributorApplication $contributorApplication): RedirectResponse
    {
        $this->authorizeReview($request);
        $actor = $request->user();
        $application = $contributorApplication->load('user.roles');
        $decision = (string) $request->validated('decision');
        $reason = trim((string) $request->validated('reason'));

        if (!$application->isPending()) {
            return back()->withErrors(['decision' => 'Pengajuan ini sudah diproses sebelumnya.']);
        }

        if ((int) $application->user_id === (int) $actor->id) {
            return back()->withErrors(['decision' => 'Anda tidak dapat menyetujui atau menolak pengajuan Anda sendiri.']);
        }

        if (!$application->user) {
            return back()->withErrors(['decision' => 'Data pengguna pengajuan tidak ditemukan.']);
        }

        try {
            DB::transaction(function () use ($application, $actor, $decision, $reason, $request) {
                $before = [
                    'status' => $application->status,
                    'reviewed_by' => $application->reviewed_by,
                    'reviewed_at' => optional($application->reviewed_at)->toIso8601String(),
                ];

                if ($decision === 'approve') {
                    $role = Role::query()->where('name', Rbac::ROLE_CONTRIBUTOR)->where('guard_name', 'web')->first();
                    if (!$role) {
                        throw new \RuntimeException('Role contributor belum tersedia di database. Tidak ada perubahan disimpan.');
                    }

                    $application->status = ContributorApplication::STATUS_APPROVED;
                    $application->reviewed_by = $actor->id;
                    $application->reviewed_at = now();
                    $application->review_notes = $reason;
                    $application->save();

                    DB::table('model_has_roles')->insertOrIgnore([
                        'role_id' => $role->id,
                        'model_type' => $application->user->getMorphClass(),
                        'model_id' => $application->user->id,
                    ]);

                    AuditLogger::log(
                        action: 'contributor.application_approved',
                        subject: $application,
                        oldValues: $before,
                        newValues: [
                            'status' => $application->status,
                            'reviewed_by' => $actor->id,
                            'reviewed_at' => $application->reviewed_at?->toIso8601String(),
                            'assigned_role' => Rbac::ROLE_CONTRIBUTOR,
                            'target_user_id' => $application->user_id,
                        ],
                        description: 'Pengajuan kontributor disetujui',
                        request: $request,
                        metadata: [
                            'reason' => $reason,
                            'actor_id' => $actor->id,
                            'target_user_id' => $application->user_id,
                            'result' => 'approved',
                        ],
                        logName: 'contributor'
                    );

                    // Also log role assignment for traceability in role-audit trail.
                    AuditLogger::log(
                        action: 'role.assigned',
                        subject: $application->user,
                        oldValues: ['roles' => $application->user->roles()->pluck('name')->values()->all()],
                        newValues: ['assigned_role' => Rbac::ROLE_CONTRIBUTOR, 'source' => 'contributor_application', 'application_id' => $application->id],
                        description: 'Role contributor diberikan melalui persetujuan pengajuan',
                        request: $request,
                        metadata: [
                            'reason' => $reason,
                            'actor_id' => $actor->id,
                            'target_user_id' => $application->user_id,
                            'result' => 'success',
                        ],
                        logName: 'rbac'
                    );

                    return;
                }

                // reject
                $application->status = ContributorApplication::STATUS_REJECTED;
                $application->reviewed_by = $actor->id;
                $application->reviewed_at = now();
                $application->review_notes = $reason;
                $application->save();

                AuditLogger::log(
                    action: 'contributor.application_rejected',
                    subject: $application,
                    oldValues: $before,
                    newValues: [
                        'status' => $application->status,
                        'reviewed_by' => $actor->id,
                        'reviewed_at' => $application->reviewed_at?->toIso8601String(),
                    ],
                    description: 'Pengajuan kontributor ditolak',
                    request: $request,
                    metadata: [
                        'reason' => $reason,
                        'actor_id' => $actor->id,
                        'target_user_id' => $application->user_id,
                        'result' => 'rejected',
                    ],
                    logName: 'contributor'
                );
            });
        } catch (\Throwable $e) {
            report($e);
            $message = str_contains(strtolower($e->getMessage()), 'contributor_applications')
                ? 'Fitur review pengajuan belum aktif karena schema database belum tersedia (BLOCKED — NEEDS OWNER APPROVAL).'
                : 'Gagal memproses pengajuan. Tidak ada perubahan yang disimpan.';
            return back()->withErrors(['decision' => $message]);
        }

        $msg = $decision === 'approve'
            ? 'Pengajuan kontributor disetujui. Role contributor diberikan dengan aman.'
            : 'Pengajuan kontributor ditolak.';

        return redirect()->route('admin.contributor-applications.show', $application)->with('status', $msg);
    }

    private function authorizeReview(Request $request): void
    {
        $user = $request->user();
        if (!$user || !$user->canAccessAdminArea() || !$user->hasPermission('contributor_application.review')) {
            abort(403);
        }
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
