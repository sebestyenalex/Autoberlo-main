<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->enum('location', [
                'bp-belvaros',
                'bp-andrassy',
                'bp-keleti',
                'bp-nyugati',
                'szombathely',
                'balaton',
            ])->default('bp-belvaros')->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn('location');
        });
    }
};
