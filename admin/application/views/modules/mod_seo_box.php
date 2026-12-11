<?php
/**
 * Reusable SEO Meta Tags & Schema JSON-LD configuration box for CMS Admin forms.
 * Expected variables:
 *   $seo_meta          : array (cseo_title, cseo_desc, cseo_robots, cseo_canonical, cseo_schema)
 *   $seo_schema_preset : string (product | service | article | collection | local_business | about | contact)
 *   $seo_box_note      : optional string extra note for this entity type
 */
$seo_meta = (isset($seo_meta) && is_array($seo_meta)) ? $seo_meta : array();
$v_title     = isset($seo_meta['cseo_title']) ? $seo_meta['cseo_title'] : '';
$v_desc      = isset($seo_meta['cseo_desc']) ? $seo_meta['cseo_desc'] : '';
$v_robots    = isset($seo_meta['cseo_robots']) ? $seo_meta['cseo_robots'] : '';
$v_canonical = isset($seo_meta['cseo_canonical']) ? $seo_meta['cseo_canonical'] : '';
$v_schema    = isset($seo_meta['cseo_schema']) ? $seo_meta['cseo_schema'] : '';
$preset      = isset($seo_schema_preset) ? $seo_schema_preset : 'article';
$box_note    = isset($seo_box_note) ? $seo_box_note : '';
$uid         = 'seo_' . substr(md5($preset . '_' . (isset($seo_box_id) ? $seo_box_id : 'main')), 0, 6);
?>
<input type="hidden" name="seo_meta_submitted" value="1">
<div class="card border-info mb-3" id="<?php echo $uid; ?>_wrap" style="border-width:1px;">
    <div class="card-header bg-light d-flex justify-content-between align-items-center" style="border-bottom:1px solid #d1ecf1;">
        <div>
            <strong class="text-info"><i class="fa fa-search"></i> Cấu hình SEO Meta Tags &amp; Schema JSON-LD riêng cho trang này</strong>
            <div class="small text-muted">Để trống trường nào thì hệ thống tự dùng giá trị mặc định của trang/cấu hình chung.</div>
        </div>
        <a href="<?php echo base_url('index.php/do_guide#seo-schema'); ?>" target="_blank" class="btn btn-sm btn-outline-info">
            <i class="fa fa-book"></i> Xem hướng dẫn SEO &amp; Schema
        </a>
    </div>
    <div class="card-body">
        <?php if ($box_note !== ''): ?>
            <div class="alert alert-info py-2 px-3 small mb-3"><?php echo $box_note; ?></div>
        <?php endif; ?>

        <div class="form-group row">
            <label class="col-md-2 col-form-label text-md-right font-weight-bold">SEO Title (&lt;title&gt;)</label>
            <div class="col-md-10">
                <input type="text" class="form-control" name="txt_cseo_title" id="<?php echo $uid; ?>_title"
                       value="<?php echo htmlspecialchars($v_title, ENT_QUOTES, 'UTF-8'); ?>"
                       maxlength="500"
                       placeholder="Nhập tiêu đề SEO hiển thị trên Google (khuyến nghị 50 – 65 ký tự)">
                <small class="form-text text-muted">
                    Độ dài hiện tại: <strong id="<?php echo $uid; ?>_title_cnt"><?php echo mb_strlen($v_title, 'UTF-8'); ?></strong> ký tự
                    <span class="text-muted">(Khuyến nghị: 50–65 ký tự; bỏ trống sẽ dùng tiêu đề mặc định của trang)</span>
                </small>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-2 col-form-label text-md-right font-weight-bold">Meta Description</label>
            <div class="col-md-10">
                <textarea class="form-control" name="txt_cseo_desc" id="<?php echo $uid; ?>_desc" rows="3"
                          placeholder="Nhập mô tả SEO hiển thị dưới tiêu đề trên kết quả tìm kiếm Google (khuyến nghị 120 – 160 ký tự)"><?php echo htmlspecialchars($v_desc, ENT_QUOTES, 'UTF-8'); ?></textarea>
                <small class="form-text text-muted">
                    Độ dài hiện tại: <strong id="<?php echo $uid; ?>_desc_cnt"><?php echo mb_strlen($v_desc, 'UTF-8'); ?></strong> ký tự
                    <span class="text-muted">(Khuyến nghị: 120–160 ký tự; bỏ trống sẽ dùng mô tả mặc định của trang)</span>
                </small>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-2 col-form-label text-md-right font-weight-bold">Meta Robots</label>
            <div class="col-md-5">
                <select class="form-control" name="txt_cseo_robots">
                    <option value="" <?php echo ($v_robots === '') ? 'selected' : ''; ?>>-- Mặc định toàn site (INDEX, FOLLOW) --</option>
                    <option value="INDEX, FOLLOW" <?php echo ($v_robots === 'INDEX, FOLLOW') ? 'selected' : ''; ?>>INDEX, FOLLOW (Cho phép Google lập chỉ mục)</option>
                    <option value="NOINDEX, FOLLOW" <?php echo ($v_robots === 'NOINDEX, FOLLOW') ? 'selected' : ''; ?>>NOINDEX, FOLLOW (Không index trang này, vẫn truyền link)</option>
                    <option value="NOINDEX, NOFOLLOW" <?php echo ($v_robots === 'NOINDEX, NOFOLLOW') ? 'selected' : ''; ?>>NOINDEX, NOFOLLOW (Ẩn hoàn toàn khỏi Google)</option>
                    <option value="INDEX, NOFOLLOW" <?php echo ($v_robots === 'INDEX, NOFOLLOW') ? 'selected' : ''; ?>>INDEX, NOFOLLOW (Index nhưng không theo dõi link)</option>
                </select>
                <small class="form-text text-muted">Dùng <code>NOINDEX, FOLLOW</code> khi muốn ẩn sản phẩm/bài viết ngừng kinh doanh khỏi Google.</small>
            </div>
            <label class="col-md-1 col-form-label text-md-right font-weight-bold">Canonical</label>
            <div class="col-md-4">
                <input type="text" class="form-control" name="txt_cseo_canonical"
                       value="<?php echo htmlspecialchars($v_canonical, ENT_QUOTES, 'UTF-8'); ?>"
                       maxlength="500"
                       placeholder="Để trống = Self-canonical (URL hiện tại)">
                <small class="form-text text-muted">Để trống để tự trỏ về chính trang này. Nhập URL đầy đủ (<code>https://...</code>) nếu muốn gộp sức mạnh SEO sang trang khác.</small>
            </div>
        </div>

        <div class="form-group row mb-0">
            <label class="col-md-2 col-form-label text-md-right font-weight-bold">Schema JSON-LD riêng</label>
            <div class="col-md-10">
                <div class="mb-2 d-flex flex-wrap" style="gap:6px;">
                    <button type="button" class="btn btn-xs btn-sm btn-outline-secondary" onclick="seoInsertPreset('<?php echo $uid; ?>', '<?php echo htmlspecialchars($preset, ENT_QUOTES, 'UTF-8'); ?>')">
                        <i class="fa fa-magic"></i> Chèn mẫu Schema gợi ý
                    </button>
                    <button type="button" class="btn btn-xs btn-sm btn-outline-secondary" onclick="seoInsertPreset('<?php echo $uid; ?>', 'faq')">
                        <i class="fa fa-question-circle"></i> Mẫu FAQPage
                    </button>
                    <button type="button" class="btn btn-xs btn-sm btn-outline-success" onclick="seoValidateJson('<?php echo $uid; ?>')">
                        <i class="fa fa-check-circle"></i> Kiểm tra cú pháp JSON
                    </button>
                    <a href="https://search.google.com/test/rich-results" target="_blank" rel="noopener" class="btn btn-xs btn-sm btn-outline-primary">
                        <i class="fa fa-external-link"></i> Google Rich Results Test
                    </a>
                </div>
                <textarea class="form-control" name="txt_cseo_schema" id="<?php echo $uid; ?>_schema" rows="7"
                          style="font-family: Consolas, Monaco, monospace; font-size: 12.5px;"
                          placeholder='Dán mã JSON-LD (có hoặc không có thẻ &lt;script type="application/ld+json"&gt;). Để trống nếu không cần Schema riêng.'><?php echo htmlspecialchars($v_schema, ENT_QUOTES, 'UTF-8'); ?></textarea>
                <div id="<?php echo $uid; ?>_schema_msg" class="small mt-1"></div>
                <small class="form-text text-muted">
                    Schema này chỉ xuất hiện trên <strong>riêng trang này</strong> (đi cùng Schema Organization chung ở Quản Lý Cấu Hình).
                    <?php if ($preset === 'product'): ?>
                        Với <strong>Sản phẩm</strong>: nếu để trống, hệ thống tự sinh Schema <code>Product</code> theo giá/ảnh/mô tả của sản phẩm; nếu bạn nhập vào đây, hệ thống sẽ ưu tiên xuất Schema bạn nhập.
                    <?php endif; ?>
                </small>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var t = document.getElementById('<?php echo $uid; ?>_title');
    var tc = document.getElementById('<?php echo $uid; ?>_title_cnt');
    if (t && tc) {
        t.addEventListener('input', function() {
            var n = t.value.length;
            tc.textContent = n;
            tc.style.color = (n >= 50 && n <= 65) ? '#15803d' : (n > 65 ? '#dc2626' : '#374151');
        });
    }
    var d = document.getElementById('<?php echo $uid; ?>_desc');
    var dc = document.getElementById('<?php echo $uid; ?>_desc_cnt');
    if (d && dc) {
        d.addEventListener('input', function() {
            var n = d.value.length;
            dc.textContent = n;
            dc.style.color = (n >= 120 && n <= 160) ? '#15803d' : (n > 160 ? '#dc2626' : '#374151');
        });
    }
})();

