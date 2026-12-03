<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->string('thumbnail_url')->nullable()->after('image_url');
        });

        DB::table('blog_posts')
            ->whereNotNull('image_url')
            ->orderBy('id')
            ->get(['id', 'image_url'])
            ->each(function (object $post): void {
                $separator = str_contains($post->image_url, '?') ? '&' : '?';

                DB::table('blog_posts')
                    ->where('id', $post->id)
                    ->update([
                        'thumbnail_url' => $post->image_url . $separator . 'w=800&h=950&fit=crop&crop=entropy',
                        'updated_at' => now(),
                    ]);
            });
    }

    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropColumn('thumbnail_url');
        });
    }
};
