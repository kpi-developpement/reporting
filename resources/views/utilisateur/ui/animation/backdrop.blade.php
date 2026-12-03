{{-- Fond animé de la page :
     mesh de halos (parallax souris) + aurore conique + faisceaux + grille éclairée par la souris + grain + particules. --}}
<div class="u-backdrop" data-u-backdrop aria-hidden="true">
    <div class="u-backdrop__mesh">
        <span class="u-backdrop__blob u-backdrop__blob--1" data-depth="0.6"></span>
        <span class="u-backdrop__blob u-backdrop__blob--2" data-depth="-0.5"></span>
        <span class="u-backdrop__blob u-backdrop__blob--3" data-depth="0.35"></span>
        <span class="u-backdrop__blob u-backdrop__blob--4" data-depth="-0.3"></span>
    </div>
    <div class="u-backdrop__aurora"></div>
    <div class="u-backdrop__beams"><span></span><span></span><span></span></div>
    <div class="u-backdrop__grid"></div>
    <div class="u-backdrop__grid u-backdrop__grid--lit"></div>
    <canvas class="u-backdrop__particles" data-u-particles></canvas>
    <div class="u-backdrop__grain"></div>
</div>
