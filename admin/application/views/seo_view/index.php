<?php
$this->load->view('header');
$this->load->view('header_end');
$this->load->view('modules/mod_header');
$site_root = str_replace('admin/', '', base_url());
?>

<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left" style="width:100%;">
                <h3><i class="fa fa-search"></i> QUẢN LÝ SEO META TAGS &amp; SCHEMA TẬP TRUNG TOÀN WEBSITE</h3>
                <p class="text-muted mb-2" style="font-size:13px;">
                    Mọi thay đổi tại đây đều <strong>đồng bộ 1-1</strong> với màn hình Sửa của từng Sản phẩm, Thương hiệu, Danh mục, Khu vực, Dịch vụ, Tin tức và Bài viết (chỉ dùng chung 1 bản ghi duy nhất, không trùng lặp).
                </p>
            </div>
        </div>
        <div class="clearfix"></div>

        <?php if (!empty($saved_msg)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($saved_msg, ENT_QUOTES, 'UTF-8'); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
        <?php endif; ?>

        <!-- Thanh Tab Nhóm Trang -->
        <ul class="nav nav-tabs bar_tabs mb-3" role="tablist">
            <?php foreach ($groups as $g_key => $g_info):
                $is_g_active = ($g_key === $active_group);
            ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo $is_g_active ? 'active font-weight-bold' : ''; ?>"
                       href="<?php echo base_url('index.php/do_seo/index/' . $g_key); ?>">
                        <i class="fa <?php echo htmlspecialchars($g_info['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i>
                        <?php echo htmlspecialchars($g_info['label'], ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="row">
            <!-- Cột trái: Danh sách trang thuộc nhóm đang chọn -->
            <div class="col-md-4 col-sm-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>
                            <?php echo htmlspecialchars($groups[$active_group]['label'], ENT_QUOTES, 'UTF-8'); ?>
                            <span class="badge badge-secondary ml-1"><?php echo count($items); ?></span>
                        </h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content p-0">
                        <?php if (count($items) > 6): ?>
                            <div class="p-2 border-bottom bg-light">
                                <input type="text" id="seo-item-filter" class="form-control form-control-sm" placeholder="Lọc nhanh theo tên hoặc URL...">
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($items)): ?>
                            <div class="list-group list-group-flush" id="seo-items-list" style="max-height: 620px; overflow-y: auto;">
                                <?php foreach ($items as $k => $info):
                                    $m = isset($info['seo_meta']) ? $info['seo_meta'] : array();
                                    $has_cfg = (!empty($m['cseo_title']) || !empty($m['cseo_desc']) || !empty($m['cseo_robots']) || !empty($m['cseo_canonical']) || !empty($m['cseo_schema']));
                                    $is_noindex = (!empty($m['cseo_robots']) && stripos($m['cseo_robots'], 'NOINDEX') !== false);
                                    $is_active = ((string)$k === (string)$active_key);
                                ?>
                                    <a href="<?php echo base_url('index.php/do_seo/index/' . $active_group . '/' . $k); ?>"
                                       class="list-group-item list-group-item-action js-seo-item <?php echo $is_active ? 'active' : ''; ?>"
                                       data-search="<?php echo htmlspecialchars(mb_strtolower($info['label'] . ' ' . $info['url'], 'UTF-8'), ENT_QUOTES, 'UTF-8'); ?>">
                                        <div class="d-flex justify-content-between align-items-start" style="gap:6px;">
                                            <strong style="font-size:13px;line-height:1.35;"><?php echo htmlspecialchars($info['label'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                            <?php if ($is_noindex): ?>
                                                <span class="badge badge-danger flex-shrink-0">NOINDEX</span>
                                            <?php elseif ($has_cfg): ?>
                                                <span class="badge flex-shrink-0 <?php echo $is_active ? 'badge-light' : 'badge-success'; ?>">Đã cấu hình</span>
                                            <?php else: ?>
                                                <span class="badge flex-shrink-0 <?php echo $is_active ? 'badge-light' : 'badge-secondary'; ?>">Mặc định</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="small mt-1 text-truncate" style="opacity:0.85;">
                                            <code><?php echo htmlspecialchars($info['url'], ENT_QUOTES, 'UTF-8'); ?></code>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="p-4 text-center text-muted">Chưa có trang nào trong nhóm này.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Cột phải: Form chỉnh sửa SEO & Schema cho trang đang chọn -->
            <div class="col-md-8 col-sm-12">
                <?php if ($active_item !== null): ?>
                    <div class="x_panel">
                        <div class="x_title d-flex justify-content-between align-items-center flex-wrap" style="gap:8px;">
                            <div>
                                <h2 class="mb-0" style="float:none;">
                                    <span class="text-primary"><?php echo htmlspecialchars($active_item['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </h2>
                                <div class="small mt-1">
                                    URL: <code><?php echo htmlspecialchars($active_item['url'], ENT_QUOTES, 'UTF-8'); ?></code>
                                    <span class="text-muted ml-2">(Khóa đồng bộ: <code><?php echo htmlspecialchars($active_item['entity_type'] . ':' . $active_item['entity_key'], ENT_QUOTES, 'UTF-8'); ?></code>)</span>
                                </div>
                            </div>
                            <div class="d-flex" style="gap:6px;">
                                <?php if (!empty($active_item['edit_url'])): ?>
                                    <a href="<?php echo base_url($active_item['edit_url']); ?>" class="btn btn-sm btn-outline-secondary mb-0">
                                        <i class="fa fa-pencil"></i> Sửa nội dung gốc
                                    </a>
                                <?php endif; ?>
                                <a href="<?php echo rtrim($site_root, '/') . $active_item['url']; ?>" target="_blank" class="btn btn-sm btn-outline-primary mb-0">
                                    <i class="fa fa-external-link"></i> Mở trang thực tế
                                </a>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <form method="post" action="<?php echo base_url('index.php/do_seo/index/' . $active_group . '/' . $active_key); ?>">
                                <?php
                                    $this->load->view('modules/mod_seo_box', array(
                                        'seo_meta'          => $seo_meta,
                                        'seo_schema_preset' => $active_item['preset'],
                                        'seo_box_id'        => $active_group . '_' . $active_key,
                                        'seo_box_note'      => htmlspecialchars($active_item['desc'], ENT_QUOTES, 'UTF-8'),
                                    ));
                                ?>
                                <div class="form-group row">
                                    <div class="col-md-10 offset-md-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa fa-save"></i> Lưu cấu hình SEO
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="x_panel">
                        <div class="x_content text-center text-muted py-5">
                            Chọn một trang ở cột bên trái để chỉnh sửa SEO Meta Tags &amp; Schema JSON-LD.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var inp = document.getElementById('seo-item-filter');
    if (inp) {
        inp.addEventListener('input', function() {
            var q = inp.value.trim().toLowerCase();
            document.querySelectorAll('#seo-items-list .js-seo-item').forEach(function(el) {
                var hay = el.getAttribute('data-search') || '';
                el.style.display = (q === '' || hay.indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }
})();
</script>

<?php $this->load->view('modules/mod_footer'); ?>
<?php $this->load->view('footer'); ?>
