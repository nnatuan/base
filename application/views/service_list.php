<?php
$this->load->view('header');
$this->load->view('header_end');
$this->load->view('modules/mod_header');

$cfg_hotline = trim((string) get_value_by_config(12));
$cfg_zalo    = trim((string) get_value_by_config(17));
$cfg_tiktok  = trim((string) get_value_by_config(15));
$hotline_tel = preg_replace('/[^0-9+]/', '', $cfg_hotline);
if ($cfg_hotline === '') {
    $cfg_hotline = '0909 688 810';
    $hotline_tel = '0909688810';
}

$site_configs = !empty($site_configs) ? $site_configs : [];
$cfg = function($code, $default = '') use ($site_configs) {
    if (!empty($site_configs[$code]) && trim((string)$site_configs[$code]) !== '') {
        return $site_configs[$code];
    }
    return $default;
};

// Danh sách dịch vụ
$fallback_services = [
    [
        'nid' => 1, 'ccode' => 'cha-ron-cong-trinh-moi-op-lat',
        'ctitle' => 'Chà ron epoxy công trình mới',
        'cauthor' => 'Nhà mới',
        'ctag' => 'Nhà mới xây, Chung cư, Biệt thự',
        'cshort_content' => 'Thi công chà ron Epoxy chuẩn kỹ thuật cho nhà phố, căn hộ chung cư, biệt thự vừa hoàn thiện ốp lát với đường ron phẳng mịn, bền màu.',
        'cimage_thumb' => '',
    ],
    [
        'nid' => 2, 'ccode' => 'cao-ron-cu-phuc-hoi-ron-moi',
        'ctitle' => 'Chà lại ron gạch cũ',
        'cauthor' => 'Cải tạo ron cũ',
        'ctag' => 'Cải tạo ron cũ, Nhà đang ở, Không bụi',
        'cshort_content' => 'Cắt nạo sạch lớp ron xi măng cũ bị đen, bong tróc bằng máy hút bụi chuyên dụng, sau đó bắn mới keo Epoxy sáng bóng trong ngày.',
        'cimage_thumb' => '',
    ],
    [
        'nid' => 3, 'ccode' => 'thi-cong-ron-phong-tam-bep-am-uot',
        'ctitle' => 'Chà ron nhà vệ sinh, nhà tắm & bếp',
        'cauthor' => 'Nhà tắm, toilet, bếp',
        'ctag' => 'Nhà tắm, Toilet, Phòng bếp',
        'cshort_content' => 'Giải pháp chống thấm tuyệt đối cho khu vực ẩm ướt, kháng xà phòng, hóa chất tẩy rửa và dầu mỡ nhà bếp, ngăn mùi hôi ẩm mốc.',
        'cimage_thumb' => '',
    ],
    [
        'nid' => 4, 'ccode' => 'cha-ron-san-thuong-ban-cong-ngoai-troi',
        'ctitle' => 'Chà ron sân thượng, ban công & ngoài trời',
        'cauthor' => 'Sân thượng, ban công',
        'ctag' => 'Sân thượng, Ban công, Ngoài trời',
        'cshort_content' => 'Keo Epoxy chuyên dụng ngoài trời kháng tia UV, độ đàn hồi cao chịu giãn nở nhiệt nắng mưa khắc nghiệt, chống thấm xuống trần dưới.',
        'cimage_thumb' => '',
    ],
    [
        'nid' => 5, 'ccode' => 'cha-ron-ho-boi-san-thuong-ngoai-troi',
        'ctitle' => 'Chà ron hồ bơi',
        'cauthor' => 'Hồ bơi',
        'ctag' => 'Hồ bơi, Gạch Mosaic, Chịu Clo',
        'cshort_content' => 'Chuyên dụng cho bể bơi gia đình, khách sạn, resort. Chịu ngâm nước liên tục và hóa chất clo hồ bơi, ngăn rêu tảo bám mạch gạch.',
        'cimage_thumb' => '',
    ],
    [
        'nid' => 6, 'ccode' => 'thi-cong-ron-nha-o-dan-dung-biet-thu',
        'ctitle' => 'Chà ron dự án & công trình thương mại',
        'cauthor' => 'Dự án, thương mại',
        'ctag' => 'Khách sạn, Showroom, Văn phòng',
        'cshort_content' => 'Đội thợ quy mô lớn thi công đúng tiến độ cho showroom, khách sạn, nhà hàng, trung tâm thương mại với quy trình nghiệm thu chuẩn mực.',
        'cimage_thumb' => '',
    ],
];
$render_services = !empty($services_list) ? $services_list : $fallback_services;

