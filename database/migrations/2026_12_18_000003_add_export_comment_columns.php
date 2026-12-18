<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Commentaires issus d'un export externe (liés par ID RDV), affichés avant « Montant ».
        Schema::table('penalite_rows', function (Blueprint $table) {
            if (!Schema::hasColumn('penalite_rows', 'commentaire_export')) {
                $table->text('commentaire_export')->nullable();
            }
        });

        // Dernier export de commentaires importé pour le mois.
        Schema::table('penalite_batches', function (Blueprint $table) {
            if (!Schema::hasColumn('penalite_batches', 'export_file')) {
                $table->string('export_file')->nullable();
                $table->timestamp('export_at')->nullable();
                $table->unsignedInteger('export_count')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('penalite_rows', function (Blueprint $table) {
            if (Schema::hasColumn('penalite_rows', 'commentaire_export')) {
                $table->dropColumn('commentaire_export');
            }
        });
        Schema::table('penalite_batches', function (Blueprint $table) {
            foreach (['export_file', 'export_at', 'export_count'] as $c) {
                if (Schema::hasColumn('penalite_batches', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
    }
};
