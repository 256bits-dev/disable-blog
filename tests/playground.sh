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

# The page is made by the last step of the blueprint, so the site is ready once it answers.
wait_until_ready() {
	for _ in $(seq 90); do
		if curl -sf -o /dev/null --max-time 10 "$SITE/blocks/"; then
			return 0
		fi
		sleep 1
	done
	cat "$LOG"
	return 1
}

check_blocks() {
	if curl -sf "$SITE/blocks/" | grep -q 'Hello world'; then
		echo 'FAIL blog blocks show the post'
		return 1
	fi
	echo 'ok   blog blocks show nothing'
}

start
wait_until_ready
check_blocks
tests/check.sh "$SITE" /hello-world/ /category/uncategorized/ /author/admin/
