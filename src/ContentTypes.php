<?php

namespace _256bits\DisableBlog;

final class ContentTypes {

	private const HIDDEN = array(
		'public'            => false,
		'show_ui'           => false,
		'show_in_menu'      => false,
		'show_in_nav_menus' => false,
		'show_in_admin_bar' => false,
	);

	public function __construct( private readonly Settings $settings = new Settings() ) {}

	public function register(): void {
		add_filter( 'register_post_type_args', array( $this, 'post_type' ), 10, 2 );
		add_filter( 'register_taxonomy_args', array( $this, 'taxonomy' ), 10, 2 );
	}

	public function post_type( $args, $name ): array {
		if ( 'post' !== $name ) {
			return (array) $args;
		}

		$hidden = self::HIDDEN + array( 'publicly_queryable' => false, 'exclude_from_search' => true );

		return array_merge( (array) $args, $hidden, array( 'capabilities' => $this->capabilities( (array) $args ) ) );
	}

	public function taxonomy( $args, $name ): array {
		if ( ! in_array( $name, $this->settings->disabled_taxonomies(), true ) ) {
			return (array) $args;
		}

		// Must stay queryable: otherwise WordPress drops the query var and shows the home page instead of a 404.
		return array_merge( (array) $args, self::HIDDEN, array( 'publicly_queryable' => true ) );
	}

	// post-new.php does not check show_ui, so creating posts is denied in the admin. The REST API still allows it.
	private function capabilities( array $args ): array {
		$denied = is_admin() ? array( 'create_posts' => 'do_not_allow' ) : array();

		return array_merge( (array) ( $args['capabilities'] ?? array() ), $denied );
	}
}
