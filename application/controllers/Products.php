<?php
class Products extends CI_Controller
{
    var $event = '';
    var $obj_products = '';
    var $ccode_province = '';
    var $ccode_sec = '';
    var $ccode_cat = '';
    var $ccode_brand = '';
    var $ccode_area = '';
    var $title = '';
    var $tags = '';
    var $description = '';
    var $ncurr_page = 1;
    var $nrow_per_page = 12;
    var $ntotal_page = 1;
    var $ntotal_row = 0;
    var $type_view = '';
    var $type_sort = '';
    var $langsite = '';
    var $view_folder = '';
    var $sort_price = '';

    function __construct()
    {
        parent::__construct();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->load->database();
        $this->load->helper('ap_function');
        $this->load->helper('ap_object');
        $this->load->helper('ap_html');
        $this->load->helper('ap_view_helper');
        $this->load->helper('ap_db');
        $this->load->helper('ap_module');
    }

    function index()
    {
        $this->set_page_all(1);
    }

    function page($page = 1)
    {
        $this->set_page_all($page);
    }

    function set_page($type_view, $type_sort, $page = 1)
    {
        $this->type_view = $type_view;
        $this->type_sort = $type_sort;
        $this->set_page_all($page);
    }

    function set_page_all($page = 1)
    {
        $brand_q = trim((string) $this->input->get('brand', true));
        if ($brand_q !== '' && $this->input->get('cat', true) === null && $this->input->get('area', true) === null && $this->input->get('q', true) === null) {
            redirect(base_url('san-pham/thuong-hieu/' . $brand_q));
            return;
        }
        $this->event = 'all';
        $this->ncurr_page = max(1, (int) $page);
        $this->do_process();
    }

    function set_page_brand($ccode_brand, $page = 1)
    {
        $this->ccode_brand = trim((string) $ccode_brand);
        $this->ncurr_page  = max(1, (int) $page);
        $this->event       = 'list_brand';
        $this->do_process();
    }

    function set_page_area($ccode_area, $page = 1)
    {
        $this->ccode_area = trim((string) $ccode_area);
        $this->ncurr_page = max(1, (int) $page);
        $this->event      = 'list_area';
        $this->do_process();
    }

    function set_page_cat($ccode_cat, $page = 1)
    {
        $this->ccode_cat  = trim((string) $ccode_cat);
        $this->ncurr_page = max(1, (int) $page);
        $this->event      = 'list_cat';
        $this->do_process();
    }

    function set_page_sec($ccode_sec, $page = 1)
    {
        $this->ccode_sec  = trim((string) $ccode_sec);
        $this->ncurr_page = max(1, (int) $page);
        $this->event      = 'list_sec';
        $this->do_process();
    }

    function set_page_cat_service($ccode_cat, $page = 1)
    {
        $this->set_page_cat($ccode_cat, $page);
    }

    private function slugify_area($str)
    {
        $s = trim((string) $str);
        if ($s === '') return '';
        if (function_exists('khongdau')) {
            $s = khongdau($s);
        }
        $s = strtolower($s);
        $s = preg_replace('/[^a-z0-9]+/', '-', $s);
        return trim($s, '-');
    }

    private function extract_product_areas($prod)
    {
        $areas = [];
        if (!empty($prod['cproduct_areas'])) {
            $raw = explode(',', (string) $prod['cproduct_areas']);
            foreach ($raw as $r) {
                $slug = $this->slugify_area($r);
                if ($slug !== '') {
                    $areas[] = $slug;
                }
            }
        }
        // Fallback nếu chưa gán thủ công trong CMS: nhận diện từ nội dung mô tả / tên SP
        if (empty($areas)) {
            $haystack = mb_strtolower(
                (string) ($prod['cproducts'] ?? '') . ' ' .
                (string) ($prod['cdescription'] ?? '') . ' ' .
                (string) ($prod['ctag'] ?? '') . ' ' .
                (string) ($prod['ckeyword'] ?? ''),
                'UTF-8'
            );
            if (strpos($haystack, 'ngoài trời') !== false || strpos($haystack, 'sân thượng') !== false || strpos($haystack, 'ban công') !== false || strpos($haystack, 'hồ bơi') !== false || strpos($haystack, 'uv') !== false) {
                $areas[] = 'ngoai-troi';
            }
            if (strpos($haystack, 'trong nhà') !== false || strpos($haystack, 'phòng khách') !== false || strpos($haystack, 'nhà tắm') !== false || strpos($haystack, 'nhà vệ sinh') !== false || strpos($haystack, 'bếp') !== false || strpos($haystack, 'epoxy') !== false) {
                $areas[] = 'trong-nha';
            }
        }
        return array_values(array_unique($areas));
    }

