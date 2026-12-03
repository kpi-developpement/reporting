{{-- Accueil utilisateur : statistiques + choix de la société.
     Données : $access, $stats, $societes (App\Services\Utilisateur\AccueilService). --}}
@extends('utilisateur.layouts.app', ['active' => 'home'])

@section('title', 'Accueil')
@section('page', 'accueil')

@section('content')
    <header class="u-hero u-rise" style="--d: 40ms">
        <x-ui::text.kicker icon="fa-hand-sparkles">Bienvenue</x-ui::text.kicker>
        <x-ui::text.page-title :text="'Bonjour, '.$access->displayName" />
        <p class="u-hero__sub">Choisissez une société pour consulter ses exports, son contrôle qualité et son évolution mensuelle.</p>
    </header>

    <section class="u-grid-4 u-rise" style="--d: 100ms" aria-label="Statistiques">
        @foreach ($stats as $stat)
            <x-u::card.stat-card :icon="$stat['icon']" :value="$stat['value']" :label="$stat['label']" :compact="$stat['compact'] ?? false" />
        @endforeach
    </section>

    <x-ui::text.section-title icon="fa-building" title="Vos sociétés" hint="Sélectionnez pour ouvrir" class="u-rise" style="--d: 140ms" />

    <section class="u-grid-2">
        @foreach ($societes as $societe)
            <x-u::card.societe-card :societe="$societe" class="u-rise" style="--d: {{ 180 + $loop->index * 70 }}ms" />
        @endforeach
    </section>
@endsection
