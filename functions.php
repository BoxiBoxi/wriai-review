<?php
/**
 * Wriai Review – functions.
 *
 * Các khối động dùng "slot": một khối Nhóm có class wrv-slot--<tên> đặt trong template, được thay bằng
 * HTML lúc hiển thị (khi đã biết bài đang xem). Kéo khối đó đi chỗ khác trong Site Editor để đổi vị trí.
 *
 * @package wriai-review
 */

defined( 'ABSPATH' ) || exit;

define( 'WRIAI_REVIEW_VERSION', '0.1.3' );

/**
 * Hỗ trợ theme.
 */
function wriai_review_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	load_theme_textdomain( 'wriai-review', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'wriai_review_setup' );

/**
 * CSS + JS nhỏ (chép link, chia sẻ Zalo). Font nằm trong theme, WordPress tự in @font-face.
 */
function wriai_review_enqueue() {
	wp_enqueue_style( 'wriai-review', get_theme_file_uri( 'assets/css/theme.css' ), array(), WRIAI_REVIEW_VERSION . '.' . filemtime( get_theme_file_path( 'assets/css/theme.css' ) ) ); // Đổi URL mỗi lần sửa CSS để CDN không giữ bản cũ.
	if ( is_singular( 'post' ) ) {
		wp_register_script( 'wriai-review-share', '', array(), WRIAI_REVIEW_VERSION, true );
		wp_enqueue_script( 'wriai-review-share' );
		wp_add_inline_script(
			'wriai-review-share',
			"document.addEventListener('click',function(e){var b=e.target.closest('[data-wrv-share]');if(!b)return;var box=b.closest('.wrv-share'),url=box.getAttribute('data-url'),title=box.getAttribute('data-title'),kind=b.getAttribute('data-wrv-share'),msg=box.querySelector('.wrv-share-msg');function say(t){if(msg){msg.textContent=t;setTimeout(function(){msg.textContent='';},4000);}}function copy(){return navigator.clipboard?navigator.clipboard.writeText(url):Promise.reject();}if(kind==='copy'){e.preventDefault();copy().then(function(){say(box.getAttribute('data-copied'));});}else if(kind==='zalo'){e.preventDefault();if(navigator.share){navigator.share({title:title,url:url}).catch(function(){});}else{copy().then(function(){say(box.getAttribute('data-zalo'));}).finally(function(){window.open('https://chat.zalo.me/','_blank','noopener');});}}});"
		);
	}
}
add_action( 'wp_enqueue_scripts', 'wriai_review_enqueue' );

require_once get_theme_file_path( 'inc/slot-block.php' );

/**
 * Nhóm pattern.
 */
function wriai_review_pattern_categories() {
	register_block_pattern_category( 'wriai-review', array( 'label' => __( 'Wriai Review: trang', 'wriai-review' ) ) );
	register_block_pattern_category( 'wriai-review-content', array( 'label' => __( 'Wriai Review: trong bài viết', 'wriai-review' ) ) );
}
add_action( 'init', 'wriai_review_pattern_categories' );

/* ---------------------------------------------------------------------------
 * Tiện ích
 * ------------------------------------------------------------------------ */

/**
 * URL ảnh mẫu trong theme.
 *
 * @param string $slot Tên ảnh, ví dụ robot-a.
 */
function wriai_review_img( $slot ) {
	return esc_url( get_theme_file_uri( 'assets/images/rv-' . sanitize_file_name( $slot ) . '.jpg' ) );
}

/**
 * Điểm đánh giá (0–10) của bài: từ Wriai Toolkit nếu có, không thì đọc meta wriai_rating.
 *
 * @param int $post_id Bài.
 * @return float|null
 */
function wriai_review_rating( $post_id ) {
	if ( function_exists( 'wriai_toolkit_rating' ) ) {
		return wriai_toolkit_rating( $post_id );
	}
	$raw = get_post_meta( (int) $post_id, 'wriai_rating', true );
	return '' === $raw ? null : max( 0, min( 10, round( (float) $raw, 1 ) ) );
}

/**
 * Nhãn chữ theo điểm.
 *
 * @param float $score Điểm.
 */
function wriai_review_score_label( $score ) {
	if ( $score >= 9 ) {
		return __( 'Xuất sắc', 'wriai-review' );
	}
	if ( $score >= 8 ) {
		return __( 'Rất tốt', 'wriai-review' );
	}
	if ( $score >= 7 ) {
		return __( 'Tốt', 'wriai-review' );
	}
	return __( 'Tạm ổn', 'wriai-review' );
}

/**
 * Định dạng điểm kiểu Việt Nam (8,7).
 *
 * @param float $score Điểm.
 */