    private function do_process()
    {
        $page_q = (int) $this->input->get('page');
        if ($page_q >= 1) {
            $this->ncurr_page = $page_q;
        }
        $tbl_products = Fget_ap_table('tproducts');
        $tbl_cats     = Fget_ap_table('tcat_products');
        $tbl_brands   = Fget_ap_table('tbrand_products');
        $tbl_modules  = Fget_ap_table('tmodule');
        $tbl_config   = Fget_ap_table('tconfig');
        $tbl_news     = Fget_ap_table('tnews');

        // 1. Lấy cấu hình site
        $site_configs = [];
        $q_cfg = $this->db->where('nstatus', 1)->get($tbl_config);
        if ($q_cfg && $q_cfg->num_rows() > 0) {
            foreach ($q_cfg->result_array() as $row) {
                if (!empty($row['ccode'])) {
                    $site_configs[$row['ccode']] = $row['cvalue'];
                }
            }
        }

        // 2. Lấy Danh mục, Thương hiệu, Khu vực sử dụng (tất cả động từ CMS)
        $q_cats = $this->db->where('nstatus', 1)->order_by('cindex+0', 'ASC', false)->order_by('nid', 'ASC')->get($tbl_cats);
        $all_cats = ($q_cats && $q_cats->num_rows() > 0) ? $q_cats->result_array() : [];

        $q_brands = $this->db->where('nstatus', 1)->order_by('cindex+0', 'ASC', false)->order_by('nid', 'ASC')->get($tbl_brands);
        $all_brands = ($q_brands && $q_brands->num_rows() > 0) ? $q_brands->result_array() : [];

        $q_areas = $this->db->where('ccode', 'product_area')->where('nstatus', 1)->order_by('cindex+0', 'ASC', false)->order_by('nid', 'ASC')->get($tbl_modules);
        $all_areas = [];
        if ($q_areas && $q_areas->num_rows() > 0) {
            foreach ($q_areas->result_array() as $ar) {
                $a_slug = !empty($ar['ctag']) ? $this->slugify_area($ar['ctag']) : $this->slugify_area($ar['cmodule']);
                if ($a_slug !== '') {
                    $all_areas[] = [
                        'nid'   => (int) $ar['nid'],
                        'ccode' => $a_slug,
                        'cname' => trim((string) $ar['cmodule']),
                        'cnote' => trim((string) ($ar['cnote'] ?? '')),
                    ];
                }
            }
        }
        if (empty($all_areas)) {
            $all_areas = [
                ['nid' => 1, 'ccode' => 'trong-nha',  'cname' => 'Trong nhà',  'cnote' => 'Các dòng keo chà ron Epoxy và vật tư chuyên dụng cho nội thất, phòng khách, nhà tắm và bếp.'],
                ['nid' => 2, 'ccode' => 'ngoai-troi', 'cname' => 'Ngoài trời', 'cnote' => 'Các dòng keo chà ron kháng tia UV, chịu nắng mưa khắc nghiệt cho ban công, sân thượng và hồ bơi.'],
            ];
        }

        // Index nhanh theo slug / id
        $cat_by_slug   = [];
        $cat_by_id     = [];
        foreach ($all_cats as $c) {
            $cat_by_slug[$c['ccode']] = $c;
            $cat_by_id[(int) $c['nid']] = $c;
        }
        $brand_by_slug = [];
        $brand_by_id   = [];
        foreach ($all_brands as $b) {
            $brand_by_slug[$b['ccode']] = $b;
            $brand_by_id[(int) $b['nid']] = $b;
        }
        $area_by_slug = [];
        foreach ($all_areas as $a) {
            $area_by_slug[$a['ccode']] = $a;
        }

        // 3. Lấy toàn bộ sản phẩm đang hoạt động kèm tên danh mục & thương hiệu
        $this->db->select('p.*, c.ccat_products AS cat_name, c.ccode AS cat_slug, b.cbrand_products AS brand_name, b.ccode AS brand_slug');
        $this->db->from($tbl_products . ' AS p');
        $this->db->join($tbl_cats . ' AS c', 'c.nid = p.nid_cat_products', 'left');
        $this->db->join($tbl_brands . ' AS b', 'b.nid = p.nid_brand_products', 'left');
        $this->db->where('p.nstatus', 1);
        $this->db->order_by('p.cindex+0', 'ASC', false);
        $this->db->order_by('p.nid', 'DESC');
        $q_all = $this->db->get();
        $raw_products = ($q_all && $q_all->num_rows() > 0) ? $q_all->result_array() : [];

        // Chuẩn hóa trường phụ (areas, brand fallback từ tên sản phẩm nếu chưa gán)
        $all_products = [];
        foreach ($raw_products as $p) {
            $p['area_slugs'] = $this->extract_product_areas($p);
            if (empty($p['brand_slug']) && !empty($all_brands)) {
                $p_lower = mb_strtolower((string) $p['cproducts'], 'UTF-8');
                foreach ($all_brands as $b) {
                    $bn = mb_strtolower(trim((string) $b['cbrand_products']), 'UTF-8');
                    if ($bn !== '' && strpos($p_lower, $bn) !== false) {
                        $p['brand_slug'] = $b['ccode'];
                        $p['brand_name'] = $b['cbrand_products'];
                        $p['nid_brand_products'] = (int) $b['nid'];
                        break;
                    }
                }
            }
            $all_products[] = $p;
        }

        // 4. Xác định các filter đang kích hoạt (từ URL route + query string)
        $active_cat   = ($this->event === 'list_cat') ? $this->ccode_cat : trim((string) $this->input->get('cat', true));
        $active_brand = ($this->event === 'list_brand') ? $this->ccode_brand : trim((string) $this->input->get('brand', true));
        $active_area  = ($this->event === 'list_area') ? $this->ccode_area : trim((string) $this->input->get('area', true));
        $active_sec   = ($this->event === 'list_sec') ? $this->ccode_sec : '';
        $search_q     = trim((string) $this->input->get('q', true));
        $sort_by      = trim((string) $this->input->get('sort', true));
        if (!in_array($sort_by, ['popular', 'price_asc', 'price_desc', 'newest'], true)) {
            $sort_by = 'popular';
        }

        $obj_cat   = ($active_cat !== '' && isset($cat_by_slug[$active_cat])) ? $cat_by_slug[$active_cat] : null;
        $obj_brand = ($active_brand !== '' && isset($brand_by_slug[$active_brand])) ? $brand_by_slug[$active_brand] : null;
        $obj_area  = ($active_area !== '' && isset($area_by_slug[$active_area])) ? $area_by_slug[$active_area] : null;
        $obj_sec   = ($active_sec !== '' && function_exists('get_product_sec_byid')) ? get_product_sec_byid($active_sec) : null;

        // Hàm kiểm tra khớp điều kiện lọc (cho phép bỏ qua 1 chiều để đếm facet chính xác)
        $q_lower = mb_strtolower($search_q, 'UTF-8');
        $match_product = function ($p, $skip = '') use ($q_lower, $active_cat, $active_brand, $active_area, $obj_sec) {
            if ($q_lower !== '') {
                $hay = mb_strtolower(
                    (string) ($p['cproducts'] ?? '') . ' ' .
                    (string) ($p['brand_name'] ?? '') . ' ' .
                    (string) ($p['cat_name'] ?? '') . ' ' .
                    (string) ($p['cdescription'] ?? '') . ' ' .
                    (string) ($p['ctag'] ?? '') . ' ' .
                    (string) ($p['ccode_product'] ?? ''),
                    'UTF-8'
                );
                if (strpos($hay, $q_lower) === false) {
                    return false;
                }
            }
            if ($skip !== 'cat' && $active_cat !== '') {
                if (($p['cat_slug'] ?? '') !== $active_cat) {
                    return false;
                }
            }
            if ($skip !== 'brand' && $active_brand !== '') {
                if (($p['brand_slug'] ?? '') !== $active_brand) {
                    return false;
                }
            }
            if ($skip !== 'area' && $active_area !== '') {
                if (!in_array($active_area, $p['area_slugs'], true)) {
                    return false;
                }
            }
            if (!empty($obj_sec['nid'])) {
                if ((int) ($p['nid_material_products'] ?? 0) !== (int) $obj_sec['nid']) {
                    return false;
                }
            }
            return true;
        };

        // 5. Đếm số lượng cho từng Danh mục / Thương hiệu / Khu vực
        $cat_counts = [];
        foreach ($all_cats as $c) {
            $cnt = 0;
            foreach ($all_products as $p) {
                if (($p['cat_slug'] ?? '') === $c['ccode'] && $match_product($p, 'cat')) {
                    $cnt++;
                }
            }
            $cat_counts[$c['ccode']] = $cnt;
        }

        $brand_counts = [];
        $brand_all_count = 0;
        foreach ($all_products as $p) {
            if ($match_product($p, 'brand')) {
                $brand_all_count++;
            }
        }
        foreach ($all_brands as $b) {
            $cnt = 0;
            foreach ($all_products as $p) {
                if (($p['brand_slug'] ?? '') === $b['ccode'] && $match_product($p, 'brand')) {
                    $cnt++;
                }
            }
            $brand_counts[$b['ccode']] = $cnt;
        }

        $area_counts = [];
        foreach ($all_areas as $a) {
            $cnt = 0;
            foreach ($all_products as $p) {
                if (in_array($a['ccode'], $p['area_slugs'], true) && $match_product($p, 'area')) {
                    $cnt++;
                }
            }
            $area_counts[$a['ccode']] = $cnt;
        }

        // 6. Lọc & Sắp xếp danh sách kết quả
        $filtered = [];
        foreach ($all_products as $p) {
            if ($match_product($p, '')) {
                $filtered[] = $p;
            }
        }

        if ($sort_by === 'price_asc') {
            usort($filtered, function ($a, $b) {
                $pa = ((float)$a['fprice_sale'] > 0) ? (float)$a['fprice_sale'] : ((float)$a['fprice'] > 0 ? (float)$a['fprice'] : 999999999);
                $pb = ((float)$b['fprice_sale'] > 0) ? (float)$b['fprice_sale'] : ((float)$b['fprice'] > 0 ? (float)$b['fprice'] : 999999999);
                return $pa <=> $pb;
            });
        } elseif ($sort_by === 'price_desc') {
            usort($filtered, function ($a, $b) {
                $pa = ((float)$a['fprice_sale'] > 0) ? (float)$a['fprice_sale'] : (float)$a['fprice'];
                $pb = ((float)$b['fprice_sale'] > 0) ? (float)$b['fprice_sale'] : (float)$b['fprice'];
                return $pb <=> $pa;
            });
        } elseif ($sort_by === 'newest') {
            usort($filtered, function ($a, $b) {
                return (int)$b['nid'] <=> (int)$a['nid'];
            });
        }

        // 7. Phân trang
        $this->ntotal_row  = count($filtered);
        $this->ntotal_page = max(1, (int) ceil($this->ntotal_row / $this->nrow_per_page));
        if ($this->ncurr_page > $this->ntotal_page) {
            $this->ncurr_page = $this->ntotal_page;
        }
        $offset = ($this->ncurr_page - 1) * $this->nrow_per_page;
        $paged_products = array_slice($filtered, $offset, $this->nrow_per_page);

        // 8. Lấy 4 Box USP (ccode = 'product_trust')
        $q_trust = $this->db->where('ccode', 'product_trust')->where('nstatus', 1)->order_by('cindex+0', 'ASC', false)->limit(4)->get($tbl_modules);
        $product_trust_items = ($q_trust && $q_trust->num_rows() > 0) ? $q_trust->result_array() : [];

        // 9. Lấy 3 bài viết hướng dẫn / so sánh liên quan (pick thủ công qua config hoặc auto related theo tag)
        $guide_news = [];
        $picked_ids_raw = isset($site_configs['prod_list_guide_news_ids']) ? trim((string) $site_configs['prod_list_guide_news_ids']) : '';
        if ($picked_ids_raw !== '') {
            $picked_ids = array_values(array_filter(array_map('intval', explode(',', $picked_ids_raw))));
            if (!empty($picked_ids)) {
                $q_pick = $this->db->where('nstatus', 1)->where_in('nid', $picked_ids)->get($tbl_news);
                if ($q_pick && $q_pick->num_rows() > 0) {
                    $by_id = [];
                    foreach ($q_pick->result_array() as $nr) {
                        $by_id[(int)$nr['nid']] = $nr;
                    }
                    foreach ($picked_ids as $pid) {
                        if (isset($by_id[$pid])) {
                            $guide_news[] = $by_id[$pid];
                        }
                    }
                }
            }
        }
        if (empty($guide_news)) {
            $q_news_all = $this->db->where('nid_cat_news', 1)->where('nstatus', 1)->order_by('cindex+0', 'ASC', false)->order_by('nid', 'DESC')->limit(15)->get($tbl_news);
            $cand_news = ($q_news_all && $q_news_all->num_rows() > 0) ? $q_news_all->result_array() : [];

            // Ưu tiên bài khớp tag của brand / cat / area đang xem
            $match_kw = [];
            if (!empty($obj_brand['cbrand_products'])) $match_kw[] = mb_strtolower($obj_brand['cbrand_products'], 'UTF-8');
            if (!empty($obj_cat['ccat_products']))     $match_kw[] = mb_strtolower($obj_cat['ccat_products'], 'UTF-8');
            if (!empty($obj_cat['ctag']))              $match_kw[] = mb_strtolower($obj_cat['ctag'], 'UTF-8');
            if (!empty($obj_area['cname']))            $match_kw[] = mb_strtolower($obj_area['cname'], 'UTF-8');

            $scored = [];
            foreach ($cand_news as $cn) {
                $score = 0;
                $ntext = mb_strtolower((string)($cn['ctitle'] ?? '') . ' ' . (string)($cn['ctag'] ?? '') . ' ' . (string)($cn['cshort_content'] ?? ''), 'UTF-8');
                foreach ($match_kw as $kw) {
                    if ($kw !== '' && strpos($ntext, $kw) !== false) {
                        $score += 2;
                    }
                }
                $scored[] = ['score' => $score, 'row' => $cn];
            }
            usort($scored, function ($a, $b) {
                return $b['score'] <=> $a['score'];
            });
            foreach (array_slice($scored, 0, 3) as $sc) {
                $guide_news[] = $sc['row'];
            }
        }

        // 10. Tiêu đề Hero, Meta SEO, Base URL phân trang
        $hero_title = !empty($site_configs['prod_list_hero_title']) ? $site_configs['prod_list_hero_title'] : 'Tất Cả Sản Phẩm';
        $hero_desc  = !empty($site_configs['prod_list_hero_desc']) ? $site_configs['prod_list_hero_desc'] : 'Keo chà ron epoxy chính hãng, keo dán, súng bắn keo, dụng cụ và máy cắt ron.';
        $base_page_url = base_url('san-pham');
        $meta_title = 'Tất Cả Sản Phẩm - Keo Chà Ron & Dụng Cụ Thi Công BASE';
        $meta_desc  = 'Danh mục toàn bộ các dòng keo chà ron Epoxy 2 thành phần, súng bắn keo, vòi trộn xoắn và phụ kiện thi công ron gạch chính hãng BASE.';
        $meta_tags  = 'keo cha ron, keo cha ron epoxy, dung cu cha ron, vat tu ron gach, base';
        $seo_box_title   = !empty($site_configs['prod_list_seo_title']) ? $site_configs['prod_list_seo_title'] : 'Keo chà ron epoxy 2 thành phần & dụng cụ thi công ron chính hãng';
        $seo_box_content = !empty($site_configs['prod_list_seo_content']) ? $site_configs['prod_list_seo_content'] : '';

        if ($this->event === 'list_brand') {
            $b_name = !empty($obj_brand['cbrand_products']) ? $obj_brand['cbrand_products'] : strtoupper($this->ccode_brand);
            $hero_title = 'Sản Phẩm Thương Hiệu ' . $b_name;
            $hero_desc  = !empty($obj_brand['cnote']) ? strip_tags($obj_brand['cnote']) : ('Các dòng keo chà ron và vật tư chính hãng ' . $b_name . ' phân phối bởi BASE, đầy đủ CO/CQ.');
            $meta_title = 'Keo Chà Ron & Vật Tư Thương Hiệu ' . $b_name . ' Chính Hãng - BASE';
            $meta_desc  = $hero_desc;
            $meta_tags  = !empty($obj_brand['ctag']) ? $obj_brand['ctag'] : ($b_name . ', keo cha ron ' . $b_name . ', base');
            $base_page_url = base_url('san-pham/thuong-hieu/' . $this->ccode_brand);
            if (!empty($obj_brand['cnote'])) {
                $seo_box_title = 'Về thương hiệu ' . $b_name . ' tại BASE';
                $seo_box_content = '<p>' . nl2br(htmlspecialchars(strip_tags($obj_brand['cnote']))) . '</p>';
            }
        } elseif ($this->event === 'list_area') {
            $a_name = !empty($obj_area['cname']) ? $obj_area['cname'] : ucwords(str_replace('-', ' ', $this->ccode_area));
            $hero_title = 'Sản Phẩm Khu Vực: ' . $a_name;
            $hero_desc  = !empty($obj_area['cnote']) ? strip_tags($obj_area['cnote']) : ('Các dòng keo chà ron Epoxy và vật tư phù hợp thi công cho khu vực ' . $a_name . '.');
            $meta_title = 'Keo Chà Ron ' . $a_name . ' Chính Hãng - BASE';
            $meta_desc  = $hero_desc;
            $meta_tags  = 'keo cha ron ' . $a_name . ', keo epoxy ' . $a_name . ', base';
            $base_page_url = base_url('san-pham/khu-vuc/' . $this->ccode_area);
            if (!empty($obj_area['cnote'])) {
                $seo_box_title = 'Chọn keo chà ron cho khu vực ' . $a_name;
                $seo_box_content = '<p>' . nl2br(htmlspecialchars(strip_tags($obj_area['cnote']))) . '</p>';
            }
        } elseif ($this->event === 'list_cat') {
            if (empty($obj_cat)) {
                // Kiểm tra fallback nếu slug thuộc tmaterial_products cũ
                $sec_fallback = function_exists('get_product_sec_byid') ? get_product_sec_byid($this->ccode_cat) : null;
                if (!empty($sec_fallback)) {
                    $this->set_page_sec($this->ccode_cat, $this->ncurr_page);
                    return;
                }
            }
            $c_name = !empty($obj_cat['ccat_products']) ? $obj_cat['ccat_products'] : ucwords(str_replace('-', ' ', $this->ccode_cat));
            $hero_title = $c_name;
            $hero_desc  = !empty($obj_cat['cnote']) ? strip_tags($obj_cat['cnote']) : ('Danh sách ' . $c_name . ' chính hãng do BASE phân phối toàn quốc.');
            $meta_title = $c_name . ' Chính Hãng - BASE';
            $meta_desc  = $hero_desc;
            $meta_tags  = !empty($obj_cat['ctag']) ? $obj_cat['ctag'] : ($c_name . ', base');
            $base_page_url = base_url('san-pham/danh-muc/' . $this->ccode_cat);
            if (!empty($obj_cat['cnote'])) {
                $seo_box_title = $c_name . ' chính hãng tại BASE';
                $seo_box_content = $obj_cat['cnote'];
            }
        } elseif ($this->event === 'list_sec' && !empty($obj_sec)) {
            $s_name = $obj_sec['cmaterial_products'];
            $hero_title = $s_name;
            $hero_desc  = !empty($obj_sec['cnote']) ? strip_tags($obj_sec['cnote']) : ('Nhóm sản phẩm ' . $s_name . ' chính hãng tại BASE.');
            $meta_title = $s_name . ' - BASE';
            $meta_desc  = $hero_desc;
            $meta_tags  = !empty($obj_sec['ctag']) ? $obj_sec['ctag'] : ($s_name . ', base');
            $base_page_url = base_url('phan-loai/' . $this->ccode_sec);
        }

        // Lưu back_url
        $protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? "https://" : "http://";
        $_SESSION['back_url'] = $protocol . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '');

