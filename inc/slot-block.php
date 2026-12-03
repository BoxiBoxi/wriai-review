<?php
/**
 * Block động "Khối dữ liệu theme" (wriai-review/slot): thay cho group slot cũ, có xem trước thật trong Site Editor.
 * Group slot cũ (class wrv-slot--<tên>) vẫn chạy để không vỡ trang đã sửa template.
 *
 * @package wriai-review
 */

defined( 'ABSPATH' ) || exit;

/**
 * Danh sách slot: tên => [nhãn, mô tả].
 */
function wriai_review_slots() {
	return array(
		'top-picks'       => array( 'Top điểm cao', 'Lưới 4 bài có điểm đánh giá cao nhất.' ),
		'categories'      => array( 'Chuyên mục (chip)', 'Hàng chip chuyên mục kèm số bài.' ),
		'cat-tiles'       => array( 'Ô chuyên mục có ảnh', 'Ô ảnh từng chuyên mục, kèm điểm cao nhất.' ),
		'ranking'         => array( 'Bảng xếp hạng', 'Bảng xếp hạng sản phẩm theo điểm.' ),
		'promo'           => array( 'Banner cột phải', 'Hiện pattern đồng bộ banner-cot-phai, chưa có thì hiện "Lựa chọn của biên tập".' ),
		'side-related'    => array( 'Bài liên quan (cột phải)', 'Danh sách gọn bài cùng chuyên mục.' ),
		'recent-comments' => array( 'Bình luận mới', 'Các bình luận mới nhất.' ),
		'side-categories' => array( 'Chuyên mục (cột phải)', 'Danh sách chuyên mục.' ),
		'top-mini'        => array( 'Điểm cao nhất (cột phải)', 'Danh sách gọn 5 bài điểm cao.' ),
		'rating'          => array( 'Điểm đánh giá (bài viết)', 'Ô điểm và nhận xét nhanh ở đầu bài.' ),
		'toc'             => array( 'Mục lục (bài viết)', 'Mục lục từ các tiêu đề H2, hiện khi có từ 3 tiêu đề.' ),
		'share'           => array( 'Chia sẻ (bài viết)', 'Nút chia sẻ Zalo, Facebook, X, chép link.' ),
		'author'          => array( 'Hộp tác giả (bài viết)', 'Ảnh, tên và giới thiệu người viết.' ),
		'related'         => array( 'Bài liên quan (bài viết)', 'Lưới bài cùng chuyên mục ở cuối bài.' ),
	);
}

/**
 * Đăng ký block và đẩy danh sách slot cho editor.js.
 */
function wriai_review_register_slot_block() {
	register_block_type( get_theme_file_path( 'blocks/slot' ), array( 'render_callback' => 'wriai_review_render_slot_block' ) );
	$list = array();
	foreach ( wriai_review_slots() as $name => $info ) {
		$list[] = array( 'name' => $name, 'label' => $info[0], 'desc' => $info[1] );
	}
	wp_add_inline_script( 'wriai-review-slot-editor-script', 'window.wrvSlots = ' . wp_json_encode( $list, JSON_UNESCAPED_UNICODE ) . ';', 'before' );
}
add_action( 'init', 'wriai_review_register_slot_block' );

/**
 * Trong editor (REST) mà đang sửa template: dựng ngữ cảnh một bài làm mẫu để slot của bài viết có dữ liệu xem trước.
 * Ưu tiên bài có điểm đánh giá để ô điểm và mục lục hiện được.
 *
 * @return callable|null Hàm khôi phục.
 */
function wriai_review_preview_context() {
	if ( ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_singular() ) {
		return null;
	}
	$id = isset( $_GET['wrv_post'] ) ? absint( $_GET['wrv_post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$p  = $id ? get_post( $id ) : null;
	$p  = $p && 'post' === $p->post_type ? $p : null;
	if ( ! $p ) {
		$rated = get_posts( array( 'numberposts' => 1, 'ignore_sticky_posts' => true, 'meta_key' => 'wriai_rating' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$p     = $rated ? $rated[0] : null;
	}
	if ( ! $p ) {
		$latest = get_posts( array( 'numberposts' => 1, 'ignore_sticky_posts' => true ) );
		$p      = $latest ? $latest[0] : null;
	}
	if ( ! $p ) {
		return null;
	}
	global $wp_query, $post;
	$old_query = $wp_query;
	$old_post  = $post;
	$wp_query  = new WP_Query( array( 'p' => $p->ID, 'post_type' => 'post', 'ignore_sticky_posts' => true ) ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	$wp_query->the_post();
	return static function () use ( $old_query, $old_post ) {
		global $wp_query, $post;
		$wp_query = $old_query; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		$post     = $old_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		if ( $old_post ) {
			setup_postdata( $old_post );
		}
	};
}

/**
 * Hiển thị block slot.
 *
 * @param array $attrs Thuộc tính.
 */
function wriai_review_render_slot_block( $attrs ) {
	$name = isset( $attrs['name'] ) ? preg_replace( '/[^a-z-]/', '', (string) $attrs['name'] ) : 'top-picks';
	$fn   = 'wriai_review_slot_' . str_replace( '-', '_', $name );
	if ( ! function_exists( $fn ) ) {
		return '';
	}
	$restore = wriai_review_preview_context();
	$html    = (string) call_user_func( $fn );
	if ( $restore ) {
		$restore();
	}
	if ( '' === trim( $html ) ) {
		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			$slots = wriai_review_slots();
			$info  = isset( $slots[ $name ] ) ? $slots[ $name ] : array( $name, '' );
			return '<div class="wrv-slot-empty"><strong>' . esc_html( $info[0] ) . '</strong><span>' . esc_html( $info[1] ) . ' ' . esc_html__( 'Chưa có dữ liệu để xem trước, ngoài trang khối sẽ tự hiện khi có bài.', 'wriai-review' ) . '</span></div>';
		}
		return '';
	}
	// Trả nguyên HTML như group slot cũ: khối con tự mang alignwide nên phải là con trực tiếp của layout.
	return $html;
}
