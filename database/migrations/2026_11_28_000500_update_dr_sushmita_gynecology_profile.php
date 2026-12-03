<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('doctors')
            ->where('slug', 'dr-sushmita-adhikari')
            ->update([
                'bio' => 'Senior Gynecologist and Obstetrician providing compassionate care for women’s health, pregnancy, safe delivery, family planning, infertility, and menopause.',
                'homepage_message' => 'Every woman deserves compassionate, confidential, and comprehensive care. From routine gynecological concerns and family planning to antenatal care, safe delivery, and menopause support, I am committed to guiding you with clinical expertise and personal attention at every stage of life.',
                'image_url' => 'doctors/dr-sushmita-adhikari.png',
                'og_image' => 'doctors/dr-sushmita-adhikari.png',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // The uploaded portrait and updated profile text are intentionally retained on rollback.
    }
};
