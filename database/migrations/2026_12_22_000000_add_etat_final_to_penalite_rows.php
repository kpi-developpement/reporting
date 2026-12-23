<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penalite_rows', function (Blueprint $table) {
            $table->string('etat_final', 10)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('penalite_rows', function (Blueprint $table) {
            $table->dropColumn('etat_final');
        });
    }
};
