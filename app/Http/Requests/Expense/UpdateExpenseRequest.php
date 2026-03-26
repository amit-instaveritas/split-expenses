<?php

namespace App\Http\Requests\Expense;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'amount' => ['nullable', 'numeric', 'min:0.01'],
            'category' => ['nullable', 'string'],
            'date' => ['nullable', 'date'],
            'splits' => ['nullable', 'array'],
            'splits.*.user_id' => ['required_with:splits', 'exists:users,id'],
            'splits.*.share_amount' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
