<?php
/**
 * Title: Trang chủ: bài mới
 * Slug: wriai-review/home-latest
 * Categories: wriai-review
 * Viewport width: 1280
 *
 * @package wriai-review
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","className":"wrv-section-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide wrv-section-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"wrv-eyebrow"} -->
<p class="wrv-eyebrow">Review & so sánh</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Bài viết mới</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ); ?>">Xem tất cả</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":23,"query":{"perPage":6,"pages":1,"offset":5,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide","className":"wrv-loop"} -->
<div class="wp-block-query alignwide wrv-loop"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2"} /-->

<!-- wp:post-terms {"term":"category","className":"wrv-card-cat"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"wrv-card-title"} /-->

<!-- wp:post-excerpt {"excerptLength":18,"className":"wrv-card-excerpt"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
