<?php
/**
 * Plugin Name: 256bits Disable Blog
 * Plugin URI: https://github.com/256bits-dev/disable-blog
 * Description: Turns off the blog: posts, categories, tags, comments, feeds and the endpoints around them.
 * Version: 1.2.2
 * Requires at least: 6.1
 * Requires PHP: 8.1
 * Author: 256bits
 * Author URI: https://256bits.dev/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: 256bits-disable-blog
 * Update URI: false
 */

defined( 'ABSPATH' ) || exit;

spl_autoload_register(
	static function ( string $class ): void {
		$prefix = '_256bits\\DisableBlog\\';

		if ( str_starts_with( $class, $prefix ) ) {
			$file = __DIR__ . '/src/' . str_replace( '\\', '/', substr( $class, strlen( $prefix ) ) ) . '.php';

			if ( is_readable( $file ) ) {
				require $file;
			}
		}
	}
);

// Not on a hook: the filters must exist before WordPress registers its post types again at init 0.
( new _256bits\DisableBlog\Plugin( _256bits\DisableBlog\Settings::from_constants() ) )->register();
