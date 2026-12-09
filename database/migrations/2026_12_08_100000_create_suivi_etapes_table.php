<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('suivi_etapes')) {
            return;
        }

        Schema::create('suivi_etapes', function (Blueprint $table) {
            $table->id();
            $table->string('societe', 20);
            $table->string('type', 20);
            $table->unsignedSmallInteger('annee');
            $table->unsignedTinyInteger('mois');
            $table->string('etape', 40);
            $table->dateTime('changed_at');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name', 120)->nullable();
            $table->timestamps();

            $table->index(['societe', 'type', 'annee', 'mois'], 'suivi_etapes_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suivi_etapes');
    }
};
