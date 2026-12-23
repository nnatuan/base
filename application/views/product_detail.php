<?php
$this->load->view('header');
$this->load->view('header_end');
$this->load->view('modules/mod_header');

$cfg_hotline = trim((string) get_value_by_config(12));
$hotline_tel = preg_replace('/[^0-9+]/', '', $cfg_hotline);
if ($cfg_hotline === '') {
    $cfg_hotline = '0909 688 810';
    $hotline_tel = '0909688810';
}

$extra = (!empty($product_extra) && is_array($product_extra)) ? $product_extra : [];

// 1. Ảnh đại diện & Gallery
$has_img_main = false;
$img_main = '';
if (!empty($obj_detail['cimage']) && file_exists(FCPATH . 'upload/images_product/full_images/' . $obj_detail['cimage'])) {
    $img_main = base_url('upload/images_product/full_images/' . $obj_detail['cimage']);
    $has_img_main = true;
} elseif (!empty($obj_detail['cimage_resize']) && file_exists(FCPATH . 'upload/images_product/resize_images/' . $obj_detail['cimage_resize'])) {
    $img_main = base_url('upload/images_product/resize_images/' . $obj_detail['cimage_resize']);
    $has_img_main = true;
}

$list_sub_images = function_exists('get_img_by_product') ? get_img_by_product($obj_detail['nid']) : [];
$valid_sub_images = [];
if (!empty($list_sub_images)) {
    foreach ($list_sub_images as $sub_img) {
        if (!empty($sub_img['cimage']) && file_exists(FCPATH . 'upload/images_product/sub_images/' . $sub_img['cimage'])) {
            $valid_sub_images[] = base_url('upload/images_product/sub_images/' . $sub_img['cimage']);
        }
    }
}

// 2. Giá bán & Tiết kiệm
$price_sale = isset($obj_detail['fprice_sale']) ? (float) $obj_detail['fprice_sale'] : 0;
$price_old  = isset($obj_detail['fprice']) ? (float) $obj_detail['fprice'] : 0;
$prod_price = $price_sale > 0 ? $price_sale : ($price_old > 0 ? $price_old : 0);
$has_discount = ($price_old > $price_sale && $price_sale > 0);
$discount_percent = $has_discount ? (int) round((($price_old - $price_sale) / $price_old) * 100) : 0;
$save_amount = $has_discount ? ($price_old - $price_sale) : 0;
$price_str = $prod_price > 0 ? number_format($prod_price, 0, ',', '.') . 'đ' : 'Liên hệ';

// 3. Thông tin cơ bản
$prod_name  = trim((string) $obj_detail['cproducts']);
$prod_sku   = !empty($obj_detail['ccode_product']) ? trim((string) $obj_detail['ccode_product']) : ('#BASC-' . (int) $obj_detail['nid']);
$badge_text = !empty($obj_detail['ctag']) ? trim((string) $obj_detail['ctag']) : '';
$brand_name = !empty($obj_brand['cbrand_products']) ? trim((string) $obj_brand['cbrand_products']) : 'BASE';
$brand_slug = !empty($obj_brand['ccode']) ? trim((string) $obj_brand['ccode']) : '';
$cat_name   = !empty($obj_cat['ccat_products']) ? trim((string) $obj_cat['ccat_products']) : '';
$cat_slug   = !empty($obj_cat['ccode']) ? trim((string) $obj_cat['ccode']) : '';
$detail_url = base_url('san-pham/' . $obj_detail['ccode']);

// 4. Phân loại theo Màu sắc & Nơi sử dụng (2.1: CHỈ HIỂN THỊ KHI CÓ CONFIG TRONG CMS!)
$color_variants = [];
if (!empty($extra['colors']) && is_array($extra['colors'])) {
    foreach ($extra['colors'] as $cv) {
        if (!empty($cv['name'])) {
            $color_variants[] = [
                'name' => trim((string) $cv['name']),
                'hex'  => !empty($cv['hex']) ? trim((string) $cv['hex']) : '#E2E8F0',
            ];
        }
    }
}
$area_variants = [];
if (!empty($extra['area_variants']) && is_array($extra['area_variants'])) {
    foreach ($extra['area_variants'] as $av) {
        $av_t = trim((string) $av);
        if ($av_t !== '') {
            $area_variants[] = $av_t;
        }
    }
}
$wholesale_note = !empty($extra['wholesale_note']) ? trim((string) $extra['wholesale_note']) : '';

// 5. USP 4 cột dàn ngang (base_tmodule ccode='product_trust')
$default_trust = [
    ['cmodule' => 'HÀNG CHÍNH HÃNG 100%',     'ctag' => 'fa-solid fa-award',        'cnote' => ''],
    ['cmodule' => 'GIAO HÀNG TOÀN QUỐC',      'ctag' => 'fa-solid fa-truck-fast',   'cnote' => ''],
    ['cmodule' => 'TƯ VẤN KỸ THUẬT 24/7',     'ctag' => 'fa-solid fa-headset',      'cnote' => ''],
    ['cmodule' => 'ĐỔI 1-1 LỖI NHÀ SẢN XUẤT', 'ctag' => 'fa-solid fa-rotate',       'cnote' => ''],
];
$trust_list = !empty($product_trust_items) ? array_slice($product_trust_items, 0, 4) : $default_trust;

