<?php

namespace _256bits\DisableBlog;

final class AdminScreens {

	public function register(): void {
		add_action( 'wp_dashboard_setup', array( $this, 'remove_dashboard_boxes' ) );
		add_filter( 'manage_users_columns', array( $this, 'user_columns' ) );
	}

	// Both boxes list posts and comments.
	public function remove_dashboard_boxes(): void {
		remove_meta_box( 'dashboard_activity', 'dashboard', 'normal' );
		remove_meta_box( 'dashboard_right_now', 'dashboard', 'normal' );
	}

	public function user_columns( $columns ): array {
		return array_diff_key( (array) $columns, array( 'posts' => true ) );
	}
}
