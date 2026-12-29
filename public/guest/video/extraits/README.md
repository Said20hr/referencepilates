# Copies légères des extraits gratuits

Les originaux (storage/app/public/short-videos) ne sont jamais modifiés. Le site lit ces copies quand elles existent
(voir `app/Support/ClipFile.php`), sinon il lit l'original.

- Vidéo : `<nom-de-l-original>-<taille de l'original en octets>.mp4`. Commande utilisée :
  `ffmpeg -i original.mp4 -map 0:v:0 -map 0:a:0? -map_metadata -1 -vf "scale=1280:-2,fps=30" -c:v libx264 -preset slow -crf 27 -maxrate 1500k -bufsize 3000k -profile:v high -level 4.0 -pix_fmt yuv420p -g 60 -c:a aac -b:a 96k -movflags +faststart copie.mp4`
- Photo : `<nom-de-la-miniature>.webp` (960x540) et `<nom-de-la-miniature>-640.webp`, images tirées des vidéos.

Envoyer une nouvelle vidéo ou une nouvelle miniature dans l'administration suffit pour que l'ancienne copie ne soit plus utilisée.