// 6. Thông số kỹ thuật (2.3)
$specs_rows = [];
if (!empty($extra['specs']) && is_array($extra['specs'])) {
    foreach ($extra['specs'] as $sp) {
        if (!empty($sp['label']) && isset($sp['value']) && trim((string) $sp['value']) !== '') {
            $specs_rows[] = ['label' => trim((string) $sp['label']), 'value' => trim((string) $sp['value'])];
        }
    }
}
$legacy_specs_html = isset($obj_detail['cgioi_thieu']) ? trim((string) $obj_detail['cgioi_thieu']) : '';
if (empty($specs_rows) && $legacy_specs_html === '') {
    $specs_rows = [
        ['label' => 'Thương hiệu',  'value' => $brand_name],
        ['label' => 'Mã sản phẩm',  'value' => $prod_sku],
        ['label' => 'Danh mục',     'value' => $cat_name !== '' ? $cat_name : 'Vật tư ron gạch'],
        ['label' => 'Bảo hành',     'value' => 'Chính hãng'],
    ];
    if (!empty($extra['unit_short'])) {
        $specs_rows[] = ['label' => 'Quy cách', 'value' => trim((string) $extra['unit_short'])];
    }
}

$suitable_list = [];
if (!empty($extra['suitable_for']) && is_array($extra['suitable_for'])) {
    foreach ($extra['suitable_for'] as $sf) {
        $sf_t = trim((string) $sf);
        if ($sf_t !== '') $suitable_list[] = $sf_t;
    }
}

// 7. Vì sao nên chọn {tên sản phẩm}? (2.4)
$why_subtitle = !empty($extra['why_subtitle'])
    ? trim((string) $extra['why_subtitle'])
    : 'Giải pháp vật tư ron gạch chính hãng cho sàn, tường, nhà tắm, bếp và ngoài trời';

$default_why_items = [
    ['icon' => 'fa-droplet',  'title' => 'Chống thấm hiệu quả',      'desc' => 'Kín khít mạch gạch, ngăn nước và chất bẩn thấm xuống sàn và tường.'],
    ['icon' => 'fa-gem',      'title' => 'Bền chắc theo thời gian',   'desc' => 'Bám dính vượt trội, không co ngót, không bong tróc, giữ màu ron ổn định.'],
    ['icon' => 'fa-wand-magic-sparkles', 'title' => 'Bề mặt nhẵn mịn',           'desc' => 'Đường ron mịn đẹp như men sứ, dễ vệ sinh dầu mỡ và hạn chế nấm mốc.'],
    ['icon' => 'fa-sun',      'title' => 'Ứng dụng linh hoạt',        'desc' => 'Đáp ứng đa dạng không gian: phòng khách, nhà tắm, bếp, ban công, hồ bơi.'],
];
$why_items = [];
if (!empty($extra['why_items']) && is_array($extra['why_items'])) {
    foreach ($extra['why_items'] as $wi) {
        if (!empty($wi['title'])) {
            $why_items[] = [
                'icon'  => !empty($wi['icon']) ? trim((string) $wi['icon']) : 'fa-circle-check',
                'title' => trim((string) $wi['title']),
                'desc'  => trim((string) ($wi['desc'] ?? '')),
            ];
        }
    }
}
if (empty($why_items)) {
    $why_items = $default_why_items;
}

// 8. Nội dung mô tả chi tiết + Video YouTube/TikTok nhúng thêm (2.5)
$detail_html_raw = isset($obj_detail['cdetail']) ? trim((string) $obj_detail['cdetail']) : '';
$video_links = [];
if (!empty($extra['video_links']) && is_array($extra['video_links'])) {
    foreach ($extra['video_links'] as $vl) {
        $vl_t = trim((string) $vl);
        if ($vl_t !== '') $video_links[] = $vl_t;
    }
}

// 9. FAQs (2.6.3)
$default_faqs = [
    ['q' => 'Một chai keo chà ron 400ml chà được bao nhiêu m²?', 'a' => 'Tùy kích thước gạch và độ rộng khe ron (2–3mm), 1 chai 400ml thi công được khoảng 12–18m² với gạch 60x60cm hoặc 20–25m² với gạch 80x80cm.'],
    ['q' => 'Sản phẩm có dùng được cho nhà tắm, hồ bơi, ngoài trời không?', 'a' => 'Có. Tùy theo khu vực trong nhà hay ngoài trời (chịu tia UV, clo hồ bơi), kỹ thuật viên BASE sẽ tư vấn đúng dòng keo phù hợp để đảm bảo độ bền trên 10 năm.'],
    ['q' => 'Bao lâu thì có thể sử dụng khu vực đã chà ron?', 'a' => 'Bề mặt keo khô se sau khoảng 2–3 giờ, có thể đi lại nhẹ sau 4 giờ và xả nước vệ sinh thoải mái sau 12–24 giờ khi keo đóng rắn hoàn toàn.'],
    ['q' => 'Mua số lượng lớn có chính sách giá đại lý / thợ không?', 'a' => 'BASE có chính sách chiết khấu hấp dẫn theo số lượng cho thợ thi công, nhà thầu và cửa hàng VLXD. Gọi ngay hotline ' . $cfg_hotline . ' để nhận bảng giá sỉ.'],
];
$render_faqs = !empty($faqs_list) ? $faqs_list : $default_faqs;

// =========================================================================
// DYNAMIC JSON-LD SCHEMA CHO TRANG CHI TIẾT SẢN PHẨM (Product + Breadcrumb + FAQPage)
// =========================================================================
$bc_elements = [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Trang chủ', 'item' => base_url()],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Sản phẩm',  'item' => base_url('san-pham')],
];
$bc_pos = 3;
if ($cat_name !== '' && $cat_slug !== '') {
    $bc_elements[] = ['@type' => 'ListItem', 'position' => $bc_pos++, 'name' => $cat_name, 'item' => base_url('san-pham/danh-muc/' . $cat_slug)];
}
$bc_elements[] = ['@type' => 'ListItem', 'position' => $bc_pos, 'name' => $prod_name, 'item' => $detail_url];