function wriai_review_format_score( $score ) {
	return number_format( (float) $score, 1, ',', '.' );
}

/**
 * Id cho tiêu đề (dùng chung cho mục lục và nội dung bài).
 *
 * @param string $text Chữ tiêu đề.
 * @param array  $used Id đã dùng (tham chiếu).
 */
function wriai_review_heading_id( $text, &$used ) {
	$id = sanitize_title( remove_accents( wp_strip_all_tags( html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) ) ) );
	$id = $id ? $id : 'muc';
	$base = $id;
	$n    = 2;
	while ( isset( $used[ $id ] ) ) {
		$id = $base . '-' . $n++;
	}
	$used[ $id ] = true;
	return $id;
}

/**
 * Gắn id cho H2/H3 trong bài để mục lục nhảy tới được.
 *
 * @param string $content Nội dung bài.
 */
function wriai_review_heading_anchors( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() ) {
		return $content;
	}
	$used = array();
	return preg_replace_callback(
		'#<h([23])([^>]*)>(.*?)</h\1>#is',
		static function ( $m ) use ( &$used ) {
			if ( false !== stripos( $m[2], ' id=' ) ) {
				return $m[0];
			}
			return '<h' . $m[1] . $m[2] . ' id="' . esc_attr( wriai_review_heading_id( $m[3], $used ) ) . '">' . $m[3] . '</h' . $m[1] . '>';
		},
		$content
	);
}
add_filter( 'the_content', 'wriai_review_heading_anchors', 30 );

/**
 * Danh sách tiêu đề H2/H3 của bài (đọc từ nội dung gốc, cùng cách tạo id với bài).
 *
 * @param int $post_id Bài.
 */
function wriai_review_headings( $post_id ) {
	$html = (string) get_post_field( 'post_content', $post_id );
	if ( ! preg_match_all( '#<h([23])([^>]*)>(.*?)</h\1>#is', $html, $m, PREG_SET_ORDER ) ) {
		return array();
	}
	$used = array();
	$out  = array();
	foreach ( $m as $h ) {
		$text  = trim( wp_strip_all_tags( $h[3] ) );
		$out[] = array(
			'level' => (int) $h[1],
			'text'  => $text,
			'id'    => wriai_review_heading_id( $h[3], $used ),
		);
	}
	return $out;
}

/**
 * Thẻ bài viết nhỏ (dùng cho Top điểm cao, bài liên quan).
 *
 * @param WP_Post $p     Bài.
 * @param string  $class Class thêm.
 */
function wriai_review_card( $p, $class = '' ) {
	$score = wriai_review_rating( $p->ID );
	$cats  = get_the_category( $p->ID );
	$img   = get_the_post_thumbnail( $p->ID, 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) );
	ob_start();
	?>
	<article class="wrv-card <?php echo esc_attr( $class ); ?>">
		<a class="wrv-card-media" href="<?php echo esc_url( get_permalink( $p ) ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( null !== $score ) : ?>
				<span class="wrv-score-badge"><?php echo esc_html( wriai_review_format_score( $score ) ); ?></span>
			<?php endif; ?>
		</a>
		<?php if ( $cats ) : ?>
			<a class="wrv-card-cat" href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a>
		<?php endif; ?>
		<h3 class="wrv-card-title"><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
	</article>
	<?php
	return (string) ob_get_clean();
}

/* ---------------------------------------------------------------------------
 * Slot: khối Nhóm có class wrv-slot--<tên> được thay bằng HTML lúc hiển thị
 * ------------------------------------------------------------------------ */

/**
 * Thay slot.
 *
 * @param string $content Nội dung khối.
 * @param array  $block   Dữ liệu khối.
 */
function wriai_review_render_slot( $content, $block ) {
	if ( 'core/group' !== $block['blockName'] || empty( $block['attrs']['className'] ) || ! preg_match( '/\bwrv-slot--([a-z-]+)/', $block['attrs']['className'], $m ) ) {
		return $content;
	}
	$fn = 'wriai_review_slot_' . str_replace( '-', '_', $m[1] );
	return function_exists( $fn ) ? (string) call_user_func( $fn ) : '';
}
add_filter( 'render_block', 'wriai_review_render_slot', 10, 2 );

/**
 * Slot: mục lục (từ 3 tiêu đề trở lên).
 */
function wriai_review_slot_toc() {
	if ( ! is_singular() ) {
		return '';
	}
	$items = array_values(
		array_filter(
			wriai_review_headings( get_the_ID() ),
			static function ( $h ) {
				return 2 === $h['level'];
			}
		)
	);
	if ( count( $items ) < 3 ) {
		return '';
	}
	$html = '';
	foreach ( $items as $h ) {
		$html .= '<li class="is-h' . (int) $h['level'] . '"><a href="#' . esc_attr( $h['id'] ) . '">' . esc_html( $h['text'] ) . '</a></li>';
	}
	return '<details class="wrv-toc" open><summary>' . esc_html__( 'Mục lục', 'wriai-review' ) . '</summary><ul>' . $html . '</ul></details>';
}

