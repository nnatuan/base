<?php
$cfg_email   = trim((string) get_value_by_config(1));
$cfg_map     = trim((string) get_value_by_config(11));
$cfg_hotline = trim((string) get_value_by_config(12));
$cfg_shopee  = trim((string) get_value_by_config(14));
$cfg_tiktok  = trim((string) get_value_by_config(15));
$cfg_zalo    = trim((string) get_value_by_config(17));
$cfg_address = trim((string) get_value_by_config(20));
$cfg_vp      = trim((string) get_value_by_config(21));
$cfg_kho     = trim((string) get_value_by_config(22));
$cfg_slogan  = trim((string) get_value_by_config(23));
$cfg_logo    = trim((string) get_value_by_config(8));

$logo_url = base_url() . 'images/logo.svg';
if ($cfg_logo !== '') {
    if (file_exists(FCPATH . 'upload/fb/' . $cfg_logo)) {
        $logo_url = base_url() . 'upload/fb/' . $cfg_logo;
    } elseif (file_exists(FCPATH . 'images/' . $cfg_logo)) {
        $logo_url = base_url() . 'images/' . $cfg_logo;
    }
}

$hotline_tel = preg_replace('/[^0-9+]/', '', $cfg_hotline);

// Lấy dữ liệu động cho 2 cột Sản phẩm & Dịch vụ ở Footer
$CI_ft =& get_instance();
$ft_cats_q = $CI_ft->db->where('nstatus', 1)->order_by('cindex', 'ASC')->limit(4)->get(Fget_ap_table('tcat_products'));
$ft_cats   = ($ft_cats_q && $ft_cats_q->num_rows() > 0) ? $ft_cats_q->result_array() : [];

$ft_srvs_q = $CI_ft->db->where('nid_cat_news', 2)->where('nstatus', 1)->order_by('cindex', 'ASC')->limit(3)->get(Fget_ap_table('tnews'));
$ft_srvs   = ($ft_srvs_q && $ft_srvs_q->num_rows() > 0) ? $ft_srvs_q->result_array() : [];
?>

