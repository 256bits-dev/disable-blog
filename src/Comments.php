<?php

namespace _256bits\DisableBlog;

// Comment queries are left alone: editor notes are stored as comments.
final class Comments {

	public function register(): void {
		add_action( 'init', array( $this, 'remove_support' ), PHP_INT_MAX );
		add_filter( 'comments_open', '__return_false', 20 );
		add_filter( 'pings_open', '__return_false', 20 );
		add_filter( 'comments_array', '__return_empty_array' );
		add_filter( 'get_comments_number', '__return_zero' );
	}

	public function remove_support(): void {
		foreach ( get_post_types() as $type ) {
			remove_post_type_support( $type, 'comments' );
			remove_post_type_support( $type, 'trackbacks' );
		}
	}
}
