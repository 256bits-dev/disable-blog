<?php

namespace _256bits\DisableBlog\Tests;

use _256bits\DisableBlog\AuthorSitemap;
use _256bits\DisableBlog\PublicPages;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PublicPagesTest extends TestCase {

	private function query( array $props ): \WP_Query {
		$query = new \WP_Query();

		foreach ( $props as $name => $value ) {
			$query->$name = $value;
		}

		return $query;
	}

	public static function blog_content(): array {
		return array(
			'feed'        => array( array( 'is_feed' => true ) ),
			'trackback'   => array( array( 'is_trackback' => true ) ),
			'post'        => array( array( 'is_singular' => true, 'post_type' => 'post' ) ),
			'date'        => array( array( 'is_date' => true ) ),
			'author'      => array( array( 'is_author' => true ) ),
			'author map'  => array( array( 'is_home' => true, 'vars' => array( 'sitemap' => 'users' ) ) ),
			'category'    => array( array( 'is_category' => true ) ),
			'tag'         => array( array( 'is_tag' => true ) ),
			'post format' => array( array( 'is_tax' => true, 'taxonomy' => 'post_format' ) ),
			'posts page'  => array( array( 'is_home' => true, 'is_posts_page' => true ) ),
		);
	}

	#[DataProvider( 'blog_content' )]
	public function test_detects_blog_content( array $props ): void {
		$this->assertTrue( ( new PublicPages() )->is_blog_content( $this->query( $props ) ) );
	}

	public static function other_content(): array {
		return array(
			'page'            => array( array( 'is_singular' => true, 'is_page' => true, 'post_type' => 'page' ) ),
			'other taxonomy'  => array( array( 'is_tax' => true, 'taxonomy' => 'genre' ) ),
			// Both a sitemap request and a home page listing posts only set is_home.
			'sitemap or home' => array( array( 'is_home' => true ) ),
		);
	}

	#[DataProvider( 'other_content' )]
	public function test_leaves_other_content( array $props ): void {
		$this->assertFalse( ( new PublicPages() )->is_blog_content( $this->query( $props ) ) );
	}

	public function test_only_attachments_of_posts_are_blog_content(): void {
		$GLOBALS['parents'] = array( 11 => 1, 12 => 2 );
		$GLOBALS['types']   = array( 1 => 'post', 2 => 'page' );

		foreach ( array( 11 => true, 12 => false, 13 => false ) as $id => $is_blog ) {
			$query = $this->query( array( 'is_attachment' => true, 'queried_object_id' => $id ) );

			$this->assertSame( $is_blog, ( new PublicPages() )->is_blog_content( $query ), (string) $id );
		}

		unset( $GLOBALS['parents'], $GLOBALS['types'] );
	}

	public function test_404_clears_the_feed_and_the_results(): void {
		$post  = new \stdClass();
		$query = $this->query(
			array(
				'is_feed'           => true,
				'posts'             => array( $post ),
				'post'              => $post,
				'post_count'        => 1,
				'found_posts'       => 1,
				'queried_object'    => $post,
				'queried_object_id' => 7,
			)
		);

		$GLOBALS['wp_query'] = $query;
		$GLOBALS['post']     = $post;
		$GLOBALS['status']   = 200;
		$GLOBALS['nocache']  = false;

		( new PublicPages() )->block();

		$this->assertTrue( $query->is_404 );
		$this->assertFalse( $query->is_feed );
		$this->assertSame( array(), $query->posts );
		$this->assertNull( $query->post );
		$this->assertNull( $query->queried_object );
		$this->assertSame( array( 0, 0, 0 ), array( $query->post_count, $query->found_posts, $query->queried_object_id ) );
		$this->assertNull( $GLOBALS['post'] );
		$this->assertSame( 404, $GLOBALS['status'] );
		$this->assertTrue( $GLOBALS['nocache'] );
	}

	public function test_does_not_touch_a_page(): void {
		$query = $this->query( array( 'is_singular' => true, 'post_type' => 'page', 'posts' => array( 1 ) ) );

		$GLOBALS['wp_query'] = $query;

		( new PublicPages() )->block();

		$this->assertFalse( $query->is_404 );
		$this->assertSame( array( 1 ), $query->posts );
	}

	public function test_removes_only_the_users_sitemap(): void {
		$provider = new \stdClass();

		$this->assertFalse( ( new AuthorSitemap() )->provider( $provider, 'users' ) );
		$this->assertSame( $provider, ( new AuthorSitemap() )->provider( $provider, 'posts' ) );
	}
}
