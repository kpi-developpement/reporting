<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Check-voisinage : « etat » et « codeCloture » lus dans le fichier d'export (liés par numIntervention).
        Schema::table('penalite_rows', function (Blueprint $table) {
            if (!Schema::hasColumn('penalite_rows', 'etat_export')) {
                $table->string('etat_export', 60)->nullable();
            }
            if (!Schema::hasColumn('penalite_rows', 'code_cloture_export')) {
                $table->string('code_cloture_export', 120)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('penalite_rows', function (Blueprint $table) {
            foreach (['etat_export', 'code_cloture_export'] as $col) {
                if (Schema::hasColumn('penalite_rows', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
