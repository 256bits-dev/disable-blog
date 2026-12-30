<?php

namespace _256bits\DisableBlog;

// Posts and feeds have no switch: they are always off.
final class Settings {

	public function __construct(
		public readonly bool $disable_comments = true,
		public readonly bool $disable_taxonomies = true,
		public readonly bool $disable_authors = true,
	) {}

	public static function from_constants(): self {
		return new self(
			self::is_disabled( 'DISABLE_BLOG_DISABLE_COMMENTS' ),
			self::is_disabled( 'DISABLE_BLOG_DISABLE_TAXONOMIES' ),
			self::is_disabled( 'DISABLE_BLOG_DISABLE_AUTHORS' ),
		);
	}

	// Post formats only make sense for posts, so they stay off.
	public function disabled_taxonomies(): array {
		return $this->disable_taxonomies ? array( 'category', 'post_tag', 'post_format' ) : array( 'post_format' );
	}

	private static function is_disabled( string $name ): bool {
		return ! defined( $name ) || (bool) constant( $name );
	}
}
