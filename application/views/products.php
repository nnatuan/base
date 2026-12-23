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

$site_configs = !empty($site_configs) ? $site_configs : [];
$cfg = function ($code, $default = '') use ($site_configs) {
    if (!empty($site_configs[$code]) && trim((string) $site_configs[$code]) !== '') {
        return $site_configs[$code];
    }
    return $default;
};

$event_mode         = isset($event_mode) ? $event_mode : 'all';
$list_products      = isset($list_products) && is_array($list_products) ? $list_products : [];
$total_row          = isset($total_row) ? (int) $total_row : count($list_products);
$total_all_products = isset($total_all_products) ? (int) $total_all_products : $total_row;
$ncurr_page         = (!empty($ncurr_page) && $ncurr_page > 0) ? (int) $ncurr_page : 1;
$ntotal_page        = (!empty($ntotal_page) && $ntotal_page > 0) ? (int) $ntotal_page : 1;
$base_page_url      = !empty($base_page_url) ? $base_page_url : base_url('san-pham');

$active_cat   = isset($active_cat) ? (string) $active_cat : '';
$active_brand = isset($active_brand) ? (string) $active_brand : '';
$active_area  = isset($active_area) ? (string) $active_area : '';
$search_q     = isset($search_q) ? (string) $search_q : '';
$sort_by      = isset($sort_by) ? (string) $sort_by : 'popular';

$all_cats   = !empty($all_cats) ? $all_cats : [];
$all_brands = !empty($all_brands) ? $all_brands : [];
$all_areas  = !empty($all_areas) ? $all_areas : [];
$cat_counts   = !empty($cat_counts) ? $cat_counts : [];
$brand_counts = !empty($brand_counts) ? $brand_counts : [];
$area_counts  = !empty($area_counts) ? $area_counts : [];
$brand_all_count = isset($brand_all_count) ? (int) $brand_all_count : $total_all_products;

// Helper build URL thông minh: ưu tiên URL chuẩn SEO /san-pham/{type}/{slug} cho filter chính, giữ các filter kết hợp dưới dạng query string
$build_filter_url = function ($override = []) use ($active_cat, $active_brand, $active_area, $search_q, $sort_by) {
    $cat   = array_key_exists('cat', $override) ? (string) $override['cat'] : $active_cat;
    $brand = array_key_exists('brand', $override) ? (string) $override['brand'] : $active_brand;
    $area  = array_key_exists('area', $override) ? (string) $override['area'] : $active_area;
    $q     = array_key_exists('q', $override) ? (string) $override['q'] : $search_q;
    $sort  = array_key_exists('sort', $override) ? (string) $override['sort'] : $sort_by;

    $path = 'san-pham';
    $qs   = [];

    if ($brand !== '' && $cat === '' && $area === '') {
        $path = 'san-pham/thuong-hieu/' . $brand;
    } elseif ($cat !== '' && $brand === '' && $area === '') {
        $path = 'san-pham/danh-muc/' . $cat;
    } elseif ($area !== '' && $brand === '' && $cat === '') {
        $path = 'san-pham/khu-vuc/' . $area;
    } else {
        // Khi kết hợp nhiều filter, ưu tiên 1 chiều làm path SEO, chiều còn lại đưa vào query string
        if ($brand !== '') {
            $path = 'san-pham/thuong-hieu/' . $brand;
            if ($cat !== '')  $qs['cat']  = $cat;
            if ($area !== '') $qs['area'] = $area;
        } elseif ($cat !== '') {
            $path = 'san-pham/danh-muc/' . $cat;
            if ($area !== '') $qs['area'] = $area;
        } elseif ($area !== '') {
            $path = 'san-pham/khu-vuc/' . $area;
        }
    }

    if ($q !== '') $qs['q'] = $q;
    if ($sort !== '' && $sort !== 'popular') $qs['sort'] = $sort;

    $url = base_url($path);
    if (!empty($qs)) {
        $url .= '?' . http_build_query($qs);
    }
    return $url;
};

