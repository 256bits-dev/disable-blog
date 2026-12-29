<?php

namespace _256bits\DisableBlog\Tests;

use _256bits\DisableBlog\Plugin;
use PHPUnit\Framework\TestCase;

final class HooksTest extends TestCase {

	protected function setUp(): void {
		$GLOBALS['hooks']   = array();
		$GLOBALS['removed'] = array();

		( new Plugin() )->register();
	}

	public function test_hooks_whose_order_matters(): void {
		$expected = array(
			// Before redirect_canonical() at 10.
			'template_redirect'          => 0,
			// After rest_cookie_check_errors() at 100.
			'rest_authentication_errors' => PHP_INT_MAX,
			// After every post type has been registered.
			'admin_menu'                 => PHP_INT_MAX,
		);

		foreach ( $expected as $hook => $priority ) {
			$this->assertSame( $priority, $GLOBALS['hooks'][ $hook ][0][1], $hook );
		}

		$this->assertSame( array( PHP_INT_MAX, 0 ), array_column( $GLOBALS['hooks']['init'], 1 ) );
	}

	public function test_type_filters_receive_the_name(): void {
		$this->assertSame( 2, $GLOBALS['hooks']['register_post_type_args'][0][2] );
		$this->assertSame( 2, $GLOBALS['hooks']['register_taxonomy_args'][0][2] );
	}

	// remove_action() does nothing unless the priority matches core's.
	public function test_removes_head_links_at_core_priorities(): void {
		$this->assertSame(
			array(
				array( 'wp_head', 'feed_links', 2 ),
				array( 'wp_head', 'feed_links_extra', 3 ),
				array( 'wp_head', 'rsd_link', 10 ),
				array( 'wp_head', 'rest_output_link_wp_head', 10 ),
				array( 'wp_head', 'wp_oembed_add_discovery_links', 4 ),
				array( 'wp_head', 'wp_oembed_add_discovery_links', 10 ),
				array( 'template_redirect', 'rest_output_link_header', 11 ),
			),
			$GLOBALS['removed']
		);
	}
}
