<?php

namespace _256bits\DisableBlog\Tests;

use _256bits\DisableBlog\Endpoints;
use _256bits\DisableBlog\Settings;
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

	public function test_kept_comments_open_only_their_script(): void {
		$endpoints = new Endpoints( $this->keep_all() );

		$this->assertFalse( $endpoints->is_blocked( '/wp-comments-post.php' ) );
		$this->assertTrue( $endpoints->is_blocked( '/xmlrpc.php' ) );
	}
}
