<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suivi_doublons_valides', function (Blueprint $table) {
            $table->id();
            $table->string('societe', 20);
            $table->string('code', 20); // les 4 derniers chiffres (ou code alphanumérique) de la référence
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name', 120)->nullable();
            $table->timestamps();

            $table->unique(['societe', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suivi_doublons_valides');
    }
};
