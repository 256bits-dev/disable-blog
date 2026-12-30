#!/usr/bin/env bash
# Checks the plugin on a throwaway site made by WordPress Playground.
# Usage: tests/playground.sh <WordPress version> <PHP version> [port]

set -eu

cd "$(dirname "$0")/.."

WP="$1"
PHP="$2"
PORT="${3:-9400}"
SITE="http://127.0.0.1:$PORT"
LOG="$(mktemp)"

stop() {
	kill -- "-$SERVER" 2>/dev/null || true
	rm -f -- "$LOG"
}

start() {
	set -m
	npx --yes @wp-playground/cli@3.1.73 server --wp="$WP" --php="$PHP" --port="$PORT" \
		--mount=.:/wordpress/wp-content/plugins/256bits-disable-blog \
		--blueprint=tests/blueprint.json > "$LOG" 2>&1 &
	SERVER=$!
	set +m
	trap stop EXIT
}

# The page made last by playground-setup.php shows the WordPress version.
version() {
	curl -s --max-time 10 "$SITE/ready/" | grep -oE 'version-[0-9][0-9a-zA-Z.-]*' | head -1 || true
}

# While Playground starts it answers with redirects, so wait for the page's text and not its status.
wait_until_ready() {
	for _ in $(seq 90); do
		if [[ -n "$(version)" ]]; then
			return 0
		fi
		sleep 1
	done
	cat "$LOG"
	return 1
}

fail() {
	printf 'FAIL %s\n' "$1"
	FAILED=1
}

# WordPress can update itself, and then this would test the wrong version.
check_version() {
	local found
	found="$(version)"
	printf 'WordPress %s\n' "${found#version-}"
	if [[ "$WP" =~ ^[0-9] && "$found." != "version-$WP."* && "$found" != "version-$WP-"* ]]; then
		fail "expected WordPress $WP"
	fi
}

# Fails when a page shows a post, a comment, or a link to the author page.
check_hidden() {
	local body found
	body="$(curl -gsL --max-time 20 -- "$SITE$1")"
	found="$(grep -oiE 'hello.world|/author/admin' <<< "${body//hello%20world/}" | sort -u | tr '\n' ' ' || true)"
	if [[ -n "$found" ]]; then
		fail "$1 shows: $found"
	else
		printf 'ok   nothing from the blog in %s\n' "$1"
	fi
}

# A feed must be a plain 404: no redirect, and no header that shows when the blog changed.
check_feed() {
	local headers
	headers="$(curl -s -D - -o /dev/null -H 'If-Modified-Since: Fri, 01 Jan 2100 00:00:00 GMT' -- "$SITE$1")"
	if [[ "$headers" != *' 404 '* ]] || grep -qiE '^(etag|last-modified):' <<< "$headers"; then
		fail "$1 is not a plain 404"
	else
		printf 'ok   plain 404 for %s\n' "$1"
	fi
}

# Search must keep working for everything that is not a post.
check_search() {
	if curl -gsL --max-time 20 -- "$SITE/?s=commented" | grep -q '/commented/'; then
		printf 'ok   search finds pages\n'
	else
		fail 'search does not find pages'
	fi
}

FAILED=0
start
wait_until_ready
check_version
for path in /blocks/ /commented/ /embedder/ /attached-image/ /hello-world/attached-image/ /old-hello/ '/?attachment=attached-image' \
	'/?s=' '/?s=hel' '/?s=&post_type[]=post' '/search/hel/?post_type[]=post' '/?post_type[]=post'; do
	check_hidden "$path"
done
check_search
check_feed /feed/
check_feed /comments/feed/
check_feed /ready/feed/
tests/check.sh "$SITE" /hello-world/ /category/uncategorized/ /author/admin/ /attached-image/ || FAILED=1
exit "$FAILED"
