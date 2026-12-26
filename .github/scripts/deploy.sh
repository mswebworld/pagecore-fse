#!/usr/bin/env bash
# Send this theme to WordPress.org as a new version folder.
# Usage: deploy.sh          sends it (needs SVN_USERNAME and SVN_PASSWORD)
#        deploy.sh --test   shows what would be sent, sends nothing
set -euo pipefail
theme="$(cd "$(dirname "$0")/../.." && pwd)"
url="https://themes.svn.wordpress.org/pagecore-fse"
version="$(sed -n 's/^Version:[[:space:]]*//p' "$theme/style.css" | head -1 | tr -d '[:space:]')"
test_run=0
[[ "${1:-}" == "--test" ]] && test_run=1

work="$(mktemp -d)"
trap 'rm -rf "$work"' EXIT

latest="$(svn ls --non-interactive "$url" | sed -n 's|^\([0-9][0-9.]*\)/$|\1|p' | sort -V | tail -1)"
[[ -n "$latest" ]] || { echo "::error::Could not read the versions on WordPress.org."; exit 1; }
echo "On WordPress.org: $latest. Here: $version."

target="$version"
if [[ "$version" == "$latest" || "$(printf '%s\n%s\n' "$version" "$latest" | sort -V | tail -1)" != "$version" ]]; then
	if [[ $test_run -eq 0 ]]; then
		echo "::error::Version $version is not newer than $latest. Nothing was sent."
		exit 1
	fi
	target="$version-test"
fi

svn checkout --quiet --non-interactive --depth empty "$url" "$work/svn"
cd "$work/svn"
svn update --quiet --non-interactive "$latest"
svn copy --quiet "$latest" "$target"
rsync -rc --delete --delete-excluded --exclude-from="$theme/.distignore" "$theme/" "$target/"

svn add --quiet --force "$target"
svn status "$target" | sed -n 's/^! *//p' | while IFS= read -r gone; do
	svn rm --quiet "$gone@"
done

echo "Changes from $latest to $target:"
svn status "$target"

if [[ $test_run -eq 1 ]]; then
	echo "Test run: nothing was sent to WordPress.org."
	exit 0
fi

: "${SVN_USERNAME:?The SVN_USERNAME secret is missing}" "${SVN_PASSWORD:?The SVN_PASSWORD secret is missing}"
printf '%s' "$SVN_PASSWORD" | svn commit -m "Version $version from GitHub" --non-interactive --no-auth-cache \
	--username "$SVN_USERNAME" --password-from-stdin
echo "Version $version was sent to WordPress.org."
