<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('header_menu_items')
            ->where('label', 'About')
            ->whereIn('url', ['/#about', '#about'])
            ->update(['url' => '/about', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('header_menu_items')
            ->where('label', 'About')
            ->where('url', '/about')
            ->update(['url' => '/#about', 'updated_at' => now()]);
    }
};
