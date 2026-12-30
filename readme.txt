=== 256bits Disable Blog ===
Contributors: neojp
Donate link: https://ko-fi.com/neojp
Tags: disable blog, disable comments, disable posts, disable feeds, rest api
Requires at least: 6.1
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.2.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Turns off posts, comments, feeds, and everything else around the blog. No settings screen: activate it, and the blog is gone.

== Description ==

For sites that only have pages, or pages and custom post types. Activate the plugin and WordPress behaves as if it had no blog. Nothing is deleted or written to the database: deactivate it and everything comes back.

= Plugin Homepage =

[256bits Disable Blog on GitHub](https://github.com/neojp/disable-blog/)

= What it turns off =

* Posts, categories, tags, and post formats: public pages, admin screens, menus, search results, and sitemaps
* Date and author archives, the posts page, and the author sitemap
* All feeds, including comment feeds
* Comments, trackbacks, and pingbacks
* XML-RPC, links, and posting by email
* The blog's REST API routes, for visitors who are not logged in: posts, categories, tags, comments, and users
* Blog blocks and widgets, such as Latest Posts

Blog addresses answer with a 404.

= What keeps working =

Pages, media, custom post types, editor notes, and the rest of the REST API. Logged-in users keep the whole REST API, with their usual permissions.

= Settings =

Everything is off by default. To keep one part, set its constant to `false` in `wp-config.php`:

* `define( 'DISABLE_BLOG_DISABLE_COMMENTS', false );` keeps comments on pages and custom post types, such as WooCommerce reviews.
* `define( 'DISABLE_BLOG_DISABLE_TAXONOMIES', false );` keeps categories and tags for custom post types.
* `define( 'DISABLE_BLOG_DISABLE_AUTHORS', false );` keeps author pages, listing public custom post types.

Each one also opens its REST API routes to visitors again. For authors, that includes the list of users, which can show login names.

== Installation ==

1. Install the plugin from Plugins > Add New, and activate it.
2. Clear the page cache, if the site has one. Old blog pages can stay there.

== Frequently Asked Questions ==

= Does it delete my posts or comments? =

No. They stay in the database, and show again when the plugin is deactivated.

= Does it work with WooCommerce? =

Yes, but product reviews are comments, so they close unless comments are kept.

= Will it break the REST API? =

Only the blog's routes are closed, and only for visitors who are not logged in. Anything that reads posts, categories, tags, comments, or users as a visitor stops working.

= Why are old titles still in an RSS block? =

A block that reads the site's own feed can show old titles for up to 12 hours, until its cache expires.

== Support & Contributing ==

= Issues =
If you encounter any bugs or have feature requests, please submit them via the [GitHub Issues tracker](https://github.com/neojp/disable-blog/issues).

= Contributing =
Contributions are always welcome! Whether it's a bug fix, documentation improvement, or a new feature, feel free to submit a pull request on [GitHub](https://github.com/neojp/disable-blog/).

= Donations =
If this plugin has helped you save time or improved your workflow, consider supporting its development:
[https://ko-fi.com/neojp](https://ko-fi.com/neojp)

== Changelog ==

= 1.2.5 =
* Added the license file, and an empty index.php in each folder, so servers do not list the files.

= 1.2.4 =
* Added support, donation, author, and sponsor links.

= 1.2.3 =
* Tested with PHP 8.2, 8.4, and 8.6.
* Added readme.txt, and removed the Update URI header, for the WordPress plugin directory.

= 1.2.2 =
* Requires WordPress 6.1.
* Closed the remaining places that showed the blog: searches that ask only for posts, attachment pages, comment blocks, author links, old post addresses, embeds of the site's own posts, and feed headers.

= 1.2.0 =
* Added constants to keep comments, categories and tags, or author pages.

= 1.1.0 =
* Only the blog's REST API routes are closed, and logged-in users keep them.

= 1.0.0 =
* First version.

== Author ==

This plugin is developed and maintained by **Joan Piedra** ([@neojp](https://profiles.wordpress.org/neojp/)). You can find more of my work at [joan.dev](https://joan.dev/)

== Sponsored by ==

This plugin is proudly maintained and sponsored by [256bits.dev](https://256bits.dev/)
