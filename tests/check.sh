#!/usr/bin/env bash
# Checks that a WordPress site has no public blog.
# Usage: tests/check.sh <site URL> [post path] [category path] [author path]
# Expects the default settings: no DISABLE_BLOG_DISABLE_* constant set to false.
# The site is read as an anonymous visitor. Optional paths are expected to return 404.

set -u

JOBS=()
WORK_DIR=""
HTML_NEEDLES=("application/rss+xml" "application/atom+xml" "EditURI")
HEADER_NEEDLES=("X-Pingback")

usage() {
	printf 'Usage: %s <site URL> [post path] [category path] [author path]\n' "$0" >&2
}

# Adds a random nocache parameter, using ? or & as needed.
add_nocache() {
	local url="$1" sep='?'
	if [[ "$url" == *\?* ]]; then
		sep='&'
	fi
	printf '%s%snocache=%s' "$url" "$sep" "$RANDOM$RANDOM$RANDOM"
}

# Prints the HTTP status code only. Redirects are not followed.
request_code() {
	local method="$1" url="$2"
	curl -s -o /dev/null -w '%{http_code}' --max-time 20 -X "$method" -- "$url"
}

# Returns 0 when the code matches one of the expected codes (separated by |).
code_matches() {
	local code="$1" expected="$2" option
	local -a options=()
	IFS='|' read -r -a options <<< "$expected"
	for option in "${options[@]}"; do
		if [[ "$code" == "$option" ]]; then
			return 0
		fi
	done
	return 1
}

check_label() {
	local method="$1" path="$2"
	if [[ "$method" == GET ]]; then
		printf '%s' "$path"
	else
		printf '%s %s' "$method" "$path"
	fi
}

format_result() {
	local code="$1" method="$2" expected="$3" path="$4" label
	label="$(check_label "$method" "$path")"
	if code_matches "$code" "$expected"; then
		printf 'ok   %s %s' "$code" "$label"
	else
		printf 'FAIL %s %s (expected %s)' "$code" "$label" "${expected//|/ or }"
	fi
}

# Runs one status check and prints "<index><TAB><result line>".
run_check() {
	local base="$1" idx="$2" method="$3" expected="$4" path="$5" code
	code="$(request_code "$method" "$(add_nocache "$base$path")")"
	printf '%s\t%s\n' "$idx" "$(format_result "$code" "$method" "$expected" "$path")"
}

# Entry point for the xargs workers. Reads one "<index><TAB><method><TAB><expected><TAB><path>" job.
worker_main() {
	local base="$1" job="$2" idx method expected path
	IFS=$'\t' read -r idx method expected path <<< "$job"
	run_check "$base" "$idx" "$method" "$expected" "$path"
}

add_job() {
	local method="$1" expected="$2" path="$3"
	JOBS+=("$(( ${#JOBS[@]} + 1 ))"$'\t'"$method"$'\t'"$expected"$'\t'"$path")
}

add_get_jobs() {
	local expected="$1" path
	shift
	for path in "$@"; do
		add_job GET "$expected" "$path"
	done
}

build_jobs() {
	local base="$1"
	shift
	add_get_jobs 200 / /wp-sitemap.xml
	add_get_jobs 404 /feed/ /comments/feed/ '/?feed=rss2' '/?feed=atom' '/?p=1' '/?cat=1' '/?author=1' '/?m=2023' '/?s=hello&feed=rss2' \
		/wp-sitemap-posts-post-1.xml /wp-sitemap-taxonomies-category-1.xml /wp-sitemap-users-1.xml \
		/wp-links-opml.php /wp-trackback.php /wp-mail.php
	add_job POST 404 /wp-comments-post.php
	add_get_jobs 404 /wp-json/wp/v2/users /wp-json/wp/v2/Users /wp-json/wp/v2/users/1 /wp-json/wp/v2/comments \
		'/?rest_route=/wp/v2/users'
	add_get_jobs 404 /wp-json/wp/v2/posts /wp-json/wp/v2/posts/1 /wp-json/wp/v2/categories /wp-json/wp/v2/tags
	# WordPress' own answer for a type hidden from the REST API.
	add_get_jobs 401 /wp-json/wp/v2/types/post
	# The rest of the REST API stays open.
	add_get_jobs 200 /wp-json/ /wp-json/wp/v2/pages /wp-json/wp/v2/media "/wp-json/oembed/1.0/embed?url=${base}/"
	add_job POST '404|403' /xmlrpc.php
	add_get_jobs 404 "$@"
}

