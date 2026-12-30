<?php

namespace _256bits\DisableBlog;

final class Feeds {

	public function register(): void {
		// Before WordPress sends headers: a feed's ETag shows when the blog last changed.
		add_action( 'parse_request', array( $this, 'not_found' ) );
	}

	// Drops every variable, so WordPress can't guess a page to redirect to.
	public function not_found( $wp ): void {
		if ( ! empty( $wp->query_vars['feed'] ) ) {
			$wp->query_vars = array( 'error' => '404' );
		}
	}
}
