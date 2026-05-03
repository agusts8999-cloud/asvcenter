<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->json('types')->nullable()->after('currency');
        });

        foreach (DB::table('vendors')->select('id', 'type')->cursor() as $row) {
            $type = (string) ($row->type ?? 'vps');
            DB::table('vendors')->where('id', $row->id)->update([
                'types' => json_encode([$type], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            ]);
        }

        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }

    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('type', 32)->nullable()->after('currency');
        });

        foreach (DB::table('vendors')->select('id', 'types')->cursor() as $row) {
            $type = 'vps';
            try {
                $decoded = json_decode((string) $row->types, true, 512, JSON_THROW_ON_ERROR);
                if (is_array($decoded) && $decoded !== [] && is_string($decoded[0])) {
                    $type = mb_substr(trim($decoded[0]), 0, 32) ?: 'vps';
                }
            } catch (\JsonException) {
            }
            DB::table('vendors')->where('id', $row->id)->update(['type' => $type]);
        }

        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn('types');
        });
    }
};