// Giữ query string cho phân trang
$page_qs = [];
if ($event_mode !== 'list_cat' && $active_cat !== '')     $page_qs['cat']   = $active_cat;
if ($event_mode !== 'list_brand' && $active_brand !== '') $page_qs['brand'] = $active_brand;
if ($event_mode !== 'list_area' && $active_area !== '')   $page_qs['area']  = $active_area;
if ($search_q !== '')                                     $page_qs['q']     = $search_q;
if ($sort_by !== '' && $sort_by !== 'popular')            $page_qs['sort']  = $sort_by;
$page_qs_str = !empty($page_qs) ? ('?' . http_build_query($page_qs)) : '';

// Danh sách active chips để xóa nhanh
$active_chips = [];
if ($search_q !== '') {
    $active_chips[] = ['label' => '“' . $search_q . '”', 'url' => $build_filter_url(['q' => ''])];
}
if ($active_cat !== '') {
    $c_lbl = !empty($obj_cat['ccat_products']) ? $obj_cat['ccat_products'] : $active_cat;
    $active_chips[] = ['label' => $c_lbl, 'url' => $build_filter_url(['cat' => ''])];
}
if ($active_brand !== '') {
    $b_lbl = !empty($obj_brand['cbrand_products']) ? $obj_brand['cbrand_products'] : strtoupper($active_brand);
    $active_chips[] = ['label' => $b_lbl, 'url' => $build_filter_url(['brand' => ''])];
}
if ($active_area !== '') {
    $a_lbl = !empty($obj_area['cname']) ? $obj_area['cname'] : $active_area;
    $active_chips[] = ['label' => $a_lbl, 'url' => $build_filter_url(['area' => ''])];
}
$has_active_filter = !empty($active_chips);

// Map tên khu vực theo slug để hiện chip trên card
$area_name_map = [];
foreach ($all_areas as $a_it) {
    $area_name_map[$a_it['ccode']] = $a_it['cname'];
}

// 4 Box USP từ CMS (base_tmodule ccode='product_trust')
$default_trust = [
    ['cmodule' => 'Hàng chính hãng 100%',     'ctag' => 'fa-solid fa-award',             'cnote' => 'Đầy đủ chứng từ, xuất xứ'],
    ['cmodule' => 'Giao hàng toàn quốc',      'ctag' => 'fa-solid fa-truck-fast',        'cnote' => 'Nội thành TP.HCM giao nhanh'],
    ['cmodule' => 'Tư vấn kỹ thuật 24/7',     'ctag' => 'fa-solid fa-headset',           'cnote' => 'Chọn đúng keo, đúng màu'],
    ['cmodule' => 'Đổi 1-1 lỗi nhà sản xuất', 'ctag' => 'fa-solid fa-rotate',            'cnote' => 'Mua an tâm, hậu mãi rõ ràng'],
];
$trust_list = !empty($product_trust_items) ? array_slice($product_trust_items, 0, 4) : $default_trust;

// Breadcrumb JSON-LD động
$bc_items = [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Trang chủ', 'item' => base_url()],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Sản phẩm',  'item' => base_url('san-pham')],
];
if ($event_mode !== 'all') {
    $bc_items[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $hero_title, 'item' => $base_page_url];
}
?>
<script type="application/ld+json">
<?php echo json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => $bc_items,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
</script>

