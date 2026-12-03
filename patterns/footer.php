<?php
/**
 * Title: Chân trang
 * Slug: wriai-review/footer
 * Categories: wriai-review
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package wriai-review
 */

$wrv_cats  = get_categories( array( 'hide_empty' => true, 'hierarchical' => false, 'orderby' => 'count', 'order' => 'DESC', 'number' => 6, 'exclude' => array( (int) get_option( 'default_category' ) ) ) );
$wrv_pages = array();
foreach ( array( 'gioi-thieu' => 'Giới thiệu', 'cach-danh-gia' => 'Cách chúng tôi đánh giá', 'chinh-sach-affiliate' => 'Chính sách tiếp thị liên kết', 'lien-he' => 'Liên hệ' ) as $wrv_slug => $wrv_label ) {
	$wrv_p = get_page_by_path( $wrv_slug );
	if ( $wrv_p && 'publish' === $wrv_p->post_status ) {
		$wrv_pages[] = array( $wrv_label, get_permalink( $wrv_p ) );
	}
}
$wrv_credit = wriai_review_credit();
?>
<!-- wp:group {"tagName":"footer","align":"full","className":"wrv-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}},"backgroundColor":"dark","textColor":"base","layout":{"type":"constrained"}} -->
<footer class="wp-block-group alignfull wrv-footer has-base-color has-dark-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:site-title {"level":0} /-->

<!-- wp:site-tagline /-->

<!-- wp:paragraph {"className":"wrv-footer-note"} -->
<p class="wrv-footer-note">Một số liên kết trên site là liên kết tiếp thị. Chúng tôi có thể nhận hoa hồng khi bạn mua qua liên kết, không làm thay đổi giá bạn trả và không ảnh hưởng tới điểm đánh giá.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Chuyên mục</h4>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><?php foreach ( $wrv_cats as $wrv_c ) : ?><!-- wp:list-item -->
<li><a href="<?php echo esc_url( get_category_link( $wrv_c ) ); ?>"><?php echo esc_html( $wrv_c->name ); ?></a></li>
<!-- /wp:list-item -->

<?php endforeach; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Thông tin</h4>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><?php foreach ( $wrv_pages as $wrv_p ) : ?><!-- wp:list-item -->
<li><a href="<?php echo esc_url( $wrv_p[1] ); ?>"><?php echo esc_html( $wrv_p[0] ); ?></a></li>
<!-- /wp:list-item -->

<?php endforeach; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"wrv-footer-bottom","style":{"spacing":{"padding":{"top":"18px","bottom":"18px"},"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide wrv-footer-bottom" style="margin-top:var(--wp--preset--spacing--50);padding-top:18px;padding-bottom:18px"><!-- wp:paragraph -->
<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ); ?></p>
<!-- /wp:paragraph -->
<?php if ( $wrv_credit ) : ?>

<!-- wp:paragraph {"className":"wrv-credit"} -->
<p class="wrv-credit"><?php echo wp_kses( $wrv_credit, array( 'a' => array( 'href' => array(), 'rel' => array() ) ) ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?></div>
<!-- /wp:group --></footer>
<!-- /wp:group -->
