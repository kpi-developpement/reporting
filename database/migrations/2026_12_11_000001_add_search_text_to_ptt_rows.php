<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('ptt_rows', 'search_text')) {
            Schema::table('ptt_rows', function (Blueprint $table) {
                $table->longText('search_text')->nullable();
            });
        }

        $fk = Schema::hasColumn('ptt_rows', 'ptt_batch_id') ? 'ptt_batch_id' : 'batch_id';

        try {
            Schema::table('ptt_rows', function (Blueprint $table) use ($fk) {
                $table->index([$fk, 'id'], 'ptt_rows_batch_id_id_idx');
            });
        } catch (\Throwable $e) {
            // index déjà présent
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('ptt_rows', 'search_text')) {
            Schema::table('ptt_rows', function (Blueprint $table) {
                $table->dropColumn('search_text');
            });
        }
    }
};
