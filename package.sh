#!/bin/bash
# The archive needs one top folder named after the plugin, whatever this folder is called.
set -eu
cd "$(dirname "$0")"
mkdir -p dist
rm -f dist/plxPlandalf-1.0.1.zip
stage=$(mktemp -d)
mkdir "$stage/plxPlandalf"
cp -R plxPlandalf.php Markup.php config.php builder.php editor.js infos.xml icon.png lang LICENSE README.md CHANGELOG.md "$stage/plxPlandalf/"
out="$PWD/dist/plxPlandalf-1.0.1.zip"
(cd "$stage" && zip -q -X -r "$out" plxPlandalf)
