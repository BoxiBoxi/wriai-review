<?php
/**
 * Title: Đầu trang
 * Slug: wriai-review/header
 * Categories: wriai-review
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * Menu tự dựng từ chuyên mục: chuyên mục cha có chuyên mục con thành mega menu (class wrv-mega: cột chuyên mục
 * con + bài nổi bật có ảnh), chuyên mục không có con thành link thường. "Trang chủ" có menu con các kiểu trang chủ (nếu có trang dùng template trang chủ
 * khác), các trang thông tin gom vào dropdown "Thông tin", "Liên hệ" để riêng.
 * Sửa menu trong Site Editor vẫn giữ được: thêm class "wrv-mega" (Nâng cao → CSS class) cho mục có menu con bất kỳ.
 *
 * @package wriai-review
 */

$wrv_nav  = static function ( $block, $attrs, $inner = '' ) {
	$json = wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	return '' === $inner ? "<!-- wp:$block $json /-->\n" : "<!-- wp:$block $json -->\n$inner<!-- /wp:$block -->\n";
};
$wrv_link = static function ( $term ) {
	return array( 'label' => $term->name, 'url' => get_category_link( $term ), 'kind' => 'taxonomy', 'type' => 'category', 'id' => $term->term_id );
};

// Chuyên mục gốc, xếp theo tổng số bài (tính cả chuyên mục con).
$wrv_all   = get_categories( array( 'hide_empty' => false, 'exclude' => array( (int) get_option( 'default_category' ) ) ) );
$wrv_kids  = array();
$wrv_roots = array();
foreach ( $wrv_all as $wrv_t ) {
	if ( $wrv_t->parent ) {
		$wrv_kids[ $wrv_t->parent ][] = $wrv_t;
	} else {
		$wrv_roots[] = $wrv_t;
	}
}
$wrv_total = static function ( $t ) use ( &$wrv_total, $wrv_kids ) {
	$n = (int) $t->count;
	foreach ( isset( $wrv_kids[ $t->term_id ] ) ? $wrv_kids[ $t->term_id ] : array() as $k ) {
		$n += $wrv_total( $k );
	}
	return $n;
};
$wrv_roots = array_values( array_filter( $wrv_roots, static function ( $t ) use ( $wrv_total ) {
	return $wrv_total( $t ) > 0;
} ) );
usort( $wrv_roots, static function ( $a, $b ) use ( $wrv_total, $wrv_kids ) {
	// Mục có menu con lên trước, rồi theo số bài.
	$ka = isset( $wrv_kids[ $a->term_id ] ) ? 1 : 0;
	$kb = isset( $wrv_kids[ $b->term_id ] ) ? 1 : 0;
	return $kb <=> $ka ?: $wrv_total( $b ) <=> $wrv_total( $a );
} );

