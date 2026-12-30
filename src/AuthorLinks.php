<?php

namespace _256bits\DisableBlog;

// Links to an author page contain the login name, and the page is a 404.
final class AuthorLinks {

	public function register(): void {
		add_filter( 'oembed_response_data', array( $this, 'embed_data' ) );
	}

	// What WordPress sends for a page without an author.
	public function embed_data( $data ): array {
		$site = array( 'author_name' => get_bloginfo( 'name' ), 'author_url' => get_home_url() );

		return array_merge( (array) $data, $site );
	}
}
