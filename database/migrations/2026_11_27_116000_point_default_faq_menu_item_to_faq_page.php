<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('header_menu_items')
            ->where('label', 'FAQ')
            ->whereIn('url', ['/#faq', '#faq'])
            ->update(['url' => '/faqs', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('header_menu_items')
            ->where('label', 'FAQ')
            ->where('url', '/faqs')
            ->update(['url' => '/#faq', 'updated_at' => now()]);
    }
};
