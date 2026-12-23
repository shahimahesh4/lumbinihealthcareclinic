<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pages')) {
            return;
        }

        DB::table('pages')->where('slug', 'about')->update([
            'content' => '<p>Lumbini Health Care Clinic is a specialised healthcare centre dedicated to providing quality, compassionate and patient-centred medical care. Our goal is to make reliable and accessible healthcare services available to individuals and families, ensuring their overall health and well-being.</p><p>With a team of experienced specialist doctors and healthcare professionals, we provide specialised services in cardiology, gynaecology, maternal healthcare, diagnostic services and general health consultations. Our approach combines modern medical technology, professional expertise and personalised attention to support accurate diagnosis, effective treatment and preventive healthcare.</p><p>At Lumbini Health Care Clinic, we believe every patient deserves respect, comfort and individual attention. We are committed to creating a safe, welcoming and supportive environment where patients can confidently discuss their health concerns and receive appropriate medical guidance.</p>',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        // The previous free-form content is not restored automatically.
    }
};
