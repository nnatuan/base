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

$srv_title   = !empty($obj_news['ctitle']) ? $obj_news['ctitle'] : 'Dịch vụ thi công chà ron Epoxy';
$srv_short   = !empty($obj_news['cshort_content']) ? trim(strip_tags(html_entity_decode((string)$obj_news['cshort_content'], ENT_QUOTES, 'UTF-8'))) : '';
$srv_content = !empty($obj_news['ccontent']) ? $obj_news['ccontent'] : '';
$srv_tag_lbl = !empty($obj_news['cauthor']) && stripos($obj_news['cauthor'], 'đội thợ') === false ? $obj_news['cauthor'] : 'Thi công trọn gói';

$hero_img = '';
if (!empty($obj_news['cimage_thumb']) && file_exists(FCPATH . 'upload/image_article/' . $obj_news['cimage_thumb'])) {
    $hero_img = base_url('upload/image_article/' . $obj_news['cimage_thumb']);
} elseif (!empty($obj_news['cimage']) && file_exists(FCPATH . 'upload/image_article/' . $obj_news['cimage'])) {
    $hero_img = base_url('upload/image_article/' . $obj_news['cimage']);
}

// Giải mã dữ liệu tùy biến riêng cho từng dịch vụ từ CMS (cột cservice_extra JSON)
$extra = [];
if (!empty($obj_news['cservice_extra'])) {
    $decoded = json_decode((string)$obj_news['cservice_extra'], true);
    if (is_array($decoded)) {
        $extra = $decoded;
    }
}

$parse_lines = function($raw) {
    $out = [];
    if (!is_string($raw) || trim($raw) === '') return $out;
    foreach (explode("\n", str_replace("\r", "", $raw)) as $line) {
        $line = trim($line);
        if ($line !== '') $out[] = $line;
    }
    return $out;
};

$parse_pairs = function($raw) use ($parse_lines) {
    $out = [];
    foreach ($parse_lines($raw) as $line) {
        $parts = array_map('trim', explode('|', $line, 2));
        if (!empty($parts[0])) {
            $out[] = ['title' => $parts[0], 'desc' => isset($parts[1]) ? $parts[1] : ''];
        }
    }
    return $out;
};

// 1. Cam kết Hero & Ghi chú báo giá (tùy chỉnh riêng theo dịch vụ)
$hero_checks = $parse_lines($extra['hero_checks'] ?? '');
if (empty($hero_checks)) {
    $hero_checks = ['Khảo sát miễn phí', 'Bảo hành 10 năm', 'Nghiệm thu bằng thử nước'];
}
$price_note_title = !empty($extra['price_note_title']) ? $extra['price_note_title'] : 'Báo giá sau khảo sát';
$price_note_desc  = !empty($extra['price_note_desc'])
    ? $extra['price_note_desc']
    : 'Kỹ thuật viên BASE đến đo diện tích, kiểm tra nền gạch và báo giá trọn gói minh bạch trước khi làm.';

// 2. Dấu hiệu cần làm (3 thẻ) + Gói dịch vụ bao gồm (4 mục)
$signs_heading = !empty($extra['signs_heading']) ? $extra['signs_heading'] : 'Khi nào bạn nên sử dụng dịch vụ này?';
$signs_items   = $parse_pairs($extra['signs_items'] ?? '');
if (empty($signs_items)) {
    $signs_items = [
        ['title' => 'Ron ố đen, bám bẩn lâu năm',    'desc' => 'Đường ron xi măng cũ bị xỉn màu, bám dầu mỡ, chà rửa bằng hóa chất vẫn không sạch.'],
        ['title' => 'Ron nứt vỡ, bong tróc khe hở',  'desc' => 'Mạch gạch bị co ngót, rỗng chân khiến bụi bẩn tích tụ và vi khuẩn sinh sôi.'],
        ['title' => 'Thấm nước, ẩm mốc mùi hôi',     'desc' => 'Nước len qua khe gạch nhà tắm, ban công gây thấm xuống tầng dưới và bốc mùi ẩm mốc.'],
    ];
}