if (typeof window.seoInsertPreset !== 'function') {
    window.seoInsertPreset = function(uid, preset) {
        var ta = document.getElementById(uid + '_schema');
        if (!ta) return;
        if (ta.value.trim() !== '' && !confirm('Ô Schema đang có nội dung. Bạn có muốn thay thế bằng mẫu gợi ý không?')) {
            return;
        }
        var templates = {
            product: {
                "@context": "https://schema.org",
                "@type": "Product",
                "name": "Tên sản phẩm keo chà ron Epoxy",
                "description": "Mô tả ngắn nổi bật của sản phẩm",
                "brand": { "@type": "Brand", "name": "BASE" },
                "offers": {
                    "@type": "Offer",
                    "priceCurrency": "VND",
                    "price": "150000",
                    "availability": "https://schema.org/InStock"
                }
            },
            service: {
                "@context": "https://schema.org",
                "@type": "Service",
                "name": "Dịch vụ thi công chà ron Epoxy trọn gói",
                "provider": { "@type": "LocalBusiness", "name": "BASE Việt Nam" },
                "areaServed": "TP.HCM và các tỉnh lân cận",
                "description": "Thi công chà ron gạch chống thấm, chống nấm mốc chuyên nghiệp, bảo hành dài hạn."
            },
            article: {
                "@context": "https://schema.org",
                "@type": "Article",
                "headline": "Tiêu đề bài viết hướng dẫn / so sánh",
                "description": "Tóm tắt nội dung bài viết",
                "author": { "@type": "Organization", "name": "BASE Việt Nam" },
                "publisher": { "@type": "Organization", "name": "BASE Việt Nam" }
            },
            collection: {
                "@context": "https://schema.org",
                "@type": "CollectionPage",
                "name": "Danh mục sản phẩm / thương hiệu keo chà ron",
                "description": "Tổng hợp các dòng keo chà ron Epoxy chính hãng phân phối bởi BASE."
            },
            local_business: {
                "@context": "https://schema.org",
                "@type": "LocalBusiness",
                "name": "BASE - Vật Tư & Thi Công Ron Gạch Epoxy",
                "telephone": "+84909688810",
                "address": {
                    "@type": "PostalAddress",
                    "addressLocality": "TP.HCM",
                    "addressCountry": "VN"
                }
            },
            about: {
                "@context": "https://schema.org",
                "@type": "AboutPage",
                "name": "Giới thiệu BASE Việt Nam",
                "description": "Đơn vị cung cấp vật tư keo chà ron Epoxy chính hãng và đội thợ thi công chuyên nghiệp."
            },
            contact: {
                "@context": "https://schema.org",
                "@type": "ContactPage",
                "name": "Liên hệ & Nhận báo giá BASE",
                "description": "Liên hệ nhận báo giá vật tư và đặt lịch khảo sát thi công chà ron Epoxy miễn phí."
            },
            faq: {
                "@context": "https://schema.org",
                "@type": "FAQPage",
                "mainEntity": [
                    {
                        "@type": "Question",
                        "name": "Keo chà ron Epoxy có chống thấm 100% không?",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "Keo chà ron Epoxy 2 thành phần có cấu trúc liên kết kín, chống thấm nước và chống nấm mốc hiệu quả."
                        }
                    }
                ]
            }
        };
        var obj = templates[preset] || templates.article;
        ta.value = JSON.stringify(obj, null, 2);
        seoValidateJson(uid);
    };
}

if (typeof window.seoValidateJson !== 'function') {
    window.seoValidateJson = function(uid) {
        var ta = document.getElementById(uid + '_schema');
        var msg = document.getElementById(uid + '_schema_msg');
        if (!ta || !msg) return;
        var raw = ta.value.trim();
        if (raw === '') {
            msg.innerHTML = '<span class="text-muted">Ô Schema đang trống (sẽ dùng mặc định).</span>';
            return;
        }
        // Strip optional <script ...> wrapper to validate JSON body
        var cleaned = raw.replace(/^<script[^>]*>/i, '').replace(/<\/script>\s*$/i, '').trim();
        try {
            JSON.parse(cleaned);
            msg.innerHTML = '<span class="text-success font-weight-bold"><i class="fa fa-check"></i> Cú pháp JSON-LD hợp lệ!</span>';
        } catch (e) {
            msg.innerHTML = '<span class="text-danger font-weight-bold"><i class="fa fa-exclamation-triangle"></i> Lỗi cú pháp JSON: ' + e.message + '</span>';
        }
    };
}
</script>
