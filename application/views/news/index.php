<?php
$this->load->view('header');
$this->load->view('header_end');
$this->load->view('modules/mod_header');

$slug_prefix     = !empty($slug_prefix) ? $slug_prefix : 'tin-tuc';
$article_title   = !empty($obj_news['ctitle']) ? $obj_news['ctitle'] : '';
$article_date    = !empty($obj_news['ddate01']) ? date('d/m/Y', strtotime($obj_news['ddate01'])) : date('d/m/Y');
$read_minutes    = !empty($read_minutes) ? (int)$read_minutes : 5;
$article_cat     = (!empty($article_cat) && is_array($article_cat)) ? $article_cat : array('slug' => '', 'label' => 'Cẩm nang ron gạch');
$article_tags    = (!empty($article_tags) && is_array($article_tags)) ? $article_tags : array();
$related_posts   = !empty($related_by_tags) ? $related_by_tags : array();
$article_html    = isset($processed_content) ? $processed_content : (!empty($obj_news['ccontent']) ? fix_content_images($obj_news['ccontent']) : '');
$inline_prod_box = isset($inline_product_html) ? $inline_product_html : '';
$inline_svc_box  = isset($inline_service_html) ? $inline_service_html : '';
$current_art_url = !empty($clink) ? $clink : (function_exists('current_url') ? current_url() : base_url($slug_prefix));

$img_src = '';
if (!empty($obj_news['cimage']) && file_exists(FCPATH . 'upload/image_article/' . $obj_news['cimage'])) {
    $img_src = base_url('upload/image_article/' . $obj_news['cimage']);
} elseif (!empty($obj_news['cimage_thumb']) && file_exists(FCPATH . 'upload/image_article/' . $obj_news['cimage_thumb'])) {
    $img_src = base_url('upload/image_article/' . $obj_news['cimage_thumb']);
}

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

// Box Tác giả (chỉ hiển thị dạng box, không cần trang riêng)
// Nếu cauthor trên bài có dạng "Tên tác giả | Chức danh" hoặc tên người thực thì tách dùng; nếu để trống dùng mặc định từ cấu hình
$raw_author = trim((string)(isset($obj_news['cauthor']) ? $obj_news['cauthor'] : ''));
$author_name = $cfg('blog_author_name', 'Đội ngũ Kỹ thuật BASE');
$author_role = $cfg('blog_author_role', 'Kỹ thuật viên thi công ron gạch Epoxy');
$author_bio  = $cfg('blog_author_bio', 'Đội ngũ kỹ thuật viên BASE với hơn 8 năm kinh nghiệm thi công thực tế hơn 3.500+ công trình nhà ở, biệt thự, hồ bơi tại TP.HCM và các tỉnh lân cận.');
if ($raw_author !== '' && strpos($raw_author, '@') === false) {
    // Nếu cauthor không trùng tên chuyên mục thì dùng làm tên tác giả
    if (mb_strtolower($raw_author, 'UTF-8') !== mb_strtolower($article_cat['label'], 'UTF-8')) {
        $aparts = array_map('trim', explode('|', $raw_author));
        if (!empty($aparts[0])) $author_name = $aparts[0];
        if (!empty($aparts[1])) $author_role = $aparts[1];
    }
}
$author_words = preg_split('/\s+/', trim($author_name));
$author_initials = 'BS';
if (count($author_words) >= 2) {
    $author_initials = mb_strtoupper(mb_substr($author_words[0], 0, 1, 'UTF-8') . mb_substr($author_words[count($author_words) - 1], 0, 1, 'UTF-8'), 'UTF-8');
} elseif (!empty($author_words[0])) {
    $author_initials = mb_strtoupper(mb_substr($author_words[0], 0, 2, 'UTF-8'), 'UTF-8');
}

$resolve_rel_img = function($rel) {
    if (!empty($rel['cimage_thumb']) && file_exists(FCPATH . 'upload/image_article/' . $rel['cimage_thumb'])) {
        return base_url('upload/image_article/' . $rel['cimage_thumb']);
    }
    if (!empty($rel['cimage']) && file_exists(FCPATH . 'upload/image_article/' . $rel['cimage'])) {
        return base_url('upload/image_article/' . $rel['cimage']);
    }
    return '';
};
?>