/**
 * Slot: điểm đánh giá ở đầu bài.
 */
function wriai_review_slot_rating() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$id    = get_the_ID();
	$score = wriai_review_rating( $id );
	if ( null === $score ) {
		return '';
	}
	$item    = (string) get_post_meta( $id, 'wriai_review_item', true );
	$verdict = (string) get_post_meta( $id, 'wriai_review_verdict', true );
	ob_start();
	?>
	<div class="wrv-rating">
		<div class="wrv-rating-score" style="--wrv-score:<?php echo esc_attr( (string) ( $score * 10 ) ); ?>">
			<strong><?php echo esc_html( wriai_review_format_score( $score ) ); ?></strong><span>/10</span>
		</div>
		<div class="wrv-rating-text">
			<p class="wrv-rating-label"><?php echo esc_html( wriai_review_score_label( $score ) ); ?><?php echo $item ? ' · ' . esc_html( $item ) : ''; ?></p>
			<?php if ( $verdict ) : ?>
				<p class="wrv-rating-verdict"><?php echo esc_html( $verdict ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Slot: hộp tác giả (tốt cho E-E-A-T).
 */
function wriai_review_slot_author() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$uid  = (int) get_post_field( 'post_author', get_the_ID() );
	$bio  = get_the_author_meta( 'description', $uid );
	$name = get_the_author_meta( 'display_name', $uid );
	ob_start();
	?>
	<div class="wrv-author">
		<?php echo get_avatar( $uid, 72, '', $name ); ?>
		<div>
			<p class="wrv-author-kicker"><?php esc_html_e( 'Người viết', 'wriai-review' ); ?></p>
			<p class="wrv-author-name"><a href="<?php echo esc_url( get_author_posts_url( $uid ) ); ?>"><?php echo esc_html( $name ); ?></a></p>
			<p class="wrv-author-bio"><?php echo esc_html( $bio ? $bio : __( 'Biên tập viên đánh giá sản phẩm. Mọi sản phẩm đều được dùng thử và so sánh trước khi viết.', 'wriai-review' ) ); ?></p>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Slot: chia sẻ (Zalo dùng bảng chia sẻ của điện thoại; máy tính chép link rồi mở Zalo Web).
 */
function wriai_review_slot_share() {
	if ( ! is_singular() ) {
		return '';
	}
	$url   = get_permalink();
	$title = wp_strip_all_tags( get_the_title() );
	$u     = rawurlencode( $url );
	ob_start();
	?>
	<div class="wrv-share" data-url="<?php echo esc_url( $url ); ?>" data-title="<?php echo esc_attr( $title ); ?>" data-copied="<?php esc_attr_e( 'Đã chép link bài viết', 'wriai-review' ); ?>" data-zalo="<?php esc_attr_e( 'Đã chép link, dán vào Zalo để gửi', 'wriai-review' ); ?>">
		<span class="wrv-share-label"><?php esc_html_e( 'Chia sẻ', 'wriai-review' ); ?></span>
		<a class="wrv-share-btn is-zalo" href="https://chat.zalo.me/" data-wrv-share="zalo" target="_blank" rel="noopener">Zalo</a>
		<a class="wrv-share-btn is-facebook" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $u ); ?>" target="_blank" rel="noopener">Facebook</a>
		<a class="wrv-share-btn is-x" href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . $u . '&text=' . rawurlencode( $title ) ); ?>" target="_blank" rel="noopener">X</a>
		<button type="button" class="wrv-share-btn is-copy" data-wrv-share="copy"><?php esc_html_e( 'Chép link', 'wriai-review' ); ?></button>
		<span class="wrv-share-msg" role="status" aria-live="polite"></span>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Bài liên quan của bài đang xem: cùng chuyên mục trước, thiếu thì lấy bài mới nhất. 4 bài đầu cho cột phải,
 * các bài sau cho khối cuối bài để hai nơi không lặp nhau.
 *
 * @param int $id Bài đang xem.
 */
function wriai_review_related_posts( $id ) {
	static $cache = array();
	if ( isset( $cache[ $id ] ) ) {
		return $cache[ $id ];
	}
	$posts = get_posts(
		array(
			'numberposts'  => 7,
			'post__not_in' => array( $id ),
			'category__in' => wp_get_post_categories( $id ),
		)
	);
	if ( count( $posts ) < 7 ) {
		$posts = array_merge( $posts, get_posts( array( 'numberposts' => 7 - count( $posts ), 'post__not_in' => array_merge( array( $id ), wp_list_pluck( $posts, 'ID' ) ) ) ) );
	}
	$cache[ $id ] = $posts;
	return $posts;
}