<footer class="basc-footer basc-footer-v2">
    <div class="basc-container">
        <div class="basc-footer-grid basc-footer-grid-4">
            <!-- Cột 1: Thương hiệu BASE -->
            <div class="basc-footer-col-brand">
                <a href="<?php echo base_url(); ?>" class="basc-footer-logo-wrap" aria-label="BASE - Trang chủ">
                    <img src="<?php echo $logo_url; ?>" alt="BASE Logo">
                </a>
                <p class="basc-footer-desc-v2">
                    <?php echo htmlspecialchars($cfg_slogan !== '' ? $cfg_slogan : 'Chuyên vật tư & thi công ron gạch epoxy tại TP.HCM.'); ?>
                </p>
                <div class="basc-footer-social-row">
                    <?php if ($cfg_zalo !== '' && $cfg_zalo !== '#'): ?>
                        <a href="<?php echo htmlspecialchars($cfg_zalo); ?>" target="_blank" rel="noopener" class="basc-icon-btn basc-icon-btn-footer basc-icon-btn-zalo" aria-label="Zalo">
                            Zalo
                        </a>
                    <?php endif; ?>
                    <?php if ($cfg_tiktok !== '' && $cfg_tiktok !== '#'): ?>
                        <a href="<?php echo htmlspecialchars($cfg_tiktok); ?>" target="_blank" rel="noopener" class="basc-icon-btn basc-icon-btn-footer" aria-label="TikTok">
                            <i class="fa-brands fa-tiktok"></i>
                        </a>
                    <?php endif; ?>
                    <?php if ($cfg_shopee !== '' && $cfg_shopee !== '#'): ?>
                        <a href="<?php echo htmlspecialchars($cfg_shopee); ?>" target="_blank" rel="noopener" class="basc-icon-btn basc-icon-btn-footer" aria-label="Shopee">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Cột 2: Sản phẩm -->
            <div>
                <h4>Sản phẩm</h4>
                <ul class="basc-footer-links">
                    <?php if (!empty($ft_cats)): ?>
                        <?php foreach ($ft_cats as $fc): ?>
                            <li>
                                <a href="<?php echo base_url('san-pham/danh-muc/' . $fc['ccode']); ?>">
                                    <?php echo htmlspecialchars($fc['ccat_products']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li><a href="<?php echo base_url('san-pham'); ?>">Keo ron epoxy 2 thành phần</a></li>
                        <li><a href="<?php echo base_url('san-pham'); ?>">Keo ron ánh kim tuyến</a></li>
                        <li><a href="<?php echo base_url('san-pham'); ?>">Dụng cụ thi công</a></li>
                        <li><a href="<?php echo base_url('san-pham'); ?>">Combo tự thi công</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo base_url('san-pham'); ?>">Xem tất cả sản phẩm</a></li>
                </ul>
            </div>

            <!-- Cột 3: Dịch vụ & Cẩm nang -->
            <div>
                <h4>Dịch vụ &amp; Cẩm nang</h4>
                <ul class="basc-footer-links">
                    <?php if (!empty($ft_srvs)): ?>
                        <?php foreach ($ft_srvs as $fs): ?>
                            <li>
                                <a href="<?php echo base_url('dich-vu/' . $fs['ccode']); ?>">
                                    <?php echo htmlspecialchars($fs['ctitle']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li><a href="<?php echo base_url('dich-vu'); ?>">Thi công chà ron trọn gói</a></li>
                        <li><a href="<?php echo base_url('dich-vu'); ?>">Cạo ron cũ, phục hồi ron</a></li>
                        <li><a href="<?php echo base_url('dich-vu'); ?>">Chống thấm nhà tắm</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo base_url('tin-tuc'); ?>">Cẩm nang ron gạch</a></li>
                    <li><a href="<?php echo base_url('gioi-thieu'); ?>">Về BASE</a></li>
                </ul>
            </div>

            <!-- Cột 4: Liên hệ -->
            <div>
                <h4>Liên hệ</h4>
                <ul class="basc-footer-contact basc-footer-contact-v2">
                    <?php if ($cfg_hotline !== ''): ?>
                        <li>
                            <i class="fa-solid fa-phone"></i>
                            <span>Hotline: <a href="tel:<?php echo htmlspecialchars($hotline_tel); ?>" class="basc-footer-phone-inline"><?php echo htmlspecialchars($cfg_hotline); ?></a></span>
                        </li>
                    <?php endif; ?>
                    <?php if ($cfg_email !== ''): ?>
                        <li>
                            <i class="fa-regular fa-envelope"></i>
                            <a href="mailto:<?php echo htmlspecialchars($cfg_email); ?>"><?php echo htmlspecialchars($cfg_email); ?></a>
                        </li>
                    <?php endif; ?>
                    <?php if ($cfg_address !== ''): ?>
                        <li>
                            <i class="fa-solid fa-location-dot"></i>
                            <span><?php echo htmlspecialchars($cfg_address); ?></span>
                        </li>
                    <?php endif; ?>
                    <?php if ($cfg_vp !== '' && $cfg_vp !== $cfg_address): ?>
                        <li>
                            <i class="fa-solid fa-building"></i>
                            <span><?php echo htmlspecialchars($cfg_vp); ?></span>
                        </li>
                    <?php endif; ?>
                    <?php if ($cfg_map !== '' && $cfg_map !== '#'): ?>
                        <li>
                            <i class="fa-solid fa-map-location-dot"></i>
                            <a href="<?php echo htmlspecialchars($cfg_map); ?>" target="_blank" rel="noopener" class="basc-footer-map-link">Xem chỉ đường Google Maps</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="basc-footer-bottom basc-footer-bottom-v2">
            <span>&copy; <?php echo date('Y'); ?> BASE</span>
        </div>
    </div>
</footer>

<!-- Sticky Call + Zalo Buttons (Cố định góc phải dưới ở tất cả các trang) -->
<?php
    $sticky_hotline_display = ($cfg_hotline !== '') ? $cfg_hotline : '0909 688 810';
    $sticky_hotline_tel     = ($hotline_tel !== '') ? $hotline_tel : '0909688810';
    $sticky_zalo_url        = ($cfg_zalo !== '' && $cfg_zalo !== '#') ? $cfg_zalo : ('https://zalo.me/' . $sticky_hotline_tel);
?>
<div class="basc-floating basc-floating-v2" aria-label="Liên hệ tư vấn nhanh">
    <button type="button" class="basc-float-btn basc-float-top" id="basc-scroll-top" title="Lên đầu trang" aria-label="Cuộn lên đầu trang">
        <i class="fa-solid fa-chevron-up"></i>
    </button>

    <a href="tel:<?php echo htmlspecialchars($sticky_hotline_tel); ?>" class="basc-sticky-item basc-sticky-call" aria-label="Gọi tư vấn <?php echo htmlspecialchars($sticky_hotline_display); ?>" data-track="cta_sticky_call">
        <span class="basc-sticky-label">Gọi tư vấn <?php echo htmlspecialchars($sticky_hotline_display); ?></span>
        <span class="basc-sticky-circle basc-sticky-circle-call">
            <i class="fa-solid fa-phone"></i>
        </span>
    </a>

    <a href="<?php echo htmlspecialchars($sticky_zalo_url); ?>" target="_blank" rel="noopener" class="basc-sticky-item basc-sticky-zalo" aria-label="Tư vấn qua Zalo" data-track="cta_sticky_zalo">
        <span class="basc-sticky-label">Tư vấn qua Zalo</span>
        <span class="basc-sticky-circle basc-sticky-circle-zalo">Zalo</span>
    </a>
</div>

<!-- Modal Popup Giỏ Hàng & Đặt Hàng Nhanh -->
<div class="basc-cart-modal" id="basc-cart-modal" aria-hidden="true" role="dialog">
    <div class="basc-cart-backdrop" id="basc-cart-backdrop"></div>
    <div class="basc-cart-dialog">
        <div class="basc-cart-head">
            <h3 class="basc-cart-title">
                <i class="fa-solid fa-cart-shopping"></i> Giỏ Hàng Của Bạn
            </h3>
            <button type="button" class="basc-cart-close" id="basc-cart-close" aria-label="Đóng giỏ hàng">&times;</button>
        </div>
        <div class="basc-cart-content" id="basc-cart-content">
            <!-- Render động bằng Javascript -->
        </div>
    </div>
</div>

<!-- Toast thông báo toàn trang -->
<div class="basc-toast" id="basc-toast"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Ẩn Preloader ngay khi DOM sẵn sàng
    var preloader = document.getElementById('page-preloader');
    if (preloader) {
        preloader.classList.add('is-hidden');
        setTimeout(function () { preloader.style.display = 'none'; }, 400);
    }

    // 2. Sticky Navbar shadow
    var navbar = document.getElementById('basc-navbar');
    var scrollTopBtn = document.getElementById('basc-scroll-top');
    window.addEventListener('scroll', function () {
        if (navbar) {
            if (window.scrollY > 20) navbar.classList.add('is-scrolled');
            else navbar.classList.remove('is-scrolled');
        }
        if (scrollTopBtn) {
            if (window.scrollY > 300) {
                scrollTopBtn.classList.add('is-visible');
            } else {
                scrollTopBtn.classList.remove('is-visible');
            }
        }
    });

    if (scrollTopBtn) {
        scrollTopBtn.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // 3. Mobile Drawer
    var drawer = document.getElementById('basc-mobile-drawer');
    var openBtn = document.getElementById('basc-mobile-open');
    var closeBtn = document.getElementById('basc-mobile-close');
    function toggleDrawer(open) {
        if (!drawer) return;
        drawer.classList.toggle('is-open', open);
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    }
    if (openBtn) openBtn.addEventListener('click', function () { toggleDrawer(true); });
    if (closeBtn) closeBtn.addEventListener('click', function () { toggleDrawer(false); });
    if (drawer) {
        drawer.addEventListener('click', function (e) {
            if (e.target === drawer) toggleDrawer(false);
        });
        drawer.querySelectorAll('.basc-mobile-nav-link').forEach(function (link) {
            link.addEventListener('click', function () { toggleDrawer(false); });
        });
    }

    // 4. FAQ Accordion
    document.querySelectorAll('.basc-faq-q').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var item = btn.closest('.basc-faq-item');
            var ans = item.querySelector('.basc-faq-a');
            var isOpen = item.classList.contains('is-open');

            document.querySelectorAll('.basc-faq-item').forEach(function (other) {
                other.classList.remove('is-open');
                other.querySelector('.basc-faq-a').style.maxHeight = null;
            });

            if (!isOpen) {
                item.classList.add('is-open');
                ans.style.maxHeight = ans.scrollHeight + 'px';
            } else {
                ans.style.maxHeight = null;
            }
        });
    });

    // 5. Lọc sản phẩm theo Hãng keo (Trang chủ v2)
    var brandTabs = document.querySelectorAll('.basc-brand-tab');
    var productCardsV2 = document.querySelectorAll('.basc-pcard-v2');
    var seeAllProductsLink = document.getElementById('basc-products-see-all');
    var emptyProductsBox = document.getElementById('basc-products-empty');

    if (brandTabs.length > 0 && productCardsV2.length > 0) {
        brandTabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var targetBrand = (tab.getAttribute('data-brand') || 'all').toLowerCase();
                var targetBrandId = tab.getAttribute('data-brand-id') || '';
                var targetBrandName = tab.getAttribute('data-brand-name') || '';
                var targetHref = tab.getAttribute('data-brand-href') || '<?php echo base_url('san-pham'); ?>';

                brandTabs.forEach(function (t) {
                    t.classList.remove('is-active');
                    t.setAttribute('aria-selected', 'false');
                });
                tab.classList.add('is-active');
                tab.setAttribute('aria-selected', 'true');

                if (seeAllProductsLink) {
                    seeAllProductsLink.setAttribute('href', targetHref);
                    seeAllProductsLink.innerHTML = (targetBrand === 'all' || !targetBrandName)
                        ? 'Xem tất cả sản phẩm &rarr;'
                        : 'Xem tất cả sản phẩm ' + targetBrandName + ' &rarr;';
                }

                var shownCount = 0;
                productCardsV2.forEach(function (card) {
                    var cBrand = (card.getAttribute('data-brand') || '').toLowerCase();
                    var cBrandId = card.getAttribute('data-brand-id') || '';
                    var matched = (targetBrand === 'all') ||
                                  (cBrand !== '' && cBrand === targetBrand) ||
                                  (targetBrandId !== '' && targetBrandId !== '0' && cBrandId === targetBrandId);

                    if (matched && shownCount < 8) {
                        card.classList.remove('is-hidden');
                        shownCount++;
                    } else {
                        card.classList.add('is-hidden');
                    }
                });

                if (emptyProductsBox) {
                    emptyProductsBox.style.display = (shownCount === 0) ? 'block' : 'none';
                }
            });
        });
    }

    // 5b. Thanh Báo Giá Nhanh (Quick Quote CTA Bar - AJAX)
    var qqForm = document.getElementById('basc-quick-quote-form');
    var qqSuccess = document.getElementById('basc-qq-success');
    var qqResetBtn = document.getElementById('basc-qq-reset-btn');
    var qqServiceInput = document.getElementById('basc-qq-service-input');
    var qqNoteInput = document.getElementById('basc-qq-note-input');
    var qqRadios = document.querySelectorAll('.basc-qq-radio');

    qqRadios.forEach(function (radio) {
        radio.addEventListener('click', function () {
            qqRadios.forEach(function (r) {
                r.classList.remove('is-selected');
                r.setAttribute('aria-checked', 'false');
            });
            radio.classList.add('is-selected');
            radio.setAttribute('aria-checked', 'true');
            if (qqServiceInput) {
                qqServiceInput.value = radio.getAttribute('data-need') || 'Báo giá thi công chà ron';
            }
        });
    });

    // Click "Báo giá thi công" trên card sản phẩm -> tự điền ghi chú & cuộn lên thanh báo giá
    document.querySelectorAll('.js-quick-quote-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var prodName = btn.getAttribute('data-product') || '';
            if (qqNoteInput && prodName) {
                qqNoteInput.value = 'Quan tâm sản phẩm: ' + prodName;
            }
            if (qqRadios.length > 1) {
                qqRadios[1].click();
            }
            var nameInput = document.getElementById('qq-cname');
            if (nameInput) {
                setTimeout(function () { nameInput.focus(); }, 450);
            }
        });
    });

    if (qqForm) {
        qqForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var submitBtn = document.getElementById('basc-qq-submit-btn');
            var originalHtml = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang gửi...';
            }

            var formData = new FormData(qqForm);
            fetch(qqForm.getAttribute('action'), {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data && data.status === 'success') {
                    gtmEvent('generate_lead', {
                        form_name: 'quick_quote_bar',
                        lead_status: 'success',
                        service: qqServiceInput ? qqServiceInput.value : '',
                        page_path: window.location.pathname
                    });
                    qqForm.style.display = 'none';
                    if (qqSuccess) qqSuccess.style.display = 'flex';
                    qqForm.reset();
                    showToast(data.message || 'Đã nhận yêu cầu báo giá thành công!');
                } else {
                    showToast((data && data.message) ? data.message : 'Vui lòng kiểm tra lại họ tên và số điện thoại.');
                }
            })
            .catch(function () {
                showToast('Lỗi kết nối máy chủ, vui lòng thử lại hoặc gọi hotline.');
            })
            .finally(function () {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                }
            });
        });
    }

    if (qqResetBtn && qqForm && qqSuccess) {
        qqResetBtn.addEventListener('click', function () {
            qqSuccess.style.display = 'none';
            qqForm.style.display = 'flex';
        });
    }

    // 6. Toast Notification
    var toast = document.getElementById('basc-toast');
    var toastTimer = null;
    function showToast(msg) {
        if (!toast) return;
        toast.textContent = msg;
        toast.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            toast.classList.remove('is-visible');
        }, 2800);
    }

    // 7. QUẢN LÝ GIỎ HÀNG (BASC_CART)
    var CART_STORAGE_KEY = 'basc_cart';
    var cartBadge = document.getElementById('basc-cart-count');
    var cartModal = document.getElementById('basc-cart-modal');
    var cartBackdrop = document.getElementById('basc-cart-backdrop');
    var cartCloseBtn = document.getElementById('basc-cart-close');
    var cartContent = document.getElementById('basc-cart-content');

    function getCart() {
        try {
            var raw = localStorage.getItem(CART_STORAGE_KEY);
            return raw ? JSON.parse(raw) : [];
        } catch (e) {
            return [];
        }
    }

    function saveCart(cart) {
        localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
        updateCartBadge();
    }

    function updateCartBadge() {
        var cart = getCart();
        var totalQty = cart.reduce(function (sum, it) { return sum + (it.qty || 0); }, 0);
        if (cartBadge) {
            cartBadge.textContent = totalQty;
        }
    }

    function formatVND(num) {
        return new Intl.NumberFormat('vi-VN').format(num) + 'đ';
    }

    function openCartModal() {
        renderCartModal();
        var vc = getCart();
        if (vc.length) {
            var vcValue = vc.reduce(function (s, it) {
                return s + (parseFloat(it.price) || 0) * (parseInt(it.qty, 10) || 1);
            }, 0);
            gtmEvent('view_cart', {
                currency: 'VND',
                value: vcValue,
                items: vc.map(gtmEcItem)
            });
        }
        if (cartModal) {
            cartModal.classList.add('is-open');
            cartModal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeCartModal() {
        if (cartModal) {
            cartModal.classList.remove('is-open');
            cartModal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
    }

    if (cartCloseBtn) cartCloseBtn.addEventListener('click', closeCartModal);
    if (cartBackdrop) cartBackdrop.addEventListener('click', closeCartModal);

    // Mở giỏ hàng khi click icon giỏ hàng trên header
    var cartBtn = document.getElementById('basc-cart-btn');
    if (cartBtn) {
        cartBtn.addEventListener('click', function (e) {
            e.preventDefault();
            openCartModal();
        });
    }

    // Hàm thêm sản phẩm vào giỏ hàng dùng chung
    function addItemToCart(item, showNotification) {
        var id = parseInt(item.id || '0', 10);
        var name = item.name || 'Sản phẩm BASC';
        var price = parseFloat(item.price || '0');
        var priceStr = item.priceStr || (price > 0 ? formatVND(price) : 'Liên hệ');
        var icon = item.icon || 'fa-box-open';
        var img = item.img || '';
        var qty = parseInt(item.qty || '1', 10);
        if (isNaN(qty) || qty < 1) qty = 1;

        var cart = getCart();
        var existingIndex = cart.findIndex(function (it) {
            return (id > 0 && it.id === id) || (it.name === name);
        });

        if (existingIndex > -1) {
            cart[existingIndex].qty += qty;
            if (img && !cart[existingIndex].img) {
                cart[existingIndex].img = img;
            }
        } else {
            cart.push({
                id: id,
                name: name,
                price: price,
                priceStr: priceStr,
                icon: icon,
                img: img,
                qty: qty
            });
        }

        saveCart(cart);
        gtmEvent('add_to_cart', {
            currency: 'VND',
            value: (price || 0) * (qty || 1),
            items: [{
                item_id: (id > 0) ? String(id) : name,
                item_name: name,
                price: price || 0,
                quantity: qty
            }]
        });
        if (showNotification !== false) {
            showToast('Đã thêm ' + (qty > 1 ? qty + ' x ' : '') + '"' + name + '" vào giỏ hàng!');
        }
    }

    // Thêm vào giỏ từ nút .js-add-cart
    document.querySelectorAll('.js-add-cart').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            var id = parseInt(btn.getAttribute('data-id') || '0', 10);
            var name = btn.getAttribute('data-name') || 'Sản phẩm BASC';
            var price = parseFloat(btn.getAttribute('data-price') || '0');
            var priceStr = btn.getAttribute('data-price-str') || formatVND(price);
            var icon = btn.getAttribute('data-icon') || 'fa-box-open';
            var img = btn.getAttribute('data-img') || '';
            var qty = parseInt(btn.getAttribute('data-qty') || '1', 10);
            if (isNaN(qty) || qty < 1) qty = 1;

            addItemToCart({
                id: id,
                name: name,
                price: price,
                priceStr: priceStr,
                icon: icon,
                img: img,
                qty: qty
            }, true);
        });
    });

    // Render nội dung bên trong Popup Giỏ hàng
    function renderCartModal() {
        if (!cartContent) return;
        var cart = getCart();

        if (cart.length === 0) {
            cartContent.innerHTML = 
                '<div class="basc-cart-empty">' +
                    '<div class="basc-cart-empty-icon"><i class="fa-solid fa-cart-arrow-down"></i></div>' +
                    '<p style="font-size:1.05rem;font-weight:600;margin-bottom:6px;">Giỏ hàng của bạn đang trống</p>' +
                    '<p style="font-size:0.88rem;color:#94A3B8;">Hãy dạo qua các sản phẩm keo ron và dụng cụ để chọn mua nhé!</p>' +
                    '<button type="button" class="btn-basc btn-basc-cta basc-cart-empty-btn" id="js-cart-shop-now">' +
                        '<i class="fa-solid fa-bag-shopping"></i> Khám phá sản phẩm ngay' +
                    '</button>' +
                '</div>';

            var shopNowBtn = document.getElementById('js-cart-shop-now');
            if (shopNowBtn) {
                shopNowBtn.addEventListener('click', function () {
                    closeCartModal();
                    var sec = document.getElementById('best-sellers');
                    if (sec) sec.scrollIntoView({ behavior: 'smooth' });
                });
            }
            return;
        }

        var totalAmount = 0;
        var itemsHtml = '';

        cart.forEach(function (it, idx) {
            var itemTotal = (it.price || 0) * (it.qty || 1);
            totalAmount += itemTotal;

            var thumbHtml = it.img 
                ? '<img src="' + it.img + '" alt="' + it.name + '">' 
                : '<i class="fa-solid ' + (it.icon || 'fa-box-open') + '"></i>';

            itemsHtml += 
                '<div class="basc-cart-item" data-idx="' + idx + '">' +
                    '<div class="basc-cart-item-thumb">' +
                        thumbHtml +
                    '</div>' +
                    '<div class="basc-cart-item-info">' +
                        '<h4 class="basc-cart-item-name" title="' + it.name + '">' + it.name + '</h4>' +
                        '<div class="basc-cart-item-price">' + (it.price > 0 ? formatVND(it.price) : 'Liên hệ') + '</div>' +
                    '</div>' +
                    '<div class="basc-cart-qty-ctrl">' +
                        '<button type="button" class="basc-cart-qty-btn js-cart-minus" data-idx="' + idx + '" title="Giảm">−</button>' +
                        '<input type="text" class="basc-cart-qty-val" value="' + it.qty + '" readonly>' +
                        '<button type="button" class="basc-cart-qty-btn js-cart-plus" data-idx="' + idx + '" title="Tăng">+</button>' +
                    '</div>' +
                    '<div class="basc-cart-item-total">' +
                        (it.price > 0 ? formatVND(itemTotal) : 'Liên hệ') +
                    '</div>' +
                    '<button type="button" class="basc-cart-item-del js-cart-del" data-idx="' + idx + '" title="Xóa khỏi giỏ">' +
                        '<i class="fa-solid fa-trash-can"></i>' +
                    '</button>' +
                '</div>';
        });

        cartContent.innerHTML = 
            '<div class="basc-cart-list">' + itemsHtml + '</div>' +
            '<div class="basc-cart-total-box">' +
                '<span>Tổng cộng tiền hàng:</span>' +
                '<strong>' + (totalAmount > 0 ? formatVND(totalAmount) : 'Liên hệ') + '</strong>' +
            '</div>' +
            '<div class="basc-cart-checkout-section">' +
                '<h4 class="basc-cart-sec-title">' +
                    '<i class="fa-solid fa-truck-fast"></i> Thông tin nhận hàng (Giao hàng COD tận nơi)' +
                '</h4>' +
                '<form id="basc-cart-form">' +
                    '<div class="basc-cart-form-grid">' +
                        '<input type="text" name="cfullname" placeholder="Họ và tên của bạn *" required>' +
                        '<input type="tel" name="cphone" placeholder="Số điện thoại (Zalo) *" required>' +
                        '<input type="text" name="caddress" placeholder="Địa chỉ giao hàng (Số nhà, đường, quận/huyện) *" class="full-span" required>' +
                        '<textarea name="cnote" placeholder="Ghi chú đơn hàng (Thời gian nhận, yêu cầu màu sắc keo...)" rows="2" class="full-span"></textarea>' +
                    '</div>' +
                    '<button type="submit" class="basc-cart-btn-submit" id="js-btn-submit-order">' +
                        '<i class="fa-solid fa-shield-halved"></i> XÁC NHẬN ĐẶT HÀNG' +
                    '</button>' +
                '</form>' +
            '</div>';

        // Gắn sự kiện tăng / giảm / xóa cho các item
        cartContent.querySelectorAll('.js-cart-plus').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var idx = parseInt(btn.getAttribute('data-idx'), 10);
                var c = getCart();
                if (c[idx]) {
                    c[idx].qty += 1;
                    saveCart(c);
                    renderCartModal();
                }
            });
        });

        cartContent.querySelectorAll('.js-cart-minus').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var idx = parseInt(btn.getAttribute('data-idx'), 10);
                var c = getCart();
                if (c[idx]) {
                    if (c[idx].qty > 1) {
                        c[idx].qty -= 1;
                    } else {
                        c.splice(idx, 1);
                    }
                    saveCart(c);
                    renderCartModal();
                }
            });
        });

        cartContent.querySelectorAll('.js-cart-del').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var idx = parseInt(btn.getAttribute('data-idx'), 10);
                var c = getCart();
                if (c[idx]) {
                    var removedName = c[idx].name;
                    c.splice(idx, 1);
                    saveCart(c);
                    renderCartModal();
                    showToast('Đã xóa "' + removedName + '" khỏi giỏ hàng');
                }
            });
        });

        // Xử lý gửi đặt hàng qua AJAX
        var orderForm = document.getElementById('basc-cart-form');
        var submitBtn = document.getElementById('js-btn-submit-order');
        if (orderForm) {
            orderForm.addEventListener('submit', function (e) {
                e.preventDefault();
                var currentCart = getCart();
                if (currentCart.length === 0) {
                    showToast('Giỏ hàng đang trống!');
                    return;
                }

                var formData = {
                    cfullname: orderForm.querySelector('[name="cfullname"]').value.trim(),
                    cphone: orderForm.querySelector('[name="cphone"]').value.trim(),
                    caddress: orderForm.querySelector('[name="caddress"]').value.trim(),
                    cnote: orderForm.querySelector('[name="cnote"]').value.trim(),
                    items: currentCart
                };

                if (!formData.cfullname || !formData.cphone || !formData.caddress) {
                    showToast('Vui lòng điền đầy đủ họ tên, SĐT và địa chỉ nhận hàng.');
                    return;
                }

                var checkoutValue = currentCart.reduce(function (s, it) {
                    return s + (parseFloat(it.price) || 0) * (parseInt(it.qty, 10) || 1);
                }, 0);
                gtmEvent('begin_checkout', {
                    currency: 'VND',
                    value: checkoutValue,
                    items: currentCart.map(gtmEcItem)
                });

                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang tạo đơn hàng...';
                }

                fetch('<?php echo base_url('cart/checkout'); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data.status === 'success') {
                        gtmEvent('purchase', {
                            transaction_id: data.order_code || '',
                            value: checkoutValue,
                            currency: 'VND',
                            items: currentCart.map(gtmEcItem),
                            customer_type: 'guest'
                        });
                        // Xóa giỏ hàng khi đặt thành công
                        saveCart([]);
                        cartContent.innerHTML = 
                            '<div class="basc-cart-success-box">' +
                                '<div class="basc-cart-success-icon"><i class="fa-solid fa-circle-check"></i></div>' +
                                '<h4>ĐẶT HÀNG THÀNH CÔNG!</h4>' +
                                '<p>Mã đơn hàng của bạn: <strong style="color:var(--basc-primary);font-size:1.1rem;">' + (data.order_code || '') + '</strong></p>' +
                                '<p style="color:#475569;margin-bottom:20px;">' + data.message + '</p>' +
                                '<button type="button" class="btn-basc btn-basc-cta" id="js-cart-close-success">' +
                                    '<i class="fa-solid fa-check"></i> Hoàn tất' +
                                '</button>' +
                            '</div>';

                        var closeSuccessBtn = document.getElementById('js-cart-close-success');
                        if (closeSuccessBtn) {
                            closeSuccessBtn.addEventListener('click', closeCartModal);
                        }

                        setTimeout(function () {
                            closeCartModal();
                        }, 3500);
                    } else {
                        showToast(data.message || 'Có lỗi xảy ra, vui lòng thử lại!');
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<i class="fa-solid fa-shield-halved"></i> XÁC NHẬN ĐẶT HÀNG';
                        }
                    }
                })
                .catch(function (err) {
                    showToast('Lỗi kết nối máy chủ, vui lòng thử lại sau.');
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="fa-solid fa-shield-halved"></i> XÁC NHẬN ĐẶT HÀNG';
                    }
                });
            });
        }
    }

    // Khởi tạo badge giỏ hàng từ localStorage khi vừa vào web
    updateCartBadge();

    // Expose đối tượng giỏ hàng ra window toàn cục cho toàn bộ các trang gọi
    window.BASC_CART = {
        getCart: getCart,
        saveCart: saveCart,
        addItem: addItemToCart,
        openModal: openCartModal,
        closeModal: closeCartModal,
        showToast: showToast
    };

    // ==========================================
    // HERO SLIDER CONTROLLER (ĐẦU TRANG CHỦ)
    // ==========================================
    var heroSlider = document.getElementById('basc-hero-slider');
    if (heroSlider) {
        var slides = heroSlider.querySelectorAll('.basc-slide');
        var dots = heroSlider.querySelectorAll('.basc-slider-dot');
        var prevBtn = heroSlider.querySelector('.basc-slider-prev');
        var nextBtn = heroSlider.querySelector('.basc-slider-next');
        var currentSlide = 0;
        var slideCount = slides.length;
        var slideTimer = null;
        var slideInterval = 5000;

        function goToSlide(index) {
            if (index < 0) {
                index = slideCount - 1;
            } else if (index >= slideCount) {
                index = 0;
            }
            currentSlide = index;

            slides.forEach(function (slide, idx) {
                if (idx === currentSlide) {
                    slide.classList.add('is-active');
                } else {
                    slide.classList.remove('is-active');
                }
            });

            dots.forEach(function (dot, idx) {
                if (idx === currentSlide) {
                    dot.classList.add('is-active');
                } else {
                    dot.classList.remove('is-active');
                }
            });
        }

        function startAutoPlay() {
            stopAutoPlay();
            if (slideCount > 1) {
                slideTimer = setInterval(function () {
                    goToSlide(currentSlide + 1);
                }, slideInterval);
            }
        }

        function stopAutoPlay() {
            if (slideTimer) {
                clearInterval(slideTimer);
                slideTimer = null;
            }
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                goToSlide(currentSlide + 1);
                startAutoPlay();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                goToSlide(currentSlide - 1);
                startAutoPlay();
            });
        }

        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                var targetIdx = parseInt(dot.getAttribute('data-slide'), 10);
                if (!isNaN(targetIdx)) {
                    goToSlide(targetIdx);
                    startAutoPlay();
                }
            });
        });

        // Tạm dừng khi rê chuột vào slider
        heroSlider.addEventListener('mouseenter', stopAutoPlay);
        heroSlider.addEventListener('mouseleave', startAutoPlay);

        // Hỗ trợ vuốt chạm trên màn hình cảm ứng
        var touchStartX = 0;
        var touchEndX = 0;
        heroSlider.addEventListener('touchstart', function (e) {
            touchStartX = e.changedTouches[0].screenX;
            stopAutoPlay();
        }, { passive: true });

        heroSlider.addEventListener('touchend', function (e) {
            touchEndX = e.changedTouches[0].screenX;
            var diff = touchStartX - touchEndX;
            if (Math.abs(diff) > 40) {
                if (diff > 0) {
                    goToSlide(currentSlide + 1); // Vuốt sang trái -> slide tiếp
                } else {
                    goToSlide(currentSlide - 1); // Vuốt sang phải -> slide trước
                }
            }
            startAutoPlay();
        }, { passive: true });

        // Bắt đầu tự động chuyển slide
        startAutoPlay();
    }

    // 8. Carousel Đánh Giá Khách Hàng (1 dòng không xuống hàng)
    var reviewsTrack = document.getElementById('basc-reviews-track');
    var reviewsContainer = document.getElementById('basc-reviews-track-container');
    var reviewPrevBtn = document.getElementById('basc-review-prev');
    var reviewNextBtn = document.getElementById('basc-review-next');
    var reviewDotsContainer = document.getElementById('basc-reviews-dots');

    if (reviewsTrack && reviewsContainer) {
        var reviewCards = reviewsTrack.querySelectorAll('.basc-review-card');
        var totalReviewCards = reviewCards.length;

        if (totalReviewCards > 0) {
            var currentReviewIdx = 0;
            var reviewTimer = null;
            var reviewInterval = 5000;

            function getReviewVisibleCount() {
                var w = window.innerWidth;
                if (w <= 640) return 1;
                if (w <= 1024) return 2;
                return 3;
            }

            function getReviewMaxIndex() {
                var visible = getReviewVisibleCount();
                return Math.max(0, totalReviewCards - visible);
            }

            function renderReviewDots() {
                if (!reviewDotsContainer) return;
                reviewDotsContainer.innerHTML = '';
                var maxIdx = getReviewMaxIndex();
                if (maxIdx <= 0) return;

                var totalSteps = maxIdx + 1;
                for (var i = 0; i < totalSteps; i++) {
                    var dot = document.createElement('button');
                    dot.type = 'button';
                    dot.className = 'basc-review-dot' + (i === currentReviewIdx ? ' is-active' : '');
                    dot.setAttribute('aria-label', 'Đến đánh giá ' + (i + 1));
                    dot.setAttribute('data-index', i);
                    dot.addEventListener('click', function () {
                        var idx = parseInt(this.getAttribute('data-index'), 10);
                        if (!isNaN(idx)) {
                            goToReview(idx);
                            startReviewAuto();
                        }
                    });
                    reviewDotsContainer.appendChild(dot);
                }
            }

            function updateReviewDots() {
                if (!reviewDotsContainer) return;
                var dots = reviewDotsContainer.querySelectorAll('.basc-review-dot');
                dots.forEach(function (d, i) {
                    if (i === currentReviewIdx) d.classList.add('is-active');
                    else d.classList.remove('is-active');
                });
            }

            function updateReviewButtons() {
                var maxIdx = getReviewMaxIndex();
                if (reviewPrevBtn) reviewPrevBtn.disabled = (currentReviewIdx <= 0);
                if (reviewNextBtn) reviewNextBtn.disabled = (currentReviewIdx >= maxIdx);
                if (maxIdx <= 0) {
                    if (reviewPrevBtn) reviewPrevBtn.style.display = 'none';
                    if (reviewNextBtn) reviewNextBtn.style.display = 'none';
                } else {
                    if (reviewPrevBtn) reviewPrevBtn.style.display = 'inline-flex';
                    if (reviewNextBtn) reviewNextBtn.style.display = 'inline-flex';
                }
            }

            function goToReview(index) {
                var maxIdx = getReviewMaxIndex();
                if (index < 0) index = 0;
                if (index > maxIdx) index = maxIdx;
                currentReviewIdx = index;

                var firstCard = reviewCards[0];
                if (firstCard) {
                    var cardWidth = firstCard.getBoundingClientRect().width;
                    var gap = (window.innerWidth <= 1024) ? 20 : 24;
                    var offset = currentReviewIdx * (cardWidth + gap);
                    reviewsTrack.style.transform = 'translateX(-' + offset + 'px)';
                }

                updateReviewDots();
                updateReviewButtons();
            }

            function startReviewAuto() {
                stopReviewAuto();
                var maxIdx = getReviewMaxIndex();
                if (maxIdx <= 0) return;
                reviewTimer = setInterval(function () {
                    var next = currentReviewIdx + 1;
                    if (next > maxIdx) next = 0;
                    goToReview(next);
                }, reviewInterval);
            }

            function stopReviewAuto() {
                if (reviewTimer) {
                    clearInterval(reviewTimer);
                    reviewTimer = null;
                }
            }

            if (reviewPrevBtn) {
                reviewPrevBtn.addEventListener('click', function () {
                    goToReview(currentReviewIdx - 1);
                    startReviewAuto();
                });
            }

            if (reviewNextBtn) {
                reviewNextBtn.addEventListener('click', function () {
                    var maxIdx = getReviewMaxIndex();
                    var next = currentReviewIdx + 1;
                    if (next > maxIdx) next = 0;
                    goToReview(next);
                    startReviewAuto();
                });
            }

            reviewsContainer.addEventListener('mouseenter', stopReviewAuto);
            reviewsContainer.addEventListener('mouseleave', startReviewAuto);

            var rTouchStartX = 0;
            var rTouchEndX = 0;
            reviewsContainer.addEventListener('touchstart', function (e) {
                rTouchStartX = e.changedTouches[0].screenX;
                stopReviewAuto();
            }, { passive: true });

            reviewsContainer.addEventListener('touchend', function (e) {
                rTouchEndX = e.changedTouches[0].screenX;
                var diff = rTouchStartX - rTouchEndX;
                if (Math.abs(diff) > 40) {
                    if (diff > 0) goToReview(currentReviewIdx + 1);
                    else goToReview(currentReviewIdx - 1);
                }
                startReviewAuto();
            }, { passive: true });

            window.addEventListener('resize', function () {
                renderReviewDots();
                goToReview(currentReviewIdx);
            });

            renderReviewDots();
            goToReview(0);
            startReviewAuto();
        }
    }

    // 9. TikTok Showcase Modal (Nhúng video dọc 9:16 + mở link TikTok gốc)
    var tkModal = document.getElementById('basc-tiktok-modal');
    var tkBackdrop = document.getElementById('basc-tiktok-modal-backdrop');
    var tkClose = document.getElementById('basc-tiktok-modal-close');
    var tkTitle = document.getElementById('basc-tiktok-modal-title');
    var tkBody = document.getElementById('basc-tiktok-modal-body');
    var tkOrigin = document.getElementById('basc-tiktok-modal-origin');

    function closeTiktokModal() {
        if (!tkModal) return;
        tkModal.classList.remove('is-open');
        tkModal.setAttribute('aria-hidden', 'true');
        if (tkBody) tkBody.innerHTML = '';
        document.body.style.overflow = '';
    }

    if (tkBackdrop) tkBackdrop.addEventListener('click', closeTiktokModal);
    if (tkClose) tkClose.addEventListener('click', closeTiktokModal);

    document.querySelectorAll('.js-tiktok-card').forEach(function (card) {
        card.addEventListener('click', function () {
            var title = card.getAttribute('data-title') || 'Video công trình BASE';
            var tkUrl = card.getAttribute('data-tiktok-url') || '';
            var tkId = card.getAttribute('data-tiktok-id') || '';

            if (tkId && tkModal && tkBody) {
                if (tkTitle) tkTitle.innerHTML = '<i class="fa-brands fa-tiktok"></i> ' + title;
                tkBody.innerHTML =
                    '<iframe src="https://www.tiktok.com/embed/v2/' + encodeURIComponent(tkId) + '" ' +
                    'allow="autoplay; encrypted-media; fullscreen" allowfullscreen scrolling="no"></iframe>';
                if (tkOrigin) {
                    tkOrigin.setAttribute('href', tkUrl || ('https://www.tiktok.com/video/' + tkId));
                }
                tkModal.classList.add('is-open');
                tkModal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            } else if (tkUrl && tkUrl !== '#') {
                window.open(tkUrl, '_blank', 'noopener');
            } else {
                showToast('Video TikTok công trình đang được cập nhật!');
            }
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && tkModal && tkModal.classList.contains('is-open')) {
            closeTiktokModal();
        }
    });

    // 10. Trang Dịch vụ Listing: Lọc theo vị trí thi công
    var svcFilterPills = document.querySelectorAll('.basc-svc-filter-pill');
    var svcCards = document.querySelectorAll('.basc-svc-full-card');
    var svcEmpty = document.getElementById('basc-svc-empty');
    var svcResetBtn = document.getElementById('basc-svc-reset-filter');

    function applyServiceFilter(locKey) {
        var visible = 0;
        svcFilterPills.forEach(function (p) {
            var active = (p.getAttribute('data-loc') === locKey);
            p.classList.toggle('is-active', active);
            p.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        svcCards.forEach(function (card) {
            var locs = (card.getAttribute('data-locs') || '').split(/\s+/);
            var matched = (locKey === 'all') || (locs.indexOf(locKey) !== -1);
            card.classList.toggle('is-hidden', !matched);
            if (matched) visible++;
        });
        if (svcEmpty) svcEmpty.style.display = (visible === 0) ? 'block' : 'none';
    }

    if (svcFilterPills.length > 0 && svcCards.length > 0) {
        svcFilterPills.forEach(function (pill) {
            pill.addEventListener('click', function () {
                applyServiceFilter(pill.getAttribute('data-loc') || 'all');
            });
        });
        if (svcResetBtn) {
            svcResetBtn.addEventListener('click', function () {
                applyServiceFilter('all');
            });
        }
    }

    // 11. Trang Dịch vụ Chi tiết: Tự tạo Mục lục (TOC) + Xem thêm/Thu gọn bài SEO
    var seoBody = document.getElementById('basc-svcd-seo-body');
    var tocList = document.getElementById('basc-svcd-toc-list');
    var tocWrap = document.getElementById('basc-svcd-toc-wrap');
    var seoToggleWrap = document.getElementById('basc-svcd-seo-toggle-wrap');
    var seoToggleBtn = document.getElementById('basc-svcd-seo-toggle');

    if (seoBody && tocList) {
        var headings = seoBody.querySelectorAll('h2, h3');
        if (headings.length > 0) {
            headings.forEach(function (h, idx) {
                if (!h.id) h.id = 'svc-sec-' + (idx + 1);
                var li = document.createElement('li');
                if (h.tagName.toLowerCase() === 'h3') li.className = 'is-sub';
                var a = document.createElement('a');
                a.href = '#' + h.id;
                a.textContent = h.textContent.trim();
                a.addEventListener('click', function (ev) {
                    ev.preventDefault();
                    if (seoBody.classList.contains('is-collapsed')) {
                        seoBody.classList.remove('is-collapsed');
                        if (seoToggleBtn) seoToggleBtn.innerHTML = 'Thu gọn nội dung <i class="fa-solid fa-chevron-up"></i>';
                    }
                    h.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
                li.appendChild(a);
                tocList.appendChild(li);
            });
        } else if (tocWrap) {
            tocWrap.style.display = 'none';
        }

        if (seoBody.scrollHeight > 520 && seoToggleWrap && seoToggleBtn) {
            seoBody.classList.add('is-collapsed');
            seoToggleWrap.style.display = 'block';
            seoToggleBtn.addEventListener('click', function () {
                var collapsed = seoBody.classList.toggle('is-collapsed');
                seoToggleBtn.innerHTML = collapsed
                    ? 'Xem thêm nội dung <i class="fa-solid fa-chevron-down"></i>'
                    : 'Thu gọn nội dung <i class="fa-solid fa-chevron-up"></i>';
            });
        }
    }

    // 12. Submit AJAX cho Form đặt lịch / báo giá ở trang Dịch vụ
    document.querySelectorAll('.js-ajax-schedule-form').forEach(function (frm) {
        frm.addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = frm.querySelector('button[type="submit"]');
            var oldHtml = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang gửi...';
            }
            fetch(frm.getAttribute('action'), {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(frm)
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data && data.status === 'success') {
                    gtmEvent('generate_lead', {
                        form_name: 'schedule_booking',
                        lead_status: 'success',
                        page_path: window.location.pathname
                    });
                    frm.reset();
                    showToast(data.message || 'Đã nhận yêu cầu! BASE sẽ liên hệ sớm nhất.');
                } else {
                    showToast((data && data.message) ? data.message : 'Vui lòng nhập đầy đủ họ tên và số điện thoại.');
                }
            })
            .catch(function () {
                showToast('Lỗi kết nối, vui lòng thử lại hoặc gọi hotline.');
            })
            .finally(function () {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = oldHtml;
                }
            });
        });
    });

    // 13. Trang Sản Phẩm Chi Tiết: Tự tạo Mục lục (TOC) + Mở rộng / Thu gọn phần mô tả rich text
    var pdpRtBody = document.getElementById('basc-pdp-rt-body');
    var pdpTocList = document.getElementById('basc-pdp-toc-list');
    var pdpTocWrap = document.getElementById('basc-pdp-toc-wrap');
    var pdpFade = document.getElementById('basc-pdp-rt-fade');
    var pdpToggleWrap = document.getElementById('basc-pdp-rt-toggle-wrap');
    var pdpToggleBtn = document.getElementById('basc-pdp-rt-toggle-btn');

    if (pdpRtBody) {
        if (pdpTocList) {
            var pdpHeadings = pdpRtBody.querySelectorAll('h2, h3');
            if (pdpHeadings.length > 0) {
                pdpHeadings.forEach(function (h, idx) {
                    if (!h.id) h.id = 'pdp-sec-' + (idx + 1);
                    var li = document.createElement('li');
                    if (h.tagName.toLowerCase() === 'h3') li.className = 'is-sub';
                    var a = document.createElement('a');
                    a.href = '#' + h.id;
                    a.textContent = h.textContent.trim();
                    a.addEventListener('click', function (ev) {
                        ev.preventDefault();
                        if (pdpRtBody.classList.contains('is-collapsed')) {
                            pdpRtBody.classList.remove('is-collapsed');
                            if (pdpFade) pdpFade.style.display = 'none';
                            if (pdpToggleBtn) pdpToggleBtn.innerHTML = 'Thu gọn <i class="fa-solid fa-chevron-up"></i>';
                        }
                        h.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    });
                    li.appendChild(a);
                    pdpTocList.appendChild(li);
                });
            } else if (pdpTocWrap) {
                pdpTocWrap.style.display = 'none';
            }
        }

        if (pdpRtBody.scrollHeight > 660 && pdpToggleWrap && pdpToggleBtn) {
            pdpRtBody.classList.add('is-collapsed');
            if (pdpFade) pdpFade.style.display = 'block';
            pdpToggleWrap.style.display = 'flex';
            pdpToggleBtn.addEventListener('click', function () {
                var collapsed = pdpRtBody.classList.toggle('is-collapsed');
                if (pdpFade) pdpFade.style.display = collapsed ? 'block' : 'none';
                pdpToggleBtn.innerHTML = collapsed
                    ? 'Xem thêm nội dung <i class="fa-solid fa-chevron-down"></i>'
                    : 'Thu gọn <i class="fa-solid fa-chevron-up"></i>';
            });
        }
    }

    // ==========================================
    // 14. TRACKING: GTM / GA4 dataLayer (CTA + Ecommerce)
    // ==========================================
    window.dataLayer = window.dataLayer || [];
    function gtmPush(payload) {
        try { window.dataLayer.push(payload); } catch (e) {}
    }
    function gtmEvent(name, params) {
        var payload = { event: name };
        if (params) {
            for (var k in params) {
                if (Object.prototype.hasOwnProperty.call(params, k)) payload[k] = params[k];
            }
        }
        gtmPush(payload);
    }
    function gtmEcItem(it) {
        var idNum = parseInt(it.id != null ? it.id : (it.item_id || 0), 10);
        var qtyNum = parseInt(it.qty != null ? it.qty : (it.quantity || 1), 10);
        return {
            item_id: (idNum > 0) ? String(idNum) : (it.name || it.item_name || 'item'),
            item_name: it.name || it.item_name || '',
            price: parseFloat(it.price || 0) || 0,
            quantity: (isNaN(qtyNum) || qtyNum < 1) ? 1 : qtyNum
        };
    }
    window.BASE_TRACK = { push: gtmPush, event: gtmEvent };

    // 14a. Theo dõi click toàn bộ CTA: tự nhận diện tel / zalo / mailto / nút mua / form / data-track
    document.addEventListener('click', function (e) {
        var el = (e.target && e.target.closest) ? e.target.closest('a,button,[data-track]') : null;
        if (!el || el.id === 'basc-scroll-top') return;

        var ctaType = el.getAttribute('data-track') || '';
        var href = el.getAttribute('href') || '';
        var cls = (typeof el.className === 'string') ? el.className : '';

        if (!ctaType) {
            if (el.classList.contains('js-quick-quote-trigger')) {
                ctaType = 'product_quote_cta';
            } else if (el.classList.contains('basc-pdp-btn-buy') || el.classList.contains('basc-pdp-final-btn-buy')) {
                ctaType = 'buy_now';
            } else if (el.classList.contains('basc-srv-thumb-card')) {
                ctaType = 'service_detail_click';
            } else if (el.classList.contains('basc-brand-tile')) {
                ctaType = 'brand_tile_click';
            } else if (el.classList.contains('basc-brand-tab')) {
                ctaType = 'product_brand_filter';
            } else if (el.classList.contains('js-tiktok-card')) {
                ctaType = 'tiktok_video_play';
            } else if (el.id === 'basc-cart-btn') {
                ctaType = 'open_cart';
            } else if (href.indexOf('tel:') === 0) {
                ctaType = 'call_hotline';
            } else if (href.indexOf('mailto:') === 0) {
                ctaType = 'click_email';
            } else if (href.toLowerCase().indexOf('zalo') !== -1 || cls.indexOf('zalo') !== -1) {
                ctaType = (href.indexOf('sp.zalo.me') !== -1 || cls.indexOf('share') !== -1) ? 'share_zalo' : 'click_zalo';
            }
        }
        if (!ctaType) return;

        var sec = el.closest('section,header,footer,.basc-floating');
        var ctaText = (el.getAttribute('data-track-label') || el.getAttribute('aria-label') || el.getAttribute('title') || el.innerText || el.textContent || '')
            .replace(/\s+/g, ' ').trim().slice(0, 80);

        gtmEvent('cta_click', {
            cta_type: ctaType,
            cta_text: ctaText,
            cta_url: href,
            page_path: window.location.pathname,
            page_title: document.title,
            section_id: sec ? (sec.id || '') : '',
            section_class: sec ? String(sec.className || '').slice(0, 60) : ''
        });
    });

    // 14b. Chọn sản phẩm (click vào card sản phẩm -> sang trang chi tiết)
    document.addEventListener('click', function (e) {
        var card = (e.target && e.target.closest) ? e.target.closest('.basc-pcard-v2, .basc-plp-card, .basc-product-card') : null;
        if (!card) return;
        var addBtn = card.querySelector('.js-add-cart');
        if (!addBtn) return;
        gtmEvent('select_item', {
            item_list_id: 'products',
            item_list_name: document.title,
            items: [{
                item_id: addBtn.getAttribute('data-id') || '',
                item_name: addBtn.getAttribute('data-name') || '',
                price: parseFloat(addBtn.getAttribute('data-price') || '0') || 0
            }]
        });
    });

    // 14c. Form lead không-AJAX (POST thường, ví dụ form Đặt lịch cuối trang chủ): bắn generate_lead khi submit
    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (!f || !f.action) return;
        var isAjaxLead = f.classList && (
            f.classList.contains('js-ajax-schedule-form') ||
            f.id === 'basc-quick-quote-form' ||
            f.id === 'basc-contact-v2-form' ||
            f.id === 'basc-cart-form'
        );
        if (isAjaxLead) return;
        var act = f.action || '';
        if (act.indexOf('schedule/book') !== -1 || act.indexOf('lien-he') !== -1) {
            gtmEvent('generate_lead', {
                form_name: f.id || String(f.className || 'lead_form'),
                lead_status: 'submit',
                page_path: window.location.pathname
            });
        }
    });

    // 14d. view_item_list: đẩy danh sách sản phẩm khi vào trang listing sản phẩm
    var listItemBtns = document.querySelectorAll('#basc-home-products-grid .js-add-cart, .basc-plp-grid .js-add-cart');
    if (listItemBtns.length) {
        var listItems = [];
        listItemBtns.forEach(function (b) {
            listItems.push({
                item_id: b.getAttribute('data-id') || '',
                item_name: b.getAttribute('data-name') || '',
                price: parseFloat(b.getAttribute('data-price') || '0') || 0
            });
        });
        if (listItems.length) {
            gtmEvent('view_item_list', {
                item_list_id: 'products',
                item_list_name: document.title,
                items: listItems.slice(0, 50)
            });
        }
    }
});
</script>

