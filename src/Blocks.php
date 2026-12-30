<?php

namespace _256bits\DisableBlog;

// The blocks stay in the editor, because removing them breaks pages that use them. They print nothing.
final class Blocks {

	private const POSTS = array( 'core/latest-posts', 'core/archives', 'core/calendar' );

	// Each block with the taxonomy it shows when none is chosen.
	private const TERMS = array(
		'core/categories'  => 'category',
		'core/tag-cloud'   => 'post_tag',
		'core/terms-query' => 'category',
	);

	public function register(): void {
		add_filter( 'pre_render_block', array( $this, 'render' ), 10, 2 );
	}

	public function render( $content, $block ): mixed {
		return $this->is_blog_block( (array) $block ) ? '' : $content;
	}

	public function is_blog_block( array $block ): bool {
		$name = (string) ( $block['blockName'] ?? '' );

		return in_array( $name, self::POSTS, true )
			|| 'core/latest-comments' === $name
			|| ( isset( self::TERMS[ $name ] ) && $this->shows_disabled_terms( $name, (array) ( $block['attrs'] ?? array() ) ) );
	}

	private function shows_disabled_terms( string $name, array $attrs ): bool {
		$taxonomy = $attrs['taxonomy'] ?? $attrs['termQuery']['taxonomy'] ?? self::TERMS[ $name ];

		return in_array( $taxonomy, array( 'category', 'post_tag' ), true );
	}
}
