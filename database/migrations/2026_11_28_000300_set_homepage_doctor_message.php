<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $doctorId = DB::table('doctors')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('display_order')
            ->value('id');

        if ($doctorId) {
            DB::table('doctors')->where('id', $doctorId)->update([
                'homepage_message' => 'At Lumbini Health Care Clinic, quality healthcare begins with trust, compassion, and personalised attention. We provide accurate diagnosis and tailored treatment, with preventive care, specialist support, and long-term wellness at the heart of every patient and family journey.',
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // The edited message is intentionally retained when rolling back.
    }
};
