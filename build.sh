#!/usr/bin/env bash
set -euo pipefail
HERE="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$HERE"
TMP="$(mktemp -d)"
shopt -s dotglob
for entry in ./*; do
    name="$(basename "$entry")"
    case "$name" in
        *.blueprint|build.sh|docs-upstream-*|*.bak|.git|README.md|LICENSE|.gitignore|_render_test.html) continue ;;
    esac
    cp -R "$entry" "$TMP/"
done
OUT="$HERE/aether.blueprint"
rm -f "$OUT"
(cd "$TMP" && zip -r -q "$OUT" .)
rm -rf "$TMP"
echo "Built: $OUT"
ls -lh "$OUT"
echo
unzip -l "$OUT" | tail -n +4 | head -n -2
