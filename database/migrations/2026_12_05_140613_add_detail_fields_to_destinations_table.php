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
    Schema::table('destinations', function (Blueprint $table) {
        $table->string('category')->nullable();
        $table->text('full_description')->nullable();
        $table->text('history')->nullable();
        $table->string('address')->nullable();
        $table->string('opening_hours')->nullable();
        $table->string('entrance_fee')->nullable();
        $table->string('google_maps_url')->nullable();
    });
}

public function down(): void
{
    Schema::table('destinations', function (Blueprint $table) {
        $table->dropColumn([
            'category',
            'full_description',
            'history',
            'address',
            'opening_hours',
            'entrance_fee',
            'google_maps_url',
        ]);
    });
}

};
