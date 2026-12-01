<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->timestamp('starts_at')->nullable()->index();
            $table->timestamp('ends_at')->nullable()->index();
            $table->unsignedInteger('sort_order')->default(0);
        });

        Schema::table('videos', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->index();
        });

        Schema::table('gallery_items', function (Blueprint $table) {
            $table->unsignedInteger('sort_order')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('banners', fn (Blueprint $table) => $table->dropColumn(['starts_at', 'ends_at', 'sort_order']));
        Schema::table('videos', fn (Blueprint $table) => $table->dropColumn('is_active'));
        Schema::table('gallery_items', fn (Blueprint $table) => $table->dropColumn('sort_order'));
    }
};
