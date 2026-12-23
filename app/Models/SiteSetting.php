<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'logo_path', 'logo_alt', 'logo_width', 'logo_height', 'header_notice', 'phone', 'alternate_phone', 'email', 'location', 'google_map_embed_url',
        'appointment_text', 'appointment_link', 'facebook_url', 'instagram_url', 'youtube_url', 'tiktok_url', 'twitter_url', 'linkedin_url', 'whatsapp_url',
        'footer_business_name', 'footer_tagline', 'footer_description', 'footer_office_hours',
        'footer_copyright', 'maintenance_enabled', 'maintenance_title', 'maintenance_message', 'google_tag_manager_id',
        'admin_notification_email', 'email_sender_name', 'email_footer_message', 'send_confirmation_emails',
        'require_email_verification', 'require_phone_verification', 'sms_sender_name', 'sms_api_key',
        'sparrow_sms_enabled', 'sparrow_sms_endpoint', 'otp_expiry_minutes', 'otp_resend_cooldown_seconds',
        'show_testimonials_on_homepage',
        'homepage_statistics',
    ];

    protected $casts = [
        'maintenance_enabled' => 'boolean',
        'send_confirmation_emails' => 'boolean',
        'require_email_verification' => 'boolean',
        'require_phone_verification' => 'boolean',
        'sms_api_key' => 'encrypted',
        'sparrow_sms_enabled' => 'boolean',
        'otp_expiry_minutes' => 'integer',
        'otp_resend_cooldown_seconds' => 'integer',
        'show_testimonials_on_homepage' => 'boolean',
        'homepage_statistics' => 'array',
        'logo_width' => 'integer',
        'logo_height' => 'integer',
    ];

    public function getLogoUrlAttribute(): string
    {
        if (blank($this->logo_path)) {
            return asset('images/logo.jpg');
        }

        return str_starts_with($this->logo_path, 'http')
            ? $this->logo_path
            : asset('storage/' . $this->logo_path);
    }

}
