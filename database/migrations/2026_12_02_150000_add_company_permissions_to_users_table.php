<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'can_kyntus')) {
                $table->boolean('can_kyntus')->default(false);
            }
            if (!Schema::hasColumn('users', 'can_tesseo')) {
                $table->boolean('can_tesseo')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('users', 'can_kyntus')) $columns[] = 'can_kyntus';
            if (Schema::hasColumn('users', 'can_tesseo')) $columns[] = 'can_tesseo';
            if ($columns) $table->dropColumn($columns);
        });
    }
};
