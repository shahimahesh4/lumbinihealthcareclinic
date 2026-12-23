<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('doctors')
            ->where('name', 'like', '%Sushmita Adhikari%')
            ->update([
                'name' => 'Dr. Rukshana Haque',
                'biography' => DB::raw("REPLACE(biography, 'Dr. Sushmita Adhikari', 'Dr. Rukshana Haque')"),
                'meta_title' => DB::raw("REPLACE(meta_title, 'Dr. Sushmita Adhikari', 'Dr. Rukshana Haque')"),
                'meta_description' => DB::raw("REPLACE(meta_description, 'Dr. Sushmita Adhikari', 'Dr. Rukshana Haque')"),
                'meta_keywords' => DB::raw("REPLACE(meta_keywords, 'dr sushmita adhikari', 'dr rukshana haque')"),
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        DB::table('doctors')
            ->where('slug', 'dr-sushmita-adhikari')
            ->where('name', 'Dr. Rukshana Haque')
            ->update([
                'name' => 'Dr. Sushmita Adhikari',
                'updated_at' => now(),
            ]);
    }
};
