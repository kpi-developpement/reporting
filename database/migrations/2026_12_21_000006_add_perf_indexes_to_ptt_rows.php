<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Index de performance pour ptt_rows : lecture par lot, tri par numéro de ligne et pagination.
     * Sans danger : ne crée l'index que s'il n'existe pas déjà.
     */
    public function up(): void
    {
        if (!Schema::hasTable('ptt_rows')) {
            return;
        }

        $fk = Schema::hasColumn('ptt_rows', 'ptt_batch_id') ? 'ptt_batch_id' : 'batch_id';
        if (!Schema::hasColumn('ptt_rows', $fk) || !Schema::hasColumn('ptt_rows', 'row_number')) {
            return;
        }

        $existing = [];
        foreach (Schema::getIndexes('ptt_rows') as $idx) {
            $existing[] = implode(',', $idx['columns']);
        }

        $wanted = ["{$fk},row_number" => 'ptt_rows_batch_rownum_idx', "{$fk},id" => 'ptt_rows_batch_id_idx'];

        Schema::table('ptt_rows', function (Blueprint $table) use ($wanted, $existing) {
            foreach ($wanted as $cols => $name) {
                if (!in_array($cols, $existing, true)) {
                    $table->index(explode(',', $cols), $name);
                }
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('ptt_rows')) {
            return;
        }
        Schema::table('ptt_rows', function (Blueprint $table) {
            foreach (['ptt_rows_batch_rownum_idx', 'ptt_rows_batch_id_idx'] as $name) {
                try {
                    $table->dropIndex($name);
                } catch (\Throwable $e) {
                    // index absent
                }
            }
        });
    }
};
