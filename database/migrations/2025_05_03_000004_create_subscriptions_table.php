<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->foreignId('vendor_id')->constrained('vendors')->restrictOnDelete();
            $table->string('name');
            $table->decimal('price_usd', 12, 2);
            $table->string('billing_cycle', 32);
            $table->date('next_due_date');
            $table->boolean('auto_renew')->default(false);
            $table->json('metadata')->nullable();
            $table->boolean('reminder_due_7')->default(false);
            $table->boolean('reminder_due_3')->default(false);
            $table->boolean('reminder_due_1')->default(false);
            $table->timestamps();

            $table->index('vendor_id');
            $table->index('service_id');
            $table->index('next_due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
