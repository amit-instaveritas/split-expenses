<?php

namespace App\Http\Requests\Expense;

use Illuminate\Foundation\Http\FormRequest;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'group_id' => ['required', 'exists:groups,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'paid_by' => ['required', 'exists:users,id'],
            'category' => ['nullable', 'string'],
            'date' => ['nullable', 'date'],
            'splits' => ['nullable', 'array', $this->validateSplitSum()],
            'splits.*.user_id' => ['nullable', 'exists:users,id'],
            'splits.*.share_amount' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /**
     * Validate that splits sum to expense amount
     */
    private function validateSplitSum()
    {
        return function ($attribute, $value, $fail) {
            // If splits are provided, validate they sum to total amount
            if (!empty($value) && is_array($value)) {
                $total = collect($value)
                    ->sum('share_amount') ?? 0;

                $expenseAmount = (float) $this->input('amount');

                if (abs($total - $expenseAmount) > 0.01) {
                    $fail("Splits total must equal expense amount. Expected: {$expenseAmount}, Got: {$total}");
                }
            }
        };
    }
}
