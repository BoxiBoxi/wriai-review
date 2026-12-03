<?php
/**
 * Title: Trang chủ: bài nổi bật
 * Slug: wriai-review/home-featured
 * Categories: wriai-review
 * Viewport width: 1280
 *
 * @package wriai-review
 */

?>
<!-- wp:group {"align":"full","className":"wrv-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull wrv-hero has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:query {"queryId":21,"query":{"perPage":1,"pages":1,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"wrv-hero-main"} -->
<div class="wp-block-query wrv-hero-main"><!-- wp:post-template -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10"} /-->

<!-- wp:post-terms {"term":"category","className":"wrv-card-cat"} /-->

<!-- wp:post-title {"level":2,"isLink":true,"className":"wrv-hero-title"} /-->

<!-- wp:post-excerpt {"excerptLength":30} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:paragraph {"className":"wrv-eyebrow"} -->
<p class="wrv-eyebrow">Mới cập nhật</p>
<!-- /wp:paragraph -->

<!-- wp:query {"queryId":22,"query":{"perPage":4,"pages":1,"offset":1,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"wrv-hero-list"} -->
<div class="wp-block-query wrv-hero-list"><!-- wp:post-template -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1"} /-->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-terms {"term":"category","className":"wrv-card-cat"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"wrv-card-title"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
