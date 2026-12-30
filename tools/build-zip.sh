#!/usr/bin/env bash
# Builds the zip that WordPress installs, with only the files a site needs.
# Usage: tools/build-zip.sh <tag or commit> <output.zip>

set -eu

git archive --format=zip --prefix=256bits-disable-blog/ --output="$2" "$1" 256bits-disable-blog.php index.php src README.md readme.txt LICENSE
