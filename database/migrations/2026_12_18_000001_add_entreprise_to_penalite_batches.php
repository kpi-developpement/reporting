<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('penalite_batches', function (Blueprint $table) {
            $table->string('entreprise', 20)->default('kyntus')->after('id');
            // Le mois doit être unique par entreprise, et non globalement.
            $table->dropUnique('penalite_batches_mois_unique');
            $table->unique(['entreprise', 'mois'], 'penalite_batches_entreprise_mois_unique');
        });
    }

    public function down(): void
    {
        Schema::table('penalite_batches', function (Blueprint $table) {
            $table->dropUnique('penalite_batches_entreprise_mois_unique');
            $table->unique('mois', 'penalite_batches_mois_unique');
            $table->dropColumn('entreprise');
        });
    }
};
