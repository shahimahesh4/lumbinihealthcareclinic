<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->string('layout')->default('standard')->after('featured_image');
            $table->json('accordion_items')->nullable()->after('layout');
            $table->json('statistics')->nullable()->after('accordion_items');
        });

        if (! DB::table('pages')->where('slug', 'about')->exists()) {
            DB::table('pages')->insert([
                'title' => 'About Us',
                'slug' => 'about',
                'excerpt' => 'Care You Can Trust, Close to Home',
                'content' => '<p>Lumbini Health Care Center brings together experienced specialists, modern diagnostics, and thoughtful support so every patient receives clear, compassionate care.</p>',
                'layout' => 'about',
                'accordion_items' => json_encode([
                    ['title' => 'Our Mission', 'content' => 'To provide accessible, reliable and compassionate healthcare through skilled clinicians, clear communication, and patient-focused service.'],
                    ['title' => 'Our Vision', 'content' => 'To be Bhairahawa’s trusted care center for families seeking modern diagnostics, specialist consultation and responsive medical support.'],
                    ['title' => 'Our Values', 'content' => 'Clinical integrity, respect, safety, teamwork and continuous improvement guide every patient interaction.'],
                ]),
                'statistics' => json_encode([
                    ['value' => '3215', 'label' => 'Clients', 'icon' => 'fa-regular fa-user'],
                    ['value' => '152', 'label' => 'Hospital Rooms', 'icon' => 'fa-solid fa-door-open'],
                    ['value' => '30', 'label' => 'Years of Experience', 'icon' => 'fa-regular fa-heart'],
                    ['value' => '130', 'label' => 'Qualified Staffs', 'icon' => 'fa-regular fa-thumbs-up'],
                ]),
                'is_published' => true,
                'published_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['layout', 'accordion_items', 'statistics']);
        });
    }
};
