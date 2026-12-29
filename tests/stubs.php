<?php

// Hook calls are recorded so tests can check names and priorities.
function add_filter( $hook, $callback, $priority = 10, $args = 1 ) {
	$GLOBALS['hooks'][ $hook ][] = array( $callback, $priority, $args );
}

function add_action( $hook, $callback, $priority = 10, $args = 1 ) {
	add_filter( $hook, $callback, $priority, $args );
}

function remove_action( $hook, $callback, $priority = 10 ) {
	$GLOBALS['removed'][] = array( $hook, $callback, $priority );
}

function status_header( $code ) {
	$GLOBALS['status'] = $code;
}

function nocache_headers() {
	$GLOBALS['nocache'] = true;
}

function is_user_logged_in() {
	return $GLOBALS['logged_in'] ?? false;
}

function is_wp_error( $thing ) {
	return $thing instanceof WP_Error;
}

function __( $text ) {
	return $text;
}

final class WP_Error {

	public function __construct( public string $code = '', public string $message = '', public mixed $data = null ) {}
}

final class WP_Query {

	public $is_feed       = false;
	public $is_trackback  = false;
	public $is_singular   = false;
	public $is_date       = false;
	public $is_author     = false;
	public $is_category   = false;
	public $is_tag        = false;
	public $is_tax        = false;
	public $is_home       = false;
	public $is_page       = false;
	public $is_posts_page = false;
	public $is_404        = false;
	public $posts         = array();
	public $post;
	public $post_count        = 0;
	public $found_posts       = 0;
	public $queried_object;
	public $queried_object_id = 0;
	public $post_type         = '';
	public $taxonomy          = '';

	public function is_feed() {
		return $this->is_feed;
	}

	public function is_trackback() {
		return $this->is_trackback;
	}

	public function is_singular( $type ) {
		return $this->is_singular && $type === $this->post_type;
	}

	public function is_date() {
		return $this->is_date;
	}

	public function is_author() {
		return $this->is_author;
	}

	public function is_category() {
		return $this->is_category;
	}

	public function is_tag() {
		return $this->is_tag;
	}

	public function is_tax( $taxonomy ) {
		return $this->is_tax && $taxonomy === $this->taxonomy;
	}

	// Like core: every flag is reset except is_feed.
	public function set_404() {
		foreach ( array( 'trackback', 'singular', 'date', 'author', 'category', 'tag', 'tax', 'home', 'page', 'posts_page' ) as $flag ) {
			$this->{"is_$flag"} = false;
		}

		$this->is_404 = true;
	}
}
