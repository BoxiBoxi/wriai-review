=== Wriai Review ===
Contributors: wriai
Requires at least: 6.6
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 0.1.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Block theme cho site review, so sánh sản phẩm và tiếp thị liên kết.

== Description ==

Wriai Review dành cho site review và affiliate tại Việt Nam (Shopee, Lazada, Tiki, TikTok Shop, Amazon):

* Mega menu: chuyên mục cha có chuyên mục con hiện thành bảng rộng gồm danh sách chuyên mục con và 2 bài nổi bật có ảnh; trang thông tin gom vào dropdown "Thông tin".
* 3 kiểu trang chủ: Tạp chí (mặc định), So sánh & deal (ô tìm kiếm lớn, ô chuyên mục, bảng xếp hạng điểm), Blog tối giản (danh sách bài + cột phải).
* Bài viết: điểm đánh giá, mục lục tự động, hộp tác giả, chia sẻ Zalo/Facebook, bình luận, bài liên quan.
* Cột phải bài viết: banner quảng bá, bài liên quan, bình luận mới, chuyên mục, "Điểm cao nhất" dính khi cuộn.
* Pattern trong bài: hộp sản phẩm, ưu/nhược điểm, bảng điểm, bảng so sánh, lựa chọn nhanh, kết luận, bảng thông số.
* Hiển thị đẹp các khối affiliate do Wriai viết (data-wriai-aff).
* 3 kiểu giao diện: Công nghệ (mặc định), Gia dụng, Làm đẹp.
* Font đóng gói trong theme, không tải Google Fonts.

Dùng cùng plugin Wriai Toolkit để có: link rút gọn /go/ đếm click, rel="sponsored nofollow" tự động, thông báo tiếp thị liên kết, hộp chấm điểm và schema Review.

Mega menu: menu tự dựng từ chuyên mục, chỉ cần đặt "Chuyên mục cha" cho chuyên mục. Sửa menu trong Site Editor thì thêm class "wrv-mega" (Nâng cao → CSS class bổ sung) cho mục có menu con để hiện dạng bảng rộng.

Đổi kiểu trang chủ: mở trang đang đặt làm trang chủ, ở cột phải trình soạn thảo chọn Template "Trang chủ: So sánh & deal" hoặc "Trang chủ: Blog tối giản". Bỏ chọn để quay về kiểu Tạp chí.

Banner cột phải: Giao diện → Trình chỉnh sửa → Patterns, tạo pattern đồng bộ tên "Banner cột phải" (slug banner-cot-phai) rồi chèn ảnh, nút, link tuỳ ý. Chưa có pattern này thì theme hiện "Lựa chọn của biên tập" (bài được ghim hoặc bài điểm cao nhất).

Bỏ dòng ghi công ở chân trang: add_filter( 'wriai_review_credit', '__return_empty_string' );

== Copyright ==

Wriai Review WordPress Theme, (C) 2026 Wriai.
Wriai Review is distributed under the terms of the GNU GPL v2 or later.

This theme bundles the following third-party resources:

= Fonts =

Be Vietnam Pro, (C) 2021 The Be Vietnam Pro Project Authors
License: SIL Open Font License, Version 1.1 – assets/fonts/be-vietnam-pro/OFL.txt
Source: https://fontsource.org/fonts/be-vietnam-pro (@fontsource/be-vietnam-pro 5.3.0)

Lexend, (C) 2019 The Lexend Project Authors
License: SIL Open Font License, Version 1.1 – assets/fonts/lexend/OFL.txt
Source: https://fontsource.org/fonts/lexend (@fontsource-variable/lexend 5.3.0)

Playfair Display, (C) 2017 The Playfair Display Project Authors
License: SIL Open Font License, Version 1.1 – assets/fonts/playfair-display/OFL.txt
Source: https://fontsource.org/fonts/playfair-display (@fontsource-variable/playfair-display 5.3.0)


= Images =

All images in assets/images are from Unsplash (original file URL listed per image).
License: Unsplash License – https://unsplash.com/license

* rv-hero.jpg – https://images.unsplash.com/photo-1584091377251-b435d5e47c0f
* rv-robot-a.jpg – https://images.unsplash.com/photo-1653990480360-31a12ce9723e
* rv-robot-b.jpg – https://images.unsplash.com/photo-1558317374-067fb5f30001
* rv-robot-c.jpg – https://images.unsplash.com/photo-1762859731349-c9ff2808b672
* rv-head-a.jpg – https://images.unsplash.com/photo-1505740420928-5e560c06d30e
* rv-head-b.jpg – https://images.unsplash.com/photo-1546435770-a3e426bf472b
* rv-fryer-a.jpg – https://images.unsplash.com/photo-1674504866626-fe4f19f68564
* rv-fryer-b.jpg – https://images.unsplash.com/photo-1669385184491-8ab70b39324e
* rv-purif-a.jpg – https://images.unsplash.com/photo-1765153155226-f617921051b3
* rv-purif-b.jpg – https://images.unsplash.com/photo-1632928274371-878938e4d825
* rv-watch.jpg – https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1
* rv-laptop.jpg – https://images.unsplash.com/photo-1496181133206-80ce9b88a853
* rv-coffee.jpg – https://images.unsplash.com/photo-1583165278997-0250ea5d72e2
* rv-buds.jpg – https://images.unsplash.com/photo-1590658268037-6bf12165a8df
* rv-keyboard.jpg – https://images.unsplash.com/photo-1618384887929-16ec33fab9ef
* rv-desk.jpg – https://images.unsplash.com/photo-1572069438926-cb9e0a5806d8

== Changelog ==

= 0.1.4 =
* Site Editor: các khối tự động (top điểm cao, bảng xếp hạng, điểm đánh giá, mục lục...) hiện nội dung thật thay vì ô Nhóm trống; chọn loại khối ở cột phải.

= 0.1.3 =
* Menu: "Trang chủ" có menu con các kiểu trang chủ, "Liên hệ" tách riêng.
* Demo có logo icon.

= 0.1.2 =
* Mega menu và menu con, menu điện thoại thụt cấp.

= 0.1.1 =
* Thêm 2 kiểu trang chủ: So sánh & deal, Blog tối giản.
* Cột phải bài viết: banner, bài liên quan, bình luận mới, chuyên mục.
* Khung bình luận cuối bài, chữ tiếng Việt.

= 0.1.0 =
* Bản đầu tiên.
