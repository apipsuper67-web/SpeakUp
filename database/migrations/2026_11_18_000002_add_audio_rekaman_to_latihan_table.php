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
        Schema::table('latihan', function (Blueprint $table) {
            $table->string('audio_rekaman')->nullable()->after('transkrip');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('latihan', function (Blueprint $table) {
            $table->dropColumn('audio_rekaman');
        });
    }
};
