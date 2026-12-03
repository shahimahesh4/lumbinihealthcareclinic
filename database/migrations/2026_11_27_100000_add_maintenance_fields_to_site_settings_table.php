<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->boolean('maintenance_enabled')->default(false)->after('footer_copyright');
            $table->string('maintenance_title')->default('We’ll Be Back Soon')->after('maintenance_enabled');
            $table->text('maintenance_message')->nullable()->after('maintenance_title');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['maintenance_enabled', 'maintenance_title', 'maintenance_message']);
        });
    }
};
