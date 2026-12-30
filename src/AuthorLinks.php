<?php

namespace _256bits\DisableBlog;

// Links to an author page contain the login name, and the page is a 404.
final class AuthorLinks {

	public function register(): void {
		add_filter( 'author_link', array( $this, 'link' ) );
		add_filter( 'oembed_response_data', array( $this, 'embed_data' ) );
		add_filter( 'user_row_actions', array( $this, 'row_actions' ) );
	}

	public function link(): string {
		return home_url( '/' );
	}

	// What WordPress sends for a page without an author.
	public function embed_data( $data ): array {
		$site = array( 'author_name' => get_bloginfo( 'name' ), 'author_url' => get_home_url() );

		return array_merge( (array) $data, $site );
	}

	public function row_actions( $actions ): array {
		return array_diff_key( (array) $actions, array( 'view' => true ) );
	}
}
