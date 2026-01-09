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
        Schema::table('products', function (Blueprint $table) {
            $table->string('image_1_path')->nullable()->after('image_path');
            $table->string('image_2_path')->nullable()->after('image_1_path');
            $table->string('image_3_path')->nullable()->after('image_2_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['image_1_path', 'image_2_path', 'image_3_path']);
        });
    }
};
