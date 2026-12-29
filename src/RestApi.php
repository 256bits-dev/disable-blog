<?php

namespace _256bits\DisableBlog;

final class RestApi {

	public function register(): void {
		// After rest_cookie_check_errors() at 100, which logs out cookie requests without a nonce.
		add_filter( 'rest_authentication_errors', array( $this, 'require_login' ), PHP_INT_MAX );
	}

	public function require_login( $result ): mixed {
		if ( is_wp_error( $result ) || is_user_logged_in() ) {
			return $result;
		}

		$message = __( 'You must be logged in to use the REST API.', '256bits-disable-blog' );

		return new \WP_Error( 'rest_login_required', $message, array( 'status' => 401 ) );
	}
}
