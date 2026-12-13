#!/bin/sh
set -eu
cd "$(dirname "$0")/.."
OUT="$PWD/outputs/KioskSupply-full"
mkdir -p preview "$OUT"
node scripts/content.mjs
for source in wordpress/kiosksupply-*/*.php; do php -l "$source"; done
php scripts/preview.php
cp -R wordpress/kiosksupply-section/assets/. preview/
cp -R wordpress/kiosksupply-import/media preview/
mkdir -p preview/media/thumbs
for art in wordpress/kiosksupply-import/media/*.webp; do
  cwebp -quiet -resize 180 120 -q 80 "$art" -o "preview/media/thumbs/$(basename "$art")"
done
TMPDIR_KS=$(mktemp -d)
trap 'rm -rf "$TMPDIR_KS"' EXIT
export COPYFILE_DISABLE=1
for plugin in kiosksupply-section kiosksupply-import; do
  (cd wordpress && zip -q -X -r "$TMPDIR_KS/$plugin.zip" "$plugin" -x '*/.DS_Store' '*/._*')
done
cp wordpress/STAGING.md "$TMPDIR_KS/"
cp wordpress/STAGING.md "$OUT/"
(cd "$TMPDIR_KS" && zip -q -X KioskSupply-Hostinger-WordPress.zip kiosksupply-section.zip kiosksupply-import.zip STAGING.md)
zip -q -X -r "$TMPDIR_KS/KioskSupply-preview.zip" preview -x '*/.DS_Store' '*/._*'
for file in "$TMPDIR_KS"/*.zip; do unzip -tq "$file"; done
cp "$TMPDIR_KS/KioskSupply-Hostinger-WordPress.zip" "$TMPDIR_KS/KioskSupply-preview.zip" "$OUT/"
