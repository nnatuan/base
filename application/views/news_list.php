<?php
$this->load->view('header');
$this->load->view('header_end');
$this->load->view('modules/mod_header');

$listing_mode    = !empty($listing_mode) ? $listing_mode : 'all'; // all | category | tag
$base_page_url   = !empty($base_page_url) ? $base_page_url : base_url('tin-tuc');
$cur_page        = (!empty($cur_page) && $cur_page > 0) ? (int)$cur_page : 1;
$total_page      = (!empty($total_page)) ? (int)$total_page : 1;
$total_row       = isset($total_row) ? (int)$total_row : 0;
$featured_post   = !empty($featured_post) ? $featured_post : null;
$obj_news_list   = !empty($obj_news_list) ? $obj_news_list : array();
$news_categories = !empty($news_categories) ? $news_categories : array();
$active_cat      = isset($active_cat) ? (string)$active_cat : '';
$active_cat_obj  = isset($active_cat_obj) ? $active_cat_obj : null;
$all_tags        = !empty($all_tags) ? $all_tags : array();
$active_tag      = isset($active_tag) ? (string)$active_tag : '';
$active_tag_obj  = isset($active_tag_obj) ? $active_tag_obj : null;
$search_q        = isset($search_q) ? (string)$search_q : '';

$cfg_hotline = trim((string) get_value_by_config(12));
$hotline_tel = preg_replace('/[^0-9+]/', '', $cfg_hotline);
if ($cfg_hotline === '') {
    $cfg_hotline = '0909 688 810';
    $hotline_tel = '0909688810';
}

$site_configs = !empty($site_configs) ? $site_configs : array();
$cfg = function($code, $default = '') use ($site_configs) {
    if (!empty($site_configs[$code]) && trim((string)$site_configs[$code]) !== '') {
        return $site_configs[$code];
    }
    return $default;
};

// Build pagination URL using ?page={n} (page 1 omits ?page)
$build_page_url = function($page_num) use ($base_page_url, $search_q) {
    $qs = array();
    if ($search_q !== '') {
        $qs['q'] = $search_q;
    }
    if ((int)$page_num > 1) {
        $qs['page'] = (int)$page_num;
    }
    return $base_page_url . (!empty($qs) ? ('?' . http_build_query($qs)) : '');
};

$resolve_news_img = function($item) {
    if (!empty($item['cimage_thumb']) && file_exists(FCPATH . 'upload/image_article/' . $item['cimage_thumb'])) {
        return base_url('upload/image_article/' . $item['cimage_thumb']);
    }
    if (!empty($item['cimage']) && file_exists(FCPATH . 'upload/image_article/' . $item['cimage'])) {
        return base_url('upload/image_article/' . $item['cimage']);
    }
    return '';
};
?>