// Nhóm filter theo vị trí thi công
$location_filters = [
    ['key' => 'all',        'label' => 'Tất cả'],
    ['key' => 'nha-moi',    'label' => 'Nhà mới'],
    ['key' => 'cai-tao',    'label' => 'Cải tạo ron cũ'],
    ['key' => 'am-uot',     'label' => 'Nhà tắm, toilet, bếp'],
    ['key' => 'ngoai-troi', 'label' => 'Sân thượng, ban công'],
    ['key' => 'ho-boi',     'label' => 'Hồ bơi'],
    ['key' => 'du-an',      'label' => 'Dự án, thương mại'],
];

// Phân loại tự động vị trí của từng thẻ dịch vụ để filter luôn chính xác
$detect_service_loc = function($srv) {
    $haystack = mb_strtolower(
        trim(($srv['ctitle'] ?? '') . ' ' . ($srv['cauthor'] ?? '') . ' ' . ($srv['ctag'] ?? '') . ' ' . ($srv['ccode'] ?? '')),
        'UTF-8'
    );
    $keys = [];
    if (preg_match('/công trình mới|cong trinh moi|nhà mới|nha moi|mới ốp lát|moi op lat|trọn gói|tron goi/u', $haystack)) $keys[] = 'nha-moi';
    if (preg_match('/ron cũ|ron cu|cải tạo|cai tao|phục hồi|phuc hoi|cạo ron|cao ron|ố mốc|o moc/u', $haystack)) $keys[] = 'cai-tao';
    if (preg_match('/nhà tắm|nha tam|vệ sinh|ve sinh|toilet|bếp|bep|ẩm ướt|am uot/u', $haystack)) $keys[] = 'am-uot';
    if (preg_match('/sân thượng|san thuong|ban công|ban cong|ngoài trời|ngoai troi/u', $haystack)) $keys[] = 'ngoai-troi';
    if (preg_match('/hồ bơi|ho boi|bể bơi|be boi|mosaic/u', $haystack)) $keys[] = 'ho-boi';
    if (preg_match('/dự án|du an|thương mại|thuong mai|biệt thự|biet thu|khách sạn|showroom|dân dụng/u', $haystack)) $keys[] = 'du-an';
    return !empty($keys) ? implode(' ', array_unique($keys)) : 'nha-moi';
};

// 5 giai đoạn phương án thi công
$fallback_steps = [
    ['cmodule' => 'Khảo sát & chốt màu', 'cnote' => 'Kiểm tra nền gạch, độ rộng/sâu khe ron, độ ẩm bề mặt; bơm thử mẫu keo trực tiếp trên nền gạch để gia chủ duyệt màu chuẩn trước khi triển khai.', 'ctag' => 'Duyệt màu mẫu trực tiếp trước khi làm', 'cimage' => '', 'icon' => 'fa-palette'],
    ['cmodule' => 'Chuẩn bị mặt bằng & bề mặt thi công', 'cnote' => 'Làm sạch hoàn toàn khe gạch, cắt nạo ron cũ bằng máy hút bụi công nghiệp không ồn không bụi, che phủ màng PE bảo vệ nội thất xung quanh.', 'ctag' => 'Tài sản & nội thất được che phủ sạch sẽ', 'cimage' => '', 'icon' => 'fa-broom'],
    ['cmodule' => 'Bơm keo Epoxy 2 thành phần', 'cnote' => 'Kiểm tra hạn sử dụng keo chính hãng, lắp vòi trộn xoắn tự động và xả đoạn đầu. Đi keo liên tục đầy khe ron, hạn chế tối đa bọt khí rỗng.', 'ctag' => 'Keo chính hãng 100%, đầy mạch kín khít', 'cimage' => '', 'icon' => 'fa-fill-drip'],
    ['cmodule' => 'Miết & xử lý keo dư', 'cnote' => 'Dùng bi cầu thép miết tạo đường ron cong đều bóng như men sứ. Chờ keo se cứng đúng thời gian tiêu chuẩn rồi sủi bóc phần keo thừa, không làm xước gạch.', 'ctag' => 'Không xước gạch, không loang màu', 'cimage' => '', 'icon' => 'fa-wand-magic-sparkles'],
    ['cmodule' => 'Bảo vệ & nghiệm thu bàn giao', 'cnote' => 'Khoanh vùng khu vực trong thời gian keo đóng rắn, kiểm tra lại toàn bộ độ đều màu, thử nước chống thấm, vệ sinh sạch mặt sàn và bàn giao phiếu bảo hành.', 'ctag' => 'Nghiệm thu cùng gia chủ & cấp bảo hành', 'cimage' => '', 'icon' => 'fa-clipboard-check'],
];
$render_steps = !empty($construction_steps) ? array_slice($construction_steps, 0, 5) : $fallback_steps;

