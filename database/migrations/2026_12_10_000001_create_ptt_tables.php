<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ptt_batches', function (Blueprint $table) {
            $table->id();
            $table->string('original_filename');
            $table->string('stored_path');
            $table->unsignedBigInteger('imported_by')->nullable();
            $table->unsignedInteger('row_count')->default(0);
            $table->string('montant_column')->nullable();
            $table->decimal('total_montant', 15, 2)->default(0);
            $table->longText('headers')->nullable();
            $table->timestamps();
        });

        Schema::create('ptt_rows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ptt_batch_id')->constrained('ptt_batches')->cascadeOnDelete();
            $table->unsignedInteger('row_number');
            $table->decimal('montant', 15, 2)->default(0);
            $table->longText('data');
            $table->timestamps();

            $table->index(['ptt_batch_id', 'row_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ptt_rows');
        Schema::dropIfExists('ptt_batches');
    }
};