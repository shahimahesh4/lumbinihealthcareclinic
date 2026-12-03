<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('doctors')->updateOrInsert(
            ['slug' => 'dr-mazhar-khan'],
            [
                'name' => 'Mazhar Khan',
                'title_prefix' => 'Dr.',
                'specialty' => 'Cardiologist',
                'designation' => 'Cardiologist',
                'qualification' => 'MD, FAPSE',
                'bio' => 'Cardiologist providing complete heart health care with personalised diagnosis, treatment, and preventive guidance.',
                'homepage_message' => 'Complete heart health care—combining accurate cardiac diagnosis, personalised treatment, and preventive guidance to support your heart at every stage of life.',
                'image_url' => 'doctors/dr-mazhar-khan.png',
                'og_image' => 'doctors/dr-mazhar-khan.png',
                'is_active' => true,
                'is_featured' => true,
                'is_available_for_booking' => true,
                'display_order' => -1,
                'updated_at' => now(),
                'created_at' => now(),
            ],
        );
    }

    public function down(): void
    {
        DB::table('doctors')->where('slug', 'dr-mazhar-khan')->delete();
    }
};
