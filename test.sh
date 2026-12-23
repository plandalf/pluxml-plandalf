#!/bin/bash
set -eu
cd "$(dirname "$0")"
for f in *.php lang/*.php; do php84 -l "$f"; done
php84 tests.php
node editor.test.cjs
