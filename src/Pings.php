<?php

namespace _256bits\DisableBlog;

final class Pings {

	public function register(): void {
		add_filter( 'pings_open', '__return_false', 20 );
		// Pings, pingbacks and trackbacks sent when a post is published.
		remove_action( 'publish_post', '_publish_post_hook', 5 );
		add_filter( 'enable_update_services_configuration', '__return_false' );
	}
}
