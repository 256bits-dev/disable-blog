<?php

namespace _256bits\DisableBlog\Tests;

use _256bits\DisableBlog\Plugin;
use _256bits\DisableBlog\Settings;
use PHPUnit\Framework\TestCase;

final class HooksTest extends TestCase {

	protected function setUp(): void {
		$GLOBALS['hooks']   = array();
		$GLOBALS['removed'] = array();

		( new Plugin( new Settings() ) )->register();
	}

	public function test_hooks_whose_order_matters(): void {
		$expected = array(
			// Before redirect_canonical() at 10.
			'template_redirect' => 0,
			// After every post type has been registered.
			'admin_menu'        => PHP_INT_MAX,
		);

		foreach ( $expected as $hook => $priority ) {
			$this->assertSame( $priority, $GLOBALS['hooks'][ $hook ][0][1], $hook );
		}

		$this->assertSame( array( 0, PHP_INT_MAX ), array_column( $GLOBALS['hooks']['init'], 1 ) );
	}

	public function test_kept_comments_only_close_on_posts(): void {
		$GLOBALS['hooks'] = array();

		( new Plugin( new Settings( disable_comments: false ) ) )->register();

		$this->assertCount( 1, $GLOBALS['hooks']['comments_open'] );
		$this->assertSame( 2, $GLOBALS['hooks']['comments_open'][0][2] );
		$this->assertArrayNotHasKey( 'load-edit-comments.php', $GLOBALS['hooks'] );
		$this->assertSame( '__return_false', $GLOBALS['hooks']['pings_open'][0][0] );
	}

	public function test_kept_authors_get_their_sitemap_and_links(): void {
		$GLOBALS['hooks'] = array();

		( new Plugin( new Settings( disable_authors: false ) ) )->register();

		$this->assertArrayNotHasKey( 'wp_sitemaps_add_provider', $GLOBALS['hooks'] );
		$this->assertArrayNotHasKey( 'user_row_actions', $GLOBALS['hooks'] );
	}

	public function test_type_filters_receive_the_name(): void {
		$this->assertSame( 2, $GLOBALS['hooks']['register_post_type_args'][0][2] );
		$this->assertSame( 2, $GLOBALS['hooks']['register_taxonomy_args'][0][2] );
	}

	// remove_action() does nothing unless the priority matches core's.
	public function test_removes_core_actions_at_core_priorities(): void {
		$this->assertSame(
			array(
				array( 'publish_post', '_publish_post_hook', 5 ),
				array( 'wp_head', 'feed_links', 2 ),
				array( 'wp_head', 'feed_links_extra', 3 ),
				array( 'wp_head', 'rsd_link', 10 ),
			),
			$GLOBALS['removed']
		);
	}
}
