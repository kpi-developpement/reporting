<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suivi_doublons_valides', function (Blueprint $table) {
            $table->text('emplacements')->nullable()->after('code');
        });

        // Msa7 l-acceptations l-qdam (b7al *0097) li t-sajjlo bla emplacements
        DB::table('suivi_doublons_valides')->whereNull('emplacements')->delete();
    }

    public function down(): void
    {
        Schema::table('suivi_doublons_valides', function (Blueprint $table) {
            $table->dropColumn('emplacements');
        });
    }
};