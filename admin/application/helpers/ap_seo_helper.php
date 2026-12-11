<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('admin_seo_table_name')) {
    function admin_seo_table_name()
    {
        return function_exists('Fget_ap_table') ? Fget_ap_table('tseo_meta') : 'base_tseo_meta';
    }
}

if (!function_exists('admin_get_seo_meta')) {
    function admin_get_seo_meta($entity_type, $entity_key)
    {
        $empty = array(
            'cseo_title'     => '',
            'cseo_desc'      => '',
            'cseo_robots'    => '',
            'cseo_canonical' => '',
            'cseo_schema'    => '',
        );
        $entity_type = trim((string)$entity_type);
        $entity_key  = trim((string)$entity_key);
        if ($entity_type === '' || $entity_key === '') {
            return $empty;
        }
        $CI =& get_instance();
        $CI->load->database();
        $table = admin_seo_table_name();
        $q = $CI->db->query(
            'SELECT cseo_title, cseo_desc, cseo_robots, cseo_canonical, cseo_schema FROM ' . $table
            . ' WHERE centity_type = ' . $CI->db->escape($entity_type)
            . ' AND centity_key = ' . $CI->db->escape($entity_key)
            . ' LIMIT 1'
        );
        if ($q && $q->num_rows() > 0) {
            $row = $q->row_array();
            return array_merge($empty, $row);
        }
        return $empty;
    }
}

if (!function_exists('admin_save_seo_meta')) {
    function admin_save_seo_meta($entity_type, $entity_key, $post = null)
    {
        $entity_type = trim((string)$entity_type);
        $entity_key  = trim((string)$entity_key);
        if ($entity_type === '' || $entity_key === '') {
            return false;
        }
        if ($post === null) {
            $post = $_POST;
        }
        if (!is_array($post) || !isset($post['seo_meta_submitted'])) {
            return false;
        }

        $title     = isset($post['txt_cseo_title']) ? trim((string)$post['txt_cseo_title']) : '';
        $desc      = isset($post['txt_cseo_desc']) ? trim((string)$post['txt_cseo_desc']) : '';
        $robots    = isset($post['txt_cseo_robots']) ? trim((string)$post['txt_cseo_robots']) : '';
        $canonical = isset($post['txt_cseo_canonical']) ? trim((string)$post['txt_cseo_canonical']) : '';
        $schema    = isset($post['txt_cseo_schema']) ? trim((string)$post['txt_cseo_schema']) : '';

        $allowed_robots = array('', 'INDEX, FOLLOW', 'NOINDEX, FOLLOW', 'NOINDEX, NOFOLLOW', 'INDEX, NOFOLLOW');
        if (!in_array($robots, $allowed_robots, true)) {
            $robots = '';
        }

        $CI =& get_instance();
        $CI->load->database();
        $table = admin_seo_table_name();

        $all_empty = ($title === '' && $desc === '' && $robots === '' && $canonical === '' && $schema === '');
        $exists = $CI->db->query(
            'SELECT nid FROM ' . $table
            . ' WHERE centity_type = ' . $CI->db->escape($entity_type)
            . ' AND centity_key = ' . $CI->db->escape($entity_key)
            . ' LIMIT 1'
        );

        if ($exists && $exists->num_rows() > 0) {
            $row = $exists->row_array();
            $CI->db->where('nid', $row['nid']);
            $CI->db->update($table, array(
                'cseo_title'     => $title,
                'cseo_desc'      => $desc,
                'cseo_robots'    => $robots,
                'cseo_canonical' => $canonical,
                'cseo_schema'    => $schema,
                'ddate02'        => date('Y-m-d H:i:s'),
            ));
            return true;
        } elseif (!$all_empty) {
            $CI->db->insert($table, array(
                'centity_type'   => $entity_type,
                'centity_key'    => $entity_key,
                'cseo_title'     => $title,
                'cseo_desc'      => $desc,
                'cseo_robots'    => $robots,
                'cseo_canonical' => $canonical,
                'cseo_schema'    => $schema,
                'ddate02'        => date('Y-m-d H:i:s'),
            ));
            return true;
        }
        return false;
    }
}

if (!function_exists('admin_get_static_seo_pages')) {
    function admin_get_static_seo_pages()
    {
        return array(
            'home' => array(
                'label'       => 'Trang Chủ',
                'url'         => '/',
                'preset'      => 'local_business',
                'entity_type' => 'page',
                'entity_key'  => 'home',
                'edit_url'    => 'index.php/do_config_listview',
                'desc'        => 'Trang chủ website (landing page chính)',
            ),
            'products' => array(
                'label'       => 'Trang Tất Cả Sản Phẩm',
                'url'         => '/san-pham',
                'preset'      => 'collection',
                'entity_type' => 'page',
                'entity_key'  => 'products',
                'edit_url'    => 'index.php/do_product_listview',
                'desc'        => 'Trang danh sách toàn bộ sản phẩm keo chà ron & dụng cụ',
            ),
            'services' => array(
                'label'       => 'Trang Dịch Vụ Thi Công',
                'url'         => '/dich-vu',
                'preset'      => 'service',
                'entity_type' => 'page',
                'entity_key'  => 'services',
                'edit_url'    => 'index.php/do_news_listview',
                'desc'        => 'Trang danh sách dịch vụ thi công chà ron trọn gói',
            ),
            'news_list' => array(
                'label'       => 'Trang Tin Tức & Kiến Thức',
                'url'         => '/tin-tuc',
                'preset'      => 'collection',
                'entity_type' => 'page',
                'entity_key'  => 'news_list',
                'edit_url'    => 'index.php/do_news_listview',
                'desc'        => 'Trang tổng hợp bài viết hướng dẫn, so sánh, kiến thức',
            ),
            'about' => array(
                'label'       => 'Trang Giới Thiệu',
                'url'         => '/gioi-thieu',
                'preset'      => 'about',
                'entity_type' => 'article',
                'entity_key'  => '1',
                'edit_url'    => 'index.php/do_article/f_edit/1',
                'desc'        => 'Đồng bộ trực tiếp với Quản Lý Bài Viết (ID=1) — sửa ở đây hoặc ở Quản Lý Bài Viết đều cập nhật chung 1 dữ liệu.',
            ),
            'contact' => array(
                'label'       => 'Trang Liên Hệ & Báo Giá',
                'url'         => '/lien-he',
                'preset'      => 'contact',
                'entity_type' => 'page',
                'entity_key'  => 'contact',
                'edit_url'    => 'index.php/do_config_listview',
                'desc'        => 'Trang liên hệ, form nhận báo giá & thông tin địa chỉ',
            ),
        );
    }
}

if (!function_exists('admin_get_seo_groups')) {
    function admin_get_seo_groups()
    {
        return array(
            'page'          => array('label' => 'Trang cố định',   'icon' => 'fa-globe'),
            'brand_product' => array('label' => 'Thương hiệu',     'icon' => 'fa-tag'),
            'cat_product'   => array('label' => 'Danh mục SP',     'icon' => 'fa-folder-open'),
            'area_product'  => array('label' => 'Khu vực',         'icon' => 'fa-map-marker'),
            'product'       => array('label' => 'Sản phẩm',        'icon' => 'fa-cube'),
            'service'       => array('label' => 'Dịch vụ',         'icon' => 'fa-wrench'),
            'news'          => array('label' => 'Tin tức',         'icon' => 'fa-newspaper-o'),
        );
    }
}

if (!function_exists('admin_get_seo_items_by_group')) {
    function admin_get_seo_items_by_group($group)
    {
        $CI =& get_instance();
        $CI->load->database();
        $tbl = function($name) {
            return function_exists('Fget_ap_table') ? Fget_ap_table($name) : ('base_' . $name);
        };

        $items = array();
        if ($group === 'page') {
            foreach (admin_get_static_seo_pages() as $k => $p) {
                $items[$k] = $p;
            }
        } elseif ($group === 'brand_product') {
            $q = $CI->db->order_by('cindex+0', 'ASC', false)->order_by('nid', 'ASC')->get($tbl('tbrand_products'));
            if ($q && $q->num_rows() > 0) {
                foreach ($q->result_array() as $r) {
                    $k = (string)$r['nid'];
                    $items[$k] = array(
                        'label'       => $r['cbrand_products'],
                        'url'         => '/san-pham/thuong-hieu/' . $r['ccode'],
                        'preset'      => 'collection',
                        'entity_type' => 'brand_product',
                        'entity_key'  => $k,
                        'edit_url'    => 'index.php/do_brand_product/f_edit/' . $k,
                        'desc'        => 'Đồng bộ trực tiếp với Quản Lý Thương Hiệu (ID=' . $k . ').',
                    );
                }
            }
        } elseif ($group === 'cat_product') {
            $q = $CI->db->order_by('cindex+0', 'ASC', false)->order_by('nid', 'ASC')->get($tbl('tcat_products'));
            if ($q && $q->num_rows() > 0) {
                foreach ($q->result_array() as $r) {
                    $k = (string)$r['nid'];
                    $items[$k] = array(
                        'label'       => $r['ccat_products'],
                        'url'         => '/san-pham/danh-muc/' . $r['ccode'],
                        'preset'      => 'collection',
                        'entity_type' => 'cat_product',
                        'entity_key'  => $k,
                        'edit_url'    => 'index.php/do_cat_product/f_edit/' . $k,
                        'desc'        => 'Đồng bộ trực tiếp với Nhóm Sản Phẩm (ID=' . $k . ').',
                    );
                }
            }
        } elseif ($group === 'area_product') {
            $q = $CI->db->where('ccode', 'product_area')->order_by('cindex+0', 'ASC', false)->order_by('nid', 'ASC')->get($tbl('tmodule'));
            if ($q && $q->num_rows() > 0) {
                foreach ($q->result_array() as $r) {
                    $k = (string)$r['nid'];
                    $slug = !empty($r['ctag']) ? $r['ctag'] : $k;
                    $items[$k] = array(
                        'label'       => $r['cmodule'],
                        'url'         => '/san-pham/khu-vuc/' . $slug,
                        'preset'      => 'collection',
                        'entity_type' => 'area_product',
                        'entity_key'  => $k,
                        'edit_url'    => 'index.php/do_module/f_edit/' . $k,
                        'desc'        => 'Đồng bộ trực tiếp với Quản Lý Module - product_area (ID=' . $k . ').',
                    );
                }
            }
        } elseif ($group === 'product') {
            $q = $CI->db->select('nid, cproducts, ccode')->order_by('cindex+0', 'ASC', false)->order_by('nid', 'DESC')->get($tbl('tproducts'));
            if ($q && $q->num_rows() > 0) {
                foreach ($q->result_array() as $r) {
                    $k = (string)$r['nid'];
                    $items[$k] = array(
                        'label'       => $r['cproducts'],
                        'url'         => '/san-pham/' . $r['ccode'],
                        'preset'      => 'product',
                        'entity_type' => 'product',
                        'entity_key'  => $k,
                        'edit_url'    => 'index.php/do_product/f_edit/' . $k,
                        'desc'        => 'Đồng bộ trực tiếp với Tab SEO & Schema trong Sản Phẩm (ID=' . $k . ').',
                    );
                }
            }
        } elseif ($group === 'service') {
            $q = $CI->db->select('nid, ctitle, ccode')->where('nid_cat_news', 2)->order_by('cindex+0', 'ASC', false)->order_by('nid', 'ASC')->get($tbl('tnews'));
            if ($q && $q->num_rows() > 0) {
                foreach ($q->result_array() as $r) {
                    $k = (string)$r['nid'];
                    $items[$k] = array(
                        'label'       => $r['ctitle'],
                        'url'         => '/dich-vu/' . $r['ccode'],
                        'preset'      => 'service',
                        'entity_type' => 'news',
                        'entity_key'  => $k,
                        'edit_url'    => 'index.php/do_news/f_edit/' . $k,
                        'desc'        => 'Đồng bộ trực tiếp với Quản Lý Tin Tức - Dịch Vụ (ID=' . $k . ').',
                    );
                }
            }
        } elseif ($group === 'news') {
            $q = $CI->db->select('nid, ctitle, ccode')->where_not_in('nid_cat_news', array(2, 3, 4, 5))->order_by('ddate01', 'DESC')->order_by('nid', 'DESC')->get($tbl('tnews'));
            if ($q && $q->num_rows() > 0) {
                foreach ($q->result_array() as $r) {
                    $k = (string)$r['nid'];
                    $items[$k] = array(
                        'label'       => $r['ctitle'],
                        'url'         => '/tin-tuc/' . $r['ccode'],
                        'preset'      => 'article',
                        'entity_type' => 'news',
                        'entity_key'  => $k,
                        'edit_url'    => 'index.php/do_news/f_edit/' . $k,
                        'desc'        => 'Đồng bộ trực tiếp với Quản Lý Tin Tức (ID=' . $k . ').',
                    );
                }
            }
        }

        // Nạp trạng thái SEO của tất cả item trong 1 query duy nhất
        $seo_table = admin_seo_table_name();
        $meta_map = array();
        $mq = $CI->db->query('SELECT centity_type, centity_key, cseo_title, cseo_desc, cseo_robots, cseo_canonical, cseo_schema FROM ' . $seo_table);
        if ($mq && $mq->num_rows() > 0) {
            foreach ($mq->result_array() as $mr) {
                $meta_map[$mr['centity_type'] . ':' . $mr['centity_key']] = $mr;
            }
        }

        $empty = array('cseo_title' => '', 'cseo_desc' => '', 'cseo_robots' => '', 'cseo_canonical' => '', 'cseo_schema' => '');
        foreach ($items as $k => $it) {
            $mk = $it['entity_type'] . ':' . $it['entity_key'];
            $items[$k]['seo_meta'] = isset($meta_map[$mk]) ? array_merge($empty, $meta_map[$mk]) : $empty;
        }

        return $items;
    }
}
