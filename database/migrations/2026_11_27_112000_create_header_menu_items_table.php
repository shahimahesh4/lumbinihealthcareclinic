<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('header_menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('url');
            $table->boolean('open_in_new_tab')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
        });

        $now = now();
        DB::table('header_menu_items')->insert([
            ['label' => 'Home', 'url' => '/#home', 'display_order' => 1, 'is_active' => true, 'open_in_new_tab' => false, 'created_at' => $now, 'updated_at' => $now],
            ['label' => 'About', 'url' => '/#about', 'display_order' => 2, 'is_active' => true, 'open_in_new_tab' => false, 'created_at' => $now, 'updated_at' => $now],
            ['label' => 'Services', 'url' => '/services', 'display_order' => 3, 'is_active' => true, 'open_in_new_tab' => false, 'created_at' => $now, 'updated_at' => $now],
            ['label' => 'Doctors', 'url' => '/doctors', 'display_order' => 4, 'is_active' => true, 'open_in_new_tab' => false, 'created_at' => $now, 'updated_at' => $now],
            ['label' => 'Testimonials', 'url' => '/#testimonials', 'display_order' => 5, 'is_active' => true, 'open_in_new_tab' => false, 'created_at' => $now, 'updated_at' => $now],
            ['label' => 'FAQ', 'url' => '/#faq', 'display_order' => 6, 'is_active' => true, 'open_in_new_tab' => false, 'created_at' => $now, 'updated_at' => $now],
            ['label' => 'Blog', 'url' => '/#blog', 'display_order' => 7, 'is_active' => true, 'open_in_new_tab' => false, 'created_at' => $now, 'updated_at' => $now],
            ['label' => 'Gallery', 'url' => '/gallery', 'display_order' => 8, 'is_active' => true, 'open_in_new_tab' => false, 'created_at' => $now, 'updated_at' => $now],
            ['label' => 'Contact Us', 'url' => '/#contact', 'display_order' => 9, 'is_active' => true, 'open_in_new_tab' => false, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
    public function down(): void { Schema::dropIfExists('header_menu_items'); }
};
