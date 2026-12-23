# Lịch sử xử lý: Gắn Tracking GTM/GA4 cho toàn bộ CTA & Ecommerce

## Yêu cầu
- Khách yêu cầu gắn tracking ở tất cả CTA trên web; sau deploy sẽ verify GA4, GSC và tạo event trên GTM.

## Giải pháp & Thay đổi
- `application/helpers/ap_module_helper.php`: Thêm `get_tracking_gtm_id()`, `get_tracking_ga4_id()` đọc `ccode` trong `base_tconfig` (`gtm_container_id`, `ga4_measurement_id`), sanitize chỉ cho phép `[A-Za-z0-9-]`.
- `application/views/header.php`: Chèn snippet GTM (head) + gtag.js GA4, chỉ xuất khi có ID cấu hình.
- `application/views/header_end.php`: Chèn GTM noscript iframe ngay sau `<body>`.
- `application/views/modules/mod_footer.php`: Thêm engine tracking JS trong DOMContentLoaded:
  - `gtmEvent()`/`dataLayer` + `window.BASE_TRACK`.
  - Delegated click: tự nhận diện `tel:` → `call_hotline`, `zalo`/`sp.zalo.me` → `click_zalo`/`share_zalo`, `mailto:` → `click_email`, `#basc-cart-btn` → `open_cart`, `.js-quick-quote-trigger` → `product_quote_cta`, nút mua ngay → `buy_now`, `.basc-srv-thumb-card` → `service_detail_click`, `.basc-brand-tile`/`.basc-brand-tab` → brand click/filter; mọi phần tử có `data-track` → `cta_click` kèm `cta_type/cta_text/cta_url/page_path/section_id`.
  - Delegated submit: form `schedule/book` hoặc `lien-he` không AJAX → `generate_lead` (lead_status=submit).
  - Ecommerce GA4: `add_to_cart` (trong `addItemToCart`), `view_cart` (mở modal giỏ), `view_item_list` (trang listing), `begin_checkout` + `purchase` (checkout COD, transaction_id = order_code), `select_item` (click card `.basc-pcard-v2/.basc-plp-card/.basc-product-card`).
  - `generate_lead` success cho: quick quote bar, `.js-ajax-schedule-form`, giỏ hàng checkout.
- `application/views/modules/mod_header.php` + `mod_footer.php`: `data-track` cho nút Đặt lịch nav (desktop+mobile), giỏ hàng, sticky call/zalo.
- `data-track` bổ sung: `home.php` (hero CTA, brand tile/tab, service card, banner CTA, TikTok), `products.php` (brand chip, filter sidebar, nút báo giá, banner CTA), `service_list.php` + `news/service_detail.php` (CTA báo giá, nút dịch vụ, TikTok), `about.php`, `news_list.php`, `news/index.php`.
- `application/views/contact.php`: push `generate_lead` khi form liên hệ AJAX thành công.
- `application/views/product_detail.php`: push `view_item` (item_id/name/price/brand/category) khi vào trang chi tiết.
- `chat_history/sql/2026-12-11_gtm-ga4-configuration.sql`: INSERT 2 cấu hình `gtm_container_id`, `ga4_measurement_id` vào `base_tconfig` (để trống = tắt).

## Trạng thái / Lưu ý
- Code hoàn tất; cần chạy file SQL trên, sau đó dán GTM-XXXX và G-XXXX vào CMS > Cấu Hình.
- Event names gửi marketing tham khảo: `cta_click` (cta_type: call_hotline, click_zalo, share_zalo, click_email, buy_now, open_cart, product_quote_cta, service_detail_click, brand_tile_click, product_brand_filter, cta_schedule_nav, cta_sticky_call, cta_sticky_zalo, cta_hero_primary/secondary, cta_service_banner, cta_tiktok_*, cta_plp_*, cta_service_quote, cta_service_detail, cta_other_service, cta_blog_contact, cta_article_quote, cta_about_products...), `generate_lead` (form_name: quick_quote_bar, schedule_booking, contact_quote, basc-final-form-v2), `view_item_list`, `view_item`, `select_item`, `add_to_cart`, `view_cart`, `begin_checkout`, `purchase`.
- Việc verify GA4/GSC và tạo trigger/event trong GTM là thao tác trên tài khoản Google của khách, không thực hiện được từ code.
