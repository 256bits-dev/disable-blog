<?php

namespace _256bits\DisableBlog\Tests;

use _256bits\DisableBlog\Endpoints;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class AccessTest extends TestCase {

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
}