        $data = [
            'title'               => $meta_title,
            'description'         => $meta_desc,
            'tags'                => $meta_tags,
            'menu_top'            => 'products',
            'g_ishome'            => 0,
            'event_mode'          => $this->event,
            'hero_title'          => $hero_title,
            'hero_desc'           => $hero_desc,
            'seo_box_title'       => $seo_box_title,
            'seo_box_content'     => $seo_box_content,
            'base_page_url'       => $base_page_url,
            'canonical_base_url'  => $base_page_url,
            'list_products'       => $paged_products,
            'total_row'           => $this->ntotal_row,
            'total_all_products'  => count($all_products),
            'ncurr_page'          => $this->ncurr_page,
            'nrow_per_page'       => $this->nrow_per_page,
            'ntotal_page'         => $this->ntotal_page,
            'all_cats'            => $all_cats,
            'all_brands'          => $all_brands,
            'all_areas'           => $all_areas,
            'cat_counts'          => $cat_counts,
            'brand_counts'        => $brand_counts,
            'brand_all_count'     => $brand_all_count,
            'area_counts'         => $area_counts,
            'active_cat'          => $active_cat,
            'active_brand'        => $active_brand,
            'active_area'         => $active_area,
            'obj_cat'             => $obj_cat,
            'obj_brand'           => $obj_brand,
            'obj_area'            => $obj_area,
            'obj_sec'             => $obj_sec,
            'search_q'            => $search_q,
            'sort_by'             => $sort_by,
            'product_trust_items' => $product_trust_items,
            'guide_news'          => $guide_news,
            'site_configs'        => $site_configs,
        ];

        if ($this->event === 'list_brand' && !empty($obj_brand['nid'])) {
            apply_page_seo_meta($data, 'brand_product', (string)$obj_brand['nid']);
        } elseif ($this->event === 'list_cat' && !empty($obj_cat['nid'])) {
            apply_page_seo_meta($data, 'cat_product', (string)$obj_cat['nid']);
        } elseif ($this->event === 'list_area' && !empty($obj_area['nid'])) {
            apply_page_seo_meta($data, 'area_product', (string)$obj_area['nid']);
        } else {
            apply_page_seo_meta($data, 'page', 'products');
        }

        $this->load->view('products', $data);
    }
}
