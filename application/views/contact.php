<?php
$this->load->view('header');
$this->load->view('header_end');
$this->load->view('modules/mod_header');

$site_configs = !empty($site_configs) ? $site_configs : [];

$cfg_email   = trim((string) get_value_by_config(1));
$cfg_hotline = trim((string) get_value_by_config(12));
$cfg_zalo    = trim((string) get_value_by_config(17));
$cfg_address = trim((string) get_value_by_config(20));

if ($cfg_hotline === '') $cfg_hotline = '0909 688 810';
if ($cfg_email === '')   $cfg_email   = 'lienhe@base.vn';
if ($cfg_address === '') $cfg_address = '497/24/9M Phan Văn Trị, P. An Nhơn, TP.HCM';

$hotline_tel = preg_replace('/[^0-9+]/', '', $cfg_hotline);
$zalo_link   = ($cfg_zalo !== '' && $cfg_zalo !== '#') ? $cfg_zalo : ('https://zalo.me/' . $hotline_tel);

$hours_time = !empty($site_configs['contact_hours_time']) ? trim((string) $site_configs['contact_hours_time']) : '08:00 – 21:00';
$hours_full = $hours_time . ' · Thứ 2 – Chủ nhật';

$need_options = [
    'Mua vật tư giá sỉ'                  => ['label' => 'Sản phẩm & số lượng cần báo giá', 'placeholder' => 'VD: Keo epoxy Grano trong nhà, màu trắng sứ – 50 bộ; súng bắn keo – 10 cây'],
    'Báo giá thi công chà ron trọn gói'  => ['label' => 'Diện tích & hạng mục cần thi công', 'placeholder' => 'VD: Nhà mới 95m² gạch 60x60 (phòng khách + 2 toilet), dự kiến làm cuối tuần'],
    'Cải tạo & phục hồi ron gạch cũ'     => ['label' => 'Khu vực ron cũ cần xử lý', 'placeholder' => 'VD: Sàn nhà tắm 12m² và bếp bị đen ron xi măng cũ, cần cạo và bắn keo Epoxy mới'],
    'Tư vấn chọn keo & màu ron phù hợp'  => ['label' => 'Loại gạch & khu vực sử dụng', 'placeholder' => 'VD: Gạch vân đá xám nhạt ốp phòng tắm & ban công ngoài trời, cần tư vấn mã màu'],
    'Hỗ trợ đơn hàng / Khác'             => ['label' => 'Nội dung cần hỗ trợ', 'placeholder' => 'Nhập mã đơn hàng hoặc câu hỏi bạn cần BASE giải đáp...'],
];

$area_options = [
    'TP. Hồ Chí Minh',
    'Bình Dương',
    'Đồng Nai',
    'Long An',
    'Bà Rịa - Vũng Tàu',
    'Hà Nội',
    'Tỉnh / Thành phố khác',
];

$default_trust = [
    ['cmodule' => 'Chính hãng, đủ CO/CQ',           'ctag' => 'fa-solid fa-shield-halved',      'cnote' => 'Phân phối KGT, Grano, Cetex, Demex, Joinbond.'],
    ['cmodule' => 'Giá tốt cho số lượng lớn',       'ctag' => 'fa-solid fa-tag',                'cnote' => 'Chính sách riêng cho nhà thầu, đội thợ & đại lý.'],
    ['cmodule' => 'Thi công trọn gói',              'ctag' => 'fa-solid fa-screwdriver-wrench', 'cnote' => 'Vật tư + đội thợ BASE, một đầu mối từ khảo sát đến bàn giao.'],
    ['cmodule' => 'Giao nhanh, khảo sát miễn phí',  'ctag' => 'fa-solid fa-truck-fast',         'cnote' => 'TP.HCM & các tỉnh lân cận.'],
];
$trust_list = !empty($product_trust_items) ? array_slice($product_trust_items, 0, 4) : $default_trust;
?>

