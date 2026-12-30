<?php

namespace _256bits\DisableBlog;

// The blocks stay in the editor, because removing them breaks pages that use them. They print nothing.
final class Blocks {

	private const POSTS = array( 'core/latest-posts', 'core/archives', 'core/calendar' );

	private const COMMENTS = array( 'core/latest-comments', 'core/comments', 'core/post-comments', 'core/comment-template' );

	// Each block with the taxonomy it shows when none is chosen.
	private const TERMS = array(
		'core/categories'  => 'category',
		'core/tag-cloud'   => 'post_tag',
		'core/terms-query' => 'category',
	);

	public function __construct( private readonly Settings $settings = new Settings() ) {}

	public function register(): void {
		add_filter( 'pre_render_block', array( $this, 'render' ), 10, 2 );
		add_filter( 'query_loop_block_query_vars', array( $this, 'query_vars' ), PHP_INT_MAX );
	}

	public function render( $content, $block ): mixed {
		return $this->is_blog_block( (array) $block ) ? '' : $content;
	}

	public function query_vars( $vars ): array {
		$types = array_diff( (array) ( $vars['post_type'] ?? 'post' ), array( 'post' ) );

		return array_merge( (array) $vars, array( 'post_type' => $types ? array_values( $types ) : 'blog-disabled' ) );
	}

	public function is_blog_block( array $block ): bool {
		$name = (string) ( $block['blockName'] ?? '' );

		return in_array( $name, self::POSTS, true )
			|| ( $this->settings->disable_comments && in_array( $name, self::COMMENTS, true ) )
			|| ( isset( self::TERMS[ $name ] ) && $this->shows_disabled_terms( $name, (array) ( $block['attrs'] ?? array() ) ) );
	}

	private function shows_disabled_terms( string $name, array $attrs ): bool {
		$taxonomy = $attrs['taxonomy'] ?? $attrs['termQuery']['taxonomy'] ?? self::TERMS[ $name ];

		return in_array( $taxonomy, $this->settings->disabled_taxonomies(), true );
	}
}