/**
 * Danh sách gọn (ảnh nhỏ + tiêu đề + điểm) cho cột phải.
 *
 * @param WP_Post[] $posts Bài.
 * @param string    $tag   ol hoặc ul.
 */
function wriai_review_mini_list( $posts, $tag = 'ol' ) {
	$html = '';
	foreach ( $posts as $p ) {
		$score = wriai_review_rating( $p->ID );
		$html .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . get_the_post_thumbnail( $p->ID, 'thumbnail', array( 'loading' => 'lazy', 'alt' => '' ) ) . '<span>' . esc_html( get_the_title( $p ) ) . '</span>' . ( null !== $score ? '<b>' . esc_html( wriai_review_format_score( $score ) ) . '</b>' : '' ) . '</a></li>';
	}
	return '<' . $tag . ' class="wrv-mini' . ( 'ul' === $tag ? ' is-plain' : '' ) . '">' . $html . '</' . $tag . '>';
}

/**
 * Slot: bài liên quan cuối bài.
 */
function wriai_review_slot_related() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$all   = wriai_review_related_posts( get_the_ID() );
	$posts = array_slice( $all, 4, 3 );
	if ( count( $posts ) < 3 ) {
		$posts = array_slice( $all, 0, 3 );
	}
	if ( ! $posts ) {
		return '';
	}
	$cards = '';
	foreach ( $posts as $p ) {
		$cards .= wriai_review_card( $p );
	}
	return '<section class="wrv-related alignwide"><h2 class="wrv-section-title">' . esc_html__( 'Có thể bạn quan tâm', 'wriai-review' ) . '</h2><div class="wrv-grid wrv-grid--3">' . $cards . '</div></section>';
}

/**
 * Slot: bài liên quan (cột phải).
 */
function wriai_review_slot_side_related() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$posts = array_slice( wriai_review_related_posts( get_the_ID() ), 0, 4 );
	if ( ! $posts ) {
		return '';
	}
	return '<div class="wrv-side-box"><p class="wrv-side-title">' . esc_html__( 'Bài liên quan', 'wriai-review' ) . '</p>' . wriai_review_mini_list( $posts, 'ul' ) . '</div>';
}

/**
 * Slot: banner quảng bá ở cột phải.
 *
 * Sửa trong Giao diện → Trình chỉnh sửa → Patterns: pattern đồng bộ có slug "banner-cot-phai" ("Banner cột phải"),
 * chèn ảnh, nút, link affiliate tuỳ ý. Chưa có pattern đó thì theme tự hiện "Lựa chọn của biên tập":
 * bài được ghim, không có thì bài điểm cao nhất.
 */
function wriai_review_slot_promo() {
	$slug  = (string) apply_filters( 'wriai_review_banner_slug', 'banner-cot-phai' );
	$block = $slug ? get_posts( array( 'post_type' => 'wp_block', 'name' => $slug, 'post_status' => 'publish', 'numberposts' => 1 ) ) : array();
	if ( $block ) {
		return '<div class="wrv-promo">' . do_blocks( $block[0]->post_content ) . '</div>';
	}

	$exclude = is_singular() ? get_the_ID() : 0;
	$sticky  = array_diff( array_map( 'intval', (array) get_option( 'sticky_posts', array() ) ), array( $exclude ) );
	$pick    = $sticky ? get_posts( array( 'post__in' => $sticky, 'numberposts' => 1, 'ignore_sticky_posts' => true ) ) : array();
	if ( ! $pick ) {
		$pick = array_values(
			array_filter(
				wriai_review_top_posts( 2 ),
				static function ( $p ) use ( $exclude ) {
					return $p->ID !== $exclude;
				}
			)
		);
	}
	if ( ! $pick ) {
		return '';
	}
	$p     = $pick[0];
	$score = wriai_review_rating( $p->ID );
	$img   = get_the_post_thumbnail_url( $p->ID, 'medium_large' );
	ob_start();
	?>
	<a class="wrv-promo wrv-pick" href="<?php echo esc_url( get_permalink( $p ) ); ?>"<?php echo $img ? ' style="--wrv-pick-img:url(' . esc_url( $img ) . ')"' : ''; ?>>
		<span class="wrv-pick-kicker"><?php esc_html_e( 'Lựa chọn của biên tập', 'wriai-review' ); ?></span>
		<?php if ( null !== $score ) : ?>
			<span class="wrv-pick-score"><?php echo esc_html( wriai_review_format_score( $score ) ); ?><small>/10</small></span>
		<?php endif; ?>
		<span class="wrv-pick-title"><?php echo esc_html( get_the_title( $p ) ); ?></span>
		<span class="wrv-pick-btn"><?php esc_html_e( 'Xem đánh giá', 'wriai-review' ); ?></span>
	</a>
	<?php
	return (string) ob_get_clean();
}

