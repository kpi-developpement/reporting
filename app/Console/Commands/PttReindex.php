<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PttReindex extends Command
{
    protected $signature = 'ptt:reindex {--all : Réindexer aussi les lignes déjà indexées}';

    protected $description = 'Remplit ptt_rows.search_text pour accélérer la recherche annuelle PTT';

    public function handle(): int
    {
        if (!Schema::hasColumn('ptt_rows', 'search_text')) {
            $this->error('Colonne search_text absente. Lance d\'abord: php artisan migrate');

            return self::FAILURE;
        }

        $base = DB::table('ptt_rows');
        if (!$this->option('all')) {
            $base->whereNull('search_text');
        }

        $total = (clone $base)->count();
        $this->info("Lignes à indexer : {$total}");
        $bar = $this->output->createProgressBar(max(1, $total));

        $lastId = 0;
        while (true) {
            $rows = DB::table('ptt_rows')
                ->where('id', '>', $lastId)
                ->when(!$this->option('all'), fn ($q) => $q->whereNull('search_text'))
                ->orderBy('id')
                ->limit(1000)
                ->get(['id', 'data']);

            if ($rows->isEmpty()) {
                break;
            }

            foreach ($rows as $r) {
                $assoc = json_decode((string) $r->data, true) ?: [];
                $parts = [];
                foreach ($assoc as $v) {
                    $v = trim((string) (is_scalar($v) ? $v : ''));
                    if ($v !== '') {
                        $parts[] = $v;
                    }
                }
                DB::table('ptt_rows')->where('id', $r->id)->update([
                    'search_text' => ' | ' . mb_strtolower(implode(' | ', $parts)) . ' | ',
                ]);
                $lastId = $r->id;
                $bar->advance();
            }
        }

        $bar->finish();
        $this->newLine();
        $this->info('Terminé.');

        return self::SUCCESS;
    }
}