<?php

namespace _256bits\DisableBlog;

final class RestApi {

	private const BLOG_ROUTES = '#^/wp/v2/(posts|categories|tags|comments|users)(/|$)#';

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
		return 1 !== preg_match( self::BLOG_ROUTES, $route );
	}
}
