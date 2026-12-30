<?php

namespace _256bits\DisableBlog;

// Hides the types themselves from visitors: /wp/v2/types/post, and comments left on posts.
final class RestTypes {

	public function __construct( private readonly Settings $settings = new Settings() ) {}

	public function register(): void {
		// The first hook of a request where WordPress knows who is logged in.
		add_filter( 'rest_pre_dispatch', array( $this, 'update' ), 0 );
	}

	public function update( $result ): mixed {
		foreach ( $this->types() as $type ) {
			$type->show_in_rest = is_user_logged_in();
		}

		return $result;
	}

	private function types(): array {
		$taxonomies = array_diff( $this->settings->disabled_taxonomies(), array( 'post_format' ) );

		return array_filter( array( get_post_type_object( 'post' ), ...array_map( 'get_taxonomy', $taxonomies ) ) );
	}
}
