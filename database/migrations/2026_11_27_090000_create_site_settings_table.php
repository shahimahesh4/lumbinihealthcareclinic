<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('site_settings', function (Blueprint $table) {
        $table->id(); $table->string('logo_path')->nullable(); $table->string('logo_alt')->default('Lumbini Health Care Clinic logo');
        $table->string('header_notice')->default('Need Help: Provide comprehensive quality care and support services.');
        $table->string('phone')->default('+977-071-591486'); $table->string('email')->default('info@lumbinihealthcare.com'); $table->string('location')->default('Siddharthanagar-8, Bhairahawa');
        $table->string('appointment_text')->default('Get Appointment'); $table->string('appointment_link')->default('#appointment');
        $table->string('facebook_url')->nullable(); $table->string('instagram_url')->nullable(); $table->string('youtube_url')->nullable();
        $table->string('footer_business_name')->default('Lumbini Health Care Clinic'); $table->string('footer_tagline')->default('Care Clinic • Bhairahawa');
        $table->text('footer_description')->nullable(); $table->string('footer_office_hours')->default('Sun - Fri : 7:00am - 8:00pm');
        $table->string('footer_copyright')->default('Lumbini Health Care Clinic, Bhairahawa, Nepal. All Rights Reserved.'); $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('site_settings'); }
};
