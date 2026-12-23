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
if ($cfg_zalo === '' || $cfg_zalo === '#') {
    $cfg_zalo = 'https://zalo.me/' . $hotline_tel;
}

// Helper lấy nội dung giao diện từ base_tconfig và base_tmodule
$site_configs = !empty($site_configs) ? $site_configs : [];
$sec_modules  = !empty($sec_modules) ? $sec_modules : [];

$mod = function($code, $field = 'cmodule', $default = '') use ($sec_modules) {
    if (!empty($sec_modules[$code][$field]) && trim((string)$sec_modules[$code][$field]) !== '') {
        return $sec_modules[$code][$field];
    }
    return $default;
};

$cfg = function($code, $default = '') use ($site_configs) {
    if (!empty($site_configs[$code]) && trim((string)$site_configs[$code]) !== '') {
        return $site_configs[$code];
    }
    return $default;
};

// =========================================================================
// 0. DỮ LIỆU HERO BANNER SLIDER (ƯU TIÊN HÌNH ẢNH + 2 NÚT CTA NỔI TRÊN ẢNH)
// =========================================================================
$fallback_banners = [
    [
        'img_desktop' => '',
        'img_mobile'  => '',
        'alt'         => 'Keo chà ron Epoxy 2 thành phần BASE - Chống thấm & nấm mốc',
        'badge'       => 'KEO CHÀ RON EPOXY 2 THÀNH PHẦN',
        'title'       => 'ĐƯỜNG RON <span>SÁNG BÓNG</span> BỀN ĐẸP – CHỐNG THẤM',
        'desc'        => 'Chai đôi A+B tỷ lệ chuẩn, bề mặt bóng mịn như men sứ, không đen ron. Dùng cho nhà tắm, bếp, sân thượng và hồ bơi.',
        'btn1_text'   => '<i class="fa-solid fa-bag-shopping"></i> Mua Keo Ngay',
        'btn1_link'   => base_url('san-pham'),
        'btn2_text'   => '<i class="fa-solid fa-calendar-check"></i> Đặt Lịch Khảo Sát',
        'btn2_link'   => '#final-cta',
        'bg_style'    => 'background: radial-gradient(circle at 75% 45%, #8C0501 0%, #4A0200 48%, #180909 100%);',
    ],
    [
        'img_desktop' => '',
        'img_mobile'  => '',
        'alt'         => 'Dịch vụ thi công chà ron gạch trọn gói chuẩn thợ BASE',
        'badge'       => 'DỊCH VỤ THI CÔNG TRỌN GÓI',
        'title'       => 'CẢI TẠO & PHỤC HỒI <span>RON GẠCH CŨ</span> TRONG NGÀY',
        'desc'        => 'Máy cắt rãnh hút bụi sạch gọn, bắn keo Epoxy mới sáng bóng. Miễn phí khảo sát tận nơi, bảo hành lên đến 10 năm.',
        'btn1_text'   => '<i class="fa-solid fa-helmet-safety"></i> Xem Dịch Vụ',
        'btn1_link'   => '#services',
        'btn2_text'   => '<i class="fa-solid fa-file-invoice"></i> Nhận Báo Giá',
        'btn2_link'   => '#final-cta',
        'bg_style'    => 'background: radial-gradient(circle at 30% 50%, #15803D 0%, #064E3B 45%, #0F172A 100%);',
    ],
    [
        'img_desktop' => '',
        'img_mobile'  => '',
        'alt'         => 'Trọn bộ dụng cụ thi công keo ron gạch chuyên dụng BASE',
        'badge'       => 'VẬT TƯ & DỤNG CỤ CHUYÊN DỤNG',
        'title'       => 'TRỌN BỘ CÔNG CỤ <span>THI CÔNG RON</span> CHUẨN THỢ',
        'desc'        => 'Súng trợ lực đôi, vòi trộn xoắn, bi cầu miết ron và dao sủi keo thừa. Giá tận kho, chiết khấu hấp dẫn cho nhà thầu.',
        'btn1_text'   => '<i class="fa-solid fa-toolbox"></i> Khám Phá Sản Phẩm',
        'btn1_link'   => base_url('san-pham'),
        'btn2_text'   => '<i class="fa-solid fa-file-invoice-dollar"></i> Báo Giá Sỉ',
        'btn2_link'   => '#final-cta',
        'bg_style'    => 'background: radial-gradient(circle at 65% 50%, #9A3412 0%, #680300 48%, #180909 100%);',
    ],
];

$resolve_banner_img = function($filename) {
    if (empty($filename)) return '';
    $candidates = [
        'upload/banner/' . $filename,
        'upload/images_banner/' . $filename,
        'upload/fb/' . $filename,
        'upload/' . $filename,
        'images/' . $filename,
    ];
    foreach ($candidates as $rel) {
        if (file_exists(FCPATH . $rel)) {
            return base_url($rel);
        }
    }
    return '';
};

$resolve_cta_url = function($raw_url, $default_url = '#san-pham') {
    $u = trim((string)$raw_url);
    if ($u === '') return $default_url;
    if (strpos($u, 'http://') === 0 || strpos($u, 'https://') === 0 || strpos($u, '#') === 0 || strpos($u, 'tel:') === 0 || strpos($u, 'mailto:') === 0) {
        return $u;
    }
    return base_url(ltrim($u, '/'));
};

$render_banners = [];
if (!empty($banners)) {
    $default_gradients = [
        'background: radial-gradient(circle at 75% 45%, #8C0501 0%, #4A0200 48%, #180909 100%);',
        'background: radial-gradient(circle at 30% 50%, #15803D 0%, #064E3B 45%, #0F172A 100%);',
        'background: radial-gradient(circle at 65% 50%, #9A3412 0%, #680300 48%, #180909 100%);',
    ];
    foreach ($banners as $idx => $b) {
        $img_desktop = $resolve_banner_img(!empty($b['cimage']) ? $b['cimage'] : '');
        $img_mobile  = $resolve_banner_img(!empty($b['cimage_mobile']) ? $b['cimage_mobile'] : '');

        $text_btn1 = '<i class="fa-solid fa-bag-shopping"></i> Mua Keo Ngay';
        $link_btn1 = base_url('san-pham');
        $text_btn2 = '<i class="fa-solid fa-calendar-check"></i> Đặt Lịch Khảo Sát';
        $link_btn2 = '#final-cta';

        $ctag_raw = trim((string)(isset($b['ctag']) ? $b['ctag'] : ''));
        $ctag_json = ($ctag_raw !== '') ? @json_decode($ctag_raw, true) : null;

        if (is_array($ctag_json)) {
            $b1_t = isset($ctag_json['btn1_text']) ? trim((string)$ctag_json['btn1_text']) : '';
            $b1_l = isset($ctag_json['btn1_link']) ? trim((string)$ctag_json['btn1_link']) : '';
            $b2_t = isset($ctag_json['btn2_text']) ? trim((string)$ctag_json['btn2_text']) : '';
            $b2_l = isset($ctag_json['btn2_link']) ? trim((string)$ctag_json['btn2_link']) : '';

            if ($b1_t === '' && $b1_l === '') {
                $text_btn1 = '';
                $link_btn1 = '';
            } else {
                $icon1 = (strpos($b1_l, 'dich-vu') !== false) ? '<i class="fa-solid fa-helmet-safety"></i> ' : '<i class="fa-solid fa-bag-shopping"></i> ';
                $text_btn1 = $icon1 . htmlspecialchars($b1_t !== '' ? $b1_t : 'Mua Keo Ngay');
                $link_btn1 = $resolve_cta_url($b1_l, base_url('san-pham'));
            }

            if ($b2_t === '' && $b2_l === '') {
                $text_btn2 = '';
                $link_btn2 = '';
            } else {
                $text_btn2 = '<i class="fa-solid fa-calendar-check"></i> ' . htmlspecialchars($b2_t !== '' ? $b2_t : 'Đặt Lịch Khảo Sát');
                $link_btn2 = $resolve_cta_url($b2_l, '#final-cta');
            }
        } elseif ($ctag_raw !== '') {
            $link_btn1 = $resolve_cta_url($ctag_raw, base_url('san-pham'));
            if (strpos($ctag_raw, 'dich-vu') !== false) {
                $text_btn1 = '<i class="fa-solid fa-helmet-safety"></i> Xem Dịch Vụ';
            }
        }

        $render_banners[] = [
            'img_desktop' => $img_desktop,
            'img_mobile'  => $img_mobile,
            'alt'         => !empty($b['cbanner_images']) ? strip_tags($b['cbanner_images']) : 'BASE Banner',
            'badge'       => !empty($b['ccode']) ? $b['ccode'] : 'BASE • Keo Ron Cao Cấp',
            'title'       => !empty($b['cbanner_images']) ? $b['cbanner_images'] : 'Keo Ron Epoxy Chuyên Nghiệp',
            'desc'        => !empty($b['cnote']) ? $b['cnote'] : '',
            'btn1_text'   => $text_btn1,
            'btn1_link'   => $link_btn1,
            'btn2_text'   => $text_btn2,
            'btn2_link'   => $link_btn2,
            'bg_style'    => $default_gradients[$idx % 3],
        ];
    }
}
if (empty($render_banners)) {
    $render_banners = $fallback_banners;
}