<main class="basc-plp-page">

    <!-- =================================================================== -->
    <!-- 1.1 HERO BANNER GRADIENT ĐỎ ĐÔ (ĐỒNG BỘ TRANG DỊCH VỤ)              -->
    <!-- =================================================================== -->
    <section class="basc-plp-hero">
        <div class="basc-container">
            <nav class="basc-plp-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo base_url(); ?>">Trang chủ</a>
                <span>&rsaquo;</span>
                <?php if ($event_mode === 'all'): ?>
                    <span class="is-current">Sản phẩm</span>
                <?php else: ?>
                    <a href="<?php echo base_url('san-pham'); ?>">Sản phẩm</a>
                    <span>&rsaquo;</span>
                    <span class="is-current"><?php echo htmlspecialchars($hero_title); ?></span>
                <?php endif; ?>
            </nav>

            <h1 class="basc-plp-hero-title"><?php echo htmlspecialchars($hero_title); ?></h1>
            <p class="basc-plp-hero-desc">
                <strong><?php echo $total_row; ?> sản phẩm:</strong> <?php echo htmlspecialchars($hero_desc); ?>
            </p>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 1.2 THANH TÌM KIẾM + SẮP XẾP + FILTER NGANG THEO BRAND              -->
    <!-- =================================================================== -->
    <section class="basc-plp-search-wrap" aria-label="Tìm kiếm và lọc nhanh theo thương hiệu">
        <div class="basc-container">
            <div class="basc-plp-search-card">
                <form action="<?php echo htmlspecialchars($base_page_url); ?>" method="get" class="basc-plp-search-form" id="basc-plp-search-form">
                    <?php if ($event_mode !== 'list_cat' && $active_cat !== ''): ?>
                        <input type="hidden" name="cat" value="<?php echo htmlspecialchars($active_cat); ?>">
                    <?php endif; ?>
                    <?php if ($event_mode !== 'list_brand' && $active_brand !== ''): ?>
                        <input type="hidden" name="brand" value="<?php echo htmlspecialchars($active_brand); ?>">
                    <?php endif; ?>
                    <?php if ($event_mode !== 'list_area' && $active_area !== ''): ?>
                        <input type="hidden" name="area" value="<?php echo htmlspecialchars($active_area); ?>">
                    <?php endif; ?>

                    <label class="basc-plp-search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text"
                               name="q"
                               id="basc-plp-q"
                               value="<?php echo htmlspecialchars($search_q); ?>"
                               placeholder="Tìm theo hãng, sản phẩm... (vd: Grano Resin, KGT, súng bắn keo)"
                               autocomplete="off">
                        <?php if ($search_q !== ''): ?>
                            <a href="<?php echo htmlspecialchars($build_filter_url(['q' => ''])); ?>" class="basc-plp-search-clear" title="Xóa từ khóa">&times;</a>
                        <?php endif; ?>
                    </label>

                    <label class="basc-plp-sort-box">
                        <span>Sắp xếp:</span>
                        <select name="sort" id="basc-plp-sort" onchange="this.form.submit()">
                            <option value="popular"    <?php echo ($sort_by === 'popular') ? 'selected' : ''; ?>>Bán chạy</option>
                            <option value="price_asc"  <?php echo ($sort_by === 'price_asc') ? 'selected' : ''; ?>>Giá thấp &rarr; cao</option>
                            <option value="price_desc" <?php echo ($sort_by === 'price_desc') ? 'selected' : ''; ?>>Giá cao &rarr; thấp</option>
                            <option value="newest"     <?php echo ($sort_by === 'newest') ? 'selected' : ''; ?>>Mới nhất</option>
                        </select>
                    </label>

                    <button type="submit" class="basc-plp-search-btn">Tìm</button>
                </form>

                <!-- Filter ngang theo Brand đối tác -->
                <div class="basc-plp-brand-chips" role="navigation" aria-label="Lọc nhanh theo thương hiệu">
                    <a href="<?php echo htmlspecialchars($build_filter_url(['brand' => ''])); ?>"
                       class="basc-plp-brand-chip is-all <?php echo ($active_brand === '') ? 'is-active' : ''; ?>"
                       data-track="cta_plp_brand_chip">
                        Tất cả &middot; <?php echo $brand_all_count; ?>
                    </a>
                    <?php foreach ($all_brands as $br):
                        $br_slug  = $br['ccode'];
                        $br_name  = $br['cbrand_products'];
                        $br_cnt   = isset($brand_counts[$br_slug]) ? (int) $brand_counts[$br_slug] : 0;
                        $is_on    = ($active_brand === $br_slug);
                        $chip_url = $build_filter_url(['brand' => $is_on ? '' : $br_slug]);
                    ?>
                        <a href="<?php echo htmlspecialchars($chip_url); ?>"
                           class="basc-plp-brand-chip <?php echo $is_on ? 'is-active' : ''; ?>"
                           data-track="cta_plp_brand_chip">
                            <?php if ($is_on): ?><i class="fa-solid fa-check"></i><?php endif; ?>
                            <?php echo htmlspecialchars($br_name); ?> &middot; <?php echo $br_cnt; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 1.3 & 1.4 BODY: SIDEBAR BỘ LỌC (DANH MỤC / THƯƠNG HIỆU / KHU VỰC)  -->
    <!--                 + LƯỚI SẢN PHẨM 2 NÚT CTA                           -->
    <!-- =================================================================== -->
    <section class="basc-plp-body">
        <div class="basc-container">
            <div class="basc-plp-layout">

                <!-- SIDEBAR TRÁI -->
                <aside class="basc-plp-sidebar" aria-label="Bộ lọc sản phẩm">
                    <div class="basc-plp-filter-card">
                        <div class="basc-plp-filter-head">
                            <strong>Bộ lọc</strong>
                            <?php if ($has_active_filter): ?>
                                <a href="<?php echo base_url('san-pham'); ?>" class="basc-plp-clear-all">Xóa lọc</a>
                            <?php endif; ?>
                        </div>

                        <!-- Nhóm 1: Danh mục -->
                        <div class="basc-plp-filter-group">
                            <h3>Danh mục</h3>
                            <ul class="basc-plp-check-list">
                                <?php foreach ($all_cats as $cat):
                                    $c_slug = $cat['ccode'];
                                    $c_cnt  = isset($cat_counts[$c_slug]) ? (int) $cat_counts[$c_slug] : 0;
                                    $c_on   = ($active_cat === $c_slug);
                                    $c_url  = $build_filter_url(['cat' => $c_on ? '' : $c_slug]);
                                ?>
                                    <li>
                                        <a href="<?php echo htmlspecialchars($c_url); ?>" class="basc-plp-check-item <?php echo $c_on ? 'is-checked' : ''; ?>" data-track="cta_plp_filter" data-track-label="Danh mục: <?php echo htmlspecialchars($cat['ccat_products']); ?>">
                                            <span class="basc-plp-chkbox"><i class="fa-solid fa-check"></i></span>
                                            <span class="basc-plp-chklabel"><?php echo htmlspecialchars($cat['ccat_products']); ?></span>
                                            <span class="basc-plp-chkcnt"><?php echo $c_cnt; ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="basc-plp-filter-divider"></div>

                        <!-- Nhóm 2: Thương hiệu -->
                        <?php if (!empty($all_brands)): ?>
                        <div class="basc-plp-filter-group">
                            <h3>Thương hiệu</h3>
                            <ul class="basc-plp-check-list">
                                <?php foreach ($all_brands as $br):
                                    $b_slug = $br['ccode'];
                                    $b_cnt  = isset($brand_counts[$b_slug]) ? (int) $brand_counts[$b_slug] : 0;
                                    $b_on   = ($active_brand === $b_slug);
                                    $b_url  = $build_filter_url(['brand' => $b_on ? '' : $b_slug]);
                                ?>
                                    <li>
                                        <a href="<?php echo htmlspecialchars($b_url); ?>" class="basc-plp-check-item <?php echo $b_on ? 'is-checked' : ''; ?>" data-track="cta_plp_filter" data-track-label="Thương hiệu: <?php echo htmlspecialchars($br['cbrand_products']); ?>">
                                            <span class="basc-plp-chkbox"><i class="fa-solid fa-check"></i></span>
                                            <span class="basc-plp-chklabel"><?php echo htmlspecialchars($br['cbrand_products']); ?></span>
                                            <span class="basc-plp-chkcnt"><?php echo $b_cnt; ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="basc-plp-filter-divider"></div>
                        <?php endif; ?>

                        <!-- Nhóm 3: Khu vực sử dụng (Dynamic từ CMS) -->
                        <div class="basc-plp-filter-group">
                            <h3>Khu vực sử dụng</h3>
                            <ul class="basc-plp-check-list">
                                <?php foreach ($all_areas as $ar):
                                    $a_slug = $ar['ccode'];
                                    $a_cnt  = isset($area_counts[$a_slug]) ? (int) $area_counts[$a_slug] : 0;
                                    $a_on   = ($active_area === $a_slug);
                                    $a_url  = $build_filter_url(['area' => $a_on ? '' : $a_slug]);
                                ?>
                                    <li>
                                        <a href="<?php echo htmlspecialchars($a_url); ?>" class="basc-plp-check-item <?php echo $a_on ? 'is-checked' : ''; ?>" data-track="cta_plp_filter" data-track-label="Khu vực: <?php echo htmlspecialchars($ar['cname']); ?>">
                                            <span class="basc-plp-chkbox"><i class="fa-solid fa-check"></i></span>
                                            <span class="basc-plp-chklabel"><?php echo htmlspecialchars($ar['cname']); ?></span>
                                            <span class="basc-plp-chkcnt"><?php echo $a_cnt; ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <!-- Box hỗ trợ báo giá sỉ / tư vấn kỹ thuật -->
                    <div class="basc-plp-support-card">
                        <strong>Cần báo giá sỉ hoặc tư vấn kỹ thuật?</strong>
                        <p>Giá sỉ theo số lượng cho thầu, thợ &amp; đại lý. Tư vấn chủng loại keo theo từng hạng mục công trình.</p>
                        <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>" class="basc-plp-support-btn">
                            <i class="fa-solid fa-phone"></i> Gọi <?php echo htmlspecialchars($cfg_hotline); ?>
                        </a>
                    </div>
                </aside>

                <!-- CỘT PHẢI: DANH SÁCH SẢN PHẨM -->
                <div class="basc-plp-main">
                    <div class="basc-plp-status-row">
                        <span class="basc-plp-count-text">
                            Hiển thị <strong><?php echo count($list_products); ?></strong> / <?php echo $total_row; ?> sản phẩm
                        </span>
                        <?php if ($has_active_filter): ?>
                            <div class="basc-plp-active-chips">
                                <?php foreach ($active_chips as $ch): ?>
                                    <a href="<?php echo htmlspecialchars($ch['url']); ?>" class="basc-plp-active-chip" title="Bỏ lọc <?php echo htmlspecialchars($ch['label']); ?>">
                                        <?php echo htmlspecialchars($ch['label']); ?> <span>&times;</span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($list_products)): ?>
                        <div class="basc-plp-grid">
                            <?php foreach ($list_products as $item):
                                $has_img = false;
                                $img_src = '';
                                if (!empty($item['cimage_resize']) && file_exists(FCPATH . 'upload/images_product/resize_images/' . $item['cimage_resize'])) {
                                    $img_src = base_url('upload/images_product/resize_images/' . $item['cimage_resize']);
                                    $has_img = true;
                                } elseif (!empty($item['cimage']) && file_exists(FCPATH . 'upload/images_product/full_images/' . $item['cimage'])) {
                                    $img_src = base_url('upload/images_product/full_images/' . $item['cimage']);
                                    $has_img = true;
                                }

                                $detail_url = base_url('san-pham/' . $item['ccode']);
                                $brand_name = !empty($item['brand_name']) ? trim((string) $item['brand_name']) : '';
                                $cat_name   = !empty($item['cat_name']) ? trim((string) $item['cat_name']) : 'Vật tư ron gạch';
                                $badge      = !empty($item['ctag']) ? trim((string) $item['ctag']) : '';

                                $price_sale = isset($item['fprice_sale']) ? (float) $item['fprice_sale'] : 0;
                                $price_old  = isset($item['fprice']) ? (float) $item['fprice'] : 0;
                                $price_eff  = $price_sale > 0 ? $price_sale : $price_old;
                                $price_str  = $price_eff > 0 ? number_format($price_eff, 0, ',', '.') . 'đ' : 'Liên hệ';
                                $old_str    = ($price_sale > 0 && $price_old > $price_sale) ? number_format($price_old, 0, ',', '.') . 'đ' : '';
                                $prod_id    = !empty($item['nid']) ? (int) $item['nid'] : 0;

                                // Mô tả ngắn sạch HTML
                                $desc = !empty($item['cdescription']) ? trim(strip_tags(html_entity_decode((string) $item['cdescription'], ENT_QUOTES, 'UTF-8'))) : '';
                                $desc = preg_replace('/\s+/', ' ', $desc);
                                if (mb_strlen($desc, 'UTF-8') > 90) {
                                    $desc = mb_substr($desc, 0, 87, 'UTF-8') . '...';
                                }

                                // Chips ngắn: Khu vực sử dụng + Quy cách (nếu có trong cproduct_extra)
                                $card_chips = [];
                                $p_extra = !empty($item['cproduct_extra']) ? json_decode($item['cproduct_extra'], true) : [];
                                if (!empty($p_extra['unit_short'])) {
                                    $card_chips[] = $p_extra['unit_short'];
                                }
                                if (!empty($item['area_slugs']) && is_array($item['area_slugs'])) {
                                    $a_labels = [];
                                    foreach ($item['area_slugs'] as $as) {
                                        if (isset($area_name_map[$as])) $a_labels[] = $area_name_map[$as];
                                    }
                                    if (!empty($a_labels)) {
                                        $card_chips[] = implode(' / ', $a_labels);
                                    }
                                }
                            ?>
                                <article class="basc-plp-card" onclick="window.location.href='<?php echo $detail_url; ?>';">
                                    <div class="basc-plp-card-thumb">
                                        <?php if ($has_img): ?>
                                            <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($item['cproducts']); ?>" loading="lazy">
                                        <?php else: ?>
                                            <i class="fa-solid fa-box-open"></i>
                                        <?php endif; ?>
                                        <span class="basc-pcard-chip-auth"><i class="fa-solid fa-shield-halved"></i> Chính hãng</span>
                                        <?php if ($badge !== '' && mb_strtolower($badge, 'UTF-8') !== 'chính hãng'): ?>
                                            <span class="basc-pcard-chip-tag"><?php echo htmlspecialchars($badge); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="basc-plp-card-meta">
                                        <strong><?php echo htmlspecialchars($brand_name !== '' ? $brand_name : $cat_name); ?></strong>
                                        <?php if ($brand_name !== ''): ?>
                                            <span>&middot; <?php echo htmlspecialchars($cat_name); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <h2 class="basc-plp-card-name">
                                        <a href="<?php echo $detail_url; ?>" onclick="event.stopPropagation();">
                                            <?php echo htmlspecialchars($item['cproducts']); ?>
                                        </a>
                                    </h2>

                                    <?php if ($desc !== ''): ?>
                                        <p class="basc-plp-card-desc"><?php echo htmlspecialchars($desc); ?></p>
                                    <?php endif; ?>

                                    <?php if (!empty($card_chips)): ?>
                                        <div class="basc-plp-card-chips">
                                            <?php foreach ($card_chips as $cc): ?>
                                                <span><?php echo htmlspecialchars($cc); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="basc-plp-card-price">
                                        <strong><?php echo $price_str; ?></strong>
                                        <?php if ($old_str !== ''): ?>
                                            <del><?php echo $old_str; ?></del>
                                        <?php endif; ?>
                                    </div>

                                    <!-- 1.4 Hai nút CTA: Thêm vào giỏ + Báo giá thi công (/lien-he) -->
                                    <div class="basc-plp-card-actions" onclick="event.stopPropagation();">
                                        <button type="button"
                                                class="basc-plp-btn-cart js-add-cart"
                                                data-id="<?php echo $prod_id; ?>"
                                                data-name="<?php echo htmlspecialchars($item['cproducts']); ?>"
                                                data-price="<?php echo $price_eff; ?>"
                                                data-price-str="<?php echo $price_str; ?>"
                                                data-img="<?php echo htmlspecialchars($img_src); ?>"
                                                data-icon="fa-box-open">
                                            Thêm vào giỏ
                                        </button>
                                        <a href="<?php echo base_url('lien-he'); ?>" class="basc-plp-btn-quote" data-track="cta_product_quote">
                                            Báo giá thi công
                                        </a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <!-- Phân trang chuẩn ?page={n} (Canonical trang 2+ trỏ về /{slug}) -->
                        <?php if ($ntotal_page > 1):
                            $build_plp_page_url = function($page_num) use ($base_page_url, $page_qs) {
                                $qs = $page_qs;
                                if ($page_num > 1) {
                                    $qs['page'] = (int)$page_num;
                                } else {
                                    unset($qs['page']);
                                }
                                return $base_page_url . (!empty($qs) ? ('?' . http_build_query($qs)) : '');
                            };
                        ?>
                            <nav class="basc-plp-pagination" aria-label="Phân trang sản phẩm">
                                <?php if ($ncurr_page > 1): ?>
                                    <a href="<?php echo htmlspecialchars($build_plp_page_url($ncurr_page - 1)); ?>" aria-label="Trang trước">&lsaquo;</a>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $ntotal_page; $i++): ?>
                                    <?php if ($i == $ncurr_page): ?>
                                        <span class="is-current" aria-current="page"><?php echo $i; ?></span>
                                    <?php else: ?>
                                        <a href="<?php echo htmlspecialchars($build_plp_page_url($i)); ?>"><?php echo $i; ?></a>
                                    <?php endif; ?>
                                <?php endfor; ?>

                                <?php if ($ncurr_page < $ntotal_page): ?>
                                    <a href="<?php echo htmlspecialchars($build_plp_page_url($ncurr_page + 1)); ?>" aria-label="Trang sau">&rsaquo;</a>
                                <?php endif; ?>
                            </nav>
                        <?php endif; ?>

                    <?php else: ?>
                        <div class="basc-plp-empty">
                            <i class="fa-solid fa-box-open"></i>
                            <h3>Không có sản phẩm phù hợp</h3>
                            <p>Thử bỏ bớt bộ lọc hoặc gọi <strong><?php echo htmlspecialchars($cfg_hotline); ?></strong> để kỹ thuật viên BASE tư vấn đúng loại keo.</p>
                            <a href="<?php echo base_url('san-pham'); ?>" class="btn-basc btn-basc-primary">Xóa bộ lọc</a>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 1.5.1 USP BAR: 4 BOX NGẮN DÀN NGANG (CHỈNH ĐƯỢC TRONG CMS MODULE)   -->
    <!-- =================================================================== -->
    <section class="basc-plp-usp-section" aria-label="Cam kết từ BASE">
        <div class="basc-container">
            <div class="basc-plp-usp-card">
                <?php foreach ($trust_list as $t_item):
                    $t_icon = !empty($t_item['ctag']) ? trim((string) $t_item['ctag']) : 'fa-solid fa-circle-check';
                    if (strpos($t_icon, 'fa-') !== false && strpos($t_icon, 'fa-solid') === false && strpos($t_icon, 'fa-regular') === false && strpos($t_icon, 'fas') === false) {
                        $t_icon = 'fa-solid ' . $t_icon;
                    }
                ?>
                    <div class="basc-plp-usp-item">
                        <span class="basc-plp-usp-icon"><i class="<?php echo htmlspecialchars($t_icon); ?>"></i></span>
                        <div>
                            <strong><?php echo htmlspecialchars($t_item['cmodule'] ?? ''); ?></strong>
                            <span><?php echo htmlspecialchars($t_item['cnote'] ?? ''); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 1.5.2 GIỚI THIỆU NGẮN SEO + BÀI VIẾT HƯỚNG DẪN / SO SÁNH LIÊN QUAN  -->
    <!-- =================================================================== -->
    <section class="basc-plp-seo-section">
        <div class="basc-container">
            <div class="basc-plp-seo-card">
                <div class="basc-plp-seo-text">
                    <h2><?php echo htmlspecialchars($seo_box_title); ?></h2>
                    <?php if (!empty($seo_box_content)): ?>
                        <div class="basc-plp-seo-rich">
                            <?php echo function_exists('render_rich_content_media') ? render_rich_content_media($seo_box_content) : fix_content_images($seo_box_content); ?>
                        </div>
                    <?php else: ?>
                        <p>BASE phân phối chính hãng các dòng <strong>keo chà ron Epoxy 2 thành phần</strong> (KGT, Grano, Cetex, Demex, Joinbond) cùng đầy đủ súng bắn keo trợ lực, bi cầu miết ron, sáp bảo vệ gạch và máy cắt ron chuyên dụng. Mọi sản phẩm đều có đầy đủ chứng từ CO/CQ, bảo hành và hỗ trợ kỹ thuật thi công tận tình.</p>
                        <h3>Cách chọn keo chà ron phù hợp</h3>
                        <p>Với khu vực <strong>trong nhà</strong> (phòng khách, nhà tắm, bếp), ưu tiên keo Epoxy 2 thành phần bề mặt bóng mịn hoặc nhám mờ tiệp màu gạch, chống thấm và dễ lau dầu mỡ. Với <strong>sân thượng, ban công, hồ bơi</strong>, hãy chọn dòng keo chuyên dụng ngoài trời có khả năng kháng tia UV, chịu giãn nở nhiệt và hóa chất clo.</p>
                    <?php endif; ?>
                </div>

                <?php if (!empty($guide_news)): ?>
                <div class="basc-plp-guides-col">
                    <strong>Bài viết hướng dẫn &amp; so sánh</strong>
                    <div class="basc-plp-guides-list">
                        <?php foreach ($guide_news as $gn):
                            $gn_url = base_url('tin-tuc/' . $gn['ccode']);
                            $gn_img = '';
                            if (!empty($gn['cimage_thumb']) && file_exists(FCPATH . 'upload/image_article/' . $gn['cimage_thumb'])) {
                                $gn_img = base_url('upload/image_article/' . $gn['cimage_thumb']);
                            }
                        ?>
                            <a href="<?php echo $gn_url; ?>" class="basc-plp-guide-item">
                                <span class="basc-plp-guide-thumb">
                                    <?php if ($gn_img !== ''): ?>
                                        <img src="<?php echo $gn_img; ?>" alt="<?php echo htmlspecialchars($gn['ctitle']); ?>" loading="lazy">
                                    <?php else: ?>
                                        <i class="fa-regular fa-newspaper"></i>
                                    <?php endif; ?>
                                </span>
                                <span class="basc-plp-guide-title"><?php echo htmlspecialchars($gn['ctitle']); ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 1.5.3 SERVICE CTA BANNER CUỐI TRANG                                 -->
    <!-- =================================================================== -->
    <section class="basc-plp-cta-section">
        <div class="basc-container">
            <div class="basc-plp-cta-banner">
                <div class="basc-plp-cta-copy">
                    <span class="basc-plp-cta-eyebrow"><?php echo htmlspecialchars($cfg('prod_list_cta_eyebrow', 'DỊCH VỤ THI CÔNG TRỌN GÓI')); ?></span>
                    <h2><?php echo htmlspecialchars($cfg('prod_list_cta_title', 'Không muốn tự làm? Để đội thợ BASE thi công giúp bạn')); ?></h2>
                    <p><?php echo htmlspecialchars($cfg('prod_list_cta_desc', 'Khảo sát tận nơi, báo giá rõ ràng theo m², nghiệm thu bằng thử nước.')); ?></p>
                </div>
                <div class="basc-plp-cta-btns">
                    <a href="<?php echo base_url('lien-he'); ?>" class="btn-basc btn-basc-cta" data-track="cta_plp_banner">
                        <i class="fa-solid fa-calendar-check"></i> Đặt Lịch Khảo Sát
                    </a>
                    <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>" class="btn-basc btn-basc-outline-white">
                        <i class="fa-solid fa-phone"></i> Gọi <?php echo htmlspecialchars($cfg_hotline); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php
$this->load->view('modules/mod_footer');
$this->load->view('footer');
?>
