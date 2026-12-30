<?php

namespace _256bits\DisableBlog;

// Used when a site keeps comments: only the ones on posts are off.
final class PostComments {

	public function register(): void {
		add_filter( 'comments_open', array( $this, 'is_open' ), 20, 2 );
		// The Recent Comments widget and the Latest Comments block share this filter.
		add_filter( 'widget_comments_args', array( $this, 'recent_comments' ) );
	}

	public function is_open( $open, $post_id ): bool {
		return $open && 'post' !== get_post_type( $post_id );
	}

	public function recent_comments( $args ): array {
		$types = array_diff( get_post_types_by_support( 'comments' ), array( 'post' ) );

		return array_merge( (array) $args, array( 'post_type' => $types ? array_values( $types ) : 'blog-disabled' ) );
	}
}
