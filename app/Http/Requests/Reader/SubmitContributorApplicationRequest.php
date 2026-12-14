<?php

namespace App\Http\Requests\Reader;

use App\Models\ContributorApplication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmitContributorApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        return $user !== null && $user->status === 'active';
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'occupation' => ['nullable', 'string', 'max:120'],
            'organization' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'motivation' => ['required', 'string', 'min:20', 'max:2000'],
            'expertise_topics' => ['nullable', 'string', 'max:255'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
            'consent_version' => ['required', 'string', Rule::in([ContributorApplication::CONSENT_VERSION])],
            'consent_originality' => ['accepted'],
            'consent_sources' => ['accepted'],
            'consent_no_plagiarism' => ['accepted'],
            'consent_editorial_process' => ['accepted'],
            'consent_no_publish_guarantee' => ['accepted'],
            'consent_terms' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'consent_version.in' => 'Versi syarat dan ketentuan tidak valid. Muat ulang halaman.',
            'consent_originality.accepted' => 'Anda wajib menyetujui pernyataan orisinalitas/kewenangan konten.',
            'consent_sources.accepted' => 'Anda wajib menyetujui kewajiban mencantumkan sumber/kutipan.',
            'consent_no_plagiarism.accepted' => 'Anda wajib menyatakan tidak melakukan plagiarisme.',
            'consent_editorial_process.accepted' => 'Anda wajib menyetujui proses pemeriksaan dan penyuntingan redaksi.',
            'consent_no_publish_guarantee.accepted' => 'Anda wajib memahami bahwa pengajuan tidak menjamin publikasi.',
            'consent_terms.accepted' => 'Anda wajib menyetujui syarat dan ketentuan kontributor.',
        ];
    }
}
