<?php

namespace _256bits\DisableBlog;

final class RestApi {

	public function __construct( private readonly Settings $settings = new Settings() ) {}

	public function register(): void {
		// WordPress applies this on every request, after it knows who is logged in.
		add_filter( 'rest_endpoints', array( $this, 'hide_from_visitors' ) );
	}

	// WordPress answers 404 for a route that is not in the list.
	public function hide_from_visitors( $endpoints ): array {
		if ( is_user_logged_in() ) {
			return (array) $endpoints;
		}

		return array_filter( (array) $endpoints, array( $this, 'is_public' ), ARRAY_FILTER_USE_KEY );
	}

	public function is_public( string $route ): bool {
		return 1 !== preg_match( '#^/wp/v2/(' . implode( '|', $this->blog_routes() ) . ')(/|$)#', $route );
	}

	private function blog_routes(): array {
		return array_merge(
			array( 'posts' ),
			$this->settings->disable_taxonomies ? array( 'categories', 'tags' ) : array(),
			$this->settings->disable_comments ? array( 'comments' ) : array(),
			$this->settings->disable_authors ? array( 'users' ) : array()
		);
	}
}
