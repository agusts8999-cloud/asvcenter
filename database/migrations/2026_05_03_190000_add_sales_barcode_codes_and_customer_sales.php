<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('commission_type', 32);
            $table->string('code', 40)->nullable()->unique();
            $table->timestamps();
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->string('code', 40)->nullable()->unique()->after('name');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->foreignId('sales_id')->nullable()->after('service_id')->constrained('sales')->nullOnDelete();
            $table->string('code', 40)->nullable()->unique()->after('name');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->string('code', 40)->nullable()->unique()->after('name');
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('code', 40)->nullable()->unique()->after('name');
        });

        $this->backfillCodes();
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn('code');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('code');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('sales_id');
            $table->dropColumn('code');
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn('code');
        });

        Schema::dropIfExists('sales');
    }

    private function backfillCodes(): void
    {
        if (! Schema::hasTable('vendors')) {
            return;
        }

        foreach (DB::table('vendors')->orderBy('id')->cursor() as $row) {
            DB::table('vendors')->where('id', $row->id)->update([
                'code' => 'V-'.str_pad((string) $row->id, 6, '0', STR_PAD_LEFT),
            ]);
        }

        foreach (DB::table('customers')->orderBy('id')->cursor() as $row) {
            DB::table('customers')->where('id', $row->id)->update([
                'code' => 'C-'.str_pad((string) $row->id, 6, '0', STR_PAD_LEFT),
            ]);
        }

        foreach (DB::table('services')->orderBy('id')->cursor() as $row) {
            DB::table('services')->where('id', $row->id)->update([
                'code' => 'SVC-'.str_pad((string) $row->id, 6, '0', STR_PAD_LEFT),
            ]);
        }

        foreach (DB::table('subscriptions')->orderBy('id')->cursor() as $row) {
            DB::table('subscriptions')->where('id', $row->id)->update([
                'code' => 'SUB-'.str_pad((string) $row->id, 6, '0', STR_PAD_LEFT),
            ]);
        }
    }
};
