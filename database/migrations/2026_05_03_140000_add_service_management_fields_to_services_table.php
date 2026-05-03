<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->text('webpanel_installation')->nullable()->after('notes');
            $table->text('application_installation')->nullable()->after('webpanel_installation');
            $table->boolean('cloudflare_tunnel')->default(false)->after('application_installation');
            $table->string('credential_link', 2048)->nullable()->after('cloudflare_tunnel');
            $table->string('credential_account', 255)->nullable()->after('credential_link');
            $table->text('credential_password')->nullable()->after('credential_account');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'webpanel_installation',
                'application_installation',
                'cloudflare_tunnel',
                'credential_link',
                'credential_account',
                'credential_password',
            ]);
        });
    }
};