$included_items = $parse_lines($extra['included_items'] ?? '');
if (empty($included_items)) {
    $included_items = [
        'Khảo sát mặt bằng & thử màu mẫu tận nơi miễn phí',
        'Vệ sinh hoặc cắt nạo ron cũ bằng máy hút bụi không ồn',
        'Bơm keo chà ron Epoxy chính hãng & miết bóng chuẩn thợ',
        'Vệ sinh bàn giao sạch đẹp & cấp phiếu bảo hành 10 năm',
    ];
}

// 3. Phương án thi công 5 giai đoạn
$fallback_steps = [
    ['cmodule' => 'Khảo sát & chốt màu', 'cnote' => 'Kiểm tra nền gạch, độ rộng/sâu khe ron, độ ẩm; bơm thử mẫu keo trực tiếp trên nền gạch để bạn duyệt màu chuẩn.', 'ctag' => 'Duyệt màu mẫu trực tiếp trước khi làm', 'cimage' => ''],
    ['cmodule' => 'Chuẩn bị mặt bằng & bề mặt thi công', 'cnote' => 'Làm sạch hoàn toàn khe gạch hoặc cắt nạo ron cũ sâu 2–3mm bằng máy hút bụi công nghiệp, che phủ màng PE bảo vệ đồ đạc.', 'ctag' => 'Tài sản & nội thất được che phủ sạch sẽ', 'cimage' => ''],
    ['cmodule' => 'Bơm keo Epoxy 2 thành phần', 'cnote' => 'Kiểm tra hạn sử dụng keo chính hãng, đi keo liên tục qua vòi trộn xoắn tự động, đầy khe ron và hạn chế bọt khí.', 'ctag' => 'Keo chính hãng 100%, đầy mạch kín khít', 'cimage' => ''],
    ['cmodule' => 'Miết & xử lý keo dư', 'cnote' => 'Dùng bi cầu thép miết tạo đường ron cong đều bóng mịn như men sứ. Chờ keo se cứng đúng chuẩn rồi sủi bóc keo thừa, không xước gạch.', 'ctag' => 'Không xước gạch, không loang màu', 'cimage' => ''],
    ['cmodule' => 'Bảo vệ & nghiệm thu bàn giao', 'cnote' => 'Khoanh vùng trong thời gian keo đóng rắn, kiểm tra lại độ đều màu, thử nước chống thấm và vệ sinh bàn giao.', 'ctag' => 'Nghiệm thu cùng bạn & cấp bảo hành', 'cimage' => ''],
];
$render_steps = !empty($construction_steps) ? array_slice($construction_steps, 0, 5) : $fallback_steps;

// 4. Quy trình 6 bước đơn giản (cho phép chỉnh riêng từng dịch vụ)
$process_6 = $parse_pairs($extra['process_6'] ?? '');
if (empty($process_6)) {
    $process_6 = [
        ['title' => 'Liên hệ & tư vấn',       'desc' => 'Tiếp nhận nhu cầu, tư vấn dòng keo và đặt lịch hẹn khảo sát.'],
        ['title' => 'Khảo sát tận nơi',       'desc' => 'Đo diện tích, kiểm tra mạch gạch và thử mẫu màu thực tế.'],
        ['title' => 'Báo giá trọn gói',       'desc' => 'Gửi báo giá minh bạch theo m², chốt tiến độ không phát sinh.'],
        ['title' => 'Thi công chuẩn thợ',     'desc' => 'Che phủ đồ đạc, xử lý khe ron, bơm keo Epoxy và miết bóng.'],
        ['title' => 'Nghiệm thu & bàn giao',  'desc' => 'Kiểm tra từng mạch ron, thử nước chống thấm và vệ sinh sạch sẽ.'],
        ['title' => 'Bảo hành 10 năm',        'desc' => 'Cấp phiếu bảo hành điện tử, hỗ trợ kỹ thuật nhanh chóng.'],
    ];
}