/**
 * Slot: bình luận mới (cột phải).
 */
function wriai_review_slot_recent_comments() {
	$comments = get_comments(
		array(
			'number'    => 4,
			'status'    => 'approve',
			'post_type' => 'post',
			'type'      => 'comment',
			'parent'    => 0,
		)
	);
	if ( ! $comments ) {
		return '';
	}
	$html = '';
	foreach ( $comments as $c ) {
		$text  = wp_trim_words( wp_strip_all_tags( $c->comment_content ), 16, '…' );
		$html .= '<li>' . get_avatar( $c, 36, '', '' ) . '<div><p class="wrv-cmt-meta"><strong>' . esc_html( $c->comment_author ) . '</strong> ' . esc_html__( 'trong', 'wriai-review' ) . ' <a href="' . esc_url( get_comment_link( $c ) ) . '">' . esc_html( get_the_title( (int) $c->comment_post_ID ) ) . '</a></p><p class="wrv-cmt-text">' . esc_html( $text ) . '</p></div></li>';
	}
	return '<div class="wrv-side-box"><p class="wrv-side-title">' . esc_html__( 'Bình luận mới', 'wriai-review' ) . '</p><ul class="wrv-cmts">' . $html . '</ul></div>';
}

/**
 * Slot: danh sách chuyên mục (cột phải).
 */
function wriai_review_slot_side_categories() {
	$cats = get_categories( array( 'hide_empty' => true, 'hierarchical' => false, 'orderby' => 'count', 'order' => 'DESC', 'number' => 8 ) );
	if ( ! $cats ) {
		return '';
	}
	$current = is_singular() ? wp_get_post_categories( get_the_ID() ) : array();
	$html    = '';
	foreach ( $cats as $c ) {
		$html .= '<li' . ( in_array( $c->term_id, $current, true ) ? ' class="is-current"' : '' ) . '><a href="' . esc_url( get_category_link( $c ) ) . '">' . esc_html( $c->name ) . '<span>' . (int) $c->count . '</span></a></li>';
	}
	return '<div class="wrv-side-box"><p class="wrv-side-title">' . esc_html__( 'Chuyên mục', 'wriai-review' ) . '</p><ul class="wrv-side-cats">' . $html . '</ul></div>';
}

/**
 * Bài có điểm cao nhất.
 *
 * @param int $n Số bài.
 */
function wriai_review_top_posts( $n ) {
	return get_posts(
		array(
			'numberposts' => $n,
			'meta_key'    => 'wriai_rating', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'     => array( 'meta_value_num' => 'DESC', 'date' => 'DESC' ),
		)
	);
}

/**
 * Slot: Top điểm cao (trang chủ).
 */
function wriai_review_slot_top_picks() {
	$posts = wriai_review_top_posts( 4 );
	if ( ! $posts ) {
		return '';
	}
	$cards = '';
	foreach ( $posts as $i => $p ) {
		$cards .= wriai_review_card( $p, 0 === $i ? 'is-first' : '' );
	}
	return '<div class="wrv-grid wrv-grid--4 alignwide">' . $cards . '</div>';
}

/**
 * Slot: Top điểm cao dạng danh sách gọn (cột phải bài viết).
 */
function wriai_review_slot_top_mini() {
	$exclude = is_singular() ? get_the_ID() : 0;
	$posts   = array_filter(
		wriai_review_top_posts( 6 ),
		static function ( $p ) use ( $exclude ) {
			return $p->ID !== $exclude;
		}
	);
	if ( ! $posts ) {
		return '';
	}
	return '<div class="wrv-side-box"><p class="wrv-side-title">' . esc_html__( 'Điểm cao nhất', 'wriai-review' ) . '</p>' . wriai_review_mini_list( array_slice( $posts, 0, 5 ) ) . '</div>';
}

/**
 * Slot: chuyên mục (trang chủ).
 */
function wriai_review_slot_categories() {
	$cats = get_categories( array( 'hide_empty' => true, 'hierarchical' => false, 'orderby' => 'count', 'order' => 'DESC', 'number' => 10, 'exclude' => array( (int) get_option( 'default_category' ) ) ) );
	if ( ! $cats ) {
		return '';
	}
	$html = '';
	foreach ( $cats as $c ) {
		$html .= '<a class="wrv-chip" href="' . esc_url( get_category_link( $c ) ) . '">' . esc_html( $c->name ) . ' <span>' . (int) $c->count . '</span></a>';
	}
	return '<div class="wrv-chips alignwide">' . $html . '</div>';
}