<main class="basc-art-page">
    <div class="basc-container">

        <!-- 1. HEADER BÀI VIẾT: BREADCRUMB + CHUYÊN MỤC + TIÊU ĐỀ + BOX TÁC GIẢ GỌN -->
        <header class="basc-art-header">
            <nav class="basc-blog-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo base_url(); ?>">Trang chủ</a>
                <span>/</span>
                <a href="<?php echo base_url('tin-tuc'); ?>">Tin tức</a>
                <?php if (!empty($article_cat['slug'])): ?>
                    <span>/</span>
                    <a href="<?php echo base_url('tin-tuc/' . $article_cat['slug']); ?>"><?php echo htmlspecialchars($article_cat['label']); ?></a>
                <?php endif; ?>
            </nav>

            <div class="basc-art-cat-eyebrow">
                <?php if (!empty($article_cat['slug'])): ?>
                    <a href="<?php echo base_url('tin-tuc/' . $article_cat['slug']); ?>"><?php echo htmlspecialchars($article_cat['label']); ?></a>
                <?php else: ?>
                    <span><?php echo htmlspecialchars($article_cat['label']); ?></span>
                <?php endif; ?>
            </div>

            <h1 class="basc-art-title"><?php echo htmlspecialchars($article_title); ?></h1>

            <!-- Box Tác giả gọn ngay dưới Title (không cần trang riêng) -->
            <div class="basc-art-meta-bar">
                <div class="basc-art-author-mini">
                    <span class="basc-art-avatar"><?php echo htmlspecialchars($author_initials); ?></span>
                    <div class="basc-art-author-mini-text">
                        <strong><?php echo htmlspecialchars($author_name); ?></strong>
                        <span><?php echo htmlspecialchars($author_role); ?></span>
                    </div>
                </div>
                <div class="basc-art-meta-right">
                    <span class="basc-art-date-read"><?php echo $article_date; ?> &middot; <?php echo $read_minutes; ?> phút đọc</span>
                    <div class="basc-art-share-btns">
                        <a href="https://sp.zalo.me/share_inline?d=<?php echo urlencode($current_art_url); ?>" target="_blank" rel="noopener" class="basc-art-share-btn is-zalo" title="Chia sẻ qua Zalo">Zalo</a>
                        <button type="button" class="basc-art-share-btn js-copy-article-link" data-url="<?php echo htmlspecialchars($current_art_url, ENT_QUOTES, 'UTF-8'); ?>" title="Sao chép liên kết">
                            <i class="fa-solid fa-link"></i>
                        </button>
                    </div>
                </div>
            </div>

            <?php if ($img_src !== ''): ?>
                <div class="basc-art-hero-img">
                    <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($article_title); ?>">
                </div>
            <?php endif; ?>
        </header>

        <!-- 2. BỐ CỤC 2 CỘT: NỘI DUNG BÀI VIẾT + SIDEBAR STICKY MỤC LỤC -->
        <div class="basc-art-layout">
            <div class="basc-art-main">
                <?php if (!empty($obj_news['cshort_content'])): ?>
                    <p class="basc-art-lead"><?php echo htmlspecialchars(trim(strip_tags(html_entity_decode((string)$obj_news['cshort_content'], ENT_QUOTES, 'UTF-8')))); ?></p>
                <?php endif; ?>

                <article class="basc-art-prose" id="basc-art-prose">
                    <?php echo $article_html; ?>
                </article>

                <!-- Reusable Section: Vật tư dùng trong bài (tự hiện nếu bài có gán ID vật tư mà chưa gõ shortcode [product]) -->
                <?php if ($inline_prod_box !== ''): ?>
                    <?php echo $inline_prod_box; ?>
                <?php endif; ?>

                <!-- Reusable Section: CTA Dịch vụ cuối bài (tự hiện nếu bài chưa gõ shortcode [service_cta]) -->
                <?php if ($inline_svc_box !== ''): ?>
                    <?php echo $inline_svc_box; ?>
                <?php endif; ?>

                <!-- Box Tags (Thẻ) bên dưới cùng của bài viết -> Click về /tin-tuc/tag/{slug} -->
                <div class="basc-art-tags-bar">
                    <div class="basc-art-tags-left">
                        <span class="basc-art-tags-lbl">Thẻ:</span>
                        <?php if (!empty($article_tags)): ?>
                            <div class="basc-art-tags-list">
                                <?php foreach ($article_tags as $tg): ?>
                                    <a href="<?php echo base_url('tin-tuc/tag/' . $tg['slug']); ?>" class="basc-art-tag-pill">
                                        #<?php echo htmlspecialchars($tg['label']); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <a href="<?php echo base_url('tin-tuc'); ?>" class="basc-art-tag-pill">#cẩm nang ron gạch</a>
                        <?php endif; ?>
                    </div>
                    <div class="basc-art-tags-share">
                        <span>Chia sẻ:</span>
                        <a href="https://sp.zalo.me/share_inline?d=<?php echo urlencode($current_art_url); ?>" target="_blank" rel="noopener" class="basc-art-share-btn is-zalo" title="Chia sẻ Zalo">Zalo</a>
                        <button type="button" class="basc-art-share-btn js-copy-article-link" data-url="<?php echo htmlspecialchars($current_art_url, ENT_QUOTES, 'UTF-8'); ?>" title="Sao chép liên kết">
                            <i class="fa-solid fa-link"></i>
                        </button>
                    </div>
                </div>

                <!-- Box Tác giả đầy đủ (chỉ dạng box, không cần trang riêng) -->
                <div class="basc-art-author-card">
                    <span class="basc-art-avatar is-lg"><?php echo htmlspecialchars($author_initials); ?></span>
                    <div class="basc-art-author-card-body">
                        <span class="basc-art-author-eyebrow">TÁC GIẢ</span>
                        <strong><?php echo htmlspecialchars($author_name); ?></strong>
                        <p><?php echo htmlspecialchars($author_bio); ?></p>
                    </div>
                </div>
            </div>

            <!-- SIDEBAR BÊN PHẢI: MỤC LỤC STICKY + CTA NHỎ STICKY -->
            <aside class="basc-art-sidebar">
                <div class="basc-art-sticky-wrap">
                    <div class="basc-art-toc-card" id="basc-art-toc-card" style="display:none;">
                        <div class="basc-art-toc-title">Mục lục</div>
                        <nav class="basc-art-toc-nav" id="basc-art-toc-nav" aria-label="Mục lục bài viết"></nav>
                    </div>

                    <div class="basc-art-side-cta">
                        <h4><?php echo htmlspecialchars($cfg('news_sidebar_cta_title', 'Cần báo giá keo hoặc thi công?')); ?></h4>
                        <p><?php echo htmlspecialchars($cfg('news_sidebar_cta_desc', 'Tư vấn chọn loại keo, tính định mức và báo giá thi công trọn gói miễn phí.')); ?></p>
                        <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>" class="basc-art-side-btn-green">
                            <i class="fa-solid fa-phone"></i> Gọi <?php echo htmlspecialchars($cfg_hotline); ?>
                        </a>
                        <a href="<?php echo base_url('lien-he'); ?>" class="basc-art-side-btn-outline" data-track="cta_article_quote">
                            Gửi yêu cầu báo giá
                        </a>
                    </div>
                </div>
            </aside>
        </div>

        <!-- 3. SECTION BÀI VIẾT LIÊN QUAN (ƯU TIÊN CÙNG TAG) BÊN DƯỚI BÀI VIẾT -->
        <?php if (!empty($related_posts)): ?>
            <section class="basc-art-related-sec">
                <div class="basc-art-related-head">
                    <span class="basc-art-related-eyebrow">BÀI VIẾT LIÊN QUAN</span>
                    <h2>Đọc tiếp</h2>
                </div>
                <div class="basc-blog-grid">
                    <?php foreach ($related_posts as $rel):
                        $r_url  = base_url('tin-tuc/' . $rel['ccode']);
                        $r_img  = $resolve_rel_img($rel);
                        $r_date = !empty($rel['ddate01']) ? date('d/m/Y', strtotime($rel['ddate01'])) : date('d/m/Y');
                        $r_min  = !empty($rel['read_minutes']) ? (int)$rel['read_minutes'] : 5;
                        $r_cat  = !empty($rel['display_cat_label']) ? $rel['display_cat_label'] : 'Cẩm nang ron gạch';
                        $r_desc = !empty($rel['cshort_content']) ? trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string)$rel['cshort_content'], ENT_QUOTES, 'UTF-8')))) : '';
                    ?>
                        <article class="basc-blog-card">
                            <a href="<?php echo $r_url; ?>" class="basc-blog-card-thumb">
                                <?php if ($r_img !== ''): ?>
                                    <img src="<?php echo $r_img; ?>" alt="<?php echo htmlspecialchars($rel['ctitle']); ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="basc-blog-thumb-fallback"><i class="fa-solid fa-newspaper"></i></div>
                                <?php endif; ?>
                            </a>
                            <div class="basc-blog-card-body">
                                <span class="basc-blog-cat-text"><?php echo htmlspecialchars($r_cat); ?></span>
                                <h3>
                                    <a href="<?php echo $r_url; ?>" title="<?php echo htmlspecialchars($rel['ctitle']); ?>">
                                        <?php echo htmlspecialchars($rel['ctitle']); ?>
                                    </a>
                                </h3>
                                <?php if ($r_desc !== ''): ?>
                                    <p><?php echo htmlspecialchars($r_desc); ?></p>
                                <?php endif; ?>
                                <div class="basc-blog-card-meta">
                                    <span><?php echo $r_date; ?></span>
                                    <span>&middot;</span>
                                    <span><?php echo $r_min; ?> phút đọc</span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- 4. CTA BAR CUỐI TRANG -->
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
</main>

