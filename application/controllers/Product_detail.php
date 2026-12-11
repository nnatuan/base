<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Product_detail extends CI_Controller
{
    var $m_nid = '';
    var $langsite = '';

    function __construct()
    {
        parent::__construct();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->load->database();
        $this->load->helper('ap_db');
        $this->load->helper('ap_object');
        $this->load->helper('ap_function');
        $this->load->helper('ap_view');
        $this->load->helper('ap_module');
    }

    function index()
    {
        redirect(base_url('san-pham'));
    }

    function get($ccode)
    {
        $this->m_nid = trim((string) $ccode);
        $this->do_business();
    }

    private function do_business()
    {
        $obj_detail = get_product_byid($this->m_nid);
        if (empty($obj_detail)) {
            redirect(base_url('san-pham'));
            return;
        }

        $tbl_products = Fget_ap_table('tproducts');
        $tbl_brands   = Fget_ap_table('tbrand_products');
        $tbl_modules  = Fget_ap_table('tmodule');
        $tbl_news     = Fget_ap_table('tnews');
        $tbl_config   = Fget_ap_table('tconfig');

        // Giải mã cấu hình chi tiết riêng từng sản phẩm (JSON từ cột cproduct_extra)
        $product_extra = [];
        if (!empty($obj_detail['cproduct_extra'])) {
            $decoded = json_decode((string) $obj_detail['cproduct_extra'], true);
            if (is_array($decoded)) {
                $product_extra = $decoded;
            }
        }

        // Lấy Danh mục, Phân loại, Thương hiệu
        $obj_cat = !empty($obj_detail['nid_cat_products']) ? get_product_cat_byid2($obj_detail['nid_cat_products']) : null;
        $obj_sec = !empty($obj_detail['nid_material_products']) ? get_product_sec_byid2($obj_detail['nid_material_products']) : null;
        $obj_brand = null;
        if (!empty($obj_detail['nid_brand_products'])) {
            $q_br = $this->db->where('nid', (int) $obj_detail['nid_brand_products'])->get($tbl_brands);
            if ($q_br && $q_br->num_rows() > 0) {
                $obj_brand = $q_br->row_array();
            }
        }

        // Lấy 4 box USP (base_tmodule ccode = 'product_trust')
        $q_trust = $this->db->where('ccode', 'product_trust')->where('nstatus', 1)->order_by('cindex+0', 'ASC', false)->limit(4)->get($tbl_modules);
        $product_trust_items = ($q_trust && $q_trust->num_rows() > 0) ? $q_trust->result_array() : [];

        // Lấy Dụng cụ thi công đi kèm (ưu tiên danh sách ID cấu hình trong cproduct_extra['related_tool_ids'])
        $related_tools = [];
        $tool_ids_raw = !empty($product_extra['related_tool_ids']) ? trim((string) $product_extra['related_tool_ids']) : '';
        if ($tool_ids_raw !== '') {
            $tool_ids = array_values(array_filter(array_map('intval', explode(',', $tool_ids_raw))));
            if (!empty($tool_ids)) {
                $q_tools = $this->db->where('nstatus', 1)->where_in('nid', $tool_ids)->get($tbl_products);
                if ($q_tools && $q_tools->num_rows() > 0) {
                    $by_id = [];
                    foreach ($q_tools->result_array() as $tr) {
                        $by_id[(int) $tr['nid']] = $tr;
                    }
                    foreach ($tool_ids as $tid) {
                        if (isset($by_id[$tid]) && $tid !== (int) $obj_detail['nid']) {
                            $related_tools[] = $by_id[$tid];
                        }
                    }
                }
            }
        }
        if (empty($related_tools)) {
            // Tự động ưu tiên nhóm Dụng cụ (nid_material_products = 2 hoặc nid_cat_products = 2), fallback sản phẩm khác
            $q_t1 = $this->db->where('nstatus', 1)
                             ->where('nid !=', (int) $obj_detail['nid'])
                             ->group_start()
                                 ->where('nid_material_products', 2)
                                 ->or_where('nid_cat_products', 2)
                             ->group_end()
                             ->order_by('cindex+0', 'ASC', false)
                             ->limit(4)
                             ->get($tbl_products);
            if ($q_t1 && $q_t1->num_rows() > 0) {
                $related_tools = $q_t1->result_array();
            }
            if (count($related_tools) < 4) {
                $exclude_ids = [(int) $obj_detail['nid']];
                foreach ($related_tools as $rt) {
                    $exclude_ids[] = (int) $rt['nid'];
                }
                $q_t2 = $this->db->where('nstatus', 1)
                                 ->where_not_in('nid', $exclude_ids)
                                 ->order_by('cindex+0', 'ASC', false)
                                 ->limit(4 - count($related_tools))
                                 ->get($tbl_products);
                if ($q_t2 && $q_t2->num_rows() > 0) {
                    $related_tools = array_merge($related_tools, $q_t2->result_array());
                }
            }
        }

        // Lấy FAQs (ưu tiên FAQ riêng của sản phẩm trong CMS, fallback từ base_tnews nid_cat_news = 5)
        $faqs_list = [];
        if (!empty($product_extra['faqs']) && is_array($product_extra['faqs'])) {
            foreach ($product_extra['faqs'] as $fq) {
                if (!empty($fq['q']) && !empty($fq['a'])) {
                    $faqs_list[] = ['q' => trim((string) $fq['q']), 'a' => trim((string) $fq['a'])];
                }
            }
        }
        if (empty($faqs_list)) {
            $q_faq = $this->db->where('nid_cat_news', 5)->where('nstatus', 1)->order_by('cindex+0', 'ASC', false)->limit(4)->get($tbl_news);
            if ($q_faq && $q_faq->num_rows() > 0) {
                foreach ($q_faq->result_array() as $fr) {
                    $ans = !empty($fr['cshort_content']) ? trim(strip_tags((string) $fr['cshort_content'])) : trim(strip_tags((string) ($fr['ccontent'] ?? '')));
                    if (!empty($fr['ctitle']) && $ans !== '') {
                        $faqs_list[] = ['q' => trim((string) $fr['ctitle']), 'a' => $ans];
                    }
                }
            }
        }

        // Lấy cấu hình chung
        $site_configs = [];
        $q_cfg = $this->db->where('nstatus', 1)->get($tbl_config);
        if ($q_cfg && $q_cfg->num_rows() > 0) {
            foreach ($q_cfg->result_array() as $row) {
                if (!empty($row['ccode'])) {
                    $site_configs[$row['ccode']] = $row['cvalue'];
                }
            }
        }

        $short_desc_clean = !empty($obj_detail['fb_cdescription'])
            ? strip_tags((string) $obj_detail['fb_cdescription'])
            : (!empty($obj_detail['cnote']) ? strip_tags((string) $obj_detail['cnote']) : strip_tags((string) ($obj_detail['cdescription'] ?? '')));

        $data = [
            'title'               => $obj_detail['cproducts'] . ' - BASE',
            'cprice_sale'         => $obj_detail['fprice_sale'],
            'cproduct_fb'         => $obj_detail['cproduct_fb'],
            'fb_cdescription'     => $short_desc_clean,
            'tags'                => strip_tags((string) ($obj_detail['ctag'] ?? '')),
            'description'         => mb_substr(trim(preg_replace('/\s+/', ' ', $short_desc_clean)), 0, 160, 'UTF-8'),
            'nid'                 => $this->m_nid,
            'obj_detail'          => $obj_detail,
            'product_extra'       => $product_extra,
            'obj_cat'             => $obj_cat,
            'obj_sec'             => $obj_sec,
            'obj_brand'           => $obj_brand,
            'id_cat'              => $obj_detail['nid_cat_products'],
            'menu_sec'            => '',
            'menu_cat'            => '',
            'menu_top'            => 'product_detail',
            'product_trust_items' => $product_trust_items,
            'related_tools'       => $related_tools,
            'faqs_list'           => $faqs_list,
            'site_configs'        => $site_configs,
            'langsite'            => $this->langsite,
        ];

        apply_page_seo_meta($data, 'product', (string)$obj_detail['nid']);

        $this->load->view('product_detail', $data);
    }
}
