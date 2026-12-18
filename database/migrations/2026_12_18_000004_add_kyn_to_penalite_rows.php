<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Colonne « KYN » (code technicien) lue dans le fichier Excel du mois, sur les 5 feuilles.
        Schema::table('penalite_rows', function (Blueprint $table) {
            if (!Schema::hasColumn('penalite_rows', 'kyn')) {
                $table->string('kyn', 60)->nullable()->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('penalite_rows', function (Blueprint $table) {
            if (Schema::hasColumn('penalite_rows', 'kyn')) {
                $table->dropColumn('kyn');
            }
        });
    }
};
