#!/usr/bin/env bash
# The link-preview pictures (Open Graph) of the landing pages:
#   site/assets/og/og-ro.png, og-en.png (1200×630, committed)
# and the header of the "View details" window in the WordPress admin (shipped in the plugin):
#   assets/img/banner-{ro,en}-772x250.png, banner-{ro,en}-1544x500.png
# Each one is a page made by bin/build-og.php (fonts inlined, nothing from the network),
# screenshotted by headless Chrome. Run it after changing the title, the lead or the hero
# picture; the PNGs are committed, the site build only copies them.
#   CHROME=/path/to/chrome bin/build-og.sh
set -euo pipefail
cd "$(dirname "$0")/.."

CHROME="${CHROME:-/Applications/Google Chrome.app/Contents/MacOS/Google Chrome}"
[ -x "$CHROME" ] || { echo "Chrome not found at $CHROME (set CHROME=...)" >&2; exit 1; }
command -v php >/dev/null 2>&1 || { echo "php not found" >&2; exit 1; }

TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT
mkdir -p site/assets/og

for lang in ro en; do
	php bin/build-og.php "$lang" "$TMP/og-$lang.html" >/dev/null
	"$CHROME" --headless=new --disable-gpu --hide-scrollbars --no-first-run --no-default-browser-check \
		--user-data-dir="$TMP/profile" --force-device-scale-factor=1 --window-size=1200,630 \
		--screenshot="$TMP/og-$lang.png" "file://$TMP/og-$lang.html" >/dev/null 2>&1
	size="$(php -r '$s = getimagesize( $argv[1] ); echo $s ? $s[0] . "x" . $s[1] : "none";' -- "$TMP/og-$lang.png")"
	[ "$size" = "1200x630" ] || { echo "og-$lang.png is $size, expected 1200x630" >&2; exit 1; }
	mv "$TMP/og-$lang.png" "site/assets/og/og-$lang.png"
	echo "site/assets/og/og-$lang.png"
done

for lang in ro en; do
	php bin/build-og.php "$lang" "$TMP/banner-$lang.html" banner >/dev/null
	for scale in 1 2; do
		w=$(( 772 * scale )); h=$(( 250 * scale ))
		"$CHROME" --headless=new --disable-gpu --hide-scrollbars --no-first-run --no-default-browser-check \
			--user-data-dir="$TMP/profile" --force-device-scale-factor="$scale" --window-size=772,250 \
			--screenshot="$TMP/banner.png" "file://$TMP/banner-$lang.html" >/dev/null 2>&1
		size="$(php -r '$s = getimagesize( $argv[1] ); echo $s ? $s[0] . "x" . $s[1] : "none";' -- "$TMP/banner.png")"
		[ "$size" = "${w}x${h}" ] || { echo "banner-$lang ($scale×) is $size, expected ${w}x${h}" >&2; exit 1; }
		mv "$TMP/banner.png" "assets/img/banner-$lang-${w}x${h}.png"
		echo "assets/img/banner-$lang-${w}x${h}.png"
	done
done
