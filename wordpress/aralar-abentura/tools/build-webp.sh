#!/usr/bin/env bash
#
# Genera las variantes WebP de las imágenes del tema.
#
# Cada JPEG de assets/img/ produce una variante por cada ancho de ANCHOS que no
# supere su ancho original. Las plantillas las sirven con `srcset` (ver
# ab_picture() en inc/helpers.php), de modo que cada visitante descarga solo la
# que necesita.
#
# Los JPEG originales se conservan: son la reserva para navegadores sin soporte
# de WebP y la fuente desde la que se regenera todo.
#
# Uso:  bash tools/build-webp.sh
# Requiere: cwebp (brew install webp) y sips (incluido en macOS).

set -euo pipefail

ANCHOS="640 1024 1440 2000"
CALIDAD=80

cd "$(dirname "$0")/../assets/img"

if ! command -v cwebp >/dev/null 2>&1; then
	echo "Falta cwebp. Instálalo con:  brew install webp" >&2
	exit 1
fi

# Se parte de cero para que al borrar o sustituir un JPEG no queden variantes
# huérfanas que el srcset seguiría ofreciendo.
find . -name '*-[0-9]*.webp' -delete

total_jpg=0
total_webp=0

while IFS= read -r f; do
	base="${f%.jpg}"
	ancho_original=$(sips -g pixelWidth "$f" | awk '/pixelWidth/{print $2}')
	total_jpg=$(( total_jpg + $(stat -f%z "$f") ))
	generadas=""

	for w in $ANCHOS; do
		[ "$w" -gt "$ancho_original" ] && continue
		salida="${base}-${w}.webp"
		cwebp -quiet -q "$CALIDAD" -m 6 -resize "$w" 0 "$f" -o "$salida"
		total_webp=$(( total_webp + $(stat -f%z "$salida") ))
		generadas="$generadas $w"
	done

	# Imagen más estrecha que el menor ancho previsto: una sola a tamaño nativo.
	if [ -z "$generadas" ]; then
		salida="${base}-${ancho_original}.webp"
		cwebp -quiet -q "$CALIDAD" -m 6 "$f" -o "$salida"
		total_webp=$(( total_webp + $(stat -f%z "$salida") ))
		generadas=" $ancho_original"
	fi

	printf '  %-32s %6s KB  →%s\n' "${f#./}" "$(( $(stat -f%z "$f") / 1024 ))" "$generadas"
done < <(find . -name '*.jpg' | sort)

echo
printf '  JPEG originales : %6s KB\n' "$(( total_jpg / 1024 ))"
printf '  variantes WebP  : %6s KB en %s archivos\n' \
	"$(( total_webp / 1024 ))" "$(find . -name '*.webp' | wc -l | tr -d ' ')"
echo
echo '  El total de WebP es mayor que el de JPEG porque suma TODAS las variantes;'
echo '  cada visitante descarga solo una, de ahí el ahorro real por visita.'