/**
 * Huy hiệu điểm trên ảnh bài viết trong vòng lặp (Query Loop).
 *
 * @param string   $content Nội dung khối.
 * @param array    $block   Dữ liệu khối.
 * @param WP_Block $instance Khối.
 */
function wriai_review_score_on_cards( $content, $block, $instance ) {
	if ( 'core/post-featured-image' !== $block['blockName'] || '' === trim( $content ) || empty( $instance->context['postId'] ) || is_singular() && (int) $instance->context['postId'] === get_queried_object_id() ) {
		return $content;
	}
	$score = wriai_review_rating( (int) $instance->context['postId'] );
	if ( null === $score ) {
		return $content;
	}
	$badge = '<span class="wrv-score-badge">' . esc_html( wriai_review_format_score( $score ) ) . '</span>';
	return preg_replace( '#</figure>\s*$#', $badge . '</figure>', $content, 1 );
}
add_filter( 'render_block', 'wriai_review_score_on_cards', 10, 3 );

/**
 * Dòng ghi công ở chân trang. Bỏ bằng: add_filter( 'wriai_review_credit', '__return_empty_string' ).
 */
function wriai_review_credit() {
	$html = sprintf(
		/* translators: 1: theme link, 2: Wriai link. */
		__( 'Giao diện %1$s · Nội dung viết cùng %2$s', 'wriai-review' ),
		'<a href="https://wriai.com/vi/wordpress-themes/wriai-review">Wriai Review</a>',
		'<a href="https://wriai.com/vi">Wriai</a>'
	);
	return (string) apply_filters( 'wriai_review_credit', $html );
}

/* ---------------------------------------------------------------------------
 * Bình luận: chữ tiếng Việt kể cả khi site để ngôn ngữ tiếng Anh
 * ------------------------------------------------------------------------ */

/**
 * Tiêu đề khung bình luận: "3 bình luận".
 *
 * @param string $content HTML khối.
 */
function wriai_review_comments_title( $content ) {
	$n = (int) get_comments_number();
	if ( ! $n ) {
		return '';
	}
	/* translators: %s: số bình luận. */
	$text = sprintf( _n( '%s bình luận', '%s bình luận', $n, 'wriai-review' ), number_format_i18n( $n ) );
	return (string) preg_replace( '#(<h[1-6][^>]*>).*?(</h[1-6]>)#s', '${1}' . esc_html( $text ) . '${2}', $content, 1 );
}
add_filter( 'render_block_core/comments-title', 'wriai_review_comments_title' );

/**
 * Nút trả lời.
 *
 * @param array $args Tham số.
 */
function wriai_review_reply_args( $args ) {
	$args['reply_text'] = __( 'Trả lời', 'wriai-review' );
	return $args;
}
add_filter( 'comment_reply_link_args', 'wriai_review_reply_args' );

/**
 * Form bình luận.
 *
 * @param array $d Mặc định.
 */
function wriai_review_comment_form( $d ) {
	$req                     = ' <span class="required">*</span>';
	$d['title_reply']        = __( 'Để lại bình luận', 'wriai-review' );
	/* translators: %s: tên người được trả lời. */
	$d['title_reply_to']     = __( 'Trả lời %s', 'wriai-review' );
	$d['cancel_reply_link']  = __( 'Huỷ', 'wriai-review' );
	$d['label_submit']       = __( 'Gửi bình luận', 'wriai-review' );
	$d['comment_notes_before'] = '<p class="comment-notes">' . esc_html__( 'Email của bạn sẽ không hiển thị công khai.', 'wriai-review' ) . '</p>';
	$d['comment_field']      = '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Bình luận', 'wriai-review' ) . $req . '</label><textarea id="comment" name="comment" rows="6" maxlength="65525" required></textarea></p>';
	$d['fields']['author']   = '<p class="comment-form-author"><label for="author">' . esc_html__( 'Tên', 'wriai-review' ) . $req . '</label><input id="author" name="author" type="text" maxlength="245" autocomplete="name" required></p>';
	$d['fields']['email']    = '<p class="comment-form-email"><label for="email">Email' . $req . '</label><input id="email" name="email" type="email" maxlength="100" autocomplete="email" required></p>';
	unset( $d['fields']['url'] );
	if ( isset( $d['fields']['cookies'] ) ) {
		$d['fields']['cookies'] = '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"> <label for="wp-comment-cookies-consent">' . esc_html__( 'Lưu tên và email cho lần bình luận sau.', 'wriai-review' ) . '</label></p>';
	}
	return $d;
}
add_filter( 'comment_form_defaults', 'wriai_review_comment_form' );

