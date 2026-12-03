<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('admin_notification_email')->nullable()->after('google_tag_manager_id');
            $table->string('email_sender_name')->nullable()->after('admin_notification_email');
            $table->text('email_footer_message')->nullable()->after('email_sender_name');
            $table->boolean('send_confirmation_emails')->default(true)->after('email_footer_message');
            $table->boolean('require_email_verification')->default(false)->after('send_confirmation_emails');
            $table->boolean('require_phone_verification')->default(false)->after('require_email_verification');
            $table->string('sms_sender_name')->nullable()->after('require_phone_verification');
            $table->text('sms_api_key')->nullable()->after('sms_sender_name');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'admin_notification_email', 'email_sender_name', 'email_footer_message', 'send_confirmation_emails',
                'require_email_verification', 'require_phone_verification', 'sms_sender_name', 'sms_api_key',
            ]);
        });
    }
};
