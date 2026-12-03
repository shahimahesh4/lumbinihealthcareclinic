<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('site_settings')->update([
            'location' => 'Mayadevi-8, Motkolwa, Lumbini Road, Bhairahawa',
        ]);
    }

    public function down(): void
    {
        DB::table('site_settings')->update([
            'location' => 'Siddharthanagar-8, Bhairahawa',
        ]);
    }
};