/**
 * Form mặc định lấy trường từ comment_form_default_fields trước comment_form_defaults; giữ đồng bộ.
 *
 * @param array $fields Trường.
 */
function wriai_review_comment_fields( $fields ) {
	unset( $fields['url'] );
	return $fields;
}
add_filter( 'comment_form_default_fields', 'wriai_review_comment_fields' );

/* ---------------------------------------------------------------------------
 * 3 kiểu trang chủ
 * Mặc định: Tạp chí (templates/front-page.html). Muốn đổi: mở trang đặt làm trang chủ, chọn Template
 * "Trang chủ: So sánh & deal" hoặc "Trang chủ: Blog tối giản" ở cột phải trình soạn thảo.
 * ------------------------------------------------------------------------ */

/**
 * Trang chủ tĩnh có chọn template riêng thì dùng template đó thay cho front-page.html.
 *
 * @param string[] $templates Danh sách template.
 */
function wriai_review_front_page_hierarchy( $templates ) {
	if ( 'page' === get_option( 'show_on_front' ) && get_page_template_slug( (int) get_option( 'page_on_front' ) ) ) {
		return array();
	}
	return $templates;
}
add_filter( 'frontpage_template_hierarchy', 'wriai_review_front_page_hierarchy' );

/**
 * Slot: ô chuyên mục có ảnh (trang chủ So sánh & deal).
 */
