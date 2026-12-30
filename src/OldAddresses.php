<?php

namespace _256bits\DisableBlog;

final class OldAddresses {

	public function register(): void {
		add_filter( 'old_slug_redirect_post_id', array( $this, 'skip_posts' ) );
	}

	// The redirect would reveal the current address of a post.
	public function skip_posts( $post_id ): int {
		return 'post' === get_post_type( $post_id ) ? 0 : (int) $post_id;
	}
}
