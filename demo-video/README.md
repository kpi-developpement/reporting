# Tournage de la vidéo de démo (branche temporaire)

Filme la vraie interface image par image, dans le Chrome du runner GitHub, sur des **données entièrement inventées**.
Rien ici ne part en production et `main` n'est pas touchée.

- `prepare.sh` copie l'app, remplace les noms de sociétés par « Alpha » et « Bêta », coupe la synchro, crée une base SQLite.
- `gen_*.py` fabriquent les fichiers Excel fictifs, `seed.php` les importe avec les vrais contrôleurs.
- `vclock.js` remplace l'horloge du navigateur : 1 image = 1/60 s exactement.
- `capture.mjs` + `scenes.mjs` jouent les scènes ; `run.json` liste celles à filmer.
