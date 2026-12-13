#!/bin/sh
set -eu
cd "$(dirname "$0")/.."
OUT="$PWD/outputs/KioskSupply-standalone"
mkdir -p "$OUT"
WORK=$(mktemp -d)
trap 'rm -rf "$WORK"' EXIT
export COPYFILE_DISABLE=1
node scripts/content.mjs
cp -R wordpress/kiosksupply-site-kit wordpress/kiosksupply-guide "$WORK/"
cp -R wordpress/kiosksupply-import/media wordpress/kiosksupply-import/pages.json "$WORK/kiosksupply-site-kit/"
for item in kiosksupply-guide kiosksupply-site-kit; do
  cp wordpress/kiosksupply-section/catalogue.php "$WORK/$item/catalogue.php"
  for file in "$WORK/$item"/*.php; do php -l "$file" >/dev/null; done
  (cd "$WORK" && zip -q -X -r "$item.zip" "$item" -x '*/.DS_Store' '*/._*')
  unzip -tq "$WORK/$item.zip"
  cp "$WORK/$item.zip" "$OUT/"
done
for doc in INSTALL-STANDALONE.md; do
  cp "wordpress/$doc" "$WORK/$doc"; cp "$WORK/$doc" "$OUT/"
done
(cd "$WORK" && zip -q -X KioskSupply-Hostinger-Standalone.zip kiosksupply-guide.zip kiosksupply-site-kit.zip INSTALL-STANDALONE.md)
unzip -tq "$WORK/KioskSupply-Hostinger-Standalone.zip"
cp "$WORK/KioskSupply-Hostinger-Standalone.zip" "$OUT/"