$schema_graph = [
    [
        '@type' => 'BreadcrumbList',
        'itemListElement' => $bc_elements,
    ],
    [
        '@type' => 'Product',
        'name' => $prod_name,
        'sku' => $prod_sku,
        'image' => $has_img_main ? [$img_main] : [base_url('images/logo.svg')],
        'description' => !empty($description) ? $description : $prod_name,
        'brand' => [
            '@type' => 'Brand',
            'name' => $brand_name,
        ],
        'offers' => [
            '@type' => 'Offer',
            'url' => $detail_url,
            'priceCurrency' => 'VND',
            'price' => $prod_price > 0 ? (string) ((int) $prod_price) : '0',
            'availability' => 'https://schema.org/InStock',
            'itemCondition' => 'https://schema.org/NewCondition',
        ],
    ],
];
if (!empty($render_faqs)) {
    $faq_entities = [];
    foreach ($render_faqs as $rf) {
        $faq_entities[] = [
            '@type' => 'Question',
            'name' => $rf['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $rf['a'],
            ],
        ];
    }
    $schema_graph[] = [
        '@type' => 'FAQPage',
        'mainEntity' => $faq_entities,
    ];
}
?>
<?php if (empty($seo_meta['cseo_schema'])): ?>
<script type="application/ld+json">
<?php echo json_encode([
    '@context' => 'https://schema.org',
    '@graph'   => $schema_graph,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
</script>
<?php endif; ?>

<main class="basc-pdp-page">

    <!-- Breadcrumb -->
    <div class="basc-container">
        <nav class="basc-pdp-breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo base_url(); ?>">Trang chủ</a>
            <span>&rsaquo;</span>
            <a href="<?php echo base_url('san-pham'); ?>">Sản phẩm</a>
            <?php if ($cat_name !== '' && $cat_slug !== ''): ?>
                <span>&rsaquo;</span>
                <a href="<?php echo base_url('san-pham/danh-muc/' . $cat_slug); ?>"><?php echo htmlspecialchars($cat_name); ?></a>
            <?php endif; ?>
            <span>&rsaquo;</span>
            <span class="is-current"><?php echo htmlspecialchars($prod_name); ?></span>
        </nav>
    </div>

    <!-- =================================================================== -->
    <!-- HERO CHI TIẾT SẢN PHẨM (2 CỘT)                                      -->
    <!-- =================================================================== -->
    <section class="basc-pdp-hero-sec">
        <div class="basc-container">
            <div class="basc-pdp-hero-card">

                <!-- Cột Trái: Gallery Ảnh -->
                <div class="basc-pdp-gallery">
                    <div class="basc-pdp-main-img" <?php if ($has_img_main): ?>onclick="openImagePopup(document.getElementById('main-product-img'))" title="Click để phóng to ảnh"<?php endif; ?>>
                        <?php if ($has_img_main): ?>
                            <img id="main-product-img" src="<?php echo $img_main; ?>" alt="<?php echo htmlspecialchars($prod_name); ?>">
                        <?php else: ?>
                            <i class="fa-solid fa-box-open"></i>
                        <?php endif; ?>
                        <?php if ($has_discount && $discount_percent > 0): ?>
                            <span class="basc-pdp-discount-badge">-<?php echo $discount_percent; ?>%</span>
                        <?php endif; ?>
                    </div>

                    <?php if ($has_img_main || !empty($valid_sub_images)): ?>
                    <div class="basc-pdp-thumbs">
                        <?php if ($has_img_main): ?>
                            <button type="button" class="basc-pdp-thumb is-active" onclick="changeProductImage(this, '<?php echo htmlspecialchars($img_main, ENT_QUOTES); ?>')" aria-label="Ảnh chính">
                                <img src="<?php echo $img_main; ?>" alt="<?php echo htmlspecialchars($prod_name); ?>">
                            </button>
                        <?php endif; ?>
                        <?php foreach ($valid_sub_images as $s_idx => $sub_src): ?>
                            <button type="button" class="basc-pdp-thumb" onclick="changeProductImage(this, '<?php echo htmlspecialchars($sub_src, ENT_QUOTES); ?>')" aria-label="Ảnh sản phẩm <?php echo $s_idx + 2; ?>">
                                <img src="<?php echo $sub_src; ?>" alt="<?php echo htmlspecialchars($prod_name); ?>">
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Cột Phải: Thông Tin, Phân Loại & Mua Hàng -->
                <div class="basc-pdp-info">
                    <div class="basc-pdp-badges">
                        <?php if ($badge_text !== ''): ?>
                            <span class="basc-pdp-badge-hot"><i class="fa-solid fa-star"></i> <?php echo htmlspecialchars($badge_text); ?></span>
                        <?php endif; ?>
                        <span class="basc-pdp-badge-stock"><i class="fa-solid fa-circle-check"></i> Còn hàng &middot; Sẵn sàng giao</span>
                    </div>

                    <h1 class="basc-pdp-title"><?php echo htmlspecialchars($prod_name); ?></h1>

                    <div class="basc-pdp-meta-row">
                        <span>SKU: <strong><?php echo htmlspecialchars($prod_sku); ?></strong></span>
                        <?php if ($brand_slug !== ''): ?>
                            <span>Thương hiệu: <a href="<?php echo base_url('san-pham/thuong-hieu/' . $brand_slug); ?>"><strong><?php echo htmlspecialchars($brand_name); ?></strong></a></span>
                        <?php endif; ?>
                        <span>Bảo hành: <strong>Chính hãng</strong></span>
                    </div>

                    <div class="basc-pdp-price-box">
                        <?php if ($prod_price > 0): ?>
                            <span class="basc-pdp-price-now"><?php echo $price_str; ?></span>
                            <?php if ($has_discount): ?>
                                <span class="basc-pdp-price-old"><?php echo number_format($price_old, 0, ',', '.'); ?>đ</span>
                                <span class="basc-pdp-price-save">Tiết kiệm <?php echo number_format($save_amount, 0, ',', '.'); ?>đ</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="basc-pdp-price-now">Liên hệ báo giá</span>
                        <?php endif; ?>
                    </div>

                    <div class="basc-pdp-short-desc">
                        <?php
                        if (!empty($obj_detail['cdescription'])) {
                            echo function_exists('render_rich_content_media') ? render_rich_content_media($obj_detail['cdescription']) : fix_content_images($obj_detail['cdescription']);
                        } else {
                            echo '<p>Chai đôi A+B tỷ lệ chuẩn, chống thấm 100%, bề mặt bóng mịn như men sứ, không đen ron.</p>';
                        }
                        ?>
                    </div>

                    <!-- 2.1 Phân loại Màu sắc (CHỈ HIỆN KHI ĐƯỢC CONFIG TRONG CMS) -->
                    <?php if (!empty($color_variants)): ?>
                    <div class="basc-pdp-variant-group" id="basc-pdp-color-group">
                        <span class="basc-pdp-variant-label">
                            Màu sắc: <strong id="basc-pdp-color-selected"><?php echo htmlspecialchars($color_variants[0]['name']); ?></strong>
                        </span>
                        <div class="basc-pdp-color-swatches" role="radiogroup" aria-label="Chọn màu sắc">
                            <?php foreach ($color_variants as $ci => $cv): ?>
                                <button type="button"
                                        class="basc-pdp-swatch <?php echo ($ci === 0) ? 'is-active' : ''; ?>"
                                        role="radio"
                                        aria-checked="<?php echo ($ci === 0) ? 'true' : 'false'; ?>"
                                        aria-label="<?php echo htmlspecialchars($cv['name']); ?>"
                                        title="<?php echo htmlspecialchars($cv['name']); ?>"
                                        data-color-name="<?php echo htmlspecialchars($cv['name']); ?>"
                                        onclick="selectProductColor(this)">
                                    <span class="basc-pdp-swatch-dot" style="background: <?php echo htmlspecialchars($cv['hex']); ?>;"></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- 2.1 Phân loại Khu vực sử dụng (CHỈ HIỆN KHI ĐƯỢC CONFIG TRONG CMS) -->
                    <?php if (!empty($area_variants)): ?>
                    <div class="basc-pdp-variant-group" id="basc-pdp-area-group">
                        <span class="basc-pdp-variant-label">
                            Khu vực sử dụng: <strong id="basc-pdp-area-selected"><?php echo htmlspecialchars($area_variants[0]); ?></strong>
                        </span>
                        <div class="basc-pdp-area-pills" role="radiogroup" aria-label="Chọn khu vực sử dụng">
                            <?php foreach ($area_variants as $ai => $av): ?>
                                <button type="button"
                                        class="basc-pdp-area-pill <?php echo ($ai === 0) ? 'is-active' : ''; ?>"
                                        role="radio"
                                        aria-checked="<?php echo ($ai === 0) ? 'true' : 'false'; ?>"
                                        data-area-name="<?php echo htmlspecialchars($av); ?>"
                                        onclick="selectProductArea(this)">
                                    <?php echo htmlspecialchars($av); ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Số lượng -->
                    <div class="basc-pdp-qty-row">
                        <span class="basc-pdp-variant-label">Số lượng</span>
                        <div class="basc-pdp-qty-box">
                            <button type="button" onclick="decreaseQty()" aria-label="Giảm số lượng">&minus;</button>
                            <input type="number" id="detail-product-qty" value="1" min="1" max="999" readonly>
                            <button type="button" onclick="increaseQty()" aria-label="Tăng số lượng">+</button>
                        </div>
                        <?php if ($wholesale_note !== ''): ?>
                            <span class="basc-pdp-wholesale-note"><?php echo htmlspecialchars($wholesale_note); ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- 2 Nút mua hàng -->
                    <div class="basc-pdp-cta-row">
                        <button type="button"
                                id="btn-detail-add-cart"
                                class="basc-pdp-btn-cart"
                                data-id="<?php echo (int) $obj_detail['nid']; ?>"
                                data-name="<?php echo htmlspecialchars($prod_name); ?>"
                                data-price="<?php echo $prod_price; ?>"
                                data-img="<?php echo htmlspecialchars($img_main); ?>"
                                data-qty="1"
                                onclick="detailAddToCart(this)">
                            <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ
                        </button>
                        <button type="button" class="basc-pdp-btn-buy" onclick="buyProductNow()">
                            <i class="fa-solid fa-bolt"></i> Mua ngay
                        </button>
                    </div>

                    <!-- Thanh gọi đặt hàng / tư vấn kỹ thuật -->
                    <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>" class="basc-pdp-hotline-bar">
                        <span class="basc-pdp-hotline-ic"><i class="fa-solid fa-phone"></i></span>
                        <span class="basc-pdp-hotline-copy">
                            <small>Gọi đặt hàng &middot; Tư vấn kỹ thuật</small>
                            <strong><?php echo htmlspecialchars($cfg_hotline); ?></strong>
                        </span>
                        <span class="basc-pdp-hotline-go">Gọi ngay &rarr;</span>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 2.2 USP DÀN NGANG 4 CỘT (TOÀN CHIỀU RỘNG, HẾT KHOẢNG TRẮNG TRÁI)    -->
    <!-- =================================================================== -->
    <section class="basc-pdp-usp-sec" aria-label="Cam kết sản phẩm BASE">
        <div class="basc-container">
            <div class="basc-pdp-usp-strip">
                <?php foreach ($trust_list as $t_item):
                    $t_icon = !empty($t_item['ctag']) ? trim((string) $t_item['ctag']) : 'fa-solid fa-circle-check';
                    if (strpos($t_icon, 'fa-') !== false && strpos($t_icon, 'fa-solid') === false && strpos($t_icon, 'fa-regular') === false && strpos($t_icon, 'fas') === false) {
                        $t_icon = 'fa-solid ' . $t_icon;
                    }
                ?>
                    <div class="basc-pdp-usp-item">
                        <i class="<?php echo htmlspecialchars($t_icon); ?>"></i>
                        <div>
                            <strong><?php echo htmlspecialchars($t_item['cmodule'] ?? ''); ?></strong>
                            <?php if (!empty($t_item['cnote'])): ?>
                                <span><?php echo htmlspecialchars($t_item['cnote']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 2.3 THÔNG SỐ KỸ THUẬT (NGAY DƯỚI SECTION USP)                       -->
    <!-- =================================================================== -->
    <section class="basc-pdp-specs-sec" id="thong-so">
        <div class="basc-container">
            <div class="basc-pdp-specs-card">
                <h2 class="basc-pdp-sec-title">Thông số kỹ thuật</h2>

                <?php if (!empty($specs_rows)): ?>
                    <div class="basc-pdp-specs-grid">
                        <?php foreach ($specs_rows as $sp): ?>
                            <div class="basc-pdp-spec-row">
                                <span><?php echo htmlspecialchars($sp['label']); ?></span>
                                <strong><?php echo htmlspecialchars($sp['value']); ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($legacy_specs_html !== ''): ?>
                    <div class="basc-pdp-specs-legacy rt">
                        <?php echo function_exists('render_rich_content_media') ? render_rich_content_media($legacy_specs_html) : fix_content_images($legacy_specs_html); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($suitable_list)): ?>
                    <div class="basc-pdp-suitable-row">
                        <span class="basc-pdp-suitable-lbl">Phù hợp sử dụng:</span>
                        <?php foreach ($suitable_list as $sf): ?>
                            <span class="basc-pdp-suitable-pill">
                                <i class="fa-solid fa-check"></i> <?php echo htmlspecialchars($sf); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 2.4 VÌ SAO NÊN CHỌN {TÊN SẢN PHẨM}?                                 -->
    <!-- =================================================================== -->
    <section class="basc-pdp-why-sec">
        <div class="basc-container">
            <h2 class="basc-pdp-why-title">Vì sao nên chọn <span><?php echo htmlspecialchars($prod_name); ?></span>?</h2>
            <p class="basc-pdp-why-sub"><?php echo htmlspecialchars($why_subtitle); ?></p>

            <div class="basc-pdp-why-grid">
                <?php foreach ($why_items as $wi):
                    $w_ic = $wi['icon'];
                    if (strpos($w_ic, 'fa-') !== false && strpos($w_ic, 'fa-solid') === false && strpos($w_ic, 'fa-regular') === false && strpos($w_ic, 'fas') === false) {
                        $w_ic = 'fa-solid ' . $w_ic;
                    }
                ?>
                    <article class="basc-pdp-why-card">
                        <span class="basc-pdp-why-ic"><i class="<?php echo htmlspecialchars($w_ic); ?>"></i></span>
                        <h3><?php echo htmlspecialchars($wi['title']); ?></h3>
                        <p><?php echo htmlspecialchars($wi['desc']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 2.5 MÔ TẢ SẢN PHẨM RICH TEXT (TOC + ẢNH + YOUTUBE/TIKTOK + THU GỌN) -->
    <!-- =================================================================== -->
    <section class="basc-pdp-desc-sec" id="mo-ta">
        <div class="basc-container">
            <div class="basc-pdp-desc-card">
                <nav class="basc-pdp-toc" id="basc-pdp-toc-wrap" aria-label="Mục lục mô tả sản phẩm">
                    <span class="basc-pdp-toc-title">MỤC LỤC</span>
                    <ul id="basc-pdp-toc-list"></ul>
                </nav>

                <div class="basc-pdp-desc-main">
                    <div class="basc-pdp-rt rt" id="basc-pdp-rt-body">
                        <?php if ($detail_html_raw !== ''): ?>
                            <?php echo function_exists('render_rich_content_media') ? render_rich_content_media($detail_html_raw) : fix_content_images($detail_html_raw); ?>
                        <?php else: ?>
                            <h2><?php echo htmlspecialchars($prod_name); ?> là gì?</h2>
                            <p><?php echo htmlspecialchars($prod_name); ?> là vật tư chà ron gạch cao cấp do BASE phân phối chính hãng, đáp ứng tiêu chuẩn độ bền, chống thấm và thẩm mỹ cho công trình dân dụng lẫn thương mại.</p>
                            <h2>Ưu điểm nổi bật khi thi công</h2>
                            <ul>
                                <li><strong>Chống thấm tuyệt đối:</strong> Bịt kín hoàn toàn mạch gạch, hạn chế nước thấm xuống nền sàn.</li>
                                <li><strong>Bề mặt mịn đẹp, dễ vệ sinh:</strong> Hạn chế bám dầu mỡ, bụi bẩn và nấm mốc đen ron.</li>
                                <li><strong>Bền màu dài lâu:</strong> Không co ngót, không nứt vỡ theo thời gian sử dụng.</li>
                            </ul>
                        <?php endif; ?>

                        <?php if (!empty($video_links)): ?>
                            <h2 id="video-huong-dan-san-pham">Video hướng dẫn &amp; thực tế sản phẩm</h2>
                            <div class="basc-pdp-videos-grid">
                                <?php foreach ($video_links as $v_url):
                                    $v_embed = '<p>' . htmlspecialchars($v_url) . '</p>';
                                    echo function_exists('render_rich_content_media') ? render_rich_content_media($v_embed) : '';
                                endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="basc-pdp-rt-fade" id="basc-pdp-rt-fade" style="display:none;"></div>
                    <div class="basc-pdp-rt-toggle-wrap" id="basc-pdp-rt-toggle-wrap" style="display:none;">
                        <button type="button" class="basc-pdp-rt-toggle-btn" id="basc-pdp-rt-toggle-btn">
                            Xem thêm nội dung <i class="fa-solid fa-chevron-down"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 2.6.1 SERVICE CTA (SHORT): BẠN CẦN ĐỘI NGŨ THI CÔNG?                -->
    <!-- =================================================================== -->
    <section class="basc-pdp-srv-cta-sec" id="dich-vu-thi-cong">
        <div class="basc-container">
            <div class="basc-pdp-srv-cta-card">
                <div class="basc-pdp-srv-cta-top">
                    <div class="basc-pdp-srv-cta-copy">
                        <span class="basc-pdp-srv-eyebrow">DỊCH VỤ THI CÔNG</span>
                        <h2>Bạn cần đội ngũ thi công?</h2>
                        <p>BASE có đội thợ chà ron chuyên nghiệp, nhận thi công trọn gói tại TP.HCM &amp; các tỉnh lân cận.</p>
                    </div>
                    <div class="basc-pdp-srv-cta-btns">
                        <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>" class="btn-basc btn-basc-cta">
                            <i class="fa-solid fa-phone"></i> Gọi <?php echo htmlspecialchars($cfg_hotline); ?>
                        </a>
                        <a href="<?php echo base_url('lien-he'); ?>" class="basc-pdp-btn-outline-dark">
                            Gửi yêu cầu liên hệ
                        </a>
                    </div>
                </div>

                <div class="basc-pdp-srv-cta-steps">
                    <div class="basc-pdp-srv-step">
                        <span>1</span>
                        <div>
                            <strong>Khảo sát &amp; báo giá miễn phí</strong>
                            <p>Báo giá chi tiết từng hạng mục, không phát sinh sau khi chốt.</p>
                        </div>
                    </div>
                    <div class="basc-pdp-srv-step">
                        <span>2</span>
                        <div>
                            <strong>Thợ chuyên ron epoxy</strong>
                            <p>Thi công mẫu, chốt màu với bạn trước khi làm đại trà.</p>
                        </div>
                    </div>
                    <div class="basc-pdp-srv-step">
                        <span>3</span>
                        <div>
                            <strong>Vật tư chính hãng, nghiệm thu rõ ràng</strong>
                            <p>Keo có CO/CQ; kiểm tra, vệ sinh và nghiệm thu trước khi bàn giao.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 2.6.2 DỤNG CỤ THI CÔNG ĐI KÈM                                       -->
    <!-- =================================================================== -->
    <?php if (!empty($related_tools)): ?>
    <section class="basc-pdp-tools-sec">
        <div class="basc-container">
            <div class="basc-pdp-tools-head">
                <div>
                    <h2>Dụng cụ thi công <span>đi kèm</span></h2>
                    <p>Mua kèm để thi công nhanh, đều ron và đẹp hơn</p>
                </div>
                <a href="<?php echo base_url('san-pham'); ?>" class="basc-see-all-link">Xem tất cả &rarr;</a>
            </div>

            <div class="basc-pdp-tools-grid">
                <?php foreach ($related_tools as $rel):
                    $rel_img = '';
                    $rel_has_img = false;
                    if (!empty($rel['cimage_resize']) && file_exists(FCPATH . 'upload/images_product/resize_images/' . $rel['cimage_resize'])) {
                        $rel_img = base_url('upload/images_product/resize_images/' . $rel['cimage_resize']);
                        $rel_has_img = true;
                    } elseif (!empty($rel['cimage']) && file_exists(FCPATH . 'upload/images_product/full_images/' . $rel['cimage'])) {
                        $rel_img = base_url('upload/images_product/full_images/' . $rel['cimage']);
                        $rel_has_img = true;
                    }
                    $rel_url = base_url('san-pham/' . $rel['ccode']);
                    $rel_ps  = isset($rel['fprice_sale']) ? (float) $rel['fprice_sale'] : 0;
                    $rel_po  = isset($rel['fprice']) ? (float) $rel['fprice'] : 0;
                    $rel_pe  = $rel_ps > 0 ? $rel_ps : $rel_po;
                    $rel_pstr = $rel_pe > 0 ? number_format($rel_pe, 0, ',', '.') . 'đ' : 'Liên hệ';
                ?>
                    <article class="basc-pdp-tool-card">
                        <a href="<?php echo $rel_url; ?>" class="basc-pdp-tool-thumb">
                            <?php if ($rel_has_img): ?>
                                <img src="<?php echo $rel_img; ?>" alt="<?php echo htmlspecialchars($rel['cproducts']); ?>" loading="lazy">
                            <?php else: ?>
                                <i class="fa-solid fa-toolbox"></i>
                            <?php endif; ?>
                        </a>
                        <div class="basc-pdp-tool-body">
                            <a href="<?php echo $rel_url; ?>" class="basc-pdp-tool-name"><?php echo htmlspecialchars($rel['cproducts']); ?></a>
                            <div class="basc-pdp-tool-foot">
                                <strong><?php echo $rel_pstr; ?></strong>
                                <button type="button"
                                        class="basc-pdp-tool-add js-add-cart"
                                        aria-label="Thêm <?php echo htmlspecialchars($rel['cproducts']); ?> vào giỏ"
                                        data-id="<?php echo (int) $rel['nid']; ?>"
                                        data-name="<?php echo htmlspecialchars($rel['cproducts']); ?>"
                                        data-price="<?php echo $rel_pe; ?>"
                                        data-price-str="<?php echo $rel_pstr; ?>"
                                        data-img="<?php echo htmlspecialchars($rel_img); ?>"
                                        data-icon="fa-toolbox">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- =================================================================== -->
    <!-- 2.6.3 CÂU HỎI THƯỜNG GẶP                                            -->
    <!-- =================================================================== -->
    <?php if (!empty($render_faqs)): ?>
    <section class="basc-pdp-faq-sec" id="faq">
        <div class="basc-container">
            <h2 class="basc-pdp-faq-title">Câu hỏi thường gặp</h2>
            <div class="basc-faq-list basc-faq-list-v2">
                <?php foreach ($render_faqs as $f_idx => $fq): ?>
                    <div class="basc-faq-item <?php echo ($f_idx === 0) ? 'is-open' : ''; ?>">
                        <button type="button" class="basc-faq-q">
                            <span><?php echo htmlspecialchars($fq['q']); ?></span>
                            <i class="fa-solid fa-plus"></i>
                        </button>
                        <div class="basc-faq-a" <?php echo ($f_idx === 0) ? 'style="max-height:500px;"' : ''; ?>>
                            <div class="basc-faq-a-inner"><?php echo nl2br(htmlspecialchars($fq['a'])); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- =================================================================== -->
    <!-- 2.6.4 FINAL CTA BANNER ĐÓNG PHỄU MUA HÀNG                           -->
    <!-- =================================================================== -->
    <section class="basc-pdp-final-cta-sec" id="mua-ngay">
        <div class="basc-container">
            <div class="basc-pdp-final-cta-card">
                <div class="basc-pdp-final-thumb">
                    <?php if ($has_img_main): ?>
                        <img src="<?php echo $img_main; ?>" alt="<?php echo htmlspecialchars($prod_name); ?>">
                    <?php else: ?>
                        <i class="fa-solid fa-box-open"></i>
                    <?php endif; ?>
                </div>
                <div class="basc-pdp-final-info">
                    <span class="basc-pdp-final-eyebrow">SẴN SÀNG LÀM MỚI ĐƯỜNG RON?</span>
                    <h3><?php echo htmlspecialchars($prod_name); ?></h3>
                    <div class="basc-pdp-final-price-row">
                        <strong><?php echo $price_str; ?></strong>
                        <?php if ($has_discount): ?>
                            <del><?php echo number_format($price_old, 0, ',', '.'); ?>đ</del>
                        <?php endif; ?>
                        <span id="basc-pdp-final-variant-summary">
                            <?php
                            $v_parts = [];
                            if (!empty($color_variants)) $v_parts[] = 'Màu: ' . $color_variants[0]['name'];
                            if (!empty($area_variants))  $v_parts[] = $area_variants[0];
                            echo !empty($v_parts) ? ('&middot; ' . htmlspecialchars(implode(' · ', $v_parts))) : '';
                            ?>
                        </span>
                    </div>
                </div>
                <div class="basc-pdp-final-actions">
                    <div class="basc-pdp-final-btns">
                        <button type="button" class="basc-pdp-final-btn-cart" onclick="detailAddToCart(document.getElementById('btn-detail-add-cart'))">
                            Thêm vào giỏ
                        </button>
                        <button type="button" class="basc-pdp-final-btn-buy" onclick="buyProductNow()">
                            Mua ngay
                        </button>
                    </div>
                    <div class="basc-pdp-final-wholesale">
                        Mua số lượng lớn? <a href="<?php echo base_url('lien-he'); ?>">Nhận báo giá sỉ</a> &middot; <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>"><?php echo htmlspecialchars($cfg_hotline); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<!-- Image Lightbox Modal Phóng To Ảnh -->
<div id="imageLightboxModal" class="image-lightbox-modal" onclick="closeImagePopup(event)">
    <span class="image-lightbox-close" onclick="closeImagePopup(event)" title="Đóng">&times;</span>
    <div class="image-lightbox-content" onclick="event.stopPropagation()">
        <img id="imageLightboxImg" src="" alt="Ảnh phóng to">
    </div>
</div>

<script>
var bascSelectedColor = <?php echo json_encode(!empty($color_variants) ? $color_variants[0]['name'] : ''); ?>;
var bascSelectedArea  = <?php echo json_encode(!empty($area_variants) ? $area_variants[0] : ''); ?>;

function updateFinalVariantSummary() {
    var el = document.getElementById('basc-pdp-final-variant-summary');
    if (!el) return;
    var parts = [];
    if (bascSelectedColor) parts.push('Màu: ' + bascSelectedColor);
    if (bascSelectedArea)  parts.push(bascSelectedArea);
    el.innerHTML = parts.length ? ('&middot; ' + parts.join(' &middot; ')) : '';
}

function selectProductColor(btn) {
    if (!btn) return;
    var name = btn.getAttribute('data-color-name') || '';
    bascSelectedColor = name;
    document.querySelectorAll('.basc-pdp-swatch').forEach(function(b) {
        var on = (b === btn);
        b.classList.toggle('is-active', on);
        b.setAttribute('aria-checked', on ? 'true' : 'false');
    });
    var lbl = document.getElementById('basc-pdp-color-selected');
    if (lbl) lbl.textContent = name;
    updateFinalVariantSummary();
}

function selectProductArea(btn) {
    if (!btn) return;
    var name = btn.getAttribute('data-area-name') || '';
    bascSelectedArea = name;
    document.querySelectorAll('.basc-pdp-area-pill').forEach(function(b) {
        var on = (b === btn);
        b.classList.toggle('is-active', on);
        b.setAttribute('aria-checked', on ? 'true' : 'false');
    });
    var lbl = document.getElementById('basc-pdp-area-selected');
    if (lbl) lbl.textContent = name;
    updateFinalVariantSummary();
}

function changeProductImage(elem, imgSrc) {
    var mainWrap = document.querySelector('.basc-pdp-main-img');
    var mainImg = document.getElementById('main-product-img');
    if (!mainImg && mainWrap) {
        mainWrap.innerHTML = '<img id="main-product-img" src="' + imgSrc + '" alt="Ảnh sản phẩm">';
        mainWrap.onclick = function() { openImagePopup(document.getElementById('main-product-img')); };
    } else if (mainImg) {
        mainImg.src = imgSrc;
    }
    document.querySelectorAll('.basc-pdp-thumb').forEach(function(th) {
        th.classList.remove('is-active');
    });
    if (elem) elem.classList.add('is-active');
}

function increaseQty() {
    var input = document.getElementById('detail-product-qty');
    var btnAdd = document.getElementById('btn-detail-add-cart');
    if (input) {
        var current = parseInt(input.value, 10) || 1;
        input.value = current + 1;
        if (btnAdd) btnAdd.setAttribute('data-qty', input.value);
    }
}

function decreaseQty() {
    var input = document.getElementById('detail-product-qty');
    var btnAdd = document.getElementById('btn-detail-add-cart');
    if (input) {
        var current = parseInt(input.value, 10) || 1;
        if (current > 1) {
            input.value = current - 1;
            if (btnAdd) btnAdd.setAttribute('data-qty', input.value);
        }
    }
}

function getEffectiveProductName(baseName) {
    var suffix = [];
    if (bascSelectedColor) suffix.push('Màu: ' + bascSelectedColor);
    if (bascSelectedArea)  suffix.push(bascSelectedArea);
    return suffix.length ? (baseName + ' (' + suffix.join(' - ') + ')') : baseName;
}

function detailAddToCart(btn) {
    var qtyInput = document.getElementById('detail-product-qty');
    var qty = qtyInput ? (parseInt(qtyInput.value, 10) || 1) : 1;
    if (!btn) return;
    btn.setAttribute('data-qty', qty);
    var id = parseInt(btn.getAttribute('data-id') || '0', 10);
    var baseName = btn.getAttribute('data-name') || 'Sản phẩm BASE';
    var name = getEffectiveProductName(baseName);
    var price = parseFloat(btn.getAttribute('data-price') || '0');
    var img = btn.getAttribute('data-img') || '';

    if (window.BASC_CART && typeof window.BASC_CART.addItem === 'function') {
        window.BASC_CART.addItem({
            id: (bascSelectedColor || bascSelectedArea) ? 0 : id,
            name: name,
            price: price,
            img: img,
            qty: qty
        }, true);
    }
    var oldHtml = '<i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ';
    btn.innerHTML = '<i class="fa-solid fa-check"></i> Đã thêm (' + qty + ')!';
    setTimeout(function() { btn.innerHTML = oldHtml; }, 1600);
}

function buyProductNow() {
    var btn = document.getElementById('btn-detail-add-cart');
    var qtyInput = document.getElementById('detail-product-qty');
    var qty = qtyInput ? (parseInt(qtyInput.value, 10) || 1) : 1;
    if (btn) {
        var id = parseInt(btn.getAttribute('data-id') || '0', 10);
        var baseName = btn.getAttribute('data-name') || 'Sản phẩm BASE';
        var name = getEffectiveProductName(baseName);
        var price = parseFloat(btn.getAttribute('data-price') || '0');
        var img = btn.getAttribute('data-img') || '';
        if (window.BASC_CART && typeof window.BASC_CART.addItem === 'function') {
            window.BASC_CART.addItem({
                id: (bascSelectedColor || bascSelectedArea) ? 0 : id,
                name: name,
                price: price,
                img: img,
                qty: qty
            }, false);
        }
    }
    if (window.BASC_CART && typeof window.BASC_CART.openModal === 'function') {
        window.BASC_CART.openModal();
    }
}

function openImagePopup(target) {
    var modal = document.getElementById('imageLightboxModal');
    var modalImg = document.getElementById('imageLightboxImg');
    if (!modal || !modalImg) return;
    var src = (typeof target === 'string') ? target : (target && target.src ? target.src : '');
    if (src) {
        modalImg.src = src;
        modal.classList.add('active');
    }
}

function closeImagePopup() {
    var modal = document.getElementById('imageLightboxModal');
    if (modal) modal.classList.remove('active');
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeImagePopup();
});
</script>

<script>
// Tracking GA4: sự kiện xem sản phẩm chi tiết (view_item)
window.dataLayer = window.dataLayer || [];
window.dataLayer.push({
    event: 'view_item',
    ecommerce: {
        currency: 'VND',
        value: <?php echo (float) $prod_price; ?>,
        items: [{
            item_id: '<?php echo (int) $obj_detail['nid']; ?>',
            item_name: <?php echo json_encode($prod_name, JSON_UNESCAPED_UNICODE); ?>,
            price: <?php echo (float) $prod_price; ?>,
            quantity: 1,
            item_brand: <?php echo json_encode($brand_name, JSON_UNESCAPED_UNICODE); ?>,
            item_category: <?php echo json_encode($cat_name, JSON_UNESCAPED_UNICODE); ?>
        }]
    }
});
</script>

<?php
$this->load->view('modules/mod_footer');
$this->load->view('footer');
?>
