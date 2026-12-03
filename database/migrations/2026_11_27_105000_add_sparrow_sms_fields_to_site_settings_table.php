<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->boolean('sparrow_sms_enabled')->default(false)->after('sms_api_key');
            $table->string('sparrow_sms_endpoint')->default('https://api.sparrowsms.com/v2/sms/')->after('sparrow_sms_enabled');
            $table->unsignedSmallInteger('otp_expiry_minutes')->default(5)->after('sparrow_sms_endpoint');
            $table->unsignedSmallInteger('otp_resend_cooldown_seconds')->default(60)->after('otp_expiry_minutes');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['sparrow_sms_enabled', 'sparrow_sms_endpoint', 'otp_expiry_minutes', 'otp_resend_cooldown_seconds']);
        });
    }
};
