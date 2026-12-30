<?php

namespace _256bits\DisableBlog\Tests;

use _256bits\DisableBlog\Endpoints;
use _256bits\DisableBlog\RestApi;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class AccessTest extends TestCase {

	protected function tearDown(): void {
		unset( $GLOBALS['logged_in'] );
	}

	public static function scripts(): array {
		return array(
			array( '/xmlrpc.php', true ),
			array( '/wp-trackback.php', true ),
			array( '/wp-links-opml.php', true ),
			array( '/wp-mail.php', true ),
			array( '/blog/wp-comments-post.php', true ),
			array( '/index.php', false ),
			array( '/wp-login.php', false ),
			array( '/wp-cron.php', false ),
			array( '/wp-admin/admin-ajax.php', false ),
			array( '', false ),
		);
	}

	#[DataProvider( 'scripts' )]
	public function test_blocks_only_blog_scripts( string $script, bool $blocked ): void {
		$this->assertSame( $blocked, ( new Endpoints() )->is_blocked( $script ) );
	}

	public static function routes(): array {
		return array(
			array( '/wp/v2/posts', false ),
			array( '/wp/v2/posts/(?P<id>[\d]+)', false ),
			array( '/wp/v2/categories', false ),
			array( '/wp/v2/tags', false ),
			array( '/wp/v2/comments', false ),
			array( '/wp/v2/users', false ),
			array( '/wp/v2/users/(?P<id>[\d]+)', false ),
			array( '/', true ),
			array( '/wp/v2', true ),
			array( '/wp/v2/pages', true ),
			array( '/wp/v2/media/(?P<id>[\d]+)', true ),
			array( '/oembed/1.0/embed', true ),
			array( '/shop/v1/users', true ),
			array( '/wp/v2/users-map', true ),
		);
	}

	#[DataProvider( 'routes' )]
	public function test_only_blog_routes_are_hidden( string $route, bool $is_public ): void {
		$this->assertSame( $is_public, ( new RestApi() )->is_public( $route ) );
	}

	public function test_visitors_do_not_get_blog_routes(): void {
		$endpoints = array( '/wp/v2/posts' => array( 'a' ), '/wp/v2/pages' => array( 'b' ) );

		$this->assertSame( array( '/wp/v2/pages' => array( 'b' ) ), ( new RestApi() )->hide_from_visitors( $endpoints ) );
	}

	public function test_logged_in_users_get_every_route(): void {
		$GLOBALS['logged_in'] = true;
		$endpoints            = array( '/wp/v2/posts' => array( 'a' ), '/wp/v2/pages' => array( 'b' ) );

		$this->assertSame( $endpoints, ( new RestApi() )->hide_from_visitors( $endpoints ) );
	}
}
