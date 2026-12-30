![256bits Disable Blog: no posts, no comments, no feeds](https://raw.githubusercontent.com/neojp/disable-blog/main/.wordpress-org/banner-1544x500.png)

# 256bits Disable Blog

Turns off the WordPress blog. No settings screen, nothing written to the database. Deactivate it and everything comes back. Needs WordPress 6.1 and PHP 8.1, or later.

```mermaid
flowchart TD
    V[Visitor] --> Q{What is requested?}
    Q -->|Page, media, home page| OK[Shown as usual]
    Q -->|Post, archive, author,<br/>or feed| N[404]
    Q -->|xmlrpc, trackback, links,<br/>post by email, comments| N
    Q -->|REST API: posts, categories,<br/>tags, comments, users| L{Logged in?}
    Q -->|REST API: the rest| OK
    L -->|Yes| OK
    L -->|No| N
```

## Installation

1. Download `256bits-disable-blog.zip` from the [latest release](https://github.com/neojp/disable-blog/releases/latest), and upload it in Plugins > Add New.
2. Activate **256bits Disable Blog**.
3. Clear the page cache, if the site has one. Old blog pages can stay there.

## Supported versions

- **WordPress:** 6.1 to 7.2
- **PHP:** 8.1 to 8.6. That is every version [php.net supports](https://www.php.net/supported-versions.php) (8.2 to 8.6 in December 2026), plus 8.1.

Each "Yes" is a full run of [the site test](docs/development.md#tests) on that combination, using the last WordPress update available in December 2026.

| WordPress | PHP 8.1 | PHP 8.2 | PHP 8.3 | PHP 8.4 | PHP 8.5 | PHP 8.6 |
| --- | --- | --- | --- | --- | --- | --- |
| 7.2 | Yes | Yes | Yes | Yes | Yes | Yes |
| 7.1 | Yes | Yes | Yes | Yes | Yes | Yes |
| 7.0 | Yes | Yes | Yes | Yes | Yes | Yes |
| 6.9 | Yes | Yes | Yes | Yes | Yes | Yes |
| 6.8 | Yes | Yes | Yes | Yes | Yes | Yes |
| 6.7 | Yes | Yes | Yes | Yes | Yes | Yes |
| 6.6 | Yes | Yes | Yes | Yes | Yes | Yes |
| 6.5 | Yes | Yes | Yes | Yes | Yes | Yes |
| 6.4 | Yes | Yes | Yes | Yes | Yes | Yes |
| 6.3 | Yes | Yes | Yes | Yes | Yes | Yes |
| 6.2 | Yes | Yes | Yes | Yes | Yes | Yes |
| 6.1 | Yes | Yes | Yes | Yes | Yes | Yes |
| 6.0 and older | No | No | No | No | No | No |

- WordPress 6.0 and older can't be supported: the Query Loop block still shows posts, because the filter that hides them was added in 6.1. WordPress refuses to activate the plugin there.
- "Yes" is about the plugin. Older WordPress versions log many notices of their own on PHP 8.6.
- The development version of WordPress (7.3-alpha) also passed, on PHP 8.5.

## What it turns off

- Posts, categories, tags, and post formats: public pages, admin screens, menus, search results, and sitemaps
- Date and author archives, the posts page, and the author sitemap
- All feeds, including comment feeds
- Comments, trackbacks, and pingbacks
- `xmlrpc.php`, `wp-trackback.php`, `wp-links-opml.php`, `wp-mail.php`, and `wp-comments-post.php`
- The blogroll
- The blog's REST API routes, for visitors who are not logged in: posts, categories, tags, comments, and users (authors)
- Feed links in the page head, and author links, which point to the home page
- Attachment pages of images uploaded to a post, redirects from a post's old address, and embeds of the site's own posts
- Blog blocks and widgets, such as Latest Posts: the blocks print nothing, the widgets are removed
- Pings to other sites when a post is published

Pages, media, custom post types, editor notes, and the rest of the REST API keep working. Logged-in users keep the whole REST API, with their usual permissions. A home page that lists the latest posts stays up, but empty.

## Settings

Everything above is off by default. To keep one part, set its constant to `false` in `wp-config.php`:

```php
define( 'DISABLE_BLOG_DISABLE_COMMENTS', false );
define( 'DISABLE_BLOG_DISABLE_TAXONOMIES', false );
define( 'DISABLE_BLOG_DISABLE_AUTHORS', false );
```

| Constant | Set to `false` to keep | Still off |
| --- | --- | --- |
| `DISABLE_BLOG_DISABLE_COMMENTS` | Comments on pages and custom post types, such as WooCommerce reviews | Comments on posts, trackbacks, and pingbacks |
| `DISABLE_BLOG_DISABLE_TAXONOMIES` | Categories and tags for custom post types: screens, archives, and sitemaps | Posts in those archives, and post formats |
| `DISABLE_BLOG_DISABLE_AUTHORS` | Author pages, listing public custom post types, and the author sitemap | Posts on those pages |

Each one also opens its REST API routes to visitors again. For authors, that includes the list of users, which can show login names.

Posts, feeds, and XML-RPC have no setting. They are always off.

## Before using it on a site

- Anything that reads posts, categories, tags, comments, or users through the REST API as a visitor would stop working.
- Apps that connect through XML-RPC would stop working.
- WooCommerce reviews are comments, so they close unless comments are kept.
- Custom post types that use categories or tags lose them unless taxonomies are kept.
- An RSS block that reads the site's own feed can show old titles for up to 12 hours, until its cache expires.

## Support & Contributing

### Issues
If you encounter any bugs or have feature requests, please submit them via the [GitHub Issues tracker](https://github.com/neojp/disable-blog/issues).

### Contributing
Contributions are always welcome! Whether it's a bug fix, documentation improvement, or a new feature, feel free to submit a pull request on [GitHub](https://github.com/neojp/disable-blog/).

[Development](docs/development.md) covers the code and the tests.

### Donations
If this plugin has helped you save time or improved your workflow, consider supporting its development:
[https://ko-fi.com/neojp](https://ko-fi.com/neojp)

## Changelog

Each version and its changes are in the [releases](https://github.com/neojp/disable-blog/releases).

## Author

This plugin is developed and maintained by **Joan Piedra** ([@neojp](https://profiles.wordpress.org/neojp/)). You can find more of my work at [joan.dev](https://joan.dev/)

## Sponsored by

[<img src="https://raw.githubusercontent.com/neojp/disable-blog/main/.wordpress-org/icon-256x256.png" alt="256bits" width="128" height="128">](https://256bits.dev/)

This plugin is proudly maintained and sponsored by [256bits.dev](https://256bits.dev/)

## License

[GPLv2 or later](https://www.gnu.org/licenses/gpl-2.0.html)
