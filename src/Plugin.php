<?php

namespace _256bits\DisableBlog;

final class Plugin {

	public function register(): void {
		( new ContentTypes() )->register();
		( new PublicPages() )->register();
		( new AuthorSitemap() )->register();
		( new Comments() )->register();
		( new AdminScreens() )->register();
		( new Endpoints() )->register();
		( new RestApi() )->register();
		( new HeadLinks() )->register();
	}
}
