<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->json('homepage_statistics')->nullable()->after('show_testimonials_on_homepage');
        });

        DB::table('site_settings')->update([
            'homepage_statistics' => json_encode([
                ['value' => '25k+', 'label' => 'Happy Patients', 'icon' => 'hospital-user'],
                ['value' => '920+', 'label' => 'Safe Deliveries', 'icon' => 'heart'],
                ['value' => '850+', 'label' => 'Emergency Care', 'icon' => 'stethoscope'],
                ['value' => '620+', 'label' => 'Specialist Staff', 'icon' => 'user-doctor'],
            ]),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn('homepage_statistics');
        });
    }
};
