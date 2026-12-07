#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
PHP_BIN="${PHP_BIN:-php}"

if ! command -v "$PHP_BIN" >/dev/null 2>&1; then
	echo "PHP CLI tidak ditemukan: $PHP_BIN" >&2
	exit 1
fi

cd "$ROOT_DIR"
rm -rf "$ROOT_DIR/dist"
mkdir -p "$ROOT_DIR/dist/assets/css" "$ROOT_DIR/dist/assets/js" "$ROOT_DIR/dist/assets/img"

RENDERED_HTML="$(mktemp)"
trap 'rm -f "$RENDERED_HTML"' EXIT

"$PHP_BIN" index.php portfolio > "$RENDERED_HTML"
"$PHP_BIN" -r '
$html = file_get_contents($argv[1]);
if ($html === false || strpos($html, "<html") === false) {
	fwrite(STDERR, "CodeIgniter tidak menghasilkan halaman HTML yang valid.\n");
	exit(1);
}

$html = preg_replace("#https?://localhost(?::[0-9]+)?/CI3/#i", "./", $html);
if ($html === null || preg_match("#https?://localhost(?::[0-9]+)?/CI3/#i", $html)) {
	fwrite(STDERR, "URL absolut lokal masih ditemukan pada hasil render.\n");
	exit(1);
}

$accessKey = getenv("WEB3FORMS_ACCESS_KEY");
if ($accessKey !== false && $accessKey !== "") {
	$html = str_replace("ISI_ACCESS_KEY_DI_SINI", htmlspecialchars($accessKey, ENT_QUOTES, "UTF-8"), $html);
}

if (file_put_contents($argv[2], $html) === false) {
	fwrite(STDERR, "Gagal menulis dist/index.html.\n");
	exit(1);
}
' "$RENDERED_HTML" "$ROOT_DIR/dist/index.html"

cp "$ROOT_DIR/assets/css/style.css" "$ROOT_DIR/dist/assets/css/style.css"
cp "$ROOT_DIR/assets/js/main.js" "$ROOT_DIR/dist/assets/js/main.js"
cp "$ROOT_DIR"/assets/img/Gambar*.jpg "$ROOT_DIR/dist/assets/img/"

for project_index in 1 2 3 4; do
	cat > "$ROOT_DIR/dist/assets/img/project-$project_index.svg" <<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 225" role="img" aria-label="Gambar proyek tidak tersedia">
	<rect width="400" height="225" fill="#172E32"/>
	<text x="200" y="118" fill="#EEF5F6" font-family="sans-serif" font-size="16" text-anchor="middle">Gambar proyek tidak tersedia</text>
</svg>
SVG
done

: > "$ROOT_DIR/dist/.nojekyll"
echo "Static site siap di dist/"
