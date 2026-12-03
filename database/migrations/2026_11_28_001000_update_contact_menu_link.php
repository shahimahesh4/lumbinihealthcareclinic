<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('header_menu_items')->where('label', 'Contact Us')->update(['url' => '/contact']);
    }

    public function down(): void
    {
        DB::table('header_menu_items')->where('label', 'Contact Us')->update(['url' => '/#contact']);
    }
};
