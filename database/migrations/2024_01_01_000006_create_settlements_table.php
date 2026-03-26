<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settlements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->onDelete('cascade');
            $table->foreignId('payer_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('payee_id')->constrained('users')->onDelete('restrict');
            $table->decimal('amount', 12, 2);
            $table->text('note')->nullable();
            $table->timestamp('settled_at')->useCurrent();
            $table->timestamps();

            $table->index(['group_id', 'payer_id', 'payee_id']);
            $table->index(['group_id', 'settled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settlements');
    }
};
