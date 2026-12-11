<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ptt_batches') && ! Schema::hasColumn('ptt_batches', 'mois')) {
            Schema::table('ptt_batches', function (Blueprint $table) {
                $table->string('mois', 7)->default(date('Y-m'))->after('id')->index();
            });

            DB::table('ptt_batches')->whereNull('mois')->update(['mois' => date('Y-m')]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ptt_batches') && Schema::hasColumn('ptt_batches', 'mois')) {
            Schema::table('ptt_batches', function (Blueprint $table) {
                $table->dropColumn('mois');
            });
        }
    }
};