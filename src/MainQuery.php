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

		$asked = array_diff( (array) $query->get( 'post_type' ), array( '', 'any', 'post' ) );
		$types = $asked ? $asked : $this->types( $query );

		$query->set( 'post_type', $types ? array_values( $types ) : self::NOTHING );
	}

	private function lists_posts( \WP_Query $query ): bool {
		return $query->is_home() || $query->is_search() || $query->is_category() || $query->is_tag() || $query->is_author();
	}

	private function types( \WP_Query $query ): array {
		return match ( true ) {
			// ?s=&post_type[]=post reaches this point with an empty type, which means "post".
			$query->is_search()   => get_post_types( array( 'exclude_from_search' => false ) ),
			$query->is_category() => $this->types_with( 'category' ),
			$query->is_tag()      => $this->types_with( 'post_tag' ),
			$query->is_author()   => get_post_types( array( 'public' => true, '_builtin' => false ) ),
			default               => array(),
		};
	}

	// ContentTypes makes posts non-public, so they are never in this list.
	private function types_with( string $taxonomy ): array {
		return array_filter(
			get_post_types( array( 'public' => true ) ),
			static fn( string $type ): bool => is_object_in_taxonomy( $type, $taxonomy )
		);
	}
}
