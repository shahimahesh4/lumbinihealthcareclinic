<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('blog_posts')->updateOrInsert(
            ['slug' => 'healthy-heart-lifestyle-tips'],
            [
                'title' => 'Healthy Heart Habits for Every Family',
                'category' => 'Heart Health',
                'excerpt' => 'Simple daily habits that support a healthier heart, from balanced meals and movement to regular blood pressure checks.',
                'content' => 'Heart health begins with everyday choices. Maintain regular activity, choose fresh balanced meals, sleep well, and schedule routine blood pressure and cholesterol checks with your healthcare provider.',
                'image_url' => 'https://images.unsplash.com/photo-1511174511562-5f7f18b874f8?auto=format&fit=crop&w=800&q=80',
                'author_name' => 'Lumbini Health Care Team',
                'published_at' => now(),
                'is_published' => true,
                'updated_at' => now(),
                'created_at' => now(),
            ],
        );
    }

    public function down(): void
    {
        DB::table('blog_posts')->where('slug', 'healthy-heart-lifestyle-tips')->delete();
    }
};
