<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('conferences', function (Blueprint $table) {
            $table->decimal('price', 15, 2)->default(0);
            $table->text('benefits')->nullable();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->decimal('price', 15, 2)->default(0);
            $table->text('benefits')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conferences', function (Blueprint $table) {
            $table->dropColumn(['price', 'benefits']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['price', 'benefits']);
        });
    }
};