// =========================================================================
// 1. DỮ LIỆU THƯƠNG HIỆU HÃNG KEO (MARQUEE LOGO + TAB FILTER SẢN PHẨM)
// =========================================================================
$fallback_brands = [
    ['nid' => 1, 'ccode' => 'kgt',      'cbrand_products' => 'KGT',      'cimage' => '', 'cnote' => 'Keo chà ron epoxy'],
    ['nid' => 2, 'ccode' => 'grano',    'cbrand_products' => 'Grano',    'cimage' => '', 'cnote' => 'Keo chà ron epoxy'],
    ['nid' => 3, 'ccode' => 'cetex',    'cbrand_products' => 'Cetex',    'cimage' => '', 'cnote' => 'Keo chà ron epoxy'],
    ['nid' => 4, 'ccode' => 'demex',    'cbrand_products' => 'Demex',    'cimage' => '', 'cnote' => 'Keo chà ron epoxy'],
    ['nid' => 5, 'ccode' => 'joinbond', 'cbrand_products' => 'Joinbond', 'cimage' => '', 'cnote' => 'Keo dán & silicone'],
];
$render_brands = !empty($brands) ? $brands : $fallback_brands;

// Màu typography mặc định cho wordmark khi hãng chưa upload file ảnh logo
$brand_wordmark_colors = [
    'kgt'      => ['color' => '#E11D1D', 'italic' => true],
    'grano'    => ['color' => '#1D4ED8', 'italic' => false],
    'cetex'    => ['color' => '#1F3A68', 'italic' => true],
    'demex'    => ['color' => '#65A30D', 'italic' => true],
    'joinbond' => ['color' => '#1E293B', 'italic' => false],
    'base'     => ['color' => '#8C0501', 'italic' => false],
    'saveto'   => ['color' => '#B91C1C', 'italic' => true],
];

$resolve_brand_logo = function($filename) {
    if (empty($filename)) return '';
    $candidates = [
        'upload/images_product/brand/' . $filename,
        'upload/images_brand/' . $filename,
        'upload/brand/' . $filename,
        'upload/images_module/' . $filename,
        'upload/fb/' . $filename,
        'images/' . $filename,
    ];
    foreach ($candidates as $rel) {
        if (file_exists(FCPATH . $rel)) {
            return base_url($rel);
        }
    }
    return '';
};

// =========================================================================
// 2. DỮ LIỆU SẢN PHẨM NỔI BẬT & LỌC THEO HÃNG KEO
// =========================================================================
$fallback_products = [
    [
        'nid' => 1, 'ccode' => 'keo-cha-ron-kgt-400g', 'brand_slug' => 'kgt', 'brand_name' => 'KGT', 'cat_name' => 'Keo chà ron epoxy',
        'ctag' => 'Bán chạy #1', 'nspecial' => 1, 'nhome' => 1, 'cimage' => '',
        'cproducts' => 'Keo chà ron KGT 400g (Trong nhà / Ngoài trời)',
        'cdescription' => 'Chai đôi A+B tỷ lệ chuẩn, chống thấm 100%, bề mặt bóng mịn như men sứ, không đen ron.',
        'fprice_sale' => 130000, 'fprice' => 165000,
    ],
    [
        'nid' => 2, 'ccode' => 'keo-cha-ron-grano-resin-400g', 'brand_slug' => 'grano', 'brand_name' => 'Grano', 'cat_name' => 'Keo chà ron epoxy',
        'ctag' => 'Cao cấp', 'nspecial' => 1, 'nhome' => 1, 'cimage' => '',
        'cproducts' => 'Keo chà ron Grano Resin 400g',
        'cdescription' => 'Dòng keo Epoxy cao cấp bền màu vượt trội, chuyên dụng phòng khách, nhà tắm & hồ bơi.',
        'fprice_sale' => 130000, 'fprice' => 160000,
    ],
    [
        'nid' => 3, 'ccode' => 'keo-cha-ron-cetex-400g', 'brand_slug' => 'cetex', 'brand_name' => 'Cetex', 'cat_name' => 'Keo chà ron epoxy',
        'ctag' => 'Chống thấm', 'nspecial' => 1, 'nhome' => 1, 'cimage' => '',
        'cproducts' => 'Keo chà ron Cetex 400g',
        'cdescription' => 'Kháng nước tuyệt đối, bám dính cao trên mọi dòng gạch Porcelain, Granite & Ceramic.',
        'fprice_sale' => 125000, 'fprice' => 155000,
    ],
    [
        'nid' => 4, 'ccode' => 'keo-cha-ron-demex-400g', 'brand_slug' => 'demex', 'brand_name' => 'Demex', 'cat_name' => 'Keo chà ron epoxy',
        'ctag' => 'Chống tia UV', 'nspecial' => 1, 'nhome' => 1, 'cimage' => '',
        'cproducts' => 'Keo chà ron Demex 400g (Trong nhà / Ngoài trời)',
        'cdescription' => 'Chịu nắng mưa, kháng hóa chất tẩy rửa, thích hợp sân thượng, ban công và nội thất.',
        'fprice_sale' => 165000, 'fprice' => 200000,
    ],
    [
        'nid' => 5, 'ccode' => 'keo-silicone-joinbond-ms-j500', 'brand_slug' => 'joinbond', 'brand_name' => 'Joinbond', 'cat_name' => 'Keo dán & silicone',
        'ctag' => 'Không VOC', 'nspecial' => 1, 'nhome' => 1, 'cimage' => '',
        'cproducts' => 'Keo Silicone Joinbond MS J500 (300ml)',
        'cdescription' => 'Silicone trung tính chống nấm mốc, không mùi độc hại, bám dính tốt trên kính & gạch.',
        'fprice_sale' => 55000, 'fprice' => 75000,
    ],
    [
        'nid' => 6, 'ccode' => 'keo-cha-ron-demex-nham-480g', 'brand_slug' => 'demex', 'brand_name' => 'Demex', 'cat_name' => 'Keo chà ron epoxy',
        'ctag' => 'Bề mặt nhám', 'nspecial' => 1, 'nhome' => 1, 'cimage' => '',
        'cproducts' => 'Keo chà ron Demex Nhám 480g',
        'cdescription' => 'Hiệu ứng bề mặt mịn nhám tinh tế tiệp màu gạch mờ, gạch giả gỗ & gạch vân đá.',
        'fprice_sale' => 215000, 'fprice' => 250000,
    ],
    [
        'nid' => 7, 'ccode' => 'keo-cha-ron-grano-ngoai-troi-400g', 'brand_slug' => 'grano', 'brand_name' => 'Grano', 'cat_name' => 'Keo chà ron epoxy',
        'ctag' => 'Ngoài trời', 'nspecial' => 1, 'nhome' => 1, 'cimage' => '',
        'cproducts' => 'Keo chà ron Grano Resin 400g (Ngoài trời)',
        'cdescription' => 'Công thức chịu nhiệt và kháng tia UV chuyên biệt cho ban công, sân vườn và bể bơi.',
        'fprice_sale' => 155000, 'fprice' => 190000,
    ],
    [
        'nid' => 8, 'ccode' => 'sung-ban-keo-2-thanh-phan-tro-luc', 'brand_slug' => '', 'brand_name' => '', 'cat_name' => 'Súng bắn keo',
        'ctag' => 'Chuyên dụng', 'nspecial' => 1, 'nhome' => 1, 'cimage' => '',
        'cproducts' => 'Súng bắn keo 2 thành phần có trợ lực',
        'cdescription' => 'Thân hợp kim chắc chắn, 2 piston đẩy song song bóp nhẹ tay, ra keo đều mịn.',
        'fprice_sale' => 85000, 'fprice' => 120000,
    ],
];
$render_products = !empty($best_sellers) ? $best_sellers : $fallback_products;

// =========================================================================
// 3. DỮ LIỆU DỊCH VỤ THI CÔNG (TEXT + THUMB)
// =========================================================================
$fallback_services = [
    [
        'ccode' => 'cha-ron-cong-trinh-moi-op-lat',
        'cview' => 'fa-house-chimney',
        'cauthor' => 'Công trình mới',
        'ctitle' => 'Chà ron epoxy công trình mới',
        'cshort_content' => 'Thi công chuẩn kỹ thuật cho nhà mới xây, căn hộ, biệt thự vừa hoàn thiện ốp lát.',
        'cimage_thumb' => '',
    ],
    [
        'ccode' => 'cao-ron-cu-phuc-hoi-ron-moi',
        'cview' => 'fa-broom',
        'cauthor' => 'Cải tạo ron cũ',
        'ctitle' => 'Chà lại ron gạch cũ ố mốc',
        'cshort_content' => 'Cắt nạo ron xi măng đen bằng máy hút bụi không ồn, bắn keo Epoxy mới sáng bóng.',
        'cimage_thumb' => '',
    ],
    [
        'ccode' => 'thi-cong-ron-phong-tam-bep-am-uot',
        'cview' => 'fa-bath',
        'cauthor' => 'Khu vực ẩm ướt',
        'ctitle' => 'Chà ron nhà vệ sinh, nhà tắm & bếp',
        'cshort_content' => 'Chống thấm tuyệt đối, kháng nấm mốc và dầu mỡ cho phòng tắm, toilet & bàn bếp.',
        'cimage_thumb' => '',
    ],
    [
        'ccode' => 'cha-ron-san-thuong-ban-cong-ngoai-troi',
        'cview' => 'fa-sun',
        'cauthor' => 'Ngoài trời',
        'ctitle' => 'Chà ron sân thượng, ban công & ngoài trời',
        'cshort_content' => 'Keo đàn hồi kháng tia UV, chịu nắng mưa khắc nghiệt không co ngót nứt vỡ.',
        'cimage_thumb' => '',
    ],
    [
        'ccode' => 'cha-ron-ho-boi-san-thuong-ngoai-troi',
        'cview' => 'fa-water-ladder',
        'cauthor' => 'Hồ bơi',
        'ctitle' => 'Chà ron hồ bơi chống hóa chất',
        'cshort_content' => 'Chịu ngâm nước và hóa chất clo hồ bơi, ngăn rêu mốc bám dính trên gạch Mosaic.',
        'cimage_thumb' => '',
    ],
    [
        'ccode' => 'thi-cong-ron-nha-o-dan-dung-biet-thu',
        'cview' => 'fa-building',
        'cauthor' => 'Dự án',
        'ctitle' => 'Chà ron dự án & công trình thương mại',
        'cshort_content' => 'Đội thợ quy mô lớn đáp ứng tiến độ khách sạn, showroom, trung tâm thương mại.',
        'cimage_thumb' => '',
    ],
];
$render_services = !empty($services) ? array_slice($services, 0, 6) : $fallback_services;

