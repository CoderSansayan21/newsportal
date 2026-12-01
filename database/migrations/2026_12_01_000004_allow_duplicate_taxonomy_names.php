<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', fn (Blueprint $table) => $table->dropUnique(['name']));
    }

    public function down(): void
    {
        Schema::table('categories', fn (Blueprint $table) => $table->unique('name'));
    }
};
