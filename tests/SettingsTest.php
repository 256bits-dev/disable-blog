<?php

namespace _256bits\DisableBlog\Tests;

use _256bits\DisableBlog\Blocks;
use _256bits\DisableBlog\ContentTypes;
use _256bits\DisableBlog\Endpoints;
use _256bits\DisableBlog\PublicPages;
use _256bits\DisableBlog\RestApi;
use _256bits\DisableBlog\Settings;
use _256bits\DisableBlog\Widgets;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

final class SettingsTest extends TestCase {

	private function keep_all(): Settings {
		return new Settings( false, false, false );
	}

	public function test_everything_is_disabled_without_constants(): void {
		$this->assertEquals( new Settings( true, true, true ), Settings::from_constants() );
	}

	#[RunInSeparateProcess]
	public function test_each_constant_controls_its_own_part(): void {
		define( 'DISABLE_BLOG_DISABLE_COMMENTS', true );
		define( 'DISABLE_BLOG_DISABLE_TAXONOMIES', false );

		$this->assertEquals( new Settings( true, false, true ), Settings::from_constants() );
	}

	public function test_kept_parts_get_their_routes_back_but_posts_do_not(): void {
		$api = new RestApi( $this->keep_all() );

		foreach ( array( 'categories', 'tags', 'comments', 'users' ) as $route ) {
			$this->assertTrue( $api->is_public( "/wp/v2/$route" ), $route );
		}

		$this->assertFalse( $api->is_public( '/wp/v2/posts' ) );
	}

	public function test_kept_archives_are_shown_but_posts_are_not(): void {
		$pages = new PublicPages( $this->keep_all() );

		foreach ( array( 'is_author' => true, 'is_category' => true, 'is_tag' => true, 'is_date' => false, 'is_feed' => false ) as $flag => $kept ) {
			$query        = new \WP_Query();
			$query->$flag = true;

			$this->assertSame( ! $kept, $pages->is_blog_content( $query ), $flag );
		}
	}

	public function test_kept_taxonomies_are_not_changed(): void {
		$args  = array( 'public' => true );
		$types = new ContentTypes( $this->keep_all() );

		$this->assertSame( $args, $types->taxonomy( $args, 'category' ) );
		$this->assertFalse( $types->taxonomy( $args, 'post_format' )['public'] );
		$this->assertFalse( $types->post_type( $args, 'post' )['public'] );
	}

	public function test_kept_comments_open_only_their_script(): void {
		$endpoints = new Endpoints( $this->keep_all() );

		$this->assertFalse( $endpoints->is_blocked( '/wp-comments-post.php' ) );
		$this->assertTrue( $endpoints->is_blocked( '/xmlrpc.php' ) );
	}

	public function test_kept_parts_keep_their_blocks_and_widgets(): void {
		$blocks = new Blocks( $this->keep_all() );

		$this->assertFalse( $blocks->is_blog_block( array( 'blockName' => 'core/latest-comments' ) ) );
		$this->assertFalse( $blocks->is_blog_block( array( 'blockName' => 'core/categories' ) ) );
		$this->assertTrue( $blocks->is_blog_block( array( 'blockName' => 'core/latest-posts' ) ) );
		$this->assertNotContains( 'WP_Widget_Categories', ( new Widgets( $this->keep_all() ) )->names() );
		$this->assertContains( 'WP_Widget_Recent_Posts', ( new Widgets( $this->keep_all() ) )->names() );
	}
}