<script>
(function() {
    // 1. Tự động tạo Mục lục Sticky từ các thẻ H2 / H3 trong bài viết + Scrollspy
    var prose = document.getElementById('basc-art-prose');
    var tocCard = document.getElementById('basc-art-toc-card');
    var tocNav = document.getElementById('basc-art-toc-nav');
    if (prose && tocCard && tocNav) {
        var headings = prose.querySelectorAll('h2, h3');
        if (headings.length > 0) {
            var list = document.createElement('ol');
            list.className = 'basc-art-toc-list';
            var links = [];
            headings.forEach(function(h, idx) {
                var txt = (h.textContent || '').trim();
                if (!txt) return;
                if (!h.id) {
                    h.id = 'muc-' + (idx + 1);
                }
                var li = document.createElement('li');
                if (h.tagName.toLowerCase() === 'h3') {
                    li.className = 'is-sub';
                }
                var a = document.createElement('a');
                a.href = '#' + h.id;
                a.textContent = txt;
                a.addEventListener('click', function(e) {
                    e.preventDefault();
                    var y = h.getBoundingClientRect().top + window.pageYOffset - 95;
                    window.scrollTo({ top: y, behavior: 'smooth' });
                });
                li.appendChild(a);
                list.appendChild(li);
                links.push({ el: h, link: a });
            });
            if (links.length > 0) {
                tocNav.appendChild(list);
                tocCard.style.display = '';
                var onScroll = function() {
                    var scrollPos = window.pageYOffset + 125;
                    var current = links[0];
                    for (var i = 0; i < links.length; i++) {
                        if (links[i].el.offsetTop <= scrollPos) {
                            current = links[i];
                        }
                    }
                    links.forEach(function(item) {
                        item.link.classList.toggle('is-active', item === current);
                    });
                };
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();
            }
        }
    }

    // 2. Nút sao chép liên kết bài viết
    document.querySelectorAll('.js-copy-article-link').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var url = btn.getAttribute('data-url') || window.location.href;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url);
            } else {
                var inp = document.createElement('input');
                inp.value = url;
                document.body.appendChild(inp);
                inp.select();
                document.execCommand('copy');
                document.body.removeChild(inp);
            }
            var oldHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-check"></i>';
            setTimeout(function() { btn.innerHTML = oldHtml; }, 1600);
        });
    });
})();
</script>

<?php
$this->load->view('modules/mod_footer');
$this->load->view('footer');
?>
