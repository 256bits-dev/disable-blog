<?php

namespace _256bits\DisableBlog;

final class CommentScreens {

	public function register(): void {
		add_action( 'admin_menu', array( $this, 'remove_menus' ), PHP_INT_MAX );
		add_action( 'load-edit-comments.php', array( $this, 'deny' ) );
		add_action( 'load-options-discussion.php', array( $this, 'deny' ) );
		add_action( 'admin_bar_menu', array( $this, 'remove_admin_bar_node' ), 999 );
	}

	public function remove_menus(): void {
		remove_menu_page( 'edit-comments.php' );
		remove_submenu_page( 'options-general.php', 'options-discussion.php' );
	}

	public function deny(): void {
		wp_die( esc_html__( 'Comments are disabled.', '256bits-disable-blog' ), '', array( 'response' => 403 ) );
	}

	public function remove_admin_bar_node( $admin_bar ): void {
		$admin_bar->remove_node( 'comments' );
	}
}
