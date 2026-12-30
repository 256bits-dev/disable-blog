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

function get_post_type( $post_id ) {
	return $GLOBALS['types'][ $post_id ] ?? false;
}

function url_to_postid( $url ) {
	return $GLOBALS['urls'][ $url ] ?? 0;
}

function wp_get_post_parent_id( $post_id ) {
	return $GLOBALS['parents'][ $post_id ] ?? 0;
}

function home_url( $path = '' ) {
	return 'https://example.test' . $path;
}

function get_post_types_by_support( $feature ) {
	return array( 'post', 'page' );
}

// Like core: posts are not public once ContentTypes has run.
function get_post_types( $args = array() ) {
	return isset( $args['_builtin'] ) ? array( 'event' => 'event' ) : array( 'page' => 'page', 'event' => 'event' );
}

function is_object_in_taxonomy( $type, $taxonomy ) {
	return 'event' === $type && 'category' === $taxonomy;
}

function get_post_type_object( $name ) {
	return $GLOBALS['type_objects'][ $name ] ?? null;
}

function get_taxonomy( $name ) {
	return $GLOBALS['type_objects'][ $name ] ?? false;
}

function get_bloginfo( $field ) {
	return 'Site';
}

function get_home_url() {
	return 'https://example.test';
}

function is_admin() {
	return $GLOBALS['is_admin'] ?? false;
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
	public $is_search     = false;
	public $is_attachment = false;
	public $posts         = array();
	public $post;
	public $post_count        = 0;
	public $found_posts       = 0;
	public $queried_object;
	public $queried_object_id = 0;
	public $post_type         = '';
	public $taxonomy          = '';

	public $vars              = array();
	public $is_main           = true;

	public function get( $name ) {
		return $this->vars[ $name ] ?? '';
	}

	public function set( $name, $value ) {
		$this->vars[ $name ] = $value;
	}

	public function is_main_query() {
		return $this->is_main;
	}

	public function is_search() {
		return $this->is_search;
	}

	public function is_attachment() {
		return $this->is_attachment;
	}

	public function get_queried_object_id() {
		return $this->queried_object_id;
	}

	public function is_home() {
		return $this->is_home;
	}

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
