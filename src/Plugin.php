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
			new ContentTypes( $this->settings ),
			new PublicPages( $this->settings ),
			new MainQuery(),
			new Feeds(),
			new OldAddresses(),
			new Embeds(),
			new Blocks( $this->settings ),
			new Widgets( $this->settings ),
		);
	}

	private function access(): array {
		return array(
			new Endpoints( $this->settings ),
			new RestApi( $this->settings ),
			new RestTypes( $this->settings ),
		);
	}

	private function comments(): array {
		return $this->settings->disable_comments
			? array( new Comments(), new CommentScreens() )
			: array( new PostComments() );
	}

	private function authors(): array {
		return $this->settings->disable_authors
			? array( new AuthorSitemap(), new AuthorLinks() )
			: array();
	}
}
