<?php

namespace _256bits\DisableBlog;

final class HeadLinks {

	// No hook needed: core's default filters are already in place when plugins load.
	public function register(): void {
		remove_action( 'wp_head', 'feed_links', 2 );
		remove_action( 'wp_head', 'feed_links_extra', 3 );
		remove_action( 'wp_head', 'rsd_link' );
	}
}