// =========================================================================
// 4. DỮ LIỆU CÔNG TRÌNH THỰC TẾ / SHOWCASE TIKTOK (FRAME DỌC 9:16)
// =========================================================================
$fallback_ugcs = [
    [
        'ctitle' => 'Sàn phòng khách gạch bóng khổ lớn',
        'cauthor' => '@base.vn',
        'ctag' => 'Phòng khách',
        'cnote' => '',
        'cimage_thumb' => '',
    ],
    [
        'ctitle' => 'Cải tạo ron nhà tắm chống thấm 100%',
        'cauthor' => '@base.vn',
        'ctag' => 'Nhà tắm',
        'cnote' => '',
        'cimage_thumb' => '',
    ],
    [
        'ctitle' => 'Chà ron gạch vân đá biệt thự Thảo Điền',
        'cauthor' => '@base.vn',
        'ctag' => 'Biệt thự',
        'cnote' => '',
        'cimage_thumb' => '',
    ],
    [
        'ctitle' => 'Thi công ron hồ bơi gạch Mosaic',
        'cauthor' => '@base.vn',
        'ctag' => 'Hồ bơi',
        'cnote' => '',
        'cimage_thumb' => '',
    ],
];
$render_ugcs = !empty($ugc_items) ? array_slice($ugc_items, 0, 4) : $fallback_ugcs;

