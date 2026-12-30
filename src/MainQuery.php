<?php

namespace _256bits\DisableBlog;

// Lists that WordPress fills with posts unless told otherwise.
final class MainQuery {

	// Not a registered type, so nothing is found. An empty value would mean "post".
	private const NOTHING = 'blog-disabled';

	public function register(): void {
		add_action( 'pre_get_posts', array( $this, 'remove_posts' ), PHP_INT_MAX );
	}

	public function remove_posts( $query ): void {
		if ( is_admin() || ! $query->is_main_query() || ! $this->lists_posts( $query ) ) {
			return;
		}

		$asked = array_diff( (array) $query->get( 'post_type' ), array( '', 'post' ) );

		$query->set( 'post_type', $asked ? array_values( $asked ) : self::NOTHING );
	}

	private function lists_posts( \WP_Query $query ): bool {
		return $query->is_home();
	}
}