<main class="basc-contact-v2-page">
    <div class="basc-contact-v2-topband">
        <div class="basc-container">
            <nav class="basc-contact-v2-bc" aria-label="Breadcrumb">
                <a href="<?php echo base_url(); ?>">Trang chủ</a>
                <span>/</span>
                <span class="is-current">Liên hệ</span>
            </nav>

            <h1 class="basc-contact-v2-title">Liên hệ</h1>
            <p class="basc-contact-v2-sub">
                Gọi hotline <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>"><strong><?php echo htmlspecialchars($cfg_hotline); ?></strong></a> hoặc để lại thông tin bên dưới, BASE sẽ liên hệ lại sớm.
            </p>
        </div>
    </div>

    <!-- Card 2 Cột: Trái (Thông tin liên hệ) | Phải (Form yêu cầu báo giá) -->
    <section class="basc-contact-v2-main">
        <div class="basc-container">
            <div class="basc-contact-v2-card">

                <!-- CỘT TRÁI: THÔNG TIN LIÊN HỆ -->
                <aside class="basc-contact-v2-info">
                    <div>
                        <h2 class="basc-contact-v2-col-title">Thông tin liên hệ</h2>

                        <ul class="basc-contact-v2-list">
                            <li>
                                <span class="basc-contact-v2-ic"><i class="fa-solid fa-phone"></i></span>
                                <div class="basc-contact-v2-item-text">
                                    <small>Hotline / Zalo</small>
                                    <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>"><?php echo htmlspecialchars($cfg_hotline); ?></a>
                                </div>
                            </li>
                            <li>
                                <span class="basc-contact-v2-ic"><i class="fa-regular fa-envelope"></i></span>
                                <div class="basc-contact-v2-item-text">
                                    <small>Email</small>
                                    <a href="mailto:<?php echo htmlspecialchars($cfg_email); ?>"><?php echo htmlspecialchars($cfg_email); ?></a>
                                </div>
                            </li>
                            <li>
                                <span class="basc-contact-v2-ic"><i class="fa-solid fa-location-dot"></i></span>
                                <div class="basc-contact-v2-item-text">
                                    <small>Showroom &amp; kho</small>
                                    <strong><?php echo htmlspecialchars($cfg_address); ?></strong>
                                </div>
                            </li>
                            <li>
                                <span class="basc-contact-v2-ic"><i class="fa-regular fa-clock"></i></span>
                                <div class="basc-contact-v2-item-text">
                                    <small>Giờ làm việc</small>
                                    <strong><?php echo htmlspecialchars($hours_full); ?></strong>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="basc-contact-v2-social">
                        <span>Theo dõi BASE</span>
                        <a href="<?php echo htmlspecialchars($zalo_link); ?>" target="_blank" rel="noopener" class="basc-contact-v2-social-btn is-zalo" aria-label="Zalo BASE">
                            Zalo
                        </a>
                    </div>
                </aside>

                <!-- CỘT PHẢI: FORM BÁO GIÁ & HỖ TRỢ -->
                <div class="basc-contact-v2-form-col">
                    <h2 class="basc-contact-v2-col-title">Bạn cần BASE hỗ trợ gì?</h2>

                    <?php if (!empty($msg)): ?>
                        <div class="basc-contact-v2-alert <?php echo ($msg_type === 'success') ? 'is-success' : 'is-error'; ?>">
                            <i class="fa-solid <?php echo ($msg_type === 'success') ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
                            <span><?php echo htmlspecialchars($msg); ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="basc-contact-v2-alert is-success" id="basc-contact-v2-ajax-ok" style="display:none;">
                        <i class="fa-solid fa-circle-check"></i>
                        <span id="basc-contact-v2-ajax-ok-text">Đã gửi yêu cầu thành công! BASE sẽ liên hệ lại với bạn sớm.</span>
                    </div>

                    <form action="<?php echo base_url('lien-he'); ?>" method="post" class="basc-contact-v2-form" id="basc-contact-v2-form">
                        <div class="basc-contact-v2-field">
                            <label for="ct-cservice">Nhu cầu <span class="req">*</span></label>
                            <select id="ct-cservice" name="cservice" class="basc-contact-v2-input">
                                <?php foreach ($need_options as $need_lbl => $need_meta): ?>
                                    <option value="<?php echo htmlspecialchars($need_lbl); ?>"
                                            data-label="<?php echo htmlspecialchars($need_meta['label']); ?>"
                                            data-placeholder="<?php echo htmlspecialchars($need_meta['placeholder']); ?>"
                                            <?php echo ($cservice === $need_lbl) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($need_lbl); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="basc-contact-v2-row2">
                            <div class="basc-contact-v2-field">
                                <label for="ct-cname">Họ và tên <span class="req">*</span></label>
                                <input type="text" id="ct-cname" name="cname" class="basc-contact-v2-input" placeholder="Nguyễn Văn A" required value="<?php echo htmlspecialchars((string) $cname); ?>">
                            </div>
                            <div class="basc-contact-v2-field">
                                <label for="ct-cphone">Số điện thoại / Zalo <span class="req">*</span></label>
                                <input type="tel" id="ct-cphone" name="cphone" class="basc-contact-v2-input" placeholder="09xx xxx xxx" required value="<?php echo htmlspecialchars((string) $cphone); ?>">
                            </div>
                        </div>

                        <div class="basc-contact-v2-row2">
                            <div class="basc-contact-v2-field">
                                <label for="ct-carea">Khu vực</label>
                                <select id="ct-carea" name="carea" class="basc-contact-v2-input">
                                    <?php foreach ($area_options as $ar_lbl): ?>
                                        <option value="<?php echo htmlspecialchars($ar_lbl); ?>" <?php echo ($carea === $ar_lbl) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($ar_lbl); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="basc-contact-v2-field">
                                <label for="ct-cemail">Email <small>(không bắt buộc)</small></label>
                                <input type="email" id="ct-cemail" name="cemail" class="basc-contact-v2-input" placeholder="ban@congty.vn" value="<?php echo htmlspecialchars((string) $cemail); ?>">
                            </div>
                        </div>

                        <div class="basc-contact-v2-field">
                            <label for="ct-ccontent" id="ct-ccontent-label">Sản phẩm &amp; số lượng cần báo giá</label>
                            <textarea id="ct-ccontent" name="ccontent" class="basc-contact-v2-input basc-contact-v2-textarea" rows="3" placeholder="VD: Keo epoxy Grano trong nhà, màu trắng sứ – 50 bộ; súng bắn keo – 10 cây"><?php echo htmlspecialchars((string) $ccontent); ?></textarea>
                        </div>

                        <div class="basc-contact-v2-submit-row">
                            <button type="submit" name="btn_submit" value="1" class="basc-contact-v2-submit-btn" id="ct-submit-btn">
                                Gửi yêu cầu
                            </button>
                            <p class="basc-contact-v2-privacy">
                                Thông tin chỉ dùng để BASE liên hệ tư vấn, không chia sẻ cho bên thứ ba.
                            </p>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- Dải 4 Cam Kết (Quản lý động tại Quản Lý Module: product_trust) -->
    <section class="basc-contact-v2-usp">
        <div class="basc-container">
            <div class="basc-contact-v2-usp-card">
                <?php foreach ($trust_list as $t_item):
                    $t_icon = !empty($t_item['ctag']) ? trim((string) $t_item['ctag']) : 'fa-solid fa-circle-check';
                    if (strpos($t_icon, 'fa-') !== false && strpos($t_icon, 'fa-solid') === false && strpos($t_icon, 'fa-regular') === false && strpos($t_icon, 'fas') === false) {
                        $t_icon = 'fa-solid ' . $t_icon;
                    }
                ?>
                    <div class="basc-contact-v2-usp-item">
                        <span class="basc-contact-v2-usp-ic"><i class="<?php echo htmlspecialchars($t_icon); ?>"></i></span>
                        <div>
                            <strong><?php echo htmlspecialchars($t_item['cmodule'] ?? ''); ?></strong>
                            <span><?php echo htmlspecialchars($t_item['cnote'] ?? ''); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var needSel = document.getElementById('ct-cservice');
    var noteLbl = document.getElementById('ct-ccontent-label');
    var noteBox = document.getElementById('ct-ccontent');

    function syncNeedHint() {
        if (!needSel) return;
        var opt = needSel.options[needSel.selectedIndex];
        if (!opt) return;
        var lbl = opt.getAttribute('data-label');
        var ph  = opt.getAttribute('data-placeholder');
        if (noteLbl && lbl) noteLbl.textContent = lbl;
        if (noteBox && ph)  noteBox.setAttribute('placeholder', ph);
    }

    if (needSel) {
        needSel.addEventListener('change', syncNeedHint);
        syncNeedHint();
    }

    var contactForm = document.getElementById('basc-contact-v2-form');
    var submitBtn   = document.getElementById('ct-submit-btn');
    var okBox       = document.getElementById('basc-contact-v2-ajax-ok');
    var okText      = document.getElementById('basc-contact-v2-ajax-ok-text');

    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            var oldTxt = submitBtn ? submitBtn.innerHTML : 'Gửi yêu cầu';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang gửi...';
            }
            fetch(contactForm.getAttribute('action'), {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(contactForm)
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data && data.status === 'success') {
                    window.dataLayer = window.dataLayer || [];
                    window.dataLayer.push({
                        event: 'generate_lead',
                        form_name: 'contact_quote',
                        lead_status: 'success',
                        page_path: window.location.pathname
                    });
                    contactForm.reset();
                    syncNeedHint();
                    if (okBox) okBox.style.display = 'flex';
                    if (okText && data.message) okText.textContent = data.message;
                    if (window.BASC_CART && typeof window.BASC_CART.showToast === 'function') {
                        window.BASC_CART.showToast(data.message || 'Đã gửi yêu cầu thành công!');
                    }
                } else {
                    var em = (data && data.message) ? data.message : 'Vui lòng nhập đầy đủ họ tên và số điện thoại.';
                    if (window.BASC_CART && typeof window.BASC_CART.showToast === 'function') {
                        window.BASC_CART.showToast(em);
                    } else {
                        alert(em);
                    }
                }
            })
            .catch(function() {
                contactForm.submit();
            })
            .finally(function() {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = oldTxt;
                }
            });
        });
    }
});
</script>

<?php
$this->load->view('modules/mod_footer');
$this->load->view('footer');
?>
