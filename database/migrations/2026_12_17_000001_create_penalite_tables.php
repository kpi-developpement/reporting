<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penalite_batches', function (Blueprint $table) {
            $table->id();
            $table->string('mois', 7)->unique();           // 2026-10
            $table->string('original_filename')->nullable();
            $table->timestamps();
        });

        Schema::create('penalite_rows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('penalite_batches')->cascadeOnDelete();
            $table->string('sheet', 20);                    // audits|check|malfacons|expertises|coupures
            $table->unsignedInteger('row_number')->default(0);
            $table->string('ref', 100)->nullable();         // id intervention / numéro
            $table->json('data');
            $table->decimal('montant', 12, 2)->default(0);  // pénalité brute
            $table->string('statut', 20)->nullable();       // valide | contestable (Audits tech)
            $table->text('commentaire')->nullable();        // Commentaire KYNTUS
            $table->decimal('montant_final', 12, 2)->nullable();
            $table->timestamps();

            $table->index(['batch_id', 'sheet', 'row_number']);
            $table->index(['batch_id', 'sheet', 'ref']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penalite_rows');
        Schema::dropIfExists('penalite_batches');
    }
};
