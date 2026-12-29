<?php

namespace _256bits\DisableBlog;

final class AuthorSitemap {

	public function register(): void {
		add_filter( 'wp_sitemaps_add_provider', array( $this, 'provider' ), 10, 2 );
	}

	public function provider( $provider, $name ): mixed {
		return 'users' === $name ? false : $provider;
	}
}
