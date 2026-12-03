<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('tiktok_url')->nullable()->after('youtube_url');
            $table->string('twitter_url')->nullable()->after('tiktok_url');
            $table->string('linkedin_url')->nullable()->after('twitter_url');
            $table->string('whatsapp_url')->nullable()->after('linkedin_url');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['tiktok_url', 'twitter_url', 'linkedin_url', 'whatsapp_url']);
        });
    }
};