// 5. 6 yếu tố chi phí
$fallback_costs = [
    ['cmodule' => 'Diện tích thi công',         'cnote' => 'Tính theo tổng diện tích m² mặt sàn/tường. Diện tích càng lớn đơn giá trọn gói càng ưu đãi.'],
    ['cmodule' => 'Kích thước gạch & khe ron',  'cnote' => 'Gạch khổ nhỏ (30x30, thẻ, mosaic) có tổng chiều dài mạch ron nhiều hơn gạch khổ lớn (60x60, 80x80).'],
    ['cmodule' => 'Tình trạng ron cũ',          'cnote' => 'Công trình mới chỉ cần vệ sinh nhẹ, còn nhà cũ cần cắt nạo sạch lớp ron xi măng đen mốc.'],
    ['cmodule' => 'Loại keo & màu sắc',         'cnote' => 'Lựa chọn keo trong nhà, keo ngoài trời kháng UV, keo hồ bơi hay keo ánh kim tuyến cao cấp.'],
    ['cmodule' => 'Vị trí & điều kiện thi công','cnote' => 'Sàn trống thi công nhanh hơn tường đứng, nhà tắm chật hẹp hoặc nhà đang ở cần che chắn đồ.'],
    ['cmodule' => 'Mặt bằng & tiến độ',         'cnote' => 'Yêu cầu thi công ngoài giờ hành chính, cuối tuần hoặc tiến độ gấp cho công trình thương mại.'],
];
$render_costs = !empty($cost_factors) ? array_slice($cost_factors, 0, 6) : $fallback_costs;

