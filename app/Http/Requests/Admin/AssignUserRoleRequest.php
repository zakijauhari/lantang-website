<?php

namespace App\Http\Requests\Admin;

use App\Support\Rbac;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignUserRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        return $user !== null && $user->canAccessAdminArea() && $user->hasPermission('roles.manage');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $assignable = array_values(array_unique(array_merge(
            Rbac::CANONICAL_ROLES,
            array_keys(Rbac::LEGACY_ROLE_ALIASES)
        )));

        return [
            'role' => ['required', 'string', Rule::in($assignable)],
            'action' => ['required', 'string', Rule::in(['assign', 'revoke'])],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'role.in' => 'Role tidak valid atau tidak diizinkan.',
            'reason.required' => 'Alasan perubahan role wajib diisi.',
        ];
    }
}