// Helper trích xuất URL TikTok và Video ID từ dữ liệu bài viết showcase
$extract_tiktok = function($item) use ($cfg_tiktok) {
    $candidates = [
        !empty($item['cnote']) ? (string)$item['cnote'] : '',
        !empty($item['clink']) ? (string)$item['clink'] : '',
        !empty($item['ccontent']) ? (string)$item['ccontent'] : '',
        !empty($item['cshort_content']) ? (string)$item['cshort_content'] : '',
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
    return [
        'url'      => $url !== '' ? $url : $fallback_channel,
        'video_id' => $video_id,
        'has_link' => ($url !== ''),
    ];
};

// =========================================================================
// 5. DỮ LIỆU TESTIMONIALS (HIỂN THỊ GỌN 3 THẺ CẠNH OVERALL RATING)
// =========================================================================
$fallback_testimonials = [
    [
        'cimage_thumb' => 'HN',
        'ctitle' => 'Anh Hoàng Nam',
        'cauthor' => 'Chủ biệt thự · TP. Thủ Đức',
        'cshort_content' => '“Đội ngũ BASE làm việc rất cẩn thận, mài mạch ron cũ có máy hút bụi nên nhà sạch sẽ. Đường ron phẳng mịn, nước bắn vào trượt đi ngay.”',
    ],
    [
        'cimage_thumb' => 'TH',
        'ctitle' => 'Chị Thu Hương',
        'cauthor' => 'Căn hộ · Quận 9, TP.HCM',
        'cshort_content' => '“Sàn nhà tắm trước đây bị đen ron dù lau chùi cỡ nào, từ ngày thợ BASE làm lại bằng keo Epoxy thì sáng bóng hẳn, hết hẳn mùi ẩm mốc.”',
    ],
    [
        'cimage_thumb' => 'MT',
        'ctitle' => 'KTS. Minh Trí',
        'cauthor' => 'Nhà thầu nội thất · TP.HCM',
        'cshort_content' => '“Nhập keo chà ron chính hãng tại BASE cho hơn 20 công trình. Bảng màu cực chuẩn, giá sỉ tốt, giao hàng nhanh và hỗ trợ kỹ thuật tận tâm.”',
    ],
];
$render_testimonials = !empty($testimonials) ? array_slice($testimonials, 0, 3) : $fallback_testimonials;

// =========================================================================
// 6. DỮ LIỆU PHƯƠNG ÁN THI CÔNG (5 GIAI ĐOẠN)
// =========================================================================
$fallback_steps = [
    [
        'num' => '01',
        'cmodule' => 'Khảo sát & chốt màu',
        'cnote' => 'Kiểm tra nền gạch, khe ron, độ ẩm; thi công mẫu trực tiếp để bạn duyệt màu chuẩn.',
        'ctag' => 'Duyệt mẫu trước khi làm',
        'icon' => 'fa-palette',
        'cimage' => '',
    ],
    [
        'num' => '02',
        'cmodule' => 'Chuẩn bị bề mặt',
        'cnote' => 'Làm sạch hoặc cạo ron cũ đúng độ sâu 2–3mm; che phủ màng PE bảo vệ đồ đạc.',
        'ctag' => 'Tài sản được che phủ',
        'icon' => 'fa-broom',
        'cimage' => '',
    ],
    [
        'num' => '03',
        'cmodule' => 'Bơm keo Epoxy',
        'cnote' => 'Kiểm tra hạn dùng, đi keo 2 thành phần liên tục, đầy khe, hạn chế bọt rỗng khí.',
        'ctag' => 'Keo chính hãng, còn hạn',
        'icon' => 'fa-fill-drip',
        'cimage' => '',
    ],
    [
        'num' => '04',
        'cmodule' => 'Miết & xử lý keo dư',
        'cnote' => 'Dùng bi cầu tạo hình ron cong đều; sủi sạch keo thừa đúng kỹ thuật, không xước gạch.',
        'ctag' => 'Không xước, không loang màu',
        'icon' => 'fa-wand-magic-sparkles',
        'cimage' => '',
    ],
    [
        'num' => '05',
        'cmodule' => 'Bảo vệ & nghiệm thu',
        'cnote' => 'Khoanh vùng khi keo đóng rắn; kiểm tra màu, độ đều, vệ sinh sạch sẽ và bàn giao.',
        'ctag' => 'Nghiệm thu cùng bạn',
        'icon' => 'fa-clipboard-check',
        'cimage' => '',
    ],
];
$render_steps = !empty($construction_steps) ? array_slice($construction_steps, 0, 5) : $fallback_steps;

// =========================================================================
// 7. DỮ LIỆU "VÌ SAO NÊN CHỌN KEO EPOXY?" (4 PAIN POINTS + BẢNG SO SÁNH)
// =========================================================================
$fallback_pains = [
    [
        'cmodule' => 'Ron đen, nấm mốc',
        'cnote'   => 'Xi măng trắng hút nước, bám dầu mỡ và bụi bẩn, chà rửa bằng hóa chất vẫn đen.',
        'ctag'    => 'fa-bacteria',
        'cimage'  => '',
    ],
    [
        'cmodule' => 'Thấm nước xuống trần',
        'cnote'   => 'Nước len qua khe ron rỗng ở nhà tắm, sân thượng gây ố vàng, bong sơn tầng dưới.',
        'ctag'    => 'fa-droplet',
        'cimage'  => '',
    ],
    [
        'cmodule' => 'Ron nứt, bong tróc',
        'cnote'   => 'Bột xi măng co ngót giòn theo thời gian, dễ nứt vỡ khiến khe gạch ngày càng rộng.',
        'ctag'    => 'fa-bolt',
        'cimage'  => '',
    ],
    [
        'cmodule' => 'Mất thẩm mỹ sàn gạch',
        'cnote'   => 'Gạch ốp lát cao cấp nhưng đường ron loang lổ, ố vàng làm cả không gian cũ đi nhanh chóng.',
        'ctag'    => 'fa-eye-slash',
        'cimage'  => '',
    ],
];
$render_pains = !empty($epoxy_pains) ? array_slice($epoxy_pains, 0, 4) : $fallback_pains;

// Bảng so sánh Xi măng trắng vs Keo Epoxy BASE (hỗ trợ cấu hình dạng "Tiêu chí|Xi măng|Epoxy" mỗi dòng)
$default_compare_rows = [
    ['Chống thấm',    'Hút nước, dễ thấm dột sau 6–12 tháng', 'Kháng nước 100%, bảo vệ sàn vĩnh viễn'],
    ['Chống nấm mốc', 'Bề mặt xốp rỗng, nhanh đen & mốc',     'Đặc mịn như men sứ, không bám bẩn'],
    ['Độ bền màu',    'Ố vàng, bạc màu chỉ sau 1–2 năm',       'Giữ màu sắc nét 10+ năm, 24+ mã màu'],
    ['Vệ sinh',       'Phải chà bằng chất tẩy dễ ăn mòn gạch', 'Lau sạch dầu mỡ dễ dàng bằng khăn ẩm'],
    ['Tuổi thọ',      '1–2 năm phải đục cạo làm lại',          '10–15 năm không co ngót, không bong tróc'],
];
$compare_rows = $default_compare_rows;
$compare_cfg_raw = trim((string) $cfg('home_epoxy_compare_rows', ''));
if ($compare_cfg_raw !== '') {
    $parsed_rows = [];
    foreach (explode("\n", str_replace("\r", "", $compare_cfg_raw)) as $line) {
        $parts = array_map('trim', explode('|', $line));
        if (count($parts) >= 3 && $parts[0] !== '') {
            $parsed_rows[] = [$parts[0], $parts[1], $parts[2]];
        }
    }
    if (!empty($parsed_rows)) {
        $compare_rows = $parsed_rows;
    }
}

// =========================================================================
// 8. FAQS & 9. CẨM NANG RON GẠCH
// =========================================================================
$fallback_faqs = [
    [
        'ctitle'         => 'Chi phí chà ron epoxy bao nhiêu tiền 1 m²?',
        'cshort_content' => 'Chi phí thi công trọn gói phụ thuộc vào kích thước gạch (60x60, 80x80, gạch thẻ...), tình trạng ron cũ cần cắt nạo và dòng keo lựa chọn. BASE khảo sát tận nơi miễn phí và báo giá trọn gói minh bạch, không phát sinh.',
    ],
    [
        'ctitle'         => 'Keo chà ron Epoxy có độc hại hay có mùi khó chịu không?',
        'cshort_content' => 'Các dòng keo chà ron Epoxy chính hãng BASE phân phối không chứa dung môi độc hại (VOC thấp), mùi rất nhẹ khi mới bơm và hoàn toàn an toàn cho gia đình có trẻ nhỏ sau khi đóng rắn.',
    ],
    [
        'ctitle'         => 'Nhà đã lát gạch cũ bị đen ron có cần cạo hết ron cũ trước khi chà lại không?',
        'cshort_content' => 'Có. Để đường ron Epoxy bám chắc và bền trên 10 năm, kỹ thuật viên BASE sẽ dùng máy cắt rãnh chuyên dụng kèm máy hút bụi để nạo sạch lớp xi măng cũ sâu 2–3mm, không gây bụi bẩn trong nhà.',
    ],
    [
        'ctitle'         => 'Bao lâu sau khi chà ron Epoxy thì sử dụng và lau nước được?',
        'cshort_content' => 'Sau khi thi công, bề mặt keo khô se sau khoảng 2–3 giờ (có thể đi lại nhẹ sau 4 giờ) và đóng rắn hoàn toàn sau 12–24 giờ. Sau 24 giờ bạn có thể xả nước vệ sinh thoải mái.',
    ],
    [
        'ctitle'         => 'BASE có giao vật tư toàn quốc và nhận thi công ngoài TP.HCM không?',
        'cshort_content' => 'BASE giao keo ron & dụng cụ hỏa tốc toàn quốc (kiểm tra hàng trước khi thanh toán) và có đội thợ trực tiếp khảo sát, thi công tại TP.HCM, Bình Dương, Đồng Nai, Long An cùng các tỉnh lân cận.',
    ],
];
$render_faqs = !empty($faqs) ? $faqs : $fallback_faqs;

$fallback_home_news = [
    [
        'nid' => 101,
        'ccode' => 'kinh-nghiem-chon-mau-keo-ron-epoxy-hop-gach',
        'ctitle' => 'Kinh Nghiệm Chọn Bảng Màu Keo Ron Epoxy Phù Hợp Từng Loại Gạch',
        'cshort_content' => 'Bí quyết phối màu ron đồng điệu hoặc tương phản tinh tế giúp không gian phòng khách, phòng tắm trở nên sang trọng và rộng rãi hơn.',
        'cimage_thumb' => '',
        'ddate01' => '2026-11-25',
    ],
    [
        'nid' => 102,
        'ccode' => 'so-sanh-keo-ron-epoxy-voi-xi-mang-trang',
        'ctitle' => 'So Sánh Chi Tiết: Keo Chà Ron Epoxy 2 Thành Phần và Xi Măng Trắng',
        'cshort_content' => 'Vì sao keo Epoxy 2 thành phần đang dần thay thế hoàn toàn xi măng trắng truyền thống nhờ độ bền 10 năm, chống ố vàng và kháng nước 100%?',
        'cimage_thumb' => '',
        'ddate01' => '2026-11-20',
    ],
    [
        'nid' => 103,
        'ccode' => 'quy-trinh-6-buoc-tu-cha-ron-epoxy-tai-nha',
        'ctitle' => 'Hướng Dẫn 6 Bước Tự Thi Công Bắn Keo Ron Gạch Tại Nhà Chuẩn Thợ',
        'cshort_content' => 'Chi tiết quy trình cạo nạo rãnh ron cũ, lắp súng trợ lực đôi, bơm keo đều tay và dùng bi cầu miết đường ron bóng mịn như men sứ.',
        'cimage_thumb' => '',
        'ddate01' => '2026-11-15',
    ],
];
$render_home_news = !empty($home_news) ? $home_news : $fallback_home_news;
?>

<main class="basc-home-v2">

    <!-- =================================================================== -->
    <!-- 1. HERO IMAGE BANNER SLIDER (DẠNG HÌNH ẢNH + 2 NÚT NỔI TRÊN ẢNH)    -->
    <!-- =================================================================== -->
    <section class="basc-hero-slider basc-hero-image-slider" id="basc-hero-slider" aria-label="Banner khuyến mãi & giải pháp BASE">
        <div class="basc-slider-container">
            <div class="basc-slider-track">
                <?php foreach ($render_banners as $idx => $slide):
                    $has_banner_img = ($slide['img_desktop'] !== '');
                ?>
                <div class="basc-slide <?php echo ($idx === 0) ? 'is-active' : ''; ?> <?php echo $has_banner_img ? 'has-pure-image' : 'is-fallback-slide'; ?>" data-slide-index="<?php echo $idx; ?>">
                    <?php if ($has_banner_img): ?>
                        <picture class="basc-slide-picture">
                            <?php if (!empty($slide['img_mobile'])): ?>
                                <source media="(max-width: 768px)" srcset="<?php echo htmlspecialchars($slide['img_mobile']); ?>">
                            <?php endif; ?>
                            <img src="<?php echo htmlspecialchars($slide['img_desktop']); ?>" alt="<?php echo htmlspecialchars($slide['alt']); ?>" class="basc-slide-img" <?php echo ($idx === 0) ? '' : 'loading="lazy"'; ?>>
                        </picture>
                        <div class="basc-slide-img-scrim"></div>
                    <?php else: ?>
                        <div class="basc-slide-bg" style="<?php echo $slide['bg_style']; ?>">
                            <div class="basc-slide-overlay"></div>
                        </div>
                    <?php endif; ?>

                    <div class="basc-container basc-slide-content-wrap <?php echo $has_banner_img ? 'is-buttons-only' : ''; ?>">
                        <div class="basc-slide-content">
                            <?php if (!$has_banner_img): ?>
                                <?php if (!empty($slide['badge'])): ?>
                                    <div class="basc-slide-badge">
                                        <i class="fa-solid fa-certificate"></i> <?php echo htmlspecialchars($slide['badge']); ?>
                                    </div>
                                <?php endif; ?>
                                <h1 class="basc-slide-title"><?php echo $slide['title']; ?></h1>
                                <?php if (!empty($slide['desc'])): ?>
                                    <p class="basc-slide-desc"><?php echo htmlspecialchars($slide['desc']); ?></p>
                                <?php endif; ?>
                            <?php endif; ?>

                            <!-- 2 nút CTA nổi luôn giữ trên ảnh banner -->
                            <?php if (!empty($slide['btn1_text']) || !empty($slide['btn2_text'])): ?>
                            <div class="basc-slide-cta-row">
                                <?php if (!empty($slide['btn1_text'])): ?>
                                <a href="<?php echo htmlspecialchars($slide['btn1_link']); ?>" class="btn-basc btn-basc-cta" data-track="cta_hero_primary">
                                    <?php echo $slide['btn1_text']; ?>
                                </a>
                                <?php endif; ?>
                                <?php if (!empty($slide['btn2_text'])): ?>
                                <a href="<?php echo htmlspecialchars($slide['btn2_link']); ?>" class="btn-basc btn-basc-outline-white" data-track="cta_hero_secondary">
                                    <?php echo $slide['btn2_text']; ?>
                                </a>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($render_banners) > 1): ?>
            <button type="button" class="basc-slider-arrow basc-slider-prev" aria-label="Banner trước">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" class="basc-slider-arrow basc-slider-next" aria-label="Banner tiếp theo">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

            <div class="basc-slider-dots">
                <?php foreach ($render_banners as $idx => $slide): ?>
                    <button type="button" class="basc-slider-dot <?php echo ($idx === 0) ? 'is-active' : ''; ?>" data-slide="<?php echo $idx; ?>" aria-label="Đến slide <?php echo $idx + 1; ?>"></button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 2. QUICK QUOTE CTA BAR (GỌN 1 DÒNG THAY CHO HERO TEXT CŨ)           -->
    <!-- =================================================================== -->
    <section class="basc-quick-quote-wrap" id="bao-gia" aria-label="Đăng ký nhận báo giá nhanh">
        <div class="basc-container">
            <div class="basc-quick-quote-card">
                <form id="basc-quick-quote-form" action="<?php echo base_url('schedule/book'); ?>" method="post" class="basc-qq-form">
                    <input type="hidden" name="cservice" id="basc-qq-service-input" value="Báo giá thi công chà ron">
                    <input type="hidden" name="cnote" id="basc-qq-note-input" value="Đăng ký từ thanh báo giá nhanh đầu trang chủ">

                    <div class="basc-qq-radios" role="radiogroup" aria-label="Chọn nhu cầu báo giá">
                        <button type="button" class="basc-qq-radio" role="radio" aria-checked="false" data-need="Báo giá sỉ keo epoxy">
                            <span class="basc-qq-dot"></span>
                            <span class="basc-qq-radio-text">
                                <strong>Báo giá sỉ keo epoxy</strong>
                                <small>Đại lý, cửa hàng VLXD, nhà thầu</small>
                            </span>
                        </button>
                        <button type="button" class="basc-qq-radio is-selected" role="radio" aria-checked="true" data-need="Báo giá thi công chà ron">
                            <span class="basc-qq-dot"></span>
                            <span class="basc-qq-radio-text">
                                <strong>Báo giá thi công chà ron</strong>
                                <small>Khảo sát miễn phí TP.HCM &amp; tỉnh lân cận</small>
                            </span>
                        </button>
                    </div>

                    <div class="basc-qq-field">
                        <label for="qq-cname">HỌ TÊN</label>
                        <input type="text" id="qq-cname" name="cname" placeholder="Nguyễn Văn A" required>
                    </div>

                    <div class="basc-qq-field">
                        <label for="qq-cphone">SỐ ĐIỆN THOẠI / ZALO</label>
                        <input type="tel" id="qq-cphone" name="cphone" placeholder="09xx xxx xxx" required>
                    </div>

                    <button type="submit" class="basc-qq-submit" id="basc-qq-submit-btn">
                        <span>Nhận báo giá</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                <div class="basc-qq-success" id="basc-qq-success" style="display:none;">
                    <span class="basc-qq-success-icon"><i class="fa-solid fa-check"></i></span>
                    <div class="basc-qq-success-text">
                        <strong>Đã nhận yêu cầu báo giá!</strong>
                        <span>BASE sẽ gọi lại tư vấn và gửi bảng giá cho bạn trong giờ làm việc.</span>
                    </div>
                    <button type="button" class="basc-qq-reset" id="basc-qq-reset-btn">Gửi yêu cầu khác</button>
                </div>
            </div>

            <div class="basc-qq-trust-line">
                <span><i class="fa-solid fa-check"></i> Miễn phí, không ràng buộc</span>
                <span><i class="fa-solid fa-check"></i> Gọi lại trong giờ làm việc</span>
                <span>Hoặc gọi <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>"><strong><?php echo htmlspecialchars($cfg_hotline); ?></strong></a></span>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 3. PHÂN PHỐI CHÍNH HÃNG – LOGO THƯƠNG HIỆU CHẠY NGANG (MARQUEE)     -->
    <!-- =================================================================== -->
    <section class="basc-brand-bar-section" aria-label="Thương hiệu phân phối chính hãng">
        <div class="basc-container">
            <div class="basc-brand-bar-card">
                <div class="basc-brand-bar-info">
                    <span class="basc-brand-bar-eyebrow"><?php echo htmlspecialchars($cfg('home_sec_logos_title', 'PHÂN PHỐI CHÍNH HÃNG')); ?></span>
                    <span class="basc-brand-bar-sub"><?php echo htmlspecialchars($cfg('home_sec_logos_sub', '✓ CO, CQ đầy đủ · ✓ Giao toàn quốc · ✓ Đổi 1-1')); ?></span>
                </div>
                <div class="basc-brand-marquee">
                    <div class="basc-brand-marquee-track">
                        <?php
                        // Lặp 4 vòng để dải logo chạy ngang mượt không đứt quãng trên mọi màn hình
                        for ($loop = 0; $loop < 4; $loop++):
                            foreach ($render_brands as $br):
                                $b_name = trim((string)($br['cbrand_products'] ?? ''));
                                $b_slug = trim((string)($br['ccode'] ?? ''));
                                $b_href = base_url('san-pham/thuong-hieu/' . $b_slug);
                                $b_logo = $resolve_brand_logo($br['cimage'] ?? '');
                                $slug_key = strtolower($b_slug);
                                $wm = isset($brand_wordmark_colors[$slug_key]) ? $brand_wordmark_colors[$slug_key] : ['color' => '#1E293B', 'italic' => false];
                        ?>
                        <a href="<?php echo $b_href; ?>"
                           class="basc-brand-tile"
                           data-track="cta_brand_tile"
                           <?php echo ($loop > 0) ? 'tabindex="-1" aria-hidden="true"' : ''; ?>
                           title="Xem sản phẩm hãng <?php echo htmlspecialchars($b_name); ?>">
                            <?php if ($b_logo !== ''): ?>
                                <img src="<?php echo htmlspecialchars($b_logo); ?>" alt="<?php echo htmlspecialchars($b_name); ?>" loading="lazy">
                            <?php else: ?>
                                <span class="basc-brand-wordmark" style="color:<?php echo $wm['color']; ?>;font-style:<?php echo $wm['italic'] ? 'italic' : 'normal'; ?>;">
                                    <?php echo htmlspecialchars($b_name); ?>
                                </span>
                            <?php endif; ?>
                        </a>
                        <?php
                            endforeach;
                        endfor;
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 4. LISTING SẢN PHẨM – LỌC THEO TÊN HÃNG KEO                         -->
    <!-- =================================================================== -->
    <section class="section-pad-v2" id="san-pham">
        <div class="basc-container" id="best-sellers">
            <div class="basc-sec-head-left">
                <span class="basc-eyebrow-plain"><?php echo htmlspecialchars($cfg('home_sec_product_eyebrow', 'SẢN PHẨM NỔI BẬT')); ?></span>
                <h2 class="basc-title-v2"><?php echo htmlspecialchars($cfg('home_sec_product_title', 'Keo chà ron epoxy chính hãng')); ?></h2>
            </div>

            <div class="basc-brand-tabs-row">
                <div class="basc-brand-tabs" role="tablist" aria-label="Lọc sản phẩm theo hãng keo">
                    <button type="button" class="basc-brand-tab is-active" role="tab" aria-selected="true"
                            data-brand="all" data-brand-name="" data-brand-href="<?php echo base_url('san-pham'); ?>"
                            data-track="cta_product_brand_filter">
                        Tất cả
                    </button>
                    <?php foreach ($render_brands as $br):
                        $b_name = trim((string)($br['cbrand_products'] ?? ''));
                        $b_slug = trim((string)($br['ccode'] ?? ''));
                        $b_id   = !empty($br['nid']) ? (int)$br['nid'] : 0;
                    ?>
                    <button type="button" class="basc-brand-tab" role="tab" aria-selected="false"
                            data-brand="<?php echo htmlspecialchars(strtolower($b_slug)); ?>"
                            data-brand-id="<?php echo $b_id; ?>"
                            data-brand-name="<?php echo htmlspecialchars($b_name); ?>"
                            data-brand-href="<?php echo base_url('san-pham/thuong-hieu/' . $b_slug); ?>"
                            data-track="cta_product_brand_filter">
                        <?php echo htmlspecialchars($b_name); ?>
                    </button>
                    <?php endforeach; ?>
                </div>
                <a href="<?php echo base_url('san-pham'); ?>" class="basc-see-all-link" id="basc-products-see-all">
                    Xem tất cả sản phẩm &rarr;
                </a>
            </div>

            <div class="basc-products-grid basc-products-grid-v2" id="basc-home-products-grid">
                <?php
                foreach ($render_products as $p_idx => $item):
                    $brand_slug = !empty($item['brand_slug']) ? strtolower(trim((string)$item['brand_slug'])) : '';
                    $brand_name = !empty($item['brand_name']) ? trim((string)$item['brand_name']) : '';
                    $brand_id   = !empty($item['nid_brand_products']) ? (int)$item['nid_brand_products'] : 0;

                    // Nếu DB chưa gán nid_brand_products, tự nhận diện tên hãng trong tên sản phẩm để tab lọc vẫn hoạt động thông minh
                    if ($brand_slug === '' && !empty($item['cproducts'])) {
                        $p_lower = mb_strtolower($item['cproducts'], 'UTF-8');
                        foreach ($render_brands as $br_check) {
                            $bn = trim((string)($br_check['cbrand_products'] ?? ''));
                            $bs = strtolower(trim((string)($br_check['ccode'] ?? '')));
                            if ($bn !== '' && strpos($p_lower, mb_strtolower($bn, 'UTF-8')) !== false) {
                                $brand_slug = $bs;
                                $brand_name = $bn;
                                $brand_id   = !empty($br_check['nid']) ? (int)$br_check['nid'] : 0;
                                break;
                            }
                        }
                    }

                    $cat_name   = !empty($item['cat_name']) ? $item['cat_name'] : 'Vật tư ron gạch';
                    $badge      = !empty($item['ctag']) ? trim((string)$item['ctag']) : '';
                    $price_sale = isset($item['fprice_sale']) ? (float)$item['fprice_sale'] : 0;
                    $price_old  = isset($item['fprice']) ? (float)$item['fprice'] : 0;
                    $price_eff  = $price_sale > 0 ? $price_sale : $price_old;
                    $price_str  = $price_eff > 0 ? number_format($price_eff, 0, ',', '.') . 'đ' : 'Liên hệ';
                    $old_str    = ($price_sale > 0 && $price_old > $price_sale) ? number_format($price_old, 0, ',', '.') . 'đ' : '';
                    $prod_id    = !empty($item['nid']) ? (int)$item['nid'] : ($p_idx + 1);

                    // Kiểm tra file ảnh
                    $has_img = false;
                    $img_src = '';
                    if (!empty($item['cimage_resize']) && file_exists(FCPATH . 'upload/images_product/resize_images/' . $item['cimage_resize'])) {
                        $img_src = base_url('upload/images_product/resize_images/' . $item['cimage_resize']);
                        $has_img = true;
                    } elseif (!empty($item['cimage']) && file_exists(FCPATH . 'upload/images_product/full_images/' . $item['cimage'])) {
                        $img_src = base_url('upload/images_product/full_images/' . $item['cimage']);
                        $has_img = true;
                    }

                    $detail_url = !empty($item['ccode']) ? base_url('san-pham/' . $item['ccode']) : base_url('san-pham');

                    $prod_desc = !empty($item['cdescription']) ? trim(strip_tags(html_entity_decode((string)$item['cdescription'], ENT_QUOTES, 'UTF-8'))) : '';
                    $prod_desc = preg_replace('/\s+/', ' ', $prod_desc);
                    if (mb_strlen($prod_desc, 'UTF-8') > 85) {
                        $prod_desc = mb_substr($prod_desc, 0, 82, 'UTF-8') . '...';
                    }

                    // Mặc định tab "Tất cả" chỉ hiện 8 sản phẩm đầu cho gọn 2 hàng
                    $hidden_cls = ($p_idx >= 8) ? ' is-hidden' : '';
                ?>
                <article class="basc-pcard-v2<?php echo $hidden_cls; ?>"
                         data-brand="<?php echo htmlspecialchars($brand_slug); ?>"
                         data-brand-id="<?php echo $brand_id; ?>"
                         onclick="window.location.href='<?php echo $detail_url; ?>';">
                    <div class="basc-pcard-v2-thumb">
                        <?php if ($has_img): ?>
                            <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($item['cproducts']); ?>" loading="lazy">
                        <?php else: ?>
                            <i class="fa-solid fa-box-open"></i>
                        <?php endif; ?>
                        <span class="basc-pcard-chip-auth"><i class="fa-solid fa-check"></i> Chính hãng</span>
                        <?php if ($badge !== '' && mb_strtolower($badge, 'UTF-8') !== 'chính hãng'): ?>
                            <span class="basc-pcard-chip-tag"><?php echo htmlspecialchars($badge); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="basc-pcard-v2-meta">
                        <strong><?php echo htmlspecialchars($brand_name !== '' ? $brand_name : $cat_name); ?></strong>
                        <?php if ($brand_name !== ''): ?>
                            <span>&middot; <?php echo htmlspecialchars($cat_name); ?></span>
                        <?php endif; ?>
                    </div>

                    <h3 class="basc-pcard-v2-name">
                        <a href="<?php echo $detail_url; ?>" onclick="event.stopPropagation();">
                            <?php echo htmlspecialchars($item['cproducts']); ?>
                        </a>
                    </h3>

                    <?php if ($prod_desc !== ''): ?>
                        <p class="basc-pcard-v2-desc"><?php echo htmlspecialchars($prod_desc); ?></p>
                    <?php endif; ?>

                    <div class="basc-pcard-v2-price">
                        <span class="basc-price-now"><?php echo $price_str; ?></span>
                        <?php if ($old_str !== ''): ?>
                            <span class="basc-price-old"><?php echo $old_str; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="basc-pcard-v2-actions" onclick="event.stopPropagation();">
                        <button type="button" class="basc-btn-cart-v2 js-add-cart"
                                data-id="<?php echo $prod_id; ?>"
                                data-name="<?php echo htmlspecialchars($item['cproducts']); ?>"
                                data-price="<?php echo $price_eff; ?>"
                                data-price-str="<?php echo $price_str; ?>"
                                data-img="<?php echo htmlspecialchars($img_src); ?>"
                                data-icon="fa-box-open">
                            Thêm vào giỏ
                        </button>
                        <a href="#bao-gia" class="basc-btn-quote-v2 js-quick-quote-trigger"
                           data-product="<?php echo htmlspecialchars($item['cproducts']); ?>">
                            Báo giá thi công
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="basc-products-empty" id="basc-products-empty" style="display:none;">
                <i class="fa-solid fa-box-open"></i>
                <p>Hiện chưa có sản phẩm thuộc thương hiệu này trên trang chủ. Bạn có thể xem toàn bộ sản phẩm trong kho hàng.</p>
                <a href="<?php echo base_url('san-pham'); ?>" class="btn-basc btn-basc-primary">Xem tất cả sản phẩm</a>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 5. DỊCH VỤ THI CÔNG: TEXT + THUMB (3 CỘT) + BANNER CTA NGANG        -->
    <!-- =================================================================== -->
    <section class="section-pad-v2" id="services">
        <div class="basc-container">
            <div class="basc-sec-head-split">
                <div>
                    <span class="basc-eyebrow-plain"><?php echo htmlspecialchars($cfg('home_sec_service_eyebrow', 'DỊCH VỤ THI CÔNG')); ?></span>
                    <h2 class="basc-title-v2"><?php echo htmlspecialchars($cfg('home_sec_service_title', 'Thuê thợ BASE – chọn theo khu vực cần làm')); ?></h2>
                </div>
                <a href="<?php echo base_url('dich-vu'); ?>" class="basc-see-all-link">
                    <?php echo htmlspecialchars($cfg('home_sec_service_all_btn', 'Xem tất cả dịch vụ')); ?> &rarr;
                </a>
            </div>

            <div class="basc-services-thumb-grid">
                <?php
                $srv_fallback_icons = ['fa-house-chimney', 'fa-broom', 'fa-bath', 'fa-sun', 'fa-water-ladder', 'fa-building'];
                $srv_fallback_tags  = ['Công trình mới', 'Cải tạo ron cũ', 'Khu vực ẩm ướt', 'Ngoài trời', 'Hồ bơi', 'Dự án'];
                foreach ($render_services as $s_idx => $srv):
                    $srv_num  = str_pad((string)($s_idx + 1), 2, '0', STR_PAD_LEFT);
                    $srv_slug = !empty($srv['ccode']) ? $srv['ccode'] : (!empty($srv['nid']) ? $srv['nid'] : '');
                    $srv_url  = !empty($srv_slug) ? base_url('dich-vu/' . $srv_slug) : base_url('dich-vu');
                    $srv_tag  = !empty($srv['cauthor']) && stripos($srv['cauthor'], 'đội thợ') === false
                        ? $srv['cauthor']
                        : $srv_fallback_tags[$s_idx % count($srv_fallback_tags)];
                    $srv_icon = (!empty($srv['cview']) && strpos($srv['cview'], 'fa-') !== false && strlen($srv['cview']) > 5)
                        ? $srv['cview']
                        : $srv_fallback_icons[$s_idx % count($srv_fallback_icons)];

                    $srv_img = '';
                    if (!empty($srv['cimage_thumb']) && file_exists(FCPATH . 'upload/image_article/' . $srv['cimage_thumb'])) {
                        $srv_img = base_url('upload/image_article/' . $srv['cimage_thumb']);
                    }
                ?>
                <a href="<?php echo $srv_url; ?>" class="basc-srv-thumb-card" data-track="cta_service_detail">
                    <div class="basc-srv-thumb-media">
                        <?php if ($srv_img !== ''): ?>
                            <img src="<?php echo $srv_img; ?>" alt="<?php echo htmlspecialchars($srv['ctitle']); ?>" loading="lazy">
                        <?php else: ?>
                            <div class="basc-srv-thumb-placeholder">
                                <i class="fa-solid <?php echo htmlspecialchars($srv_icon); ?>"></i>
                            </div>
                        <?php endif; ?>
                        <span class="basc-srv-num"><?php echo $srv_num; ?></span>
                    </div>
                    <div class="basc-srv-thumb-body">
                        <span class="basc-srv-pill"><?php echo htmlspecialchars($srv_tag); ?></span>
                        <h3><?php echo htmlspecialchars($srv['ctitle']); ?></h3>
                        <span class="basc-srv-check"><i class="fa-solid fa-check"></i> Khảo sát &amp; báo giá miễn phí</span>
                        <span class="basc-srv-more">Xem chi tiết &rarr;</span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>

            <!-- Banner CTA ngang màu đỏ gradient -->
            <div class="basc-srv-cta-banner" id="thue-tho">
                <div class="basc-srv-cta-text">
                    <strong><?php echo htmlspecialchars($cfg('home_srv_banner_title', 'Thi công trọn gói, báo giá rõ ràng từ đầu')); ?></strong>
                    <span><?php echo htmlspecialchars($cfg('home_srv_banner_desc', 'Vật tư chính hãng, đội thợ nhà BASE, không phát sinh sau khi chốt giá. Miễn phí khảo sát tại TP.HCM & các tỉnh lân cận.')); ?></span>
                </div>
                <div class="basc-srv-cta-btns">
                    <a href="#bao-gia" class="btn-basc btn-basc-cta" data-track="cta_service_banner">
                        <i class="fa-solid fa-calendar-check"></i> Đặt lịch khảo sát miễn phí
                    </a>
                    <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>" class="btn-basc btn-basc-outline-white">
                        <i class="fa-solid fa-phone"></i> Gọi tư vấn <?php echo htmlspecialchars($cfg_hotline); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 6. CÔNG TRÌNH THỰC TẾ (FRAME DỌC TIKTOK 9:16) + RATING & REVIEWS    -->
    <!-- =================================================================== -->
    <section class="section-pad-v2" id="cong-trinh">
        <div class="basc-container">
            <div class="basc-sec-head-split">
                <div>
                    <span class="basc-eyebrow-plain"><?php echo htmlspecialchars($cfg('home_sec_ugc_eyebrow', 'CÔNG TRÌNH THỰC TẾ')); ?></span>
                    <h2 class="basc-title-v2"><?php echo htmlspecialchars($cfg('home_sec_ugc_title', '3.500+ công trình đã bàn giao')); ?></h2>
                    <p class="basc-sub-v2"><?php echo htmlspecialchars($cfg('home_sec_ugc_desc', 'Video thi công thật từ kênh TikTok của BASE.')); ?></p>
                </div>
                <?php $tiktok_channel_url = ($cfg_tiktok !== '' && $cfg_tiktok !== '#') ? $cfg_tiktok : 'https://www.tiktok.com/'; ?>
                <a href="<?php echo htmlspecialchars($tiktok_channel_url); ?>" target="_blank" rel="noopener" class="basc-tiktok-channel-btn" data-track="cta_tiktok_channel">
                    <i class="fa-brands fa-tiktok"></i> Xem thêm trên TikTok
                </a>
            </div>

            <!-- Grid 4 video frame dọc 9:16 hỗ trợ nhúng TikTok Embed & mở link gốc -->
            <div class="basc-tiktok-grid">
                <?php foreach ($render_ugcs as $u_idx => $ugc):
                    $u_title = !empty($ugc['ctitle']) ? $ugc['ctitle'] : (!empty($ugc['cmodule']) ? $ugc['cmodule'] : 'Công trình thi công BASE');
                    $u_tag   = !empty($ugc['ctag']) ? $ugc['ctag'] : 'Thực tế';
                    $u_meta  = (!empty($ugc['cauthor']) && strpos($ugc['cauthor'], '@') !== false) ? $ugc['cauthor'] : '@base.vn';
                    $tk_info = $extract_tiktok($ugc);

                    $u_img = '';
                    $img_file = !empty($ugc['cimage_thumb']) ? $ugc['cimage_thumb'] : (!empty($ugc['cimage']) ? $ugc['cimage'] : '');
                    if ($img_file !== '') {
                        if (file_exists(FCPATH . 'upload/image_article/' . $img_file)) {
                            $u_img = base_url('upload/image_article/' . $img_file);
                        } elseif (file_exists(FCPATH . 'upload/images_module/' . $img_file)) {
                            $u_img = base_url('upload/images_module/' . $img_file);
                        }
                    }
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
                               class="basc-tiktok-ext-link" title="Mở trên TikTok" onclick="event.stopPropagation();">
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

            <!-- Overall Rating Box + 3 Reviews thu gọn ngay dưới Showcase -->
            <div class="basc-compact-reviews-row" id="reviews">
                <div class="basc-overall-rating-box">
                    <div class="basc-overall-score">
                        <?php echo htmlspecialchars($cfg('home_overall_rating', '4.9')); ?><span>/5</span>
                    </div>
                    <div class="basc-overall-stars" aria-label="Đánh giá 5 sao">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <div class="basc-overall-sub">
                        <?php echo htmlspecialchars($cfg('home_overall_rating_sub', 'từ 3.500+ công trình thực tế')); ?>
                    </div>
                </div>

                <div class="basc-compact-reviews-grid">
                    <?php foreach ($render_testimonials as $rev):
                        $avatar      = !empty($rev['cimage_thumb']) ? $rev['cimage_thumb'] : (!empty($rev['cimage']) ? $rev['cimage'] : 'KH');
                        $author_name = !empty($rev['ctitle']) ? $rev['ctitle'] : (!empty($rev['cmodule']) ? $rev['cmodule'] : 'Khách hàng');
                        $author_role = !empty($rev['cauthor']) ? $rev['cauthor'] : (!empty($rev['ctag']) ? $rev['ctag'] : '');
                        $quote       = !empty($rev['cshort_content']) ? $rev['cshort_content'] : (!empty($rev['cnote']) ? $rev['cnote'] : '');
                    ?>
                    <div class="basc-compact-review-card">
                        <div class="basc-compact-review-stars">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        </div>
                        <p class="basc-compact-review-quote"><?php echo htmlspecialchars($quote); ?></p>
                        <div class="basc-compact-review-user">
                            <span class="basc-compact-avatar"><?php echo htmlspecialchars(mb_substr($avatar, 0, 2, 'UTF-8')); ?></span>
                            <div>
                                <strong><?php echo htmlspecialchars($author_name); ?></strong>
                                <span><?php echo htmlspecialchars($author_role); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 7. PHƯƠNG ÁN THI CÔNG (5 GIAI ĐOẠN MINH BẠCH)                       -->
    <!-- =================================================================== -->
    <section class="section-pad-v2" id="phuong-an">
        <div class="basc-container">
            <div class="basc-sec-head-split">
                <div>
                    <span class="basc-eyebrow-plain"><?php echo htmlspecialchars($cfg('home_sec_plan_eyebrow', 'PHƯƠNG ÁN THI CÔNG')); ?></span>
                    <h2 class="basc-title-v2"><?php echo htmlspecialchars($cfg('home_sec_plan_title', '5 giai đoạn – minh bạch từ khảo sát đến bàn giao')); ?></h2>
                </div>
                <a href="<?php echo base_url('dich-vu'); ?>" class="basc-see-all-link">
                    Xem chi tiết phương án &rarr;
                </a>
            </div>

            <div class="basc-plan-grid">
                <?php
                $step_icons = ['fa-palette', 'fa-broom', 'fa-fill-drip', 'fa-wand-magic-sparkles', 'fa-clipboard-check'];
                foreach ($render_steps as $st_idx => $step):
                    $st_num  = str_pad((string)($st_idx + 1), 2, '0', STR_PAD_LEFT);
                    $st_name = !empty($step['cmodule']) ? $step['cmodule'] : ('Bước ' . $st_num);
                    $st_desc = !empty($step['cnote']) ? $step['cnote'] : '';
                    $st_ok   = !empty($step['ctag']) ? $step['ctag'] : 'Đạt chuẩn BASE';
                    $st_icon = !empty($step['icon']) ? $step['icon'] : $step_icons[$st_idx % count($step_icons)];
                    $st_img  = '';
                    if (!empty($step['cimage']) && file_exists(FCPATH . 'upload/images_module/' . $step['cimage'])) {
                        $st_img = base_url('upload/images_module/' . $step['cimage']);
                    }
                ?>
                <div class="basc-plan-card">
                    <div class="basc-plan-media">
                        <?php if ($st_img !== ''): ?>
                            <img src="<?php echo $st_img; ?>" alt="<?php echo htmlspecialchars($st_name); ?>" loading="lazy">
                        <?php else: ?>
                            <div class="basc-plan-placeholder">
                                <i class="fa-solid <?php echo htmlspecialchars($st_icon); ?>"></i>
                            </div>
                        <?php endif; ?>
                        <span class="basc-plan-num"><?php echo $st_num; ?></span>
                    </div>
                    <div class="basc-plan-body">
                        <h3><?php echo htmlspecialchars($st_name); ?></h3>
                        <p><?php echo htmlspecialchars($st_desc); ?></p>
                        <span class="basc-plan-ok"><i class="fa-solid fa-check"></i> <?php echo htmlspecialchars($st_ok); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 8. VÌ SAO NÊN CHỌN KEO EPOXY? (USP + SO SÁNH EPOXY VS XI MĂNG)      -->
    <!-- =================================================================== -->
    <section class="section-pad-v2" id="vi-sao">
        <div class="basc-container">
            <div class="basc-sec-head-center">
                <span class="basc-eyebrow-plain"><?php echo htmlspecialchars($cfg('home_sec_why_eyebrow', 'VÌ SAO NÊN CHỌN KEO EPOXY')); ?></span>
                <h2 class="basc-title-v2"><?php echo htmlspecialchars($cfg('home_sec_why_title', 'Ron xi măng xuống cấp sau 1–2 năm. Keo epoxy thì không.')); ?></h2>
            </div>

            <!-- 4 vấn đề thực tế của ron xi măng truyền thống -->
            <div class="basc-pains-grid">
                <?php
                $pain_icons = ['fa-bacteria', 'fa-droplet', 'fa-bolt', 'fa-eye-slash'];
                foreach ($render_pains as $p_i => $pain):
                    $p_title = !empty($pain['cmodule']) ? $pain['cmodule'] : '';
                    $p_desc  = !empty($pain['cnote']) ? $pain['cnote'] : '';
                    $p_icon  = (!empty($pain['ctag']) && strpos($pain['ctag'], 'fa-') !== false) ? $pain['ctag'] : $pain_icons[$p_i % 4];
                    $p_img   = '';
                    if (!empty($pain['cimage']) && file_exists(FCPATH . 'upload/images_module/' . $pain['cimage'])) {
                        $p_img = base_url('upload/images_module/' . $pain['cimage']);
                    }
                ?>
                <div class="basc-pain-card">
                    <div class="basc-pain-media">
                        <?php if ($p_img !== ''): ?>
                            <img src="<?php echo $p_img; ?>" alt="<?php echo htmlspecialchars($p_title); ?>" loading="lazy">
                        <?php else: ?>
                            <div class="basc-pain-placeholder">
                                <i class="fa-solid <?php echo htmlspecialchars($p_icon); ?>"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="basc-pain-body">
                        <h3><?php echo htmlspecialchars($p_title); ?></h3>
                        <p><?php echo htmlspecialchars($p_desc); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Giải pháp USP Keo Epoxy + Bảng so sánh chi tiết -->
            <div class="basc-epoxy-compare-box">
                <div class="basc-epoxy-usp">
                    <h3>
                        <span>Giải pháp:</span> <?php echo htmlspecialchars($cfg('home_epoxy_usp_title', 'keo chà ron epoxy 2 thành phần')); ?>
                    </h3>
                    <p>
                        <?php echo htmlspecialchars($cfg('home_epoxy_usp_desc', 'Keo chà ron epoxy 2 thành phần tạo bề mặt kín nước 100%, bóng mịn như men sứ, kháng nấm mốc và dầu mỡ tuyệt đối. Chỉ cần thi công 1 lần, đường ron bền màu sáng đẹp suốt 10–15 năm.')); ?>
                    </p>
                    <ul class="basc-epoxy-usp-list">
                        <li><i class="fa-solid fa-circle-check"></i> Chống thấm tuyệt đối, ngăn ẩm mốc chân tường</li>
                        <li><i class="fa-solid fa-circle-check"></i> Bề mặt đặc mịn như men sứ, lau sạch chỉ với khăn ẩm</li>
                        <li><i class="fa-solid fa-circle-check"></i> 24+ bảng màu phối hợp hài hòa mọi loại gạch đá</li>
                    </ul>
                    <a href="<?php echo base_url('tin-tuc/so-sanh-keo-ron-epoxy-voi-xi-mang-trang'); ?>" class="basc-see-all-link">
                        Đọc bài so sánh chi tiết &rarr;
                    </a>
                </div>

                <div class="basc-compare-table-wrap">
                    <div class="basc-compare-table">
                        <div class="basc-ct-head">
                            <div>Tiêu chí</div>
                            <div>Xi măng trắng</div>
                            <div class="is-epoxy">Epoxy BASE</div>
                        </div>
                        <?php foreach ($compare_rows as $row): ?>
                        <div class="basc-ct-row">
                            <div class="basc-ct-label"><?php echo htmlspecialchars($row[0]); ?></div>
                            <div class="basc-ct-old"><i class="fa-solid fa-xmark"></i> <?php echo htmlspecialchars($row[1]); ?></div>
                            <div class="basc-ct-new"><i class="fa-solid fa-check"></i> <?php echo htmlspecialchars($row[2]); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 9. CÂU HỎI THƯỜNG GẶP (FAQS – 1 CỘT GỌN ĐẸP)                        -->
    <!-- =================================================================== -->
    <section class="section-pad-v2" id="faqs">
        <div class="basc-container basc-faq-v2-container">
            <h2 class="basc-title-v2 basc-text-center" style="margin-bottom:24px;">
                <?php echo htmlspecialchars($cfg('home_sec_faq_title', 'Câu hỏi thường gặp')); ?>
            </h2>
            <div class="basc-faq-list">
                <?php foreach ($render_faqs as $f_idx => $faq):
                    $f_question = !empty($faq['ctitle']) ? $faq['ctitle'] : (!empty($faq['cmodule']) ? $faq['cmodule'] : '');
                    $f_answer   = !empty($faq['cshort_content']) ? $faq['cshort_content'] : (!empty($faq['cnote']) ? $faq['cnote'] : (!empty($faq['ccontent']) ? $faq['ccontent'] : ''));
                ?>
                <div class="basc-faq-item <?php echo $f_idx === 0 ? 'is-open' : ''; ?>">
                    <button type="button" class="basc-faq-q">
                        <span><?php echo htmlspecialchars($f_question); ?></span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="basc-faq-a <?php echo $f_idx === 0 ? 'basc-faq-open-init' : ''; ?>">
                        <div class="basc-faq-a-inner"><?php echo htmlspecialchars($f_answer); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 10. CẨM NANG RON GẠCH / TIN TỨC & KIẾN THỨC                         -->
    <!-- =================================================================== -->
    <section class="section-pad-v2" id="home-news">
        <div class="basc-container">
            <div class="basc-sec-head-split">
                <div>
                    <span class="basc-eyebrow-plain"><?php echo htmlspecialchars($cfg('home_sec_news_eyebrow', 'CẨM NANG RON GẠCH')); ?></span>
                    <h2 class="basc-title-v2"><?php echo htmlspecialchars($cfg('home_sec_news_title', 'Kiến thức trước khi chà ron')); ?></h2>
                </div>
                <a href="<?php echo base_url('tin-tuc'); ?>" class="basc-see-all-link">
                    Xem tất cả bài viết &rarr;
                </a>
            </div>

            <div class="basc-news-grid">
                <?php foreach ($render_home_news as $news_item):
                    $n_slug = !empty($news_item['ccode']) ? $news_item['ccode'] : (!empty($news_item['nid']) ? $news_item['nid'] : '');
                    $n_url  = !empty($n_slug) ? base_url('tin-tuc/' . $n_slug) : base_url('tin-tuc');
                    $n_date = !empty($news_item['ddate01']) ? date('d/m/Y', strtotime($news_item['ddate01'])) : date('d/m/Y');

                    $n_img_src = '';
                    $has_n_img = false;
                    if (!empty($news_item['cimage_thumb'])) {
                        if (file_exists(FCPATH . 'upload/image_article/' . $news_item['cimage_thumb'])) {
                            $n_img_src = base_url('upload/image_article/' . $news_item['cimage_thumb']);
                            $has_n_img = true;
                        } elseif (file_exists(FCPATH . 'upload/images_news/' . $news_item['cimage_thumb'])) {
                            $n_img_src = base_url('upload/images_news/' . $news_item['cimage_thumb']);
                            $has_n_img = true;
                        }
                    }

                    $n_desc = !empty($news_item['cshort_content']) ? trim(strip_tags(html_entity_decode((string)$news_item['cshort_content'], ENT_QUOTES, 'UTF-8'))) : '';
                    $n_desc = preg_replace('/\s+/', ' ', $n_desc);
                    if (mb_strlen($n_desc, 'UTF-8') > 110) {
                        $n_desc = mb_substr($n_desc, 0, 107, 'UTF-8') . '...';
                    }
                ?>
                <article class="basc-news-card" onclick="window.location.href='<?php echo $n_url; ?>';">
                    <div class="basc-news-thumb">
                        <?php if ($has_n_img): ?>
                            <img src="<?php echo $n_img_src; ?>" alt="<?php echo htmlspecialchars($news_item['ctitle']); ?>" loading="lazy">
                        <?php else: ?>
                            <div class="basc-news-placeholder"><i class="fa-solid fa-newspaper"></i></div>
                        <?php endif; ?>
                        <span class="basc-news-date-badge"><i class="fa-regular fa-calendar"></i> <?php echo $n_date; ?></span>
                    </div>
                    <div class="basc-news-body">
                        <h3 class="basc-news-title">
                            <a href="<?php echo $n_url; ?>" onclick="event.stopPropagation();">
                                <?php echo htmlspecialchars($news_item['ctitle']); ?>
                            </a>
                        </h3>
                        <?php if ($n_desc !== ''): ?>
                            <p class="basc-news-desc"><?php echo htmlspecialchars($n_desc); ?></p>
                        <?php endif; ?>
                        <span class="basc-news-more">Đọc chi tiết <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <!-- 11. FINAL CTA (BOX ĐỎ BO TRÒN 2 CỘT + FORM ĐẶT LỊCH)                -->
    <!-- =================================================================== -->
    <section class="section-pad-v2 basc-final-cta-section" id="final-cta">
        <div class="basc-container">
            <div class="basc-final-cta-card">
                <div class="basc-final-cta-left">
                    <h2><?php echo htmlspecialchars($cfg('home_sec_cta_title', 'Sẵn sàng làm mới đường ron?')); ?></h2>
                    <p><?php echo htmlspecialchars($cfg('home_sec_cta_desc', 'Để lại thông tin, BASE gọi lại tư vấn màu ron, định mức vật tư và báo giá miễn phí trong giờ làm việc.')); ?></p>
                    <div class="basc-final-cta-direct">
                        <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>" class="btn-basc btn-basc-outline-white">
                            <i class="fa-solid fa-phone"></i> Gọi <?php echo htmlspecialchars($cfg_hotline); ?>
                        </a>
                        <a href="<?php echo htmlspecialchars($cfg_zalo); ?>" target="_blank" rel="noopener" class="basc-btn-zalo-solid">
                            Chat Zalo
                        </a>
                    </div>
                </div>

                <div class="basc-final-cta-form-box">
                    <?php if (!empty($_SESSION['booking_success'])): ?>
                        <div class="basc-alert-success" style="background:#e6f4ea;color:#137333;padding:12px 16px;border-radius:10px;margin-bottom:14px;font-weight:600;font-size:0.9rem;">
                            <i class="fa-solid fa-circle-check"></i> <?php echo $_SESSION['booking_success']; unset($_SESSION['booking_success']); ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo base_url('schedule/book'); ?>" method="post" class="basc-final-form-v2">
                        <div class="basc-final-form-row2">
                            <label>
                                <span>Họ tên</span>
                                <input type="text" name="cname" placeholder="Nguyễn Văn A" required>
                            </label>
                            <label>
                                <span>Số điện thoại / Zalo</span>
                                <input type="tel" name="cphone" placeholder="09xx xxx xxx" required>
                            </label>
                        </div>

                        <label>
                            <span>Bạn cần</span>
                            <?php
                                $cta_services_raw = $cfg('home_cta_services', '');
                                $cta_service_options = [];
                                if (!empty($cta_services_raw)) {
                                    $cta_service_options = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $cta_services_raw))));
                                }
                                if (empty($cta_service_options) && !empty($render_services)) {
                                    foreach ($render_services as $srv_item) {
                                        if (!empty($srv_item['ctitle'])) {
                                            $cta_service_options[] = $srv_item['ctitle'];
                                        }
                                    }
                                }
                            ?>
                            <select name="cservice">
                                <option value="Thuê thợ thi công chà ron">Thuê thợ thi công chà ron</option>
                                <option value="Mua vật tư / báo giá sỉ keo epoxy">Mua vật tư / báo giá sỉ keo epoxy</option>
                                <?php foreach ($cta_service_options as $opt_srv): ?>
                                    <option value="<?php echo htmlspecialchars($opt_srv); ?>"><?php echo htmlspecialchars($opt_srv); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                        <button type="submit" class="basc-final-submit-v2">
                            <i class="fa-solid fa-paper-plane"></i> Nhận tư vấn &amp; báo giá
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- MODAL PHÁT VIDEO TIKTOK DẠNG DỌC 9:16 -->
    <div class="basc-tiktok-modal" id="basc-tiktok-modal" aria-hidden="true" role="dialog" aria-label="Xem video công trình TikTok">
        <div class="basc-tiktok-modal-backdrop" id="basc-tiktok-modal-backdrop"></div>
        <div class="basc-tiktok-modal-dialog">
            <div class="basc-tiktok-modal-head">
                <strong id="basc-tiktok-modal-title"><i class="fa-brands fa-tiktok"></i> Video công trình BASE</strong>
                <button type="button" class="basc-tiktok-modal-close" id="basc-tiktok-modal-close" aria-label="Đóng">&times;</button>
            </div>
            <div class="basc-tiktok-modal-body" id="basc-tiktok-modal-body">
                <!-- Iframe TikTok Embed nạp động bằng JS -->
            </div>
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
