#!/usr/bin/env bash
# Stop a release whose version numbers do not match, or that holds local paths.
# Usage: check.sh [release tag]
set -euo pipefail
cd "$(dirname "$0")/../.."

header="$(sed -n 's/^Version:[[:space:]]*//p' style.css | head -1 | tr -d '[:space:]')"
tag="${1:-$header}"
tag="${tag#v}"

echo "Release: $tag | style.css: $header"

[[ "$header" =~ ^[0-9]+(\.[0-9]+)+$ ]] || { echo "::error::No valid version in style.css"; exit 1; }
[[ "$tag" == "$header" ]] || { echo "::error::The version numbers do not match. Nothing was sent."; exit 1; }
grep -qF "= $header =" readme.txt || { echo "::error::readme.txt has no changelog entry for $header. Nothing was sent."; exit 1; }

if grep -rnIE '[a-z0-9-]+\.local\b|/Users/|Local Sites|localhost|127\.0\.0\.1' . --exclude-dir=.git --exclude-dir=.github; then
	echo "::error::Local addresses or paths found. Nothing was sent."
	exit 1
fi
echo "All checks passed."
