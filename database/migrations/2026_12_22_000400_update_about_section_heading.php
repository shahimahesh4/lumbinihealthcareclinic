<?php

use App\Models\HomepageHero;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        HomepageHero::query()->update([
            'about_title' => 'About Lumbini Health Care Center',
        ]);
    }

    public function down(): void
    {
        HomepageHero::query()
            ->where('about_title', 'About Lumbini Health Care Center')
            ->update(['about_title' => 'We Give You The Perfect Care You Deserve']);
    }
};
