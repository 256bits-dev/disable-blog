<?php

namespace _256bits\DisableBlog;

final class Endpoints {

	private const SCRIPTS = array( 'xmlrpc.php', 'wp-trackback.php', 'wp-links-opml.php', 'wp-mail.php' );

	public function __construct( private readonly Settings $settings = new Settings() ) {}

	public function register(): void {
		add_action( 'init', array( $this, 'block' ), 0 );
		add_filter( 'enable_post_by_email_configuration', '__return_false' );
		add_filter( 'xmlrpc_enabled', '__return_false' );
		// The blogroll.
		add_filter( 'pre_option_link_manager_enabled', '__return_zero' );
	}

	public function block(): void {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( ! $this->is_blocked( (string) ( $_SERVER['SCRIPT_NAME'] ?? '' ) ) ) {
			return;
		}

		status_header( 404 );
		nocache_headers();
		exit;
	}

	public function is_blocked( string $script_name ): bool {
		$script = basename( $script_name );

		return in_array( $script, self::SCRIPTS, true )
			|| ( $this->settings->disable_comments && 'wp-comments-post.php' === $script );
	}
}
