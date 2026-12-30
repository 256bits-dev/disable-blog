<?php

namespace _256bits\DisableBlog\Tests;

use _256bits\DisableBlog\AuthorLinks;
use _256bits\DisableBlog\Blocks;
use _256bits\DisableBlog\Embeds;
use _256bits\DisableBlog\Feeds;
use _256bits\DisableBlog\MainQuery;
use _256bits\DisableBlog\OldAddresses;
use _256bits\DisableBlog\PostComments;
use _256bits\DisableBlog\RestTypes;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ListsTest extends TestCase {

	protected function tearDown(): void {
		unset( $GLOBALS['is_admin'], $GLOBALS['logged_in'], $GLOBALS['types'], $GLOBALS['urls'], $GLOBALS['type_objects'] );
	}

	private function type_after( string $flag, mixed $asked = '' ): mixed {
		$query        = new \WP_Query();
		$query->$flag = true;
		$query->set( 'post_type', $asked );

		( new MainQuery() )->remove_posts( $query );

		return $query->get( 'post_type' );
	}

	public static function lists(): array {
		return array(
			'latest posts'         => array( 'is_home', '', 'blog-disabled' ),
			'home with posts only' => array( 'is_home', 'post', 'blog-disabled' ),
			'home with a mix'      => array( 'is_home', array( 'post', 'event' ), array( 'event' ) ),
			// WordPress leaves an empty list for ?s=&post_type[]=post.
			'search'               => array( 'is_search', array(), array( 'page', 'event' ) ),
			'search in any type'   => array( 'is_search', 'any', array( 'page', 'event' ) ),
			'search in events'     => array( 'is_search', 'event', array( 'event' ) ),
			'category'             => array( 'is_category', '', array( 'event' ) ),
			'tag nobody else uses' => array( 'is_tag', '', 'blog-disabled' ),
			'author'               => array( 'is_author', '', array( 'event' ) ),
			'page'                 => array( 'is_page', '', '' ),
		);
	}

	#[DataProvider( 'lists' )]
	public function test_lists_never_contain_posts( string $flag, mixed $asked, mixed $expected ): void {
		$this->assertSame( $expected, $this->type_after( $flag, $asked ) );
	}

	public function test_admin_lists_are_left_alone(): void {
		$GLOBALS['is_admin'] = true;

		$this->assertSame( 'post', $this->type_after( 'is_home', 'post' ) );
	}

	public static function blocks(): array {
		return array(
			array( 'core/latest-posts', array(), true ),
			array( 'core/latest-comments', array(), true ),
			array( 'core/comments', array(), true ),
			array( 'core/post-comments', array(), true ),
			array( 'core/comment-template', array(), true ),
			array( 'core/categories', array(), true ),
			array( 'core/categories', array( 'taxonomy' => 'genre' ), false ),
			array( 'core/tag-cloud', array(), true ),
			array( 'core/terms-query', array( 'termQuery' => array( 'taxonomy' => 'genre' ) ), false ),
			array( 'core/terms-query', array( 'termQuery' => array( 'taxonomy' => 'post_tag' ) ), true ),
			array( 'core/paragraph', array(), false ),
			array( null, array(), false ),
		);
	}

	#[DataProvider( 'blocks' )]
	public function test_only_blog_blocks_print_nothing( ?string $name, array $attrs, bool $is_blog ): void {
		$block = array( 'blockName' => $name, 'attrs' => $attrs );

		$this->assertSame( $is_blog, ( new Blocks() )->is_blog_block( $block ) );
		$this->assertSame( $is_blog ? '' : null, ( new Blocks() )->render( null, $block ) );
	}

	public function test_query_loop_skips_posts(): void {
		$blocks = new Blocks();

		$this->assertSame( 'blog-disabled', $blocks->query_vars( array( 'post_type' => 'post' ) )['post_type'] );
		$this->assertSame( array( 'page' ), $blocks->query_vars( array( 'post_type' => 'page' ) )['post_type'] );
	}

	public function test_kept_comments_stay_closed_on_posts(): void {
		$GLOBALS['types'] = array( 1 => 'post', 2 => 'page' );
		$comments         = new PostComments();

		$this->assertFalse( $comments->is_open( true, 1 ) );
		$this->assertTrue( $comments->is_open( true, 2 ) );
		$this->assertFalse( $comments->is_open( false, 2 ) );
		$this->assertSame( array( 'page' ), $comments->recent_comments( array() )['post_type'] );
	}

	public function test_embeds_and_user_rows_do_not_link_to_an_author(): void {
		$data = ( new AuthorLinks() )->embed_data( array( 'title' => 'T', 'author_name' => 'joan', 'author_url' => 'https://example.test/author/joan/' ) );

		$this->assertSame( array( 'title' => 'T', 'author_name' => 'Site', 'author_url' => 'https://example.test' ), $data );
		$this->assertSame( 'https://example.test/', ( new AuthorLinks() )->link() );
		$this->assertSame( array( 'edit' => 'e' ), ( new AuthorLinks() )->row_actions( array( 'edit' => 'e', 'view' => 'v' ) ) );
	}

	public function test_feeds_become_a_404_before_the_headers(): void {
		$feed = (object) array( 'query_vars' => array( 'feed' => 'feed', 'name' => 'about' ) );
		$page = (object) array( 'query_vars' => array( 'pagename' => 'about' ) );

		( new Feeds() )->not_found( $feed );
		( new Feeds() )->not_found( $page );

		$this->assertSame( array( 'error' => '404' ), $feed->query_vars );
		$this->assertSame( array( 'pagename' => 'about' ), $page->query_vars );
	}

	public function test_old_addresses_only_work_for_other_types(): void {
		$GLOBALS['types'] = array( 1 => 'post', 2 => 'event' );

		$this->assertSame( 0, ( new OldAddresses() )->skip_posts( 1 ) );
		$this->assertSame( 2, ( new OldAddresses() )->skip_posts( 2 ) );
	}

	public function test_only_embeds_of_own_posts_are_hidden(): void {
		// Type 0 is what WordPress answers for "no id": the post being shown.
		$GLOBALS['types'] = array( 0 => 'post', 1 => 'post', 2 => 'page' );
		$GLOBALS['urls']  = array( 'https://example.test/hello/' => 1, 'https://example.test/about/' => 2 );
		$embeds           = new Embeds();

		$this->assertSame( '', $embeds->hide_posts( '<b>x</b>', 'https://example.test/hello/' ) );
		$this->assertSame( '<b>x</b>', $embeds->hide_posts( '<b>x</b>', 'https://example.test/about/' ) );
		$this->assertSame( '<b>x</b>', $embeds->hide_posts( '<b>x</b>', 'https://video.test/1' ) );
	}

	public function test_rest_types_follow_the_login(): void {
		$GLOBALS['type_objects'] = array( 'post' => (object) array( 'show_in_rest' => true ), 'category' => (object) array( 'show_in_rest' => true ) );

		$this->assertSame( 'kept', ( new RestTypes() )->update( 'kept' ) );
		$this->assertFalse( $GLOBALS['type_objects']['post']->show_in_rest );
		$this->assertFalse( $GLOBALS['type_objects']['category']->show_in_rest );

		$GLOBALS['logged_in'] = true;
		( new RestTypes() )->update( null );
		$this->assertTrue( $GLOBALS['type_objects']['post']->show_in_rest );
	}
}