function wriai_review_slot_cat_tiles() {
	$cats = get_categories( array( 'hide_empty' => true, 'hierarchical' => false, 'orderby' => 'count', 'order' => 'DESC', 'number' => 6, 'exclude' => array( (int) get_option( 'default_category' ) ) ) );
	if ( ! $cats ) {
		return '';
	}
	$html = '';
	foreach ( $cats as $c ) {
		$latest = get_posts( array( 'numberposts' => 1, 'cat' => $c->term_id, 'meta_key' => '_thumbnail_id' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$best   = get_posts( array( 'numberposts' => 1, 'cat' => $c->term_id, 'meta_key' => 'wriai_rating', 'orderby' => 'meta_value_num', 'order' => 'DESC' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$img    = $latest ? get_the_post_thumbnail_url( $latest[0], 'medium_large' ) : '';
		$score  = $best ? wriai_review_rating( $best[0]->ID ) : null;
		/* translators: %d: số bài. */
		$meta   = sprintf( _n( '%d bài', '%d bài', (int) $c->count, 'wriai-review' ), (int) $c->count );
		if ( null !== $score ) {
			/* translators: %s: điểm. */
			$meta .= ' · ' . sprintf( __( 'cao nhất %s', 'wriai-review' ), wriai_review_format_score( $score ) );
		}
		$html .= '<a class="wrv-tile" href="' . esc_url( get_category_link( $c ) ) . '"' . ( $img ? ' style="--wrv-tile-img:url(' . esc_url( $img ) . ')"' : '' ) . '><span class="wrv-tile-name">' . esc_html( $c->name ) . '</span><span class="wrv-tile-meta">' . esc_html( $meta ) . '</span></a>';
	}
	return '<div class="wrv-tiles alignwide">' . $html . '</div>';
}

/**
 * Slot: bảng xếp hạng theo điểm (trang chủ So sánh & deal).
 */
function wriai_review_slot_ranking() {
	// Mỗi sản phẩm một dòng: bài review và bài so sánh cùng chấm một sản phẩm thì giữ bài điểm cao hơn.
	$posts = array();
	$seen  = array();
	foreach ( wriai_review_top_posts( 12 ) as $p ) {
		$key = strtolower( trim( (string) get_post_meta( $p->ID, 'wriai_review_item', true ) ) );
		if ( '' !== $key && isset( $seen[ $key ] ) ) {
			continue;
		}
		$seen[ $key ] = true;
		$posts[]      = $p;
		if ( count( $posts ) >= 6 ) {
			break;
		}
	}
	if ( ! $posts ) {
		return '';
	}
	$rows = '';
	foreach ( $posts as $i => $p ) {
		$score = (float) wriai_review_rating( $p->ID );
		$item  = (string) get_post_meta( $p->ID, 'wriai_review_item', true );
		$cats  = get_the_category( $p->ID );
		$url   = get_permalink( $p );
		$rows .= '<li class="wrv-rank' . ( 0 === $i ? ' is-first' : '' ) . '">'
			. '<span class="wrv-rank-no">' . ( $i + 1 ) . '</span>'
			. '<a class="wrv-rank-img" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . get_the_post_thumbnail( $p->ID, 'thumbnail', array( 'loading' => 'lazy', 'alt' => '' ) ) . '</a>'
			. '<div class="wrv-rank-body">'
			. ( $cats ? '<span class="wrv-card-cat">' . esc_html( $cats[0]->name ) . '</span>' : '' )
			. '<a class="wrv-rank-name" href="' . esc_url( $url ) . '">' . esc_html( $item ? $item : get_the_title( $p ) ) . '</a>'
			. ( $item ? '<span class="wrv-rank-post">' . esc_html( get_the_title( $p ) ) . '</span>' : '' )
			. '</div>'
			. '<div class="wrv-rank-score"><strong>' . esc_html( wriai_review_format_score( $score ) ) . '</strong><span class="wrv-rank-bar"><i style="width:' . esc_attr( (string) min( 100, $score * 10 ) ) . '%"></i></span><small>' . esc_html( wriai_review_score_label( $score ) ) . '</small></div>'
			. '<a class="wrv-rank-btn" href="' . esc_url( $url ) . '">' . esc_html__( 'Xem đánh giá', 'wriai-review' ) . '</a>'
			. '</li>';
	}
	return '<ol class="wrv-ranking alignwide">' . $rows . '</ol>';
}

/* ---------------------------------------------------------------------------
 * Mega menu: mục menu con có class wrv-mega hiện thành bảng rộng. Nếu mục trỏ tới chuyên mục, thêm cột
 * "Nổi bật" gồm 2 bài điểm cao nhất (hoặc mới nhất) của chuyên mục đó.
 * ------------------------------------------------------------------------ */

/**
 * Thêm cột bài nổi bật vào mega menu.
 *
 * @param string $content HTML khối.
 * @param array  $block   Dữ liệu khối.
 */
function wriai_review_mega_menu( $content, $block ) {
	$attrs = $block['attrs'];
	if ( empty( $attrs['className'] ) || ! preg_match( '/\bwrv-mega\b/', $attrs['className'] ) ) {
		return $content;
	}
	$feature = '';
	if ( isset( $attrs['kind'], $attrs['type'], $attrs['id'] ) && 'taxonomy' === $attrs['kind'] && 'category' === $attrs['type'] ) {
		$cat   = (int) $attrs['id'];
		$posts = get_posts( array( 'numberposts' => 2, 'cat' => $cat, 'meta_key' => 'wriai_rating', 'orderby' => array( 'meta_value_num' => 'DESC', 'date' => 'DESC' ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( count( $posts ) < 2 ) {
			$posts = array_merge( $posts, get_posts( array( 'numberposts' => 2 - count( $posts ), 'cat' => $cat, 'post__not_in' => wp_list_pluck( $posts, 'ID' ) ) ) );
		}
		$term = get_term( $cat, 'category' );
		if ( $posts && $term && ! is_wp_error( $term ) ) {
			$cards = '';
			foreach ( $posts as $p ) {
				$score  = wriai_review_rating( $p->ID );
				$cards .= '<a class="wrv-mega-card" href="' . esc_url( get_permalink( $p ) ) . '">'
					. '<span class="wrv-mega-img">' . get_the_post_thumbnail( $p->ID, 'medium', array( 'loading' => 'eager', 'fetchpriority' => 'low', 'decoding' => 'async', 'alt' => '' ) ) /* Không lazy: ảnh ẩn trong menu để lazy sẽ giữ request, ảnh cùng URL ngoài trang không tải được. */
					. ( null !== $score ? '<b>' . esc_html( wriai_review_format_score( $score ) ) . '</b>' : '' ) . '</span>'
					. '<span class="wrv-mega-title">' . esc_html( get_the_title( $p ) ) . '</span></a>';
			}
			/* translators: %s: tên chuyên mục. */
			$feature = '<li class="wrv-mega-feature" role="none"><p class="wrv-mega-head">' . esc_html( sprintf( __( 'Nổi bật trong %s', 'wriai-review' ), $term->name ) ) . '</p><div class="wrv-mega-cards">' . $cards . '</div>'
				/* translators: %s: tên chuyên mục. */
				. '<a class="wrv-mega-all" href="' . esc_url( get_category_link( $term ) ) . '">' . esc_html( sprintf( __( 'Xem tất cả %s', 'wriai-review' ), mb_strtolower( $term->name ) ) ) . ' →</a></li>';
		}
	}
	if ( '' === $feature ) {
		return $content;
	}
	// Chèn vào cuối danh sách menu con (thẻ </ul> cuối cùng của mục này).
	$pos = strrpos( $content, '</ul>' );
	return false === $pos ? $content : substr_replace( $content, $feature . '</ul>', $pos, 5 );
}
add_filter( 'render_block_core/navigation-submenu', 'wriai_review_mega_menu', 10, 2 );
