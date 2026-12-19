#!/usr/bin/env bash
# Sestaví instalovatelný ZIP šablony do dist/ (bez dev souborů, viz .distignore).
set -euo pipefail
cd "$(dirname "$0")/.."
version=$(sed -n 's/^Version: *//p' style.css | tr -d '\r')
npm ci --no-audit --no-fund && npm run build
mkdir -p dist
stage=$(mktemp -d)
mkdir "$stage/annalou"
rsync -a --exclude-from=.distignore ./ "$stage/annalou/"
(cd "$stage" && zip -qr "annalou-$version.zip" annalou)
mv "$stage/annalou-$version.zip" dist/
echo "dist/annalou-$version.zip"
