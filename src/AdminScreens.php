<?php

namespace _256bits\DisableBlog;

final class AdminScreens {

	public function register(): void {
		add_action( 'admin_menu', array( $this, 'remove_menus' ), PHP_INT_MAX );
		add_action( 'load-edit-comments.php', array( $this, 'deny_comments_screen' ) );
		add_action( 'admin_bar_menu', array( $this, 'remove_admin_bar_node' ), 999 );
		add_action( 'wp_dashboard_setup', array( $this, 'remove_dashboard_boxes' ) );
		add_filter( 'manage_users_columns', array( $this, 'user_columns' ) );
	}

	public function remove_menus(): void {
		remove_menu_page( 'edit-comments.php' );
		remove_submenu_page( 'options-general.php', 'options-discussion.php' );
	}

	public function deny_comments_screen(): void {
		wp_die( esc_html__( 'Comments are disabled.', '256bits-disable-blog' ), '', array( 'response' => 403 ) );
	}

	public function remove_admin_bar_node( $admin_bar ): void {
		$admin_bar->remove_node( 'comments' );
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
