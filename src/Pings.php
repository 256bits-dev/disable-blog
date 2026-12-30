<?php

namespace _256bits\DisableBlog;

final class Pings {

	public function register(): void {
		add_filter( 'pings_open', '__return_false', 20 );
	}
}
