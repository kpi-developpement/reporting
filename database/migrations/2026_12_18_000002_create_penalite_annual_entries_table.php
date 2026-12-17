<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penalite_annual_entries', function (Blueprint $table) {
            $table->id();
            $table->string('entreprise', 20);
            $table->unsignedSmallInteger('annee');
            $table->string('mois', 2);
            $table->string('fichier', 30);
            $table->decimal('montant', 12, 2)->nullable();
            $table->string('statut', 30)->nullable(); // en_traitement | validee
            $table->text('commentaire')->nullable();
            $table->timestamps();
            $table->unique(['entreprise', 'annee', 'mois', 'fichier'], 'penalite_annual_unique');
            $table->index(['entreprise', 'annee']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penalite_annual_entries');
    }
};
