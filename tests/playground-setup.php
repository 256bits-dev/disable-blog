<?php
// Fills a Playground site with blog content in every place it could show up. Used by blueprint.json.

require '/wordpress/wp-load.php';

global $wpdb, $wp_rewrite;

$add = static fn( array $post ): int => wp_insert_post( wp_slash( $post + array( 'post_status' => 'publish', 'post_author' => 1 ) ) );

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', 2 );
$wp_rewrite->set_permalink_structure( '/%postname%/' );

// A post that was renamed, and an image attached to it.
update_post_meta( 1, '_wp_old_slug', 'old-hello' );
wp_insert_attachment( array( 'post_title' => 'Image', 'post_name' => 'attached-image', 'post_mime_type' => 'image/png', 'post_status' => 'inherit' ), '2020/01/image.png', 1 );

$blocks = '<!-- wp:latest-posts /--><!-- wp:latest-comments /--><!-- wp:avatar {"userId":1,"isLink":true} /-->'
	. '<!-- wp:query {"query":{"perPage":3,"postType":"post","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title /--><!-- /wp:post-template --></div><!-- /wp:query -->';
$add( array( 'post_type' => 'page', 'post_title' => 'Blocks', 'post_name' => 'blocks', 'post_content' => $blocks ) );

// A page with a comment from before the plugin.
$commented = $add( array( 'post_type' => 'page', 'post_title' => 'Commented', 'post_name' => 'commented', 'post_content' => '<!-- wp:comments --><div class="wp-block-comments"><!-- wp:comment-template --><!-- wp:comment-content /--><!-- /wp:comment-template --></div><!-- /wp:comments -->' ) );
$wpdb->insert( $wpdb->comments, array( 'comment_post_ID' => $commented, 'comment_author' => 'Commenter', 'comment_content' => 'Hello world comment', 'comment_approved' => '1', 'comment_date' => '2020-01-01 00:00:00', 'comment_date_gmt' => '2020-01-01 00:00:00' ) );
$wpdb->update( $wpdb->posts, array( 'comment_count' => 1, 'comment_status' => 'open' ), array( 'ID' => $commented ) );

// A page with a cached embed of the post.
$url      = home_url( '/hello-world/' );
$embedder = $add( array( 'post_type' => 'page', 'post_title' => 'Embed', 'post_name' => 'embedder', 'post_content' => "[embed]{$url}[/embed]" ) );
$key      = md5( $url . serialize( wp_embed_defaults( $url ) ) );
update_post_meta( $embedder, "_oembed_$key", '<blockquote>Hello world embed</blockquote>' );
update_post_meta( $embedder, "_oembed_time_$key", time() );

flush_rewrite_rules();

// Made last, so the site is ready once this page answers.
$add( array( 'post_type' => 'page', 'post_title' => 'Ready', 'post_name' => 'ready', 'post_content' => 'version-' . get_bloginfo( 'version' ) ) );
