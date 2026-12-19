#!/usr/bin/env bash
# Sestaví instalovatelný ZIP šablony do dist/ (bez dev souborů, viz .distignore).
set -euo pipefail
cd "$(dirname "$0")/.."
version=$(sed -n 's/^Version: *//p' style.css | tr -d '\r')
npm ci --no-audit --no-fund && npm run build
mkdir -p dist
stage=$(mktemp -d)
mkdir "$stage/vvoleman-masaze"
rsync -a --exclude-from=.distignore ./ "$stage/vvoleman-masaze/"
(cd "$stage" && zip -qr "vvoleman-masaze-$version.zip" vvoleman-masaze)
mv "$stage/vvoleman-masaze-$version.zip" dist/
echo "dist/vvoleman-masaze-$version.zip"
