#!/usr/bin/env bash
# Run phpcs or phpcbf with the project's phpcs.xml.
#
#   tools/phpcs.sh phpcs  [files…]   check (composer lint)
#   tools/phpcs.sh phpcbf [files…]   fix   (composer fix)
#
# Without files: the PHP files changed since the branch left master, plus
# uncommitted and new ones. Running phpcbf on the whole plugin would rewrite
# thousands of old lines, so name the files or folders to go wider.
set -euo pipefail

cd "$(dirname "$0")/.."

tool="${1:-phpcs}"
shift || true
bin="tools/vendor/bin/$tool"

if [ ! -x "$bin" ]; then
	echo "The tools are not installed. Run: composer tools" >&2
	exit 1
fi

# phpcbf exits with 1 when it fixed everything it found; report that as success.
run() {
	local status=0
	"$bin" "$@" || status=$?
	if [ "$tool" = "phpcbf" ] && [ "$status" -eq 1 ]; then
		status=0
	fi
	return "$status"
}

if [ "$#" -gt 0 ]; then
	run "$@"
	exit
fi

base="$(git merge-base HEAD origin/master 2>/dev/null || git merge-base HEAD master 2>/dev/null || echo HEAD)"
files=()
while IFS= read -r file; do
	[ -f "$file" ] && files+=( "$file" )
done < <(
	{
		git diff --name-only --diff-filter=AMR "$base" -- '*.php'
		git ls-files --others --exclude-standard -- '*.php'
	} | grep -v -e '^vendor/' -e '^tools/' | sort -u
)

if [ "${#files[@]}" -eq 0 ]; then
	echo "No changed PHP files. To check others, name them: composer lint -- inc/Some/File.php"
	exit 0
fi

run "${files[@]}"
