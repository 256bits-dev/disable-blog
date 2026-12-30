<?php

namespace _256bits\DisableBlog\Tests;

use _256bits\DisableBlog\AuthorLinks;
use PHPUnit\Framework\TestCase;

final class ListsTest extends TestCase {

	protected function tearDown(): void {
		unset( $GLOBALS['is_admin'], $GLOBALS['logged_in'], $GLOBALS['types'], $GLOBALS['type_objects'] );
	}

	public function test_embeds_and_user_rows_do_not_link_to_an_author(): void {
		$data = ( new AuthorLinks() )->embed_data( array( 'title' => 'T', 'author_name' => 'joan', 'author_url' => 'https://example.test/author/joan/' ) );

		$this->assertSame( array( 'title' => 'T', 'author_name' => 'Site', 'author_url' => 'https://example.test' ), $data );
		$this->assertSame( array( 'edit' => 'e' ), ( new AuthorLinks() )->row_actions( array( 'edit' => 'e', 'view' => 'v' ) ) );
	}
}
