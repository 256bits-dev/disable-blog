# Development

## Rules for the code

- A function does one thing and stays as small as possible. Aim for 10 lines or fewer.
- Everything lives in a namespaced class with one job.
- Code that decides is kept apart from code that calls WordPress.
- No settings, no database writes, and no Composer packages at runtime.
- The plugin stays generic. Nothing about one site belongs here.

## The parts

`Plugin.php` creates each class and calls its `register()`, which only adds hooks.

| Class | Its one job |
| --- | --- |
| `Settings` | Read the constants from `wp-config.php` |
| `ContentTypes` | Hide posts, categories, tags, and post formats |
| `PublicPages` | Answer 404 for blog pages and feeds |
| `MainQuery` | Keep posts out of the home page, searches, and kept archives |
| `Feeds` | Answer feeds with a 404 before WordPress sends their headers |
| `OldAddresses` | Stop redirects from the old address of a post |
| `Embeds` | Hide embeds of the site's own posts |
| `Blocks` | Make blog blocks print nothing |
| `Widgets` | Remove the blog widgets |
| `AuthorSitemap` | Remove the author sitemap |
| `AuthorLinks` | Remove links to author pages, or point them to the home page |
| `Comments` | Close all comments |
| `PostComments` | Close comments on posts only, when a site keeps comments |
| `CommentScreens` | Remove the comment screens from the admin |
| `Pings` | Stop pings, in and out |
| `AdminScreens` | Remove what is left of posts in the admin |
| `Endpoints` | Answer 404 for the blog's own scripts |
| `RestApi` | Hide the blog's routes from visitors, so WordPress answers 404 |
| `RestTypes` | Hide the post type itself, and comments on posts, from visitors |
| `HeadLinks` | Remove links to feeds |

## Supported versions

WordPress 6.1 to 7.2, and PHP 8.1 to 8.6. The README has the table of what was tested.

| Where | WordPress minimum | WordPress tested | PHP minimum |
| --- | --- | --- | --- |
| `256bits-disable-blog.php` | `Requires at least` | | `Requires PHP` |
| `readme.txt` | `Requires at least` | `Tested up to` | `Requires PHP` |
| `README.md` | The table | The table | The table |

- WordPress blocks activation below the two minimums. `Tested up to` blocks nothing, it is what the plugin directory shows.
- When a new WordPress version comes out, run `tests/playground.sh` on it, then update `Tested up to` and the table.
- When php.net drops a PHP version, the plugin can keep it for as long as the tests pass.

## Easy to get wrong

- Hiding the `post` type is not enough, WordPress still answers its address. `PublicPages` is needed too.
- Categories, tags, and post formats stay `publicly_queryable`. Without it WordPress ignores the address and shows the home page with a 200.
- `is_home()` is also true for sitemaps. Use `is_posts_page`.
- `set_404()` keeps the feed flag on, so it is cleared by hand.
- The 404 runs before `redirect_canonical()`, which would show the author's login name.
- Creating posts is denied only in the admin (`is_admin()`), because `post-new.php` ignores `show_ui`. Denying it everywhere would block the REST API for logged-in users too.
- A category, tag, or author archive lists posts unless told otherwise, so `MainQuery` sets the types when a site keeps them.
- An empty `post_type` means `post`. To find nothing, use a type that does not exist.
- `?s=&post_type[]=post` lists every post, because WordPress drops the hidden type and searches with an empty one.
- WordPress sends a feed's headers before `PublicPages` runs, and their date shows when the blog last changed. `Feeds` runs earlier.
- `get_post_type( 0 )` means the post being shown, not "none".
- On older WordPress versions, an address for a removed sitemap shows the home page with a 200.
- Editor notes are stored as comments, so comment queries are left alone.

## Tests

The unit tests run without WordPress and need the PHP `mbstring` extension.

```sh
composer install
composer test
```

`tests/check.sh` reads a real site as a visitor. The last three paths are optional.

```sh
tests/check.sh http://example.local /hello-world/ /category/uncategorized/ /author/someone/
```

`tests/playground.sh` does the same on a throwaway site made by [WordPress Playground](https://wordpress.github.io/wordpress-playground/), with content made to show each known leak. It needs Node.js, and nothing is installed or left behind.

```sh
tests/playground.sh 6.1 8.1        # WordPress version, PHP version
tests/playground.sh 7.2 8.5 9401   # another port, to run two at once
```

The first run of a WordPress version downloads it. Don't start two first runs of the same version at once, they can break each other's download.

Playground has no PHP 8.6 yet, so that version was tested with the official `wordpress:php8.6-apache` Docker image.

Before raising or lowering `Requires at least`, run it on every version in the README table, and update the table.

Also check while logged in: edit and save a page, upload an image, and open the Dashboard.

## Using it in a site

This repository is the source. Sites keep a copy in `wp-content/plugins/256bits-disable-blog/`.

```sh
rsync -a --delete 256bits-disable-blog.php index.php README.md readme.txt LICENSE src /path/to/site/wp-content/plugins/256bits-disable-blog/
```

`--delete` removes files in the site's `src/` that are not here, so never edit that copy directly.

## Images for the plugin directory

The icon and the banner are in `.wordpress-org/`. They are not part of the install zip.

The banner is made from `docs/banner/banner.html`. To change it, edit that page and render both sizes from its folder, with Chromium and ImageMagick:

```sh
chrome-headless-shell --hide-scrollbars --allow-file-access-from-files --window-size=1544,500 \
	--screenshot="$PWD/../../.wordpress-org/banner-1544x500.png" "file://$PWD/banner.html"
convert ../../.wordpress-org/banner-1544x500.png -filter Lanczos -resize 772x250 -strip ../../.wordpress-org/banner-772x250.png
```

## Releasing

1. Change `Version` in `256bits-disable-blog.php`, and `Stable tag` and the changelog in `readme.txt`. Commit only that.
2. Tag that commit and push both. The tag is the version with a `v`.

```sh
git tag v1.3.0
git push origin main v1.3.0
```

```mermaid
flowchart LR
    T[Push a tag] --> U[Unit tests on<br/>PHP 8.1 to 8.6] --> V{Tag matches the header<br/>and readme.txt?}
    T --> K[Plugin Check, the tool<br/>WordPress.org uses] --> V
    T --> P[Playground tests on<br/>five WordPress versions] --> V
    V -->|Yes| R[Release with notes<br/>and the install zip]
    V -->|No| X[Nothing is published]
```

Plugin Check fails when `Tested up to` is older than the current WordPress version, so update it first.

The notes are the commit messages since the previous version, so write those for people who use the plugin.
