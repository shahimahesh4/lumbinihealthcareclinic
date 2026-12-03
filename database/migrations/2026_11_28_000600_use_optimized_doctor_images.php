<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('doctors')->where('slug', 'dr-mazhar-khan')->update([
            'image_url' => 'doctors/dr-mazhar-khan.webp',
            'og_image' => 'doctors/dr-mazhar-khan.webp',
            'updated_at' => now(),
        ]);

        DB::table('doctors')->where('slug', 'dr-sushmita-adhikari')->update([
            'image_url' => 'doctors/dr-sushmita-adhikari.webp',
            'og_image' => 'doctors/dr-sushmita-adhikari.webp',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('doctors')->where('slug', 'dr-mazhar-khan')->update([
            'image_url' => 'doctors/dr-mazhar-khan.png',
            'og_image' => 'doctors/dr-mazhar-khan.png',
        ]);

        DB::table('doctors')->where('slug', 'dr-sushmita-adhikari')->update([
            'image_url' => 'doctors/dr-sushmita-adhikari.png',
            'og_image' => 'doctors/dr-sushmita-adhikari.png',
        ]);
    }
};