// 6 yếu tố ảnh hưởng chi phí
$fallback_costs = [
    ['cmodule' => 'Diện tích thi công', 'cnote' => 'Tính theo tổng diện tích m² mặt sàn/tường. Diện tích càng lớn đơn giá trọn gói trên mỗi m² càng ưu đãi.'],
    ['cmodule' => 'Kích thước gạch & khe ron', 'cnote' => 'Gạch khổ nhỏ (30x30, thẻ, mosaic) có tổng chiều dài đường ron nhiều hơn gạch khổ lớn (60x60, 80x80, 120x120).'],
    ['cmodule' => 'Tình trạng ron cũ', 'cnote' => 'Công trình mới ốp lát chỉ cần vệ sinh nhẹ, còn nhà đang ở cần dùng máy cắt nạo vét ron xi măng cũ bị mốc đen.'],
    ['cmodule' => 'Loại keo & màu sắc', 'cnote' => 'Lựa chọn dòng keo trong nhà tiêu chuẩn, keo ngoài trời kháng UV, keo chịu clo hồ bơi hay keo ánh kim tuyến cao cấp.'],
    ['cmodule' => 'Vị trí & điều kiện thi công', 'cnote' => 'Mặt sàn trống thi công nhanh hơn khu vực tường đứng, nhà vệ sinh chật hẹp hoặc nhà đang ở cần di dời, che phủ đồ đạc.'],
    ['cmodule' => 'Mặt bằng & tiến độ', 'cnote' => 'Yêu cầu thi công ngoài giờ hành chính, ban đêm, ngày lễ hoặc tiến độ gấp cho công trình thương mại.'],
];
$render_costs = !empty($cost_factors) ? array_slice($cost_factors, 0, 6) : $fallback_costs;

// Showcase TikTok
$fallback_ugcs = [
    ['ctitle' => 'Sàn phòng khách gạch bóng khổ lớn', 'cauthor' => '@base.vn', 'ctag' => 'Phòng khách', 'cnote' => '', 'cimage_thumb' => ''],
    ['ctitle' => 'Cải tạo ron nhà tắm chống thấm', 'cauthor' => '@base.vn', 'ctag' => 'Nhà tắm', 'cnote' => '', 'cimage_thumb' => ''],
    ['ctitle' => 'Chà ron gạch vân đá biệt thự', 'cauthor' => '@base.vn', 'ctag' => 'Biệt thự', 'cnote' => '', 'cimage_thumb' => ''],
    ['ctitle' => 'Thi công ron hồ bơi gạch Mosaic', 'cauthor' => '@base.vn', 'ctag' => 'Hồ bơi', 'cnote' => '', 'cimage_thumb' => ''],
];
$render_ugcs = !empty($ugc_items) ? array_slice($ugc_items, 0, 4) : $fallback_ugcs;

$extract_tiktok = function($item) use ($cfg_tiktok) {
    $candidates = [
        !empty($item['cnote']) ? (string)$item['cnote'] : '',
        !empty($item['clink']) ? (string)$item['clink'] : '',
        !empty($item['ccontent']) ? (string)$item['ccontent'] : '',
    ];
    $url = '';
    foreach ($candidates as $text) {
        if (preg_match('/https?:\/\/[^\s"\'<>]*tiktok\.com[^\s"\'<>]*/i', $text, $m)) {
            $url = trim($m[0]);
            break;
        }
    }
    $video_id = '';
    if ($url !== '' && preg_match('/(?:video|photo)\/(\d+)/i', $url, $m2)) {
        $video_id = $m2[1];
    }
    $fallback_channel = ($cfg_tiktok !== '' && $cfg_tiktok !== '#') ? $cfg_tiktok : '';
    return ['url' => $url !== '' ? $url : $fallback_channel, 'video_id' => $video_id];
};

