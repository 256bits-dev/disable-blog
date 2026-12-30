<?php

namespace _256bits\DisableBlog;

final class PublicPages {

	public function __construct( private readonly Settings $settings = new Settings() ) {}

	public function register(): void {
		// Before redirect_canonical(), which would reveal the login name on /?author=1.
		add_action( 'template_redirect', array( $this, 'block' ), 0 );
	}

	public function block(): void {
		global $wp_query;

		if ( $this->is_blog_content( $wp_query ) ) {
			$this->not_found( $wp_query );
		}
	}

	// Not is_home(): it is also true for sitemaps and for a home page listing posts.
	public function is_blog_content( \WP_Query $query ): bool {
		return $query->is_feed()
			|| $query->is_trackback()
			|| $query->is_singular( 'post' )
			|| $query->is_posts_page
			|| $this->is_post_attachment( $query )
			|| $this->is_blog_archive( $query );
	}

	// The page of an image links to the post it is attached to.
	private function is_post_attachment( \WP_Query $query ): bool {
		return $query->is_attachment() && 'post' === get_post_type( wp_get_post_parent_id( $query->get_queried_object_id() ) );
	}

	private function is_blog_archive( \WP_Query $query ): bool {
		return $query->is_date()
			|| $query->is_tax( 'post_format' )
			|| ( $this->settings->disable_authors && $this->is_author_content( $query ) )
			|| ( $this->settings->disable_taxonomies && ( $query->is_category() || $query->is_tag() ) );
	}

	// Older WordPress versions show the home page for a sitemap without a provider.
	private function is_author_content( \WP_Query $query ): bool {
		return $query->is_author() || 'users' === $query->get( 'sitemap' );
	}

	private function not_found( \WP_Query $query ): void {
		$query->set_404();
		// set_404() keeps this flag, so WordPress would still print the feed.
		$query->is_feed = false;
		$this->discard_results( $query );
		status_header( 404 );
		nocache_headers();
	}

	// A theme without a 404 template must have no post to print.
	private function discard_results( \WP_Query $query ): void {
		$query->posts             = array();
		$query->post              = null;
		$query->post_count        = 0;
		$query->found_posts       = 0;
		$query->queried_object    = null;
		$query->queried_object_id = 0;
		// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		$GLOBALS['post'] = null;
	}
}