// 6. Showcase TikTok
$fallback_ugcs = [
    ['ctitle' => 'Sàn phòng khách gạch bóng', 'cauthor' => '@base.vn', 'ctag' => 'Phòng khách', 'cnote' => '', 'cimage_thumb' => ''],
    ['ctitle' => 'Nhà tắm chống thấm 100%',   'cauthor' => '@base.vn', 'ctag' => 'Nhà tắm',     'cnote' => '', 'cimage_thumb' => ''],
    ['ctitle' => 'Gạch vân đá biệt thự',      'cauthor' => '@base.vn', 'ctag' => 'Biệt thự',    'cnote' => '', 'cimage_thumb' => ''],
    ['ctitle' => 'Hồ bơi gạch Mosaic',        'cauthor' => '@base.vn', 'ctag' => 'Hồ bơi',      'cnote' => '', 'cimage_thumb' => ''],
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

// 7. FAQs (ưu tiên FAQ riêng của từng dịch vụ trong CMS)
$custom_faqs = $parse_pairs($extra['service_faqs'] ?? '');
$render_faqs = [];
if (!empty($custom_faqs)) {
    foreach ($custom_faqs as $cfq) {
        $render_faqs[] = ['q' => $cfq['title'], 'a' => $cfq['desc']];
    }
} elseif (!empty($faqs)) {
    foreach (array_slice($faqs, 0, 5) as $fq) {
        $render_faqs[] = [
            'q' => $fq['ctitle'] ?? '',
            'a' => !empty($fq['cshort_content']) ? $fq['cshort_content'] : strip_tags((string)($fq['ccontent'] ?? '')),
        ];
    }
} else {
    $render_faqs = [
        ['q' => 'Chi phí dịch vụ ' . mb_strtolower($srv_title, 'UTF-8') . ' tính thế nào?', 'a' => 'Chi phí tính trọn gói theo m² dựa trên kích thước gạch, tình trạng mạch ron và dòng keo. BASE khảo sát tận nơi miễn phí và báo giá chi tiết trước khi làm.'],
        ['q' => 'Thi công mất bao lâu?', 'a' => 'Thông thường hoàn thiện trong 1 ngày cho căn hộ/nhà phố. Thợ làm gọn gàng, sạch sẽ, không ảnh hưởng sinh hoạt gia đình.'],
        ['q' => 'Bao lâu sau khi chà ron thì dùng nước được?', 'a' => 'Bề mặt keo khô se sau 2–3 giờ và đóng rắn hoàn toàn sau 12–24 giờ. Sau 24 giờ có thể xả nước vệ sinh bình thường.'],
        ['q' => 'Có bảo hành đường ron không?', 'a' => 'Toàn bộ công trình BASE thi công được bảo hành lên đến 10 năm cho lỗi bong tróc, thấm nước và ố màu ron.'],
    ];
}

// 8. Nội dung bài viết SEO chuyên sâu (nếu admin chưa nhập nội dung dài, tạo khung SEO chuẩn theo tên dịch vụ)
$seo_html = trim((string)$srv_content);
$seo_plain_len = mb_strlen(trim(strip_tags($seo_html)), 'UTF-8');
if ($seo_plain_len < 120) {
    $safe_t = htmlspecialchars($srv_title);
    $seo_html = '<h2>Vì sao nên chọn dịch vụ ' . $safe_t . ' bằng keo Epoxy tại BASE?</h2>'
        . '<p>' . ($srv_short !== '' ? htmlspecialchars($srv_short) : ('Dịch vụ ' . $safe_t . ' của BASE sử dụng keo chà ron Epoxy 2 thành phần chính hãng, khắc phục triệt để tình trạng ron xi măng ố đen, nứt vỡ và thấm nước.')) . '</p>'
        . '<h2>Ưu điểm vượt trội của keo chà ron Epoxy 2 thành phần</h2>'
        . '<ul>'
        . '<li><strong>Chống thấm 100%:</strong> Cấu trúc polyme kín khít ngăn nước và hóa chất thấm xuống sàn gạch.</li>'
        . '<li><strong>Bề mặt bóng mịn như men sứ:</strong> Không bám bụi bẩn, dầu mỡ; chỉ cần lau nhẹ bằng khăn ẩm là sạch bóng.</li>'
        . '<li><strong>Độ bền 10–15 năm:</strong> Không co ngót, không bong tróc, giữ màu sắc tươi mới suốt nhiều năm sử dụng.</li>'
        . '</ul>'
        . '<h2>Lưu ý quan trọng trước và sau khi thi công chà ron</h2>'
        . '<p>Trước khi thi công, bề mặt mạch gạch cần được vệ sinh sạch bụi và giữ khô ráo hoàn toàn. Sau khi hoàn tất miết ron và sủi keo thừa, gia chủ nên tránh để đọng nước trong 12–24 giờ đầu để keo đóng rắn đạt độ cứng tối đa.</p>';
}

$render_rec_products = !empty($recommended_products) ? $recommended_products : [];
$render_other_svcs   = !empty($other_services) ? array_slice($other_services, 0, 5) : [];
?>

<main class="basc-svc-page basc-svc-detail-page">

    <!-- BREADCRUMB -->
    <div class="basc-container">
        <nav class="breadcrumb basc-svc-detail-bc" aria-label="Breadcrumb">
            <a href="<?php echo base_url(); ?>"><i class="fas fa-home"></i> Trang chủ</a>
            <span class="sep">&rsaquo;</span>
            <a href="<?php echo base_url('dich-vu'); ?>">Dịch vụ thi công</a>
            <span class="sep">&rsaquo;</span>
            <span class="current"><?php echo htmlspecialchars($srv_title); ?></span>
        </nav>
    </div>

    <!-- 1. HERO 2 CỘT (KHÔNG SIDEBAR) -->
    <section class="basc-svcd-hero-sec">
        <div class="basc-container">
            <div class="basc-svcd-hero-card">
                <div class="basc-svcd-hero-left">
                    <div class="basc-svcd-hero-badges">
                        <span class="basc-svcd-badge-main">DỊCH VỤ THI CÔNG</span>
                        <span class="basc-svcd-badge-sub"><?php echo htmlspecialchars($srv_tag_lbl); ?></span>
                    </div>

                    <h1><?php echo htmlspecialchars($srv_title); ?></h1>

                    <?php if ($srv_short !== ''): ?>
                        <p class="basc-svcd-hero-desc"><?php echo htmlspecialchars($srv_short); ?></p>
                    <?php endif; ?>

                    <div class="basc-svcd-hero-checks">
                        <?php foreach ($hero_checks as $hc): ?>
                            <span><i class="fa-solid fa-check"></i> <?php echo htmlspecialchars($hc); ?></span>
                        <?php endforeach; ?>
                    </div>

                    <div class="basc-svcd-price-box">
                        <strong><?php echo htmlspecialchars($price_note_title); ?></strong>
                        <p><?php echo htmlspecialchars($price_note_desc); ?> <a href="#chi-phi-thi-cong">Xem 6 yếu tố tính giá &rarr;</a></p>
                    </div>

                    <div class="basc-svcd-hero-btns">
                        <a href="#svcd-quote-cta" class="btn-basc btn-basc-cta" data-track="cta_service_quote">
                            <i class="fa-solid fa-calendar-check"></i> Nhận báo giá miễn phí
                        </a>
                        <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>" class="basc-svcd-btn-call">
                            <i class="fa-solid fa-phone"></i> Gọi <?php echo htmlspecialchars($cfg_hotline); ?>
                        </a>
                    </div>
                </div>

                <div class="basc-svcd-hero-right">
                    <?php if ($hero_img !== ''): ?>
                        <img src="<?php echo $hero_img; ?>" alt="<?php echo htmlspecialchars($srv_title); ?>">
                    <?php else: ?>
                        <div class="basc-svcd-hero-placeholder">
                            <i class="fa-solid fa-helmet-safety"></i>
                            <span>Thi công chuẩn thợ BASE</span>
                        </div>
                    <?php endif; ?>
                    <div class="basc-svcd-rating-float">
                        <strong><?php echo htmlspecialchars($cfg('home_overall_rating', '4.9')); ?></strong>
                        <div>
                            <span class="basc-stars">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                            </span>
                            <small>3.500+ công trình đã bàn giao</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. DẤU HIỆU CẦN LÀM + GÓI DỊCH VỤ BAO GỒM -->
    <section class="section-pad-v2">
        <div class="basc-container">
            <div class="basc-sec-head-left">
                <span class="basc-eyebrow-plain">KHI NÀO CẦN THI CÔNG</span>
                <h2 class="basc-title-v2"><?php echo htmlspecialchars($signs_heading); ?></h2>
            </div>

            <div class="basc-svcd-signs-grid">
                <?php
                $sign_icons = ['fa-droplet-slash', 'fa-hammer', 'fa-shield-virus'];
                foreach (array_slice($signs_items, 0, 3) as $si => $sgn):
                ?>
                <div class="basc-svcd-sign-card">
                    <div class="basc-svcd-sign-visual basc-sign-bg-<?php echo $si + 1; ?>">
                        <i class="fa-solid <?php echo $sign_icons[$si % 3]; ?>"></i>
                        <h3><?php echo htmlspecialchars($sgn['title']); ?></h3>
                    </div>
                    <?php if (!empty($sgn['desc'])): ?>
                        <p><?php echo htmlspecialchars($sgn['desc']); ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="basc-svcd-included-box">
                <div class="basc-svcd-included-title">Gói dịch vụ bao gồm</div>
                <div class="basc-svcd-included-grid">
                    <?php foreach (array_slice($included_items, 0, 4) as $inc_i => $inc): ?>
                    <div class="basc-svcd-included-item">
                        <span class="basc-svcd-inc-num"><?php echo $inc_i + 1; ?></span>
                        <p><?php echo htmlspecialchars($inc); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. PHƯƠNG ÁN THI CÔNG (5 GIAI ĐOẠN) -->
    <section class="section-pad-v2" id="phuong-an-thi-cong">
        <div class="basc-container">
            <div class="basc-svc-plan-head">
                <span class="basc-eyebrow-plain">PHƯƠNG ÁN THI CÔNG</span>
                <h2 class="basc-title-v2">5 giai đoạn – minh bạch từ khảo sát đến bàn giao</h2>
                <p class="basc-sub-v2">Quy trình chuẩn áp dụng cho <?php echo htmlspecialchars($srv_title); ?>, đảm bảo sạch đẹp, kín nước và bền màu dài lâu.</p>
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

    <!-- 4. QUY TRÌNH THI CÔNG 6 BƯỚC ĐƠN GIẢN -->
    <section class="section-pad-v2">
        <div class="basc-container">
            <div class="basc-sec-head-left">
                <span class="basc-eyebrow-plain">QUY TRÌNH LÀM VIỆC</span>
                <h2 class="basc-title-v2">6 bước đơn giản, từ liên hệ đến bàn giao</h2>
            </div>

            <div class="basc-svcd-process6-grid">
                <?php
                $p6_icons = ['fa-phone-volume', 'fa-ruler-combined', 'fa-file-invoice-dollar', 'fa-helmet-safety', 'fa-clipboard-check', 'fa-shield-halved'];
                foreach (array_slice($process_6, 0, 6) as $i6 => $st6):
                ?>
                <div class="basc-p6-card">
                    <div class="basc-p6-top">
                        <span class="basc-p6-num"><?php echo $i6 + 1; ?></span>
                        <i class="fa-solid <?php echo $p6_icons[$i6 % 6]; ?>"></i>
                    </div>
                    <h4><?php echo htmlspecialchars($st6['title']); ?></h4>
                    <p><?php echo htmlspecialchars($st6['desc']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 5. CHI PHÍ THI CÔNG (6 YẾU TỐ) -->
    <section class="section-pad-v2" id="chi-phi-thi-cong">
        <div class="basc-container">
            <div class="basc-cost-card">
                <div class="basc-cost-head">
                    <div>
                        <span class="basc-eyebrow-plain">CHI PHÍ THI CÔNG</span>
                        <h2 class="basc-title-v2">6 yếu tố ảnh hưởng đến chi phí chà ron</h2>
                        <p class="basc-sub-v2">Báo giá trọn gói minh bạch ngay sau khi khảo sát thực tế công trình, cam kết không phát sinh.</p>
                    </div>
                    <a href="#svcd-quote-cta" class="btn-basc btn-basc-cta" data-track="cta_service_quote">Nhận báo giá miễn phí</a>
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

    <!-- 6. HÌNH ẢNH & VIDEO THỰC TẾ (SHOWCASE TIKTOK) -->
    <section class="section-pad-v2" id="cong-trinh">
        <div class="basc-container">
            <div class="basc-sec-head-split">
                <div>
                    <span class="basc-eyebrow-plain">HÌNH ẢNH THỰC TẾ</span>
                    <h2 class="basc-title-v2">Công trình đã hoàn thiện tại BASE</h2>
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

    <!-- 7. VẬT TƯ & DỤNG CỤ THI CÔNG KHUYÊN DÙNG -->
    <?php if (!empty($render_rec_products)): ?>
    <section class="section-pad-v2">
        <div class="basc-container">
            <div class="basc-sec-head-split">
                <div>
                    <span class="basc-eyebrow-plain">VẬT TƯ &amp; DỤNG CỤ THI CÔNG</span>
                    <h2 class="basc-title-v2">Muốn tự làm? Mua đúng vật tư thợ BASE dùng</h2>
                </div>
                <a href="<?php echo base_url('san-pham'); ?>" class="basc-see-all-link">Xem tất cả sản phẩm &rarr;</a>
            </div>

            <div class="basc-svcd-products-row">
                <?php foreach ($render_rec_products as $rp):
                    $rp_img = '';
                    if (!empty($rp['cimage_resize']) && file_exists(FCPATH . 'upload/images_product/resize_images/' . $rp['cimage_resize'])) {
                        $rp_img = base_url('upload/images_product/resize_images/' . $rp['cimage_resize']);
                    } elseif (!empty($rp['cimage']) && file_exists(FCPATH . 'upload/images_product/full_images/' . $rp['cimage'])) {
                        $rp_img = base_url('upload/images_product/full_images/' . $rp['cimage']);
                    }
                    $rp_url   = base_url('san-pham/' . $rp['ccode']);
                    $rp_price = !empty($rp['fprice_sale']) && (float)$rp['fprice_sale'] > 0 ? (float)$rp['fprice_sale'] : (float)($rp['fprice'] ?? 0);
                    $rp_pstr  = $rp_price > 0 ? number_format($rp_price, 0, ',', '.') . 'đ' : 'Liên hệ';
                    $rp_sub   = !empty($rp['brand_name']) ? $rp['brand_name'] : (!empty($rp['cat_name']) ? $rp['cat_name'] : 'Vật tư BASE');
                ?>
                <div class="basc-svcd-prod-mini">
                    <a href="<?php echo $rp_url; ?>" class="basc-svcd-prod-thumb">
                        <?php if ($rp_img !== ''): ?>
                            <img src="<?php echo $rp_img; ?>" alt="<?php echo htmlspecialchars($rp['cproducts']); ?>" loading="lazy">
                        <?php else: ?>
                            <i class="fa-solid fa-box-open"></i>
                        <?php endif; ?>
                    </a>
                    <div class="basc-svcd-prod-info">
                        <span class="basc-svcd-prod-brand"><?php echo htmlspecialchars($rp_sub); ?></span>
                        <h4><a href="<?php echo $rp_url; ?>"><?php echo htmlspecialchars($rp['cproducts']); ?></a></h4>
                        <div class="basc-svcd-prod-bottom">
                            <strong><?php echo $rp_pstr; ?></strong>
                            <button type="button" class="basc-svcd-prod-add js-add-cart"
                                    data-id="<?php echo (int)$rp['nid']; ?>"
                                    data-name="<?php echo htmlspecialchars($rp['cproducts']); ?>"
                                    data-price="<?php echo $rp_price; ?>"
                                    data-price-str="<?php echo $rp_pstr; ?>"
                                    data-img="<?php echo htmlspecialchars($rp_img); ?>"
                                    data-icon="fa-box-open">
                                <i class="fa-solid fa-cart-plus"></i> Thêm
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- 8. CÂU HỎI THƯỜNG GẶP -->
    <section class="section-pad-v2" id="faqs">
        <div class="basc-container basc-faq-v2-container">
            <h2 class="basc-title-v2 basc-text-center" style="margin-bottom:24px;">Câu hỏi thường gặp</h2>
            <div class="basc-faq-list">
                <?php foreach ($render_faqs as $f_idx => $faq): ?>
                <div class="basc-faq-item <?php echo $f_idx === 0 ? 'is-open' : ''; ?>">
                    <button type="button" class="basc-faq-q">
                        <span><?php echo htmlspecialchars($faq['q']); ?></span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="basc-faq-a <?php echo $f_idx === 0 ? 'basc-faq-open-init' : ''; ?>">
                        <div class="basc-faq-a-inner"><?php echo htmlspecialchars($faq['a']); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 9. BÀI VIẾT SEO CHUYÊN SÂU + MỤC LỤC (TOC) TỰ ĐỘNG -->
    <section class="section-pad-v2" id="kien-thuc-dich-vu">
        <div class="basc-container">
            <div class="basc-svcd-seo-card">
                <aside class="basc-svcd-toc" id="basc-svcd-toc-wrap">
                    <div class="basc-svcd-toc-title">MỤC LỤC</div>
                    <ul id="basc-svcd-toc-list"></ul>
                </aside>

                <div class="basc-svcd-seo-content-wrap">
                    <article class="basc-svcd-seo-body article-body" id="basc-svcd-seo-body">
                        <?php echo fix_content_images($seo_html); ?>
                    </article>
                    <div class="basc-svcd-seo-toggle-wrap" id="basc-svcd-seo-toggle-wrap" style="display:none;">
                        <button type="button" class="basc-svcd-seo-toggle" id="basc-svcd-seo-toggle">
                            Xem thêm nội dung <i class="fa-solid fa-chevron-down"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. DỊCH VỤ KHÁC ("CÓ THỂ BẠN CŨNG CẦN") -->
    <?php if (!empty($render_other_svcs)): ?>
    <section class="section-pad-v2">
        <div class="basc-container">
            <div class="basc-sec-head-split">
                <div>
                    <span class="basc-eyebrow-plain">DỊCH VỤ KHÁC</span>
                    <h2 class="basc-title-v2">Có thể bạn cũng cần</h2>
                </div>
                <a href="<?php echo base_url('dich-vu'); ?>" class="basc-see-all-link">Xem tất cả dịch vụ &rarr;</a>
            </div>

            <div class="basc-svcd-others-grid">
                <?php foreach ($render_other_svcs as $oi => $os):
                    $os_url = base_url('dich-vu/' . $os['ccode']);
                    $os_img = (!empty($os['cimage_thumb']) && file_exists(FCPATH . 'upload/image_article/' . $os['cimage_thumb']))
                        ? base_url('upload/image_article/' . $os['cimage_thumb'])
                        : '';
                    $os_tag = !empty($os['cauthor']) && stripos($os['cauthor'], 'đội thợ') === false ? $os['cauthor'] : 'Dịch vụ BASE';
                ?>
                <a href="<?php echo $os_url; ?>" class="basc-svcd-other-card" data-track="cta_other_service">
                    <div class="basc-svcd-other-thumb">
                        <?php if ($os_img !== ''): ?>
                            <img src="<?php echo $os_img; ?>" alt="<?php echo htmlspecialchars($os['ctitle']); ?>" loading="lazy">
                        <?php else: ?>
                            <div class="basc-svcd-other-placeholder"><i class="fa-solid fa-helmet-safety"></i></div>
                        <?php endif; ?>
                        <span class="basc-svcd-other-num"><?php echo str_pad((string)($oi + 1), 2, '0', STR_PAD_LEFT); ?></span>
                    </div>
                    <div class="basc-svcd-other-body">
                        <span class="basc-svcd-other-tag"><?php echo htmlspecialchars($os_tag); ?></span>
                        <h4><?php echo htmlspecialchars($os['ctitle']); ?></h4>
                        <span class="basc-svcd-other-more">Xem chi tiết &rarr;</span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- 11. CTA SECTION CUỐI TRANG -->
    <section class="section-pad-v2 basc-final-cta-section" id="svcd-quote-cta">
        <div class="basc-container">
            <div class="basc-final-cta-card">
                <div class="basc-final-cta-left">
                    <h2>Đặt lịch khảo sát miễn phí</h2>
                    <p>Kỹ thuật viên BASE đến đo diện tích, mang bảng màu keo Epoxy tận nơi và gửi báo giá trọn gói cho dịch vụ <strong><?php echo htmlspecialchars($srv_title); ?></strong>.</p>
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
                                <span>Dịch vụ quan tâm</span>
                                <input type="text" name="cservice" value="<?php echo htmlspecialchars($srv_title); ?>" readonly style="background:#F8FAFC;font-weight:700;">
                            </label>
                            <label>
                                <span>Diện tích ước tính (m²)</span>
                                <input type="text" name="careas" placeholder="VD: 40 m²">
                            </label>
                        </div>
                        <button type="submit" class="basc-final-submit-v2">
                            <i class="fa-solid fa-paper-plane"></i> Đặt lịch khảo sát miễn phí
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
