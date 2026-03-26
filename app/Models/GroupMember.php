<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroupMember extends Model
{
    use HasFactory;

    protected $table = 'group_members';

    protected $fillable = [
        'group_id',
        'user_id',
        'role',
        'can_add_expense',
        'can_edit_expense',
        'can_delete_expense',
        'joined_at',
    ];

    protected function casts(): array
    {
        return [
            'can_add_expense' => 'boolean',
            'can_edit_expense' => 'boolean',
            'can_delete_expense' => 'boolean',
            'joined_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the group
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Get the user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if member is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if member can add expense
     */
    public function canAddExpense(): bool
    {
        return $this->isAdmin() || $this->can_add_expense;
    }

    /**
     * Check if member can edit expense
     */
    public function canEditExpense(): bool
    {
        return $this->isAdmin() || $this->can_edit_expense;
    }

    /**
     * Check if member can delete expense
     */
    public function canDeleteExpense(): bool
    {
        return $this->isAdmin() || $this->can_delete_expense;
    }
}
