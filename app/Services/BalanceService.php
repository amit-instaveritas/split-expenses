<?php

namespace App\Services;

use App\Models\ExpenseSplit;
use App\Models\Settlement;
use Illuminate\Support\Collection;

class BalanceService
{
    /**
     * Calculate group balances
     */
    public function calculateGroupBalances(int $groupId): array
    {
        $members = $this->getGroupMembers($groupId);
        $balances = [];

        // Initialize balances
        foreach ($members as $memberId) {
            $balances[$memberId] = 0;
        }

        // Add expense splits
        $splits = ExpenseSplit::whereHas('expense', function ($query) use ($groupId) {
            $query->where('group_id', $groupId);
        })
            ->with('expense')
            ->get();

        foreach ($splits as $split) {
            $balances[$split->user_id] -= $split->share_amount;
            $balances[$split->expense->paid_by] += $split->share_amount;
        }

        // Subtract settlements
        $settlements = Settlement::where('group_id', $groupId)->get();
        foreach ($settlements as $settlement) {
            $balances[$settlement->payer_id] -= $settlement->amount;
            $balances[$settlement->payee_id] += $settlement->amount;
        }

        return array_filter($balances, fn($balance) => $balance != 0);
    }

    /**
     * Get balance between two users
     */
    public function getBalanceBetweenUsers(int $groupId, int $userId1, int $userId2): float
    {
        $balances = $this->calculateGroupBalances($groupId);
        return $balances[$userId1] ?? 0;
    }

    /**
     * Simplify debts using graph reduction algorithm
     */
    public function simplifyDebts(int $groupId): array
    {
        $balances = $this->calculateGroupBalances($groupId);
        $transactions = [];

        while (!empty($balances)) {
            // Find the user with the highest positive balance (creditor)
            $maxBalance = max($balances);
            $creditor = array_search($maxBalance, $balances);

            // Find the user with the lowest negative balance (biggest debtor)
            $debtor = array_keys($balances, min($balances))[0] ?? null;

            if ($debtor === null || $creditor === $debtor) {
                break;
            }

            $amount = min($balances[$creditor], abs($balances[$debtor]));

            $transactions[] = [
                'from' => $debtor,
                'to' => $creditor,
                'amount' => $amount,
            ];

            $balances[$creditor] -= $amount;
            $balances[$debtor] += $amount;

            if ($balances[$creditor] == 0) {
                unset($balances[$creditor]);
            }
            if ($balances[$debtor] == 0) {
                unset($balances[$debtor]);
            }
        }

        return $transactions;
    }

    /**
     * Get group members
     */
    private function getGroupMembers(int $groupId): array
    {
        return \App\Models\Group::find($groupId)
            ->members()
            ->pluck('users.id')
            ->toArray();
    }
}