<main class="basc-blog-page">

    <!-- 1. HEADER TRANG TIN TỨC / CHUYÊN MỤC / THẺ TAG -->
    <section class="basc-blog-header">
        <div class="basc-container">
            <nav class="basc-blog-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo base_url(); ?>">Trang chủ</a>
                <span>/</span>
                <?php if ($listing_mode === 'tag' && !empty($active_tag_obj)): ?>
                    <a href="<?php echo base_url('tin-tuc'); ?>">Tin tức</a>
                    <span>/</span>
                    <span class="is-current">#<?php echo htmlspecialchars($active_tag_obj['label']); ?></span>
                <?php elseif ($listing_mode === 'category' && !empty($active_cat_obj)): ?>
                    <a href="<?php echo base_url('tin-tuc'); ?>">Tin tức</a>
                    <span>/</span>
                    <span class="is-current"><?php echo htmlspecialchars($active_cat_obj['label']); ?></span>
                <?php else: ?>
                    <span class="is-current">Tin tức</span>
                <?php endif; ?>
            </nav>

            <?php if ($listing_mode === 'tag' && !empty($active_tag_obj)): ?>
                <div class="basc-blog-head-row">
                    <div>
                        <span class="basc-blog-tag-eyebrow">THẺ</span>
                        <h1>#<?php echo htmlspecialchars($active_tag_obj['label']); ?></h1>
                        <p class="basc-blog-head-sub"><?php echo $total_row; ?> bài viết được gắn thẻ này.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="basc-blog-head-row">
                    <div>
                        <h1>
                            <?php echo ($listing_mode === 'category' && !empty($active_cat_obj))
                                ? htmlspecialchars($active_cat_obj['label'])
                                : htmlspecialchars($cfg('news_list_hero_title', 'Cẩm nang ron gạch')); ?>
                        </h1>
                        <p class="basc-blog-head-sub">
                            <?php echo htmlspecialchars($cfg('news_list_hero_desc', 'Hướng dẫn thi công, kinh nghiệm chọn keo và ghi chép từ công trình thực tế của đội thợ BASE.')); ?>
                        </p>
                    </div>
                    <form action="<?php echo htmlspecialchars($base_page_url); ?>" method="get" class="basc-blog-search-form">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" name="q" value="<?php echo htmlspecialchars($search_q); ?>" placeholder="Tìm bài viết...">
                        <?php if ($search_q !== ''): ?>
                            <a href="<?php echo htmlspecialchars($base_page_url); ?>" class="basc-blog-search-clear" title="Xóa từ khóa">&times;</a>
                        <?php endif; ?>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- 2. THANH BỘ LỌC 1 DÒNG (CATEGORY CHO /tin-tuc | THẺ LIÊN QUAN CHO /tin-tuc/tag/{slug}) -->
    <section class="basc-blog-filter-sec">
        <div class="basc-container">
            <?php if ($listing_mode === 'tag'): ?>
                <?php if (!empty($all_tags)): ?>
                <div class="basc-blog-filter-line">
                    <span class="basc-blog-filter-lbl">Thẻ liên quan</span>
                    <div class="basc-blog-filter-pills">
                        <?php foreach (array_slice($all_tags, 0, 12) as $tg):
                            $is_on = ($active_tag === $tg['slug']);
                        ?>
                            <a href="<?php echo base_url('tin-tuc/tag/' . $tg['slug']); ?>"
                               class="basc-blog-pill <?php echo $is_on ? 'is-active' : ''; ?>">
                                #<?php echo htmlspecialchars($tg['label']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="basc-blog-filter-line">
                    <div class="basc-blog-filter-pills" role="tablist">
                        <a href="<?php echo base_url('tin-tuc'); ?>"
                           class="basc-blog-pill <?php echo ($active_cat === '') ? 'is-active' : ''; ?>">
                            Tất cả
                        </a>
                        <?php foreach ($news_categories as $cat_item):
                            $is_on = ($active_cat === $cat_item['slug']);
                        ?>
                            <a href="<?php echo base_url('tin-tuc/' . $cat_item['slug']); ?>"
                               class="basc-blog-pill <?php echo $is_on ? 'is-active' : ''; ?>">
                                <?php echo htmlspecialchars($cat_item['label']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- 3. BÀI VIẾT NỔI BẬT + LƯỚI BÀI VIẾT 3 CỘT -->
    <section class="basc-blog-body-sec">
        <div class="basc-container">

            <?php if (!empty($featured_post)):
                $fp_url  = base_url('tin-tuc/' . $featured_post['ccode']);
                $fp_img  = $resolve_news_img($featured_post);
                $fp_date = !empty($featured_post['ddate01']) ? date('d/m/Y', strtotime($featured_post['ddate01'])) : date('d/m/Y');
                $fp_min  = !empty($featured_post['read_minutes']) ? (int)$featured_post['read_minutes'] : 5;
                $fp_cat  = !empty($featured_post['display_cat_label']) ? $featured_post['display_cat_label'] : 'Cẩm nang ron gạch';
                $fp_desc = !empty($featured_post['cshort_content']) ? trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string)$featured_post['cshort_content'], ENT_QUOTES, 'UTF-8')))) : '';
            ?>
                <article class="basc-blog-featured-card">
                    <a href="<?php echo $fp_url; ?>" class="basc-blog-featured-media">
                        <?php if ($fp_img !== ''): ?>
                            <img src="<?php echo $fp_img; ?>" alt="<?php echo htmlspecialchars($featured_post['ctitle']); ?>">
                        <?php else: ?>
                            <div class="basc-blog-thumb-fallback"><i class="fa-solid fa-newspaper"></i></div>
                        <?php endif; ?>
                    </a>
                    <div class="basc-blog-featured-content">
                        <div class="basc-blog-featured-tags">
                            <span class="basc-blog-badge-hot">Nổi bật</span>
                            <span class="basc-blog-cat-text"><?php echo htmlspecialchars($fp_cat); ?></span>
                        </div>
                        <h2>
                            <a href="<?php echo $fp_url; ?>"><?php echo htmlspecialchars($featured_post['ctitle']); ?></a>
                        </h2>
                        <?php if ($fp_desc !== ''): ?>
                            <p><?php echo htmlspecialchars($fp_desc); ?></p>
                        <?php endif; ?>
                        <div class="basc-blog-card-meta">
                            <span><?php echo $fp_date; ?></span>
                            <span>&middot;</span>
                            <span><?php echo $fp_min; ?> phút đọc</span>
                        </div>
                        <a href="<?php echo $fp_url; ?>" class="basc-blog-read-link">
                            Đọc bài viết <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            <?php endif; ?>

            <?php if (!empty($obj_news_list)): ?>
                <div class="basc-blog-grid">
                    <?php foreach ($obj_news_list as $item):
                        $i_url  = base_url('tin-tuc/' . $item['ccode']);
                        $i_img  = $resolve_news_img($item);
                        $i_date = !empty($item['ddate01']) ? date('d/m/Y', strtotime($item['ddate01'])) : date('d/m/Y');
                        $i_min  = !empty($item['read_minutes']) ? (int)$item['read_minutes'] : 5;
                        $i_cat  = !empty($item['display_cat_label']) ? $item['display_cat_label'] : 'Cẩm nang ron gạch';
                        $i_desc = !empty($item['cshort_content']) ? trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string)$item['cshort_content'], ENT_QUOTES, 'UTF-8')))) : '';
                    ?>
                        <article class="basc-blog-card">
                            <a href="<?php echo $i_url; ?>" class="basc-blog-card-thumb">
                                <?php if ($i_img !== ''): ?>
                                    <img src="<?php echo $i_img; ?>" alt="<?php echo htmlspecialchars($item['ctitle']); ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="basc-blog-thumb-fallback"><i class="fa-solid fa-newspaper"></i></div>
                                <?php endif; ?>
                            </a>
                            <div class="basc-blog-card-body">
                                <span class="basc-blog-cat-text"><?php echo htmlspecialchars($i_cat); ?></span>
                                <h3>
                                    <a href="<?php echo $i_url; ?>" title="<?php echo htmlspecialchars($item['ctitle']); ?>">
                                        <?php echo htmlspecialchars($item['ctitle']); ?>
                                    </a>
                                </h3>
                                <?php if ($i_desc !== ''): ?>
                                    <p><?php echo htmlspecialchars($i_desc); ?></p>
                                <?php endif; ?>
                                <div class="basc-blog-card-meta">
                                    <span><?php echo $i_date; ?></span>
                                    <span>&middot;</span>
                                    <span><?php echo $i_min; ?> phút đọc</span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Phân trang chuẩn ?page={n} -->
                <?php if ($total_page > 1): ?>
                    <nav class="basc-plp-pagination basc-blog-pagination" aria-label="Phân trang tin tức">
                        <?php if ($cur_page > 1): ?>
                            <a href="<?php echo htmlspecialchars($build_page_url($cur_page - 1)); ?>" aria-label="Trang trước">&larr;</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_page; $i++): ?>
                            <?php if ($i == $cur_page): ?>
                                <span class="is-current" aria-current="page"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="<?php echo htmlspecialchars($build_page_url($i)); ?>"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($cur_page < $total_page): ?>
                            <a href="<?php echo htmlspecialchars($build_page_url($cur_page + 1)); ?>" aria-label="Trang sau">&rarr;</a>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>

            <?php elseif (empty($featured_post)): ?>
                <div class="basc-news-empty-card">
                    <i class="fa-regular fa-newspaper"></i>
                    <h3>Chưa có bài viết nào phù hợp</h3>
                    <p>Đội ngũ BASE đang cập nhật thêm bài viết mới cho mục này. Bạn có thể xem tất cả bài viết hoặc liên hệ để được tư vấn trực tiếp.</p>
                    <div class="basc-news-empty-actions">
                        <a href="<?php echo base_url('tin-tuc'); ?>" class="btn-basc btn-basc-primary">Xem tất cả bài viết</a>
                        <a href="<?php echo base_url('san-pham'); ?>" class="btn-basc btn-basc-outline-red">Xem sản phẩm keo ron</a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 4. SECTION CTA NGANG BÊN DƯỚI DANH SÁCH BÀI VIẾT -->
            <div class="basc-blog-cta-bar">
                <div class="basc-blog-cta-copy">
                    <h3><?php echo htmlspecialchars($cfg('news_list_cta_title', 'Cần tư vấn chọn keo hoặc báo giá thi công?')); ?></h3>
                    <p><?php echo htmlspecialchars($cfg('news_list_cta_desc', 'Gọi hotline hoặc để lại thông tin, BASE sẽ liên hệ lại sớm.')); ?></p>
                </div>
                <div class="basc-blog-cta-actions">
                    <a href="<?php echo base_url('lien-he'); ?>" class="basc-blog-cta-btn-green" data-track="cta_blog_contact">Liên hệ BASE</a>
                    <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>" class="basc-blog-cta-btn-outline">Gọi <?php echo htmlspecialchars($cfg_hotline); ?></a>
                </div>
            </div>

        </div>
    </section>

</main>

<?php
$this->load->view('modules/mod_footer');
$this->load->view('footer');
?>
