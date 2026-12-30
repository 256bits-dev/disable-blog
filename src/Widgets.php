<?php

namespace _256bits\DisableBlog;

final class Widgets {

	private const POSTS    = array( 'WP_Widget_Recent_Posts', 'WP_Widget_Archives', 'WP_Widget_Calendar', 'WP_Widget_Links' );
	private const TERMS    = array( 'WP_Widget_Categories', 'WP_Widget_Tag_Cloud' );
	private const COMMENTS = array( 'WP_Widget_Recent_Comments' );

	public function __construct( private readonly Settings $settings = new Settings() ) {}

	public function register(): void {
		add_action( 'widgets_init', array( $this, 'remove' ) );
	}

	public function remove(): void {
		array_map( 'unregister_widget', $this->names() );
	}

	public function names(): array {
		return array_merge(
			self::POSTS,
			$this->settings->disable_taxonomies ? self::TERMS : array(),
			$this->settings->disable_comments ? self::COMMENTS : array()
		);
	}
}