// FAQs
$fallback_faqs = [
    ['ctitle' => 'Chi phí chà ron epoxy bao nhiêu tiền 1 m²?', 'cshort_content' => 'Đơn giá phụ thuộc vào kích thước gạch, tình trạng ron cũ và dòng keo lựa chọn. BASE khảo sát tận nơi miễn phí và gửi báo giá trọn gói chi tiết trước khi làm.'],
    ['ctitle' => 'Thi công mất bao lâu, có phải dọn ra khỏi nhà không?', 'cshort_content' => 'Thông thường căn hộ hoặc nhà phố thi công hoàn thiện sạch gọn trong 1 ngày. Đội thợ che phủ đồ đạc cẩn thận, không mùi nồng nên gia đình không cần dọn ra ngoài.'],
    ['ctitle' => 'Bao lâu sau khi chà ron thì sử dụng và lau nước được?', 'cshort_content' => 'Keo khô se bề mặt sau 2–3 giờ (đi lại nhẹ nhàng sau 4 giờ) và đóng rắn hoàn toàn sau 12–24 giờ. Sau 24 giờ có thể xả nước vệ sinh thoải mái.'],
    ['ctitle' => 'Có cần cạo hết ron cũ trước khi chà lại không?', 'cshort_content' => 'Có. Thợ BASE dùng máy cắt rãnh chuyên dụng kết hợp máy hút bụi công nghiệp lấy sạch lớp xi măng cũ sâu 2–3mm để keo Epoxy bám dính bền chắc trên 10 năm.'],
    ['ctitle' => 'BASE có nhận thi công ngoài TP.HCM không?', 'cshort_content' => 'BASE nhận thi công trực tiếp tại TP.HCM, Bình Dương, Đồng Nai, Long An, Bà Rịa – Vũng Tàu và các tỉnh thành lân cận.'],
];
$render_faqs = !empty($faqs) ? $faqs : $fallback_faqs;
?>