// "Trang chủ": nếu có trang dùng template trang chủ khác (So sánh & deal, Blog tối giản) thì thành menu con.
$wrv_home_pages = get_posts(
	array(
		'post_type'   => 'page',
		'numberposts' => 4,
		'orderby'     => 'menu_order title',
		'order'       => 'ASC',
		'meta_query'  => array( array( 'key' => '_wp_page_template', 'value' => array( 'home-deals', 'home-minimal' ), 'compare' => 'IN' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		'exclude'     => array( (int) get_option( 'page_on_front' ) ),
	)
);
usort( $wrv_home_pages, static function ( $a, $b ) {
	return strcmp( get_page_template_slug( $a ), get_page_template_slug( $b ) ); // home-deals trước home-minimal.
} );
$wrv_home = array( 'label' => __( 'Trang chủ', 'wriai-review' ), 'url' => home_url( '/' ), 'kind' => 'custom' );
if ( $wrv_home_pages ) {
	$wrv_sub = $wrv_nav( 'navigation-link', array( 'label' => __( 'Kiểu Tạp chí', 'wriai-review' ), 'url' => home_url( '/' ), 'kind' => 'custom' ) );
	foreach ( $wrv_home_pages as $wrv_p ) {
		$wrv_sub .= $wrv_nav( 'navigation-link', array( 'label' => preg_replace( '/^Trang chủ:\s*/u', 'Kiểu ', get_the_title( $wrv_p ) ), 'url' => get_permalink( $wrv_p ), 'kind' => 'post-type', 'type' => 'page', 'id' => $wrv_p->ID ) );
	}
	$wrv_items = $wrv_nav( 'navigation-submenu', $wrv_home, $wrv_sub );
} else {
	$wrv_items = $wrv_nav( 'navigation-link', $wrv_home );
}

foreach ( array_slice( $wrv_roots, 0, 3 ) as $wrv_r ) {
	$wrv_children = array_filter( isset( $wrv_kids[ $wrv_r->term_id ] ) ? $wrv_kids[ $wrv_r->term_id ] : array(), static function ( $k ) use ( $wrv_total ) {
		return $wrv_total( $k ) > 0;
	} );
	if ( ! $wrv_children ) {
		$wrv_items .= $wrv_nav( 'navigation-link', $wrv_link( $wrv_r ) );
		continue;
	}
	$wrv_sub = '';
	foreach ( $wrv_children as $wrv_k ) {
		$wrv_sub .= $wrv_nav( 'navigation-link', $wrv_link( $wrv_k ) );
	}
	$wrv_items .= $wrv_nav( 'navigation-submenu', $wrv_link( $wrv_r ) + array( 'className' => 'wrv-mega' ), $wrv_sub );
}

// Dropdown thường: các trang thông tin có trên site. "Liên hệ" để riêng ở cuối menu.
$wrv_info = '';
$wrv_info_url = '';
foreach ( array( 'cach-danh-gia', 'gioi-thieu', 'chinh-sach-affiliate' ) as $wrv_slug ) {
	$wrv_p = get_page_by_path( $wrv_slug );
	if ( $wrv_p && 'publish' === $wrv_p->post_status ) {
		$wrv_info_url = $wrv_info_url ? $wrv_info_url : get_permalink( $wrv_p );
		$wrv_info .= $wrv_nav( 'navigation-link', array( 'label' => get_the_title( $wrv_p ), 'url' => get_permalink( $wrv_p ), 'kind' => 'post-type', 'type' => 'page', 'id' => $wrv_p->ID ) );
	}
}
if ( $wrv_info ) {
	$wrv_items .= $wrv_nav( 'navigation-submenu', array( 'label' => __( 'Thông tin', 'wriai-review' ), 'url' => $wrv_info_url ), $wrv_info );
}
$wrv_contact = get_page_by_path( 'lien-he' );
if ( $wrv_contact && 'publish' === $wrv_contact->post_status ) {
	$wrv_items .= $wrv_nav( 'navigation-link', array( 'label' => get_the_title( $wrv_contact ), 'url' => get_permalink( $wrv_contact ), 'kind' => 'post-type', 'type' => 'page', 'id' => $wrv_contact->ID ) );
}
?>
<!-- wp:group {"tagName":"header","align":"full","className":"wrv-header","style":{"spacing":{"padding":{"top":"14px","bottom":"14px"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<header class="wp-block-group alignfull wrv-header has-base-background-color has-background" style="padding-top:14px;padding-bottom:14px"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"},"style":{"spacing":{"blockGap":"28px"}}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":36,"shouldSyncIcon":true} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"},"style":{"spacing":{"blockGap":"18px"}}} -->
<div class="wp-block-group"><!-- wp:navigation {"overlayMenu":"mobile","className":"wrv-nav","layout":{"type":"flex","justifyContent":"right"},"style":{"spacing":{"blockGap":"30px"}}} -->
<?php echo $wrv_items; // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, giá trị đã qua wp_json_encode. ?>
<!-- /wp:navigation -->

<!-- wp:search {"label":"Tìm kiếm","showLabel":false,"placeholder":"Tìm sản phẩm, bài review…","buttonText":"Tìm","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true,"className":"wrv-search"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></header>
<!-- /wp:group -->
