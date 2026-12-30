<?php

namespace _256bits\DisableBlog;

final class Plugin {

	public function __construct( private readonly Settings $settings ) {}

	public function register(): void {
		foreach ( array_merge( $this->always(), $this->comments(), $this->authors() ) as $part ) {
			$part->register();
		}
	}

	private function always(): array {
		return array_merge( $this->content(), $this->access(), array( new AdminScreens(), new Pings(), new HeadLinks() ) );
	}

	private function content(): array {
		return array(
			new ContentTypes(),
			new PublicPages(),
			new MainQuery(),
			new Blocks(),
			new Widgets(),
		);
	}

	private function access(): array {
		return array(
			new Endpoints(),
			new RestApi(),
			new RestTypes(),
		);
	}

	private function comments(): array {
		return array( new Comments(), new CommentScreens() );
	}

	private function authors(): array {
		return array( new AuthorSitemap(), new AuthorLinks() );
	}
}
