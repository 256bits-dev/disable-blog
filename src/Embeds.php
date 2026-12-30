<?php

namespace _256bits\DisableBlog;

// A page that embeds one of the site's own posts keeps a cached copy of its title.
final class Embeds {

	public function register(): void {
		add_filter( 'embed_oembed_html', array( $this, 'hide_posts' ), 10, 2 );
	}

	public function hide_posts( $html, $url ): string {
		$post_id = url_to_postid( $url );

		// Zero is a link to another site. get_post_type( 0 ) would mean the current post.
		return $post_id && 'post' === get_post_type( $post_id ) ? '' : (string) $html;
	}
}
