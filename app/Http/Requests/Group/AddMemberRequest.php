<?php

namespace App\Http\Requests\Group;

use Illuminate\Foundation\Http\FormRequest;

class AddMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'role' => ['required', 'in:admin,member'],
            'can_add_expense' => ['boolean'],
            'can_edit_expense' => ['boolean'],
            'can_delete_expense' => ['boolean'],
        ];
    }
}
