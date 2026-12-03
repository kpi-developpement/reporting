{{-- Fond animé de la page. Conçu pour 60 fps :
     - tout ce qui est fixe (aurore, grille, grain) est peint UNE fois dans le calque du fond ;
     - seuls 3 halos, 1 faisceau et la lampe bougent, en transform uniquement (GPU). --}}
<div class="u-backdrop" data-u-backdrop aria-hidden="true">
    <span class="u-backdrop__blob u-backdrop__blob--1" data-depth="40"></span>
    <span class="u-backdrop__blob u-backdrop__blob--2" data-depth="-50"></span>
    <span class="u-backdrop__blob u-backdrop__blob--3" data-depth="30"></span>
    <span class="u-backdrop__beam"></span>
    <div class="u-backdrop__lamp" data-u-backdrop-lamp></div>
    <canvas class="u-backdrop__particles" data-u-particles></canvas>
</div>
