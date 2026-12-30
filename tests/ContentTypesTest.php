<?php

namespace _256bits\DisableBlog\Tests;

use _256bits\DisableBlog\AdminScreens;
use _256bits\DisableBlog\ContentTypes;
use PHPUnit\Framework\TestCase;

final class ContentTypesTest extends TestCase {

	private const HIDDEN = array( 'public', 'show_ui', 'show_in_menu', 'show_in_nav_menus', 'show_in_admin_bar' );

	protected function tearDown(): void {
		unset( $GLOBALS['is_admin'] );
	}

	public function test_hides_posts_and_denies_creating_them_in_the_admin(): void {
		$GLOBALS['is_admin'] = true;

		$args = ( new ContentTypes() )->post_type( array( 'public' => true, 'capabilities' => array( 'edit_posts' => 'x' ) ), 'post' );

		foreach ( array_merge( self::HIDDEN, array( 'publicly_queryable' ) ) as $key ) {
			$this->assertFalse( $args[ $key ], $key );
		}

		$this->assertTrue( $args['exclude_from_search'] );
		$this->assertSame( array( 'edit_posts' => 'x', 'create_posts' => 'do_not_allow' ), $args['capabilities'] );
	}

	public function test_allows_creating_posts_outside_the_admin(): void {
		$args = ( new ContentTypes() )->post_type( array(), 'post' );

		$this->assertSame( array(), $args['capabilities'] );
	}

	// RestApi hides the routes from visitors. Logged-in users keep them.
	public function test_leaves_rest_support_alone(): void {
		$args = array( 'show_in_rest' => true );

		$this->assertTrue( ( new ContentTypes() )->post_type( $args, 'post' )['show_in_rest'] );
		$this->assertTrue( ( new ContentTypes() )->taxonomy( $args, 'category' )['show_in_rest'] );
	}

	public function test_hides_blog_taxonomies_but_keeps_their_query_vars(): void {
		foreach ( array( 'category', 'post_tag', 'post_format' ) as $name ) {
			$args = ( new ContentTypes() )->taxonomy( array( 'public' => true ), $name );

			foreach ( self::HIDDEN as $key ) {
				$this->assertFalse( $args[ $key ], "$name $key" );
			}

			// False here would turn /category/x/ into the home page instead of a 404.
			$this->assertTrue( $args['publicly_queryable'], $name );
		}
	}

	public function test_leaves_other_types_alone(): void {
		$args = array( 'public' => true );

		$this->assertSame( $args, ( new ContentTypes() )->post_type( $args, 'page' ) );
		$this->assertSame( $args, ( new ContentTypes() )->taxonomy( $args, 'nav_menu' ) );
	}

	public function test_drops_only_the_posts_column_from_users(): void {
		$columns = array( 'username' => 'Username', 'posts' => 'Posts', 'role' => 'Role' );

		$this->assertSame( array( 'username' => 'Username', 'role' => 'Role' ), ( new AdminScreens() )->user_columns( $columns ) );
	}
}
