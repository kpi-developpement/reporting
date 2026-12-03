<?php

namespace App\Services\Utilisateur;

use App\Models\ExportBatch;
use Illuminate\Support\Carbon;
use Throwable;

/**
 * Données de la page d'accueil utilisateur (statistiques + cartes sociétés).
 */
final class AccueilService
{
    public function build(UserAccess $access): array
    {
        $last = array_fill_keys(array_keys(Societes::ALL), null);
        $count = array_fill_keys(array_keys(Societes::ALL), 0);
        $monthCount = 0;

        try {
            $rows = ExportBatch::query()
                ->selectRaw('societe, MAX(created_at) as last_at, COUNT(*) as n')
                ->groupBy('societe')
                ->get();

            foreach ($rows as $row) {
                $key = strtolower((string) $row->societe);
                if (array_key_exists($key, $last)) {
                    $last[$key] = $row->last_at;
                    $count[$key] = (int) $row->n;
                }
            }

            $monthCount = ExportBatch::query()
                ->where('created_at', '>=', now()->startOfMonth())
                ->count();
        } catch (Throwable) {
            // Table absente : la page affiche simplement « — ».
        }

        $lastAny = collect($last)->filter()->sort()->last();

        $societes = [];
        foreach (Societes::ALL as $key => $meta) {
            $societes[] = [
                'key' => $key,
                'label' => $meta['label'],
                'icon' => $meta['icon'],
                'allowed' => $access->can($key),
                'imports' => $count[$key],
                'lastImport' => $this->formatDate($last[$key]),
            ];
        }

        return [
            'stats' => [
                ['icon' => 'fa-building-circle-check', 'value' => $access->accessibleCount(), 'label' => 'Société(s) accessible(s)'],
                ['icon' => 'fa-file-import', 'value' => array_sum($count), 'label' => 'Imports au total'],
                ['icon' => 'fa-calendar-check', 'value' => $monthCount, 'label' => 'Imports ce mois-ci'],
                ['icon' => 'fa-clock-rotate-left', 'value' => $this->formatDate($lastAny), 'label' => 'Dernier import', 'compact' => true],
            ],
            'societes' => $societes,
        ];
    }

    private function formatDate(mixed $date): string
    {
        return $date ? Carbon::parse($date)->format('d/m/Y à H:i') : '—';
    }
}
