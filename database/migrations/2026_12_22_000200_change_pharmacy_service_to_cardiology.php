<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('services')) {
            return;
        }

        DB::table('services')
            ->where(function ($query): void {
                $query->where('slug', '24-7-pharmacy-emergency')
                    ->orWhere('title', 'Pharmacy Service')
                    ->orWhere('title', '24/7 Pharmacy & Emergency');
            })
            ->update([
                'title' => 'Cardiology Service',
                'icon' => 'heart-pulse',
                'short_description' => 'Specialist cardiology consultations, heart-health assessments, ECG evaluation, and personalised care for cardiovascular conditions.',
                'full_description' => 'Our Cardiology Service provides thoughtful, specialist-led care for heart and vascular health. From preventive cardiac assessment and ECG interpretation to ongoing management of cardiovascular conditions, we help patients make informed decisions at every stage of their care.',
                'meta_title' => 'Cardiology Service in Bhairahawa | Lumbini Health Care',
                'meta_description' => 'Specialist cardiology consultations, ECG evaluation, heart-health assessment, and cardiovascular care in Bhairahawa.',
                'meta_keywords' => 'cardiology bhairahawa, heart specialist rupandehi, ECG clinic bhairahawa, cardiovascular care nepal',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('services')) {
            return;
        }

        DB::table('services')
            ->where('title', 'Cardiology Service')
            ->where('icon', 'heart-pulse')
            ->update([
                'title' => '24/7 Pharmacy & Emergency',
                'icon' => 'truck-medical',
                'updated_at' => now(),
            ]);
    }
};
