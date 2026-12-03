{{-- Dashboard d'une société (lecture seule).
     Données : App\Services\Utilisateur\DashboardService::build(). --}}
@extends('utilisateur.layouts.app', ['active' => $societe])

@section('title', 'Exports '.$societeLabel)
@section('page', 'dashboard')

@section('content')
    <header class="u-hero u-hero--row">
        <div>
            <div class="u-hero__badges u-rise">
                <x-ui::text.badge :variant="$societe" icon="fa-building">{{ $societeLabel }}</x-ui::text.badge>
                <x-ui::text.badge variant="neutral">
                    <x-ui::microinteraction.live-dot />
                    @if ($lastUpdated)
                        Mise à jour le <b>{{ $lastUpdated->format('d/m/Y') }}</b> à <b>{{ $lastUpdated->format('H:i') }}</b>
                    @else
                        Aucun export importé
                    @endif
                </x-ui::text.badge>
            </div>
            <x-ui::text.page-title text="Exports RACC / SAV / PRESTA" />
            <p class="u-hero__sub u-rise" style="--d: 260ms">Totaux calculés à partir des fichiers importés, par année ou par mois.</p>
        </div>
        <x-u::input.period-picker :options="$periodOptions" class="u-rise" style="--d: 200ms" />
    </header>

    @if (session('success'))<x-u::feedback.alert type="success" :message="session('success')" />@endif
    @if (session('error'))<x-u::feedback.alert type="error" :message="session('error')" />@endif
    @if ($errors->any())<x-u::feedback.alert type="error" :message="$errors->first()" />@endif

    <section class="u-grid-3" aria-label="Totaux par type d'export">
        @foreach ($totals as $total)
            <x-u::card.total-card :total="$total" :delay="$loop->index * 90" />
        @endforeach
    </section>

    <x-ui::text.section-title icon="fa-calculator" title="Contrôle qualité & Delta" hint="Dernier import par type" class="u-reveal" />

    <section class="u-grid-3" aria-label="Contrôle qualité">
        @foreach ($quality as $q)
            <x-u::card.quality-card :quality="$q" :delay="$loop->index * 100" />
        @endforeach
    </section>

    <x-u::chart.evolution-chart :types="$types" :years="$chartYears" :default-year="$defaultYear" :delay="120" />
@endsection

@push('page-data')
    <script type="application/json" id="u-page-data">@json($clientData)</script>
@endpush