<main class="basc-svc-page">

    <!-- 1.1 HERO BANNER GRADIENT ĐỎ ĐÔ -->
    <section class="basc-svc-hero">
        <div class="basc-container">
            <nav class="basc-svc-hero-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo base_url(); ?>">Trang chủ</a>
                <span>&rsaquo;</span>
                <span>Dịch vụ thi công</span>
            </nav>

            <div class="basc-svc-hero-grid">
                <div class="basc-svc-hero-left">
                    <h1>
                        <?php echo $cfg('svc_list_hero_title', 'Dịch vụ thi công chà ron <span>trọn gói</span>'); ?>
                    </h1>
                    <p class="basc-svc-hero-desc">
                        <?php echo htmlspecialchars($cfg('svc_list_hero_desc', '6 dịch vụ cho nhà mới, cải tạo ron cũ, khu vực ẩm ướt, ngoài trời, hồ bơi và dự án thương mại. Khảo sát tận nơi, báo giá rõ ràng theo m², nghiệm thu bằng thử nước.')); ?>
                    </p>
                    <div class="basc-svc-hero-checks">
                        <span><i class="fa-solid fa-check"></i> Khảo sát miễn phí</span>
                        <span><i class="fa-solid fa-check"></i> Báo giá rõ ràng theo m²</span>
                        <span><i class="fa-solid fa-check"></i> Quy trình 6 bước</span>
                    </div>
                </div>

                <div class="basc-svc-hero-actions">
                    <a href="#svc-quote-cta" class="btn-basc btn-basc-cta" data-track="cta_service_quote">
                        <i class="fa-solid fa-calendar-check"></i> Đặt Lịch Khảo Sát
                    </a>
                    <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>" class="btn-basc btn-basc-outline-white">
                        <i class="fa-solid fa-phone"></i> Gọi <?php echo htmlspecialchars($cfg_hotline); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 1.2 THANH BỘ LỌC THEO VỊ TRÍ THI CÔNG -->
    <section class="basc-svc-filter-bar" aria-label="Lọc dịch vụ theo vị trí thi công">
        <div class="basc-container">
            <div class="basc-svc-filter-inner">
                <span class="basc-svc-filter-label">Khu vực bạn cần làm:</span>
                <div class="basc-svc-filter-pills" role="tablist">
                    <?php foreach ($location_filters as $lf_i => $lf): ?>
                        <button type="button"
                                class="basc-svc-filter-pill <?php echo ($lf_i === 0) ? 'is-active' : ''; ?>"
                                data-loc="<?php echo htmlspecialchars($lf['key']); ?>"
                                role="tab"
                                aria-selected="<?php echo ($lf_i === 0) ? 'true' : 'false'; ?>">
                            <?php echo htmlspecialchars($lf['label']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 1.3 LƯỚI DỊCH VỤ THI CÔNG (3 CỘT + 2 NÚT CTA) -->
    <section class="section-pad-v2 basc-svc-listing-sec">
        <div class="basc-container">
            <div class="basc-svc-cards-grid" id="basc-svc-cards-grid">
                <?php
                $srv_icons = ['fa-house-chimney', 'fa-broom', 'fa-bath', 'fa-sun', 'fa-water-ladder', 'fa-building'];
                foreach ($render_services as $idx => $srv):
                    $s_num  = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
                    $s_slug = !empty($srv['ccode']) ? $srv['ccode'] : (!empty($srv['nid']) ? $srv['nid'] : '');
                    $s_url  = !empty($s_slug) ? base_url('dich-vu/' . $s_slug) : base_url('dich-vu');
                    $s_quote_url = base_url('lien-he') . '?service=' . urlencode($srv['ctitle']);
                    $s_locs = $detect_service_loc($srv);

                    $s_img = '';
                    if (!empty($srv['cimage_thumb']) && file_exists(FCPATH . 'upload/image_article/' . $srv['cimage_thumb'])) {
                        $s_img = base_url('upload/image_article/' . $srv['cimage_thumb']);
                    }

                    $s_tags = [];
                    if (!empty($srv['ctag'])) {
                        $s_tags = array_slice(array_filter(array_map('trim', explode(',', $srv['ctag']))), 0, 3);
                    }
                    if (empty($s_tags) && !empty($srv['cauthor'])) {
                        $s_tags = [trim($srv['cauthor'])];
                    }

                    $s_desc = !empty($srv['cshort_content']) ? trim(strip_tags(html_entity_decode((string)$srv['cshort_content'], ENT_QUOTES, 'UTF-8'))) : '';
                    $s_desc = preg_replace('/\s+/', ' ', $s_desc);
                    if (mb_strlen($s_desc, 'UTF-8') > 135) {
                        $s_desc = mb_substr($s_desc, 0, 132, 'UTF-8') . '...';
                    }
                ?>
                <article class="basc-svc-full-card" data-locs="<?php echo htmlspecialchars($s_locs); ?>">
                    <a href="<?php echo $s_url; ?>" class="basc-svc-full-thumb">
                        <?php if ($s_img !== ''): ?>
                            <img src="<?php echo $s_img; ?>" alt="<?php echo htmlspecialchars($srv['ctitle']); ?>" loading="lazy">
                        <?php else: ?>
                            <div class="basc-svc-full-placeholder">
                                <i class="fa-solid <?php echo $srv_icons[$idx % count($srv_icons)]; ?>"></i>
                            </div>
                        <?php endif; ?>
                        <span class="basc-svc-full-num"><?php echo $s_num; ?></span>
                    </a>

                    <div class="basc-svc-full-body">
                        <?php if (!empty($s_tags)): ?>
                            <div class="basc-svc-full-tags">
                                <?php foreach ($s_tags as $tg): ?>
                                    <span><?php echo htmlspecialchars($tg); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <h3>
                            <a href="<?php echo $s_url; ?>"><?php echo htmlspecialchars($srv['ctitle']); ?></a>
                        </h3>

                        <?php if ($s_desc !== ''): ?>
                            <p><?php echo htmlspecialchars($s_desc); ?></p>
                        <?php endif; ?>

                        <div class="basc-svc-full-meta">
                            <i class="fa-solid fa-check"></i> Khảo sát &amp; báo giá miễn phí
                        </div>

                        <div class="basc-svc-full-actions">
                            <a href="<?php echo $s_url; ?>" class="basc-svc-btn-detail" data-track="cta_service_detail">Xem chi tiết</a>
                            <a href="<?php echo $s_quote_url; ?>" class="basc-svc-btn-quote" data-track="cta_service_quote">Nhận báo giá</a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="basc-products-empty" id="basc-svc-empty" style="display:none;">
                <i class="fa-solid fa-helmet-safety"></i>
                <p>Không tìm thấy dịch vụ phù hợp với khu vực vừa chọn. Hãy xem tất cả dịch vụ hoặc liên hệ BASE để được tư vấn trực tiếp.</p>
                <button type="button" class="btn-basc btn-basc-primary" id="basc-svc-reset-filter">Xem tất cả dịch vụ</button>
            </div>
        </div>
    </section>

    <!-- 1.4.1 PHƯƠNG ÁN THI CÔNG (5 GIAI ĐOẠN CHI TIẾT DẠNG THẺ NGANG) -->
    <section class="section-pad-v2" id="phuong-an-thi-cong">
        <div class="basc-container">
            <div class="basc-svc-plan-head">
                <span class="basc-eyebrow-plain">PHƯƠNG ÁN THI CÔNG</span>
                <h2 class="basc-title-v2">5 giai đoạn – minh bạch từ khảo sát đến bàn giao</h2>
                <p class="basc-sub-v2">Mọi công trình BASE đều áp dụng cùng 1 phương án chuẩn 5 giai đoạn, rõ ràng từng hạng mục để gia chủ dễ theo dõi và nghiệm thu.</p>
                <div class="basc-svc-plan-badges">
                    <span><i class="fa-solid fa-check"></i> Phủ bạt bảo vệ</span>
                    <span><i class="fa-solid fa-check"></i> Duyệt màu mẫu</span>
                    <span><i class="fa-solid fa-check"></i> Nghiệm thu tại chỗ</span>
                </div>
            </div>

            <div class="basc-svc-phases-list">
                <?php
                $phase_icons = ['fa-palette', 'fa-broom', 'fa-fill-drip', 'fa-wand-magic-sparkles', 'fa-clipboard-check'];
                foreach ($render_steps as $p_idx => $step):
                    $p_num   = str_pad((string)($p_idx + 1), 2, '0', STR_PAD_LEFT);
                    $p_title = !empty($step['cmodule']) ? $step['cmodule'] : ('Giai đoạn ' . $p_num);
                    $p_desc  = !empty($step['cnote']) ? $step['cnote'] : '';
                    $p_ok    = !empty($step['ctag']) ? $step['ctag'] : 'Đạt chuẩn BASE';
                    $p_img   = (!empty($step['cimage']) && file_exists(FCPATH . 'upload/images_module/' . $step['cimage']))
                        ? base_url('upload/images_module/' . $step['cimage'])
                        : '';
                ?>
                <div class="basc-phase-row">
                    <div class="basc-phase-step-badge"><?php echo $p_num; ?></div>
                    <div class="basc-phase-card">
                        <div class="basc-phase-media">
                            <?php if ($p_img !== ''): ?>
                                <img src="<?php echo $p_img; ?>" alt="<?php echo htmlspecialchars($p_title); ?>" loading="lazy">
                            <?php else: ?>
                                <div class="basc-phase-placeholder">
                                    <i class="fa-solid <?php echo $phase_icons[$p_idx % 5]; ?>"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="basc-phase-body">
                            <span class="basc-phase-eyebrow">GIAI ĐOẠN <?php echo $p_num; ?></span>
                            <h3><?php echo htmlspecialchars($p_title); ?></h3>
                            <p><?php echo htmlspecialchars($p_desc); ?></p>

                            <?php if ($p_idx === 1): ?>
                            <div class="basc-phase-subboxes">
                                <div class="basc-phase-subbox">
                                    <strong>Nhà mới ốp lát</strong>
                                    <span>Làm sạch vữa thừa, bụi cát trong khe gạch sâu 2–3mm.</span>
                                </div>
                                <div class="basc-phase-subbox">
                                    <strong>Cải tạo nhà cũ</strong>
                                    <span>Cắt nạo ron xi măng đen bằng máy kết hợp hút bụi công nghiệp.</span>
                                </div>
                                <div class="basc-phase-subbox">
                                    <strong>Khu vực ẩm ướt</strong>
                                    <span>Sấy khô ráo hoàn toàn khe ron trước khi bơm keo chống thấm.</span>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="basc-phase-ok">
                                <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($p_ok); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 1.4.2 CHI PHÍ THI CÔNG: 6 YẾU TỐ ẢNH HƯỞNG ĐẾN TỔNG GIÁ -->
    <section class="section-pad-v2" id="chi-phi-thi-cong">
        <div class="basc-container">
            <div class="basc-cost-card">
                <div class="basc-cost-head">
                    <div>
                        <span class="basc-eyebrow-plain">CHI PHÍ THI CÔNG</span>
                        <h2 class="basc-title-v2">6 yếu tố ảnh hưởng đến chi phí chà ron</h2>
                        <p class="basc-sub-v2">Mỗi công trình có kích thước gạch, tình trạng ron cũ và loại keo khác nhau. Khảo sát tận nơi giúp báo giá trọn gói chính xác, cam kết không phát sinh.</p>
                    </div>
                    <a href="#svc-quote-cta" class="btn-basc btn-basc-cta" data-track="cta_service_quote">
                        Nhận báo giá miễn phí
                    </a>
                </div>

                <div class="basc-cost-grid">
                    <?php foreach ($render_costs as $c_idx => $cf):
                        $c_num = str_pad((string)($c_idx + 1), 2, '0', STR_PAD_LEFT);
                    ?>
                    <div class="basc-cost-item">
                        <span class="basc-cost-num"><?php echo $c_num; ?></span>
                        <div>
                            <h4><?php echo htmlspecialchars($cf['cmodule']); ?></h4>
                            <p><?php echo htmlspecialchars($cf['cnote']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="basc-cost-footer">
                    <strong>Báo giá bao gồm:</strong>
                    <span><i class="fa-solid fa-check"></i> Tư vấn bảng màu tận nơi</span>
                    <span><i class="fa-solid fa-check"></i> Vật tư chính hãng</span>
                    <span><i class="fa-solid fa-check"></i> Thi công sạch gọn</span>
                    <span><i class="fa-solid fa-check"></i> Vệ sinh bàn giao</span>
                    <span><i class="fa-solid fa-check"></i> Bảo hành 10 năm</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 1.4.3 SHOWCASE CÔNG TRÌNH THỰC TẾ (FRAME DỌC TIKTOK 9:16) -->
    <section class="section-pad-v2" id="cong-trinh">
        <div class="basc-container">
            <div class="basc-sec-head-split">
                <div>
                    <span class="basc-eyebrow-plain">CÔNG TRÌNH THỰC TẾ</span>
                    <h2 class="basc-title-v2">Sạch đẹp – Đồng đều – Bền màu</h2>
                </div>
                <div class="basc-svc-rating-inline">
                    <strong><?php echo htmlspecialchars($cfg('home_overall_rating', '4.9')); ?>/5</strong>
                    <span class="basc-stars">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </span>
                    <small>từ 3.500+ công trình</small>
                </div>
            </div>

            <div class="basc-tiktok-grid">
                <?php foreach ($render_ugcs as $u_idx => $ugc):
                    $u_title = !empty($ugc['ctitle']) ? $ugc['ctitle'] : 'Công trình thực tế BASE';
                    $u_tag   = !empty($ugc['ctag']) ? $ugc['ctag'] : 'Thực tế';
                    $u_meta  = (!empty($ugc['cauthor']) && strpos($ugc['cauthor'], '@') !== false) ? $ugc['cauthor'] : '@base.vn';
                    $tk_info = $extract_tiktok($ugc);
                    $u_img   = (!empty($ugc['cimage_thumb']) && file_exists(FCPATH . 'upload/image_article/' . $ugc['cimage_thumb']))
                        ? base_url('upload/image_article/' . $ugc['cimage_thumb'])
                        : '';
                ?>
                <figure class="basc-tiktok-card js-tiktok-card"
                        data-title="<?php echo htmlspecialchars($u_title); ?>"
                        data-tiktok-url="<?php echo htmlspecialchars($tk_info['url']); ?>"
                        data-tiktok-id="<?php echo htmlspecialchars($tk_info['video_id']); ?>">
                    <?php if ($u_img !== ''): ?>
                        <img src="<?php echo $u_img; ?>" alt="<?php echo htmlspecialchars($u_title); ?>" loading="lazy">
                    <?php else: ?>
                        <div class="basc-tiktok-fallback-bg basc-tk-bg-<?php echo ($u_idx % 4) + 1; ?>">
                            <i class="fa-solid fa-film"></i>
                        </div>
                    <?php endif; ?>
                    <span class="basc-tiktok-gradient"></span>

                    <div class="basc-tiktok-top-row">
                        <span class="basc-tiktok-badge"><i class="fa-brands fa-tiktok"></i> TikTok</span>
                        <?php if ($tk_info['url'] !== ''): ?>
                            <a href="<?php echo htmlspecialchars($tk_info['url']); ?>" target="_blank" rel="noopener"
                               class="basc-tiktok-ext-link" title="Mở trên TikTok" onclick="event.stopPropagation();" data-track="cta_tiktok_ext_link">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                        <?php endif; ?>
                    </div>

                    <button type="button" class="basc-tiktok-play-btn" aria-label="Phát video <?php echo htmlspecialchars($u_title); ?>" data-track="cta_tiktok_video">
                        <i class="fa-solid fa-play"></i>
                    </button>

                    <figcaption class="basc-tiktok-caption">
                        <strong><?php echo htmlspecialchars($u_title); ?></strong>
                        <span><?php echo htmlspecialchars($u_meta . ' · ' . $u_tag); ?></span>
                    </figcaption>
                </figure>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 1.4.4 CÂU HỎI THƯỜNG GẶP -->
    <section class="section-pad-v2" id="faqs">
        <div class="basc-container basc-faq-v2-container">
            <h2 class="basc-title-v2 basc-text-center" style="margin-bottom:24px;">Câu hỏi thường gặp</h2>
            <div class="basc-faq-list">
                <?php foreach ($render_faqs as $f_idx => $faq):
                    $f_q = !empty($faq['ctitle']) ? $faq['ctitle'] : '';
                    $f_a = !empty($faq['cshort_content']) ? $faq['cshort_content'] : (!empty($faq['ccontent']) ? strip_tags($faq['ccontent']) : '');
                ?>
                <div class="basc-faq-item <?php echo $f_idx === 0 ? 'is-open' : ''; ?>">
                    <button type="button" class="basc-faq-q">
                        <span><?php echo htmlspecialchars($f_q); ?></span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="basc-faq-a <?php echo $f_idx === 0 ? 'basc-faq-open-init' : ''; ?>">
                        <div class="basc-faq-a-inner"><?php echo htmlspecialchars($f_a); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 1.4.5 CTA SECTION CUỐI TRANG -->
    <section class="section-pad-v2 basc-final-cta-section" id="svc-quote-cta">
        <div class="basc-container">
            <div class="basc-final-cta-card">
                <div class="basc-final-cta-left">
                    <h2>Nhận báo giá thi công miễn phí</h2>
                    <p>Để lại thông tin, đội ngũ kỹ thuật BASE sẽ gọi lại tư vấn màu ron, khảo sát tận nơi và gửi báo giá trọn gói trong giờ làm việc.</p>
                    <div class="basc-final-cta-direct">
                        <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>" class="btn-basc btn-basc-outline-white">
                            <i class="fa-solid fa-phone"></i> Gọi <?php echo htmlspecialchars($cfg_hotline); ?>
                        </a>
                        <a href="<?php echo htmlspecialchars(($cfg_zalo !== '' && $cfg_zalo !== '#') ? $cfg_zalo : ('https://zalo.me/' . $hotline_tel)); ?>" target="_blank" rel="noopener" class="basc-btn-zalo-solid">
                            Chat Zalo
                        </a>
                    </div>
                </div>

                <div class="basc-final-cta-form-box">
                    <form action="<?php echo base_url('schedule/book'); ?>" method="post" class="basc-final-form-v2 js-ajax-schedule-form">
                        <div class="basc-final-form-row2">
                            <label>
                                <span>Họ tên *</span>
                                <input type="text" name="cname" placeholder="Nguyễn Văn A" required>
                            </label>
                            <label>
                                <span>Số điện thoại / Zalo *</span>
                                <input type="tel" name="cphone" placeholder="09xx xxx xxx" required>
                            </label>
                        </div>
                        <div class="basc-final-form-row2">
                            <label>
                                <span>Dịch vụ cần làm</span>
                                <select name="cservice">
                                    <?php foreach ($render_services as $srv_opt): ?>
                                        <option value="<?php echo htmlspecialchars($srv_opt['ctitle']); ?>"><?php echo htmlspecialchars($srv_opt['ctitle']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label>
                                <span>Diện tích ước tính (m²)</span>
                                <input type="text" name="careas" placeholder="VD: 50 m²">
                            </label>
                        </div>
                        <button type="submit" class="basc-final-submit-v2">
                            <i class="fa-solid fa-paper-plane"></i> Gửi yêu cầu báo giá
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- MODAL PHÁT VIDEO TIKTOK 9:16 -->
    <div class="basc-tiktok-modal" id="basc-tiktok-modal" aria-hidden="true" role="dialog" aria-label="Xem video công trình TikTok">
        <div class="basc-tiktok-modal-backdrop" id="basc-tiktok-modal-backdrop"></div>
        <div class="basc-tiktok-modal-dialog">
            <div class="basc-tiktok-modal-head">
                <strong id="basc-tiktok-modal-title"><i class="fa-brands fa-tiktok"></i> Video công trình BASE</strong>
                <button type="button" class="basc-tiktok-modal-close" id="basc-tiktok-modal-close" aria-label="Đóng">&times;</button>
            </div>
            <div class="basc-tiktok-modal-body" id="basc-tiktok-modal-body"></div>
            <div class="basc-tiktok-modal-foot">
                <a href="#" id="basc-tiktok-modal-origin" target="_blank" rel="noopener" class="basc-tiktok-origin-btn">
                    <i class="fa-brands fa-tiktok"></i> Xem video gốc trên TikTok <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>
        </div>
    </div>

</main>

<?php
$this->load->view('modules/mod_footer');
$this->load->view('footer');
?>
