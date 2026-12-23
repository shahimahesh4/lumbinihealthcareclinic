<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('doctors')
            ->where('name', 'like', '%Rukshana Haque%')
            ->update([
                'name' => 'Dr. Rukshana Haque',
                'specialty' => 'Gynecologist & Obstetrician',
                'designation' => 'Senior Gynecologist & Obstetrician',
                'qualification' => 'MBBS, MS (Pakistan)',
                'email' => 'haqrukshana2055@gmail.com',
                'phone' => '9867325654',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Profile details were confirmed by the clinic and should not be reverted automatically.
    }
};
