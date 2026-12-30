<?php

namespace _256bits\DisableBlog\Tests;

use _256bits\DisableBlog\AuthorLinks;
use _256bits\DisableBlog\MainQuery;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ListsTest extends TestCase {

	protected function tearDown(): void {
		unset( $GLOBALS['is_admin'], $GLOBALS['logged_in'], $GLOBALS['types'], $GLOBALS['type_objects'] );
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

	public function test_embeds_and_user_rows_do_not_link_to_an_author(): void {
		$data = ( new AuthorLinks() )->embed_data( array( 'title' => 'T', 'author_name' => 'joan', 'author_url' => 'https://example.test/author/joan/' ) );

		$this->assertSame( array( 'title' => 'T', 'author_name' => 'Site', 'author_url' => 'https://example.test' ), $data );
		$this->assertSame( array( 'edit' => 'e' ), ( new AuthorLinks() )->row_actions( array( 'edit' => 'e', 'view' => 'v' ) ) );
	}
}
