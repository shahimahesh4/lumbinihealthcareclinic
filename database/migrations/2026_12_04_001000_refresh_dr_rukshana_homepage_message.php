<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('doctors')
            ->where('name', 'like', '%Rukshana%')
            ->update([
                'homepage_message' => 'Women’s health deserves thoughtful, respectful care at every stage of life. From routine check-ups and family planning to pregnancy, safe delivery, and menopause support, I provide clear guidance and personalised treatment in a private, caring environment.',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // The previous message is intentionally not restored because it may have been customised in the admin panel.
    }
};
