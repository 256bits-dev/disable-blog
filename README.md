# 256bits Disable Blog

Turns off the WordPress blog. No settings screen, nothing written to the database. Deactivate it and everything comes back. PHP 8.1 or later.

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

1. Copy this folder to `wp-content/plugins/256bits-disable-blog/`.
2. Activate **256bits Disable Blog**.
3. Clear the page cache, if the site has one. Old blog pages can stay there.

## What it turns off

- Posts, categories, tags, and post formats: public pages, admin screens, menus, search results, and sitemaps
- Date and author archives, the posts page, and the author sitemap
- All feeds, including comment feeds
- Comments, trackbacks, and pingbacks
- `xmlrpc.php`, `wp-trackback.php`, `wp-links-opml.php`, `wp-mail.php`, and `wp-comments-post.php`
- The blogroll
- The blog's REST API routes, for visitors who are not logged in: posts, categories, tags, comments, and users (authors)
- Feed links in the page head, and author links in embed data
- Blog blocks and widgets, such as Latest Posts: the blocks print nothing, the widgets are removed
- Pings to other sites when a post is published

Pages, media, custom post types, editor notes, and the rest of the REST API keep working. Logged-in users keep the whole REST API, with their usual permissions. A home page that lists the latest posts stays up, but empty.

## Before using it on a site

- Anything that reads posts, categories, tags, comments, or users through the REST API as a visitor would stop working.
- Apps that connect through XML-RPC would stop working.
- Custom post types that use categories or tags lose those screens.

[Development](docs/development.md) covers the code and the tests.
