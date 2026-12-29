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

	public function test_rest_keeps_an_earlier_error(): void {
		$error = new \WP_Error( 'earlier' );

		$this->assertSame( $error, ( new RestApi() )->require_login( $error ) );
	}

	public function test_rest_lets_logged_in_users_through(): void {
		$GLOBALS['logged_in'] = true;

		$this->assertNull( ( new RestApi() )->require_login( null ) );
		$this->assertTrue( ( new RestApi() )->require_login( true ) );
	}

	public function test_rest_rejects_anonymous_requests(): void {
		foreach ( array( null, true ) as $result ) {
			$error = ( new RestApi() )->require_login( $result );

			$this->assertInstanceOf( \WP_Error::class, $error );
			$this->assertSame( 'rest_login_required', $error->code );
			$this->assertSame( array( 'status' => 401 ), $error->data );
		}
	}
}