# Runs all status jobs, at most 5 at a time, and prints results in job order.
collect_results() {
	local base="$1" idx line
	local -a results=()
	while IFS=$'\t' read -r idx line; do
		results[idx]="$line"
	done < <(printf '%s\n' "${JOBS[@]}" | xargs -d '\n' -P 5 -I{} "$0" --worker "$base" {})
	for (( idx = 1; idx <= ${#JOBS[@]}; idx++ )); do
		printf '%s\n' "${results[idx]:-FAIL no result for job $idx}"
	done
}

fetch_homepage() {
	local base="$1"
	curl -s --max-time 20 -D "$WORK_DIR/headers" -o "$WORK_DIR/body" -- "$(add_nocache "$base/")"
}

# Prints ok/FAIL for a needle that must not appear in a file.
check_absent() {
	local prefix="$1" needle="$2" file="$3" status=0
	grep -i -q -F -- "$needle" "$file" 2>/dev/null || status=$?
	case "$status" in
		0) printf 'FAIL %s contains %s' "$prefix" "$needle" ;;
		1) printf 'ok   %s without %s' "$prefix" "$needle" ;;
		*) printf 'FAIL %s not fetched (%s not checked)' "$prefix" "$needle" ;;
	esac
	printf '\n'
}

homepage_results() {
	local base="$1" needle
	fetch_homepage "$base" || rm -f -- "$WORK_DIR/headers" "$WORK_DIR/body"
	for needle in "${HTML_NEEDLES[@]}"; do
		check_absent "homepage" "$needle" "$WORK_DIR/body"
	done
	for needle in "${HEADER_NEEDLES[@]}"; do
		check_absent "homepage header" "$needle" "$WORK_DIR/headers"
	done
}

# An author link in the embed data would show a login name.
embed_result() {
	local base="$1" author_url
	author_url="$(curl -s --max-time 20 -- "$(add_nocache "$base/wp-json/oembed/1.0/embed?url=$base/")" \
		| sed -n 's/.*"author_url":"\([^"]*\)".*/\1/p' | tr -d '\\')"
	if [[ "${author_url%/}" == "$base" ]]; then
		printf 'ok   embed data without an author link\n'
	else
		printf 'FAIL embed data has author_url "%s"\n' "$author_url"
	fi
}

# Prints every result line, then the summary. Returns 1 when anything failed.
print_report() {
	local line passed=0 failed=0
	for line in "$@"; do
		printf '%s\n' "$line"
		case "$line" in
			ok*) passed=$(( passed + 1 )) ;;
			*) failed=$(( failed + 1 )) ;;
		esac
	done
	printf '%d passed, %d failed\n' "$passed" "$failed"
	(( failed == 0 ))
}

main() {
	if (( $# < 1 )); then
		usage
		return 2
	fi
	local base="${1%/}"
	shift
	WORK_DIR="$(mktemp -d)" || return 2
	trap 'rm -rf -- "$WORK_DIR"' EXIT
	build_jobs "$base" "$@"
	local -a lines=()
	mapfile -t lines < <(collect_results "$base"; homepage_results "$base"; embed_result "$base")
	print_report "${lines[@]}"
}

if [[ "${1:-}" == --worker ]]; then
	shift
	worker_main "$@"
else
	main "$@"
	exit "$?"
fi
