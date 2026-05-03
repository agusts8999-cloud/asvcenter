<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deposit_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_account_id')->constrained('bank_accounts')->restrictOnDelete();
            $table->decimal('amount_idr', 18, 2);
            $table->decimal('idr_per_usd', 14, 2);
            $table->decimal('amount_usd', 14, 2);
            $table->timestamp('deposited_at')->useCurrent();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('bank_account_id');
            $table->index('deposited_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deposit_entries');
    }
};
