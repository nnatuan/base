<?php
class news_list extends CI_Controller
{
    var $event = '';
    var $obj_news_list = '';
    var $m_nid = '';
    var $m_language = 'eng';
    var $ctr_name = '';
    var $cur_page = 1;
    var $nrow_per_page = 10;
    var $ntotal_row = 0;
    var $total_page = 0;
    var $nid_section = '';
    var $nid_cat = '';
    var $active_tag_slug = '';
    var $active_cat_slug = '';
    var $title = '';
    var $tags = '';
    var $description = '';
	var $view_folder = '';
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
        $this->load->model('News_listing_model', 'news_listing_model');
    }
    private function m_language_key($str_key)
    {
        return $this->lang->line('lbl.news_list.' . $str_key);
    }
    function cat($nid_cat)
    {
        $this->nid_cat = $nid_cat;
        $this->event   = 'view_cat';
        $this->do_process();
    }
    function tag($tag_slug = '')
    {
        $this->nid_cat         = 1;
        $this->active_tag_slug = trim((string)$tag_slug);
        $this->event           = 'view_tag';
        $this->do_process();
    }
	function cat_page($nid_cat, $page)
    {
		$this->nid_cat = $nid_cat;
        $this->cur_page = $page;
        $this->do_process();
    }
	function cat_page_code($ccode, $page)
    {
		$this->ccode = $ccode;
		$news = get_news_by_id_detail($this->ccode);
		$this->nid_cat = $news['nid'];
        $this->cur_page = $page;
        $this->do_process();
    }
    function sec($nid_sec)
    {
        $this->nid_section   = $nid_sec;
        $this->event         = 'view_sec';
        $this->nrow_per_page = $this->nrow_per_page;
        $this->do_process();
    }
    function set_page()
    {
        $curr_page = 1;
        if (isset($_POST['curr_page']))
            $curr_page = $_POST['curr_page'];
        $_SESSION['curr_page'] = $curr_page;
    }
    function index()
    {
        $this->do_process();
    }
    function do_process()
    {
        $this->get_data();
        $this->caculate_data();
        $this->do_business();
        $this->destroy_data();
    }
    private function get_data()
    {
    }
    private function caculate_data()
    {
        $this->load->language('ap', $this->m_language);
        if ($this->cur_page < 1)
            $this->cur_page = 1;
        $this->nrow_per_page = 12;
        $this->ntotal_row = get_count_news_by_cat($this->nid_cat);
        $this->total_page = (int)ceil($this->ntotal_row / $this->nrow_per_page);
        $this->obj_news   = get_news_by_cat($this->nid_cat, $this->nrow_per_page, $this->cur_page);
        $this->event      = $this->event == '' ? 'view' : $this->event;
    }
    private function slugify_cat($str)
    {
        $str = trim((string)$str);
        if ($str === '') return '';
        $str = mb_strtolower($str, 'UTF-8');
        $map = array(
            'à'=>'a','á'=>'a','ạ'=>'a','ả'=>'a','ã'=>'a','â'=>'a','ầ'=>'a','ấ'=>'a','ậ'=>'a','ẩ'=>'a','ẫ'=>'a','ă'=>'a','ằ'=>'a','ắ'=>'a','ặ'=>'a','ẳ'=>'a','ẵ'=>'a',
            'è'=>'e','é'=>'e','ẹ'=>'e','ẻ'=>'e','ẽ'=>'e','ê'=>'e','ề'=>'e','ế'=>'e','ệ'=>'e','ể'=>'e','ễ'=>'e',
            'ì'=>'i','í'=>'i','ị'=>'i','ỉ'=>'i','ĩ'=>'i',
            'ò'=>'o','ó'=>'o','ọ'=>'o','ỏ'=>'o','õ'=>'o','ô'=>'o','ồ'=>'o','ố'=>'o','ộ'=>'o','ổ'=>'o','ỗ'=>'o','ơ'=>'o','ờ'=>'o','ớ'=>'o','ợ'=>'o','ở'=>'o','ỡ'=>'o',
            'ù'=>'u','ú'=>'u','ụ'=>'u','ủ'=>'u','ũ'=>'u','ư'=>'u','ừ'=>'u','ứ'=>'u','ự'=>'u','ử'=>'u','ữ'=>'u',
            'ỳ'=>'y','ý'=>'y','ỵ'=>'y','ỷ'=>'y','ỹ'=>'y',
            'đ'=>'d'
        );
        $str = strtr($str, $map);
        $str = preg_replace('/[^a-z0-9]+/', '-', $str);
        return trim($str, '-');
    }

    private function do_business()
    {
        $slug_prefix = ($this->nid_cat == 2) ? 'dich-vu' : 'tin-tuc';
        $page_title  = ($this->nid_cat == 2) ? 'Dịch vụ thi công chà ron trọn gói' : 'Tin tức & Kiến thức';

        $data['slug_prefix']   = $slug_prefix;
        $data['page_title']    = $page_title;
        $data['title']         = ($this->nid_cat == 2) ? 'Dịch Vụ Thi Công Chà Ron Epoxy Trọn Gói - BASE' : 'Tin Tức & Cẩm Nang Ron Gạch - BASE';
        $data['link_page']     = base_url() . $slug_prefix;
        $data['event']         = $this->event;
        $data['nid_cat']       = $this->nid_cat;
        $data['nid_sec']       = $this->nid_section;
        $data['total_row']     = $this->ntotal_row;
        $data['row_per_page']  = $this->nrow_per_page;
        $data['total_page']    = $this->total_page;
        $data['cur_page']      = $this->cur_page;
        $data['tags']          = $this->tags;
        $data['description']   = ($this->nid_cat == 2)
            ? 'Dịch vụ thi công chà ron gạch Epoxy trọn gói cho nhà mới, cải tạo ron cũ, nhà tắm, bếp, ban công, sân thượng, hồ bơi và dự án thương mại. Khảo sát tận nơi miễn phí.'
            : 'Tổng hợp hướng dẫn thi công keo chà ron Epoxy, so sánh vật tư, kinh nghiệm chọn màu ron và giải pháp chống thấm sàn nhà bền đẹp từ BASE.';
        $data['obj_news_list'] = $this->obj_news;
        $data['menu_sec']      = '';
        $data['menu_cat']      = '';
        $data['menu_top']      = ($this->nid_cat == 2) ? 'services' : 'news';

        // Lấy cấu hình chung từ base_tconfig (dùng cho cả Dịch vụ & Tin tức)
        $site_configs = [];
        $cfg_q = $this->db->where('nstatus', 1)->get(Fget_ap_table('tconfig'));
        if ($cfg_q && $cfg_q->num_rows() > 0) {
            foreach ($cfg_q->result_array() as $row) {
                $site_configs[$row['nid']] = $row['cvalue'];
                if (!empty($row['ccode'])) {
                    $site_configs[$row['ccode']] = $row['cvalue'];
                }
            }
        }
        $data['site_configs'] = $site_configs;

        if ((int)$this->nid_cat === 2) {
            // Lấy toàn bộ dịch vụ đang bật theo thứ tự cindex
            $srv_q = $this->db->where('nid_cat_news', 2)->where('nstatus', 1)->order_by('cindex', 'ASC')->order_by('nid', 'ASC')->get(Fget_ap_table('tnews'));
            $data['services_list'] = ($srv_q && $srv_q->num_rows() > 0) ? $srv_q->result_array() : [];

            // Lấy phương án thi công (construction_step) & yếu tố chi phí (cost_factor) từ base_tmodule
            $mod_q = $this->db->where_in('ccode', ['construction_step', 'cost_factor'])->where('nstatus', 1)->order_by('cindex', 'ASC')->get(Fget_ap_table('tmodule'));
            $construction_steps = [];
            $cost_factors = [];
            if ($mod_q && $mod_q->num_rows() > 0) {
                foreach ($mod_q->result_array() as $m) {
                    if ($m['ccode'] === 'construction_step') $construction_steps[] = $m;
                    if ($m['ccode'] === 'cost_factor') $cost_factors[] = $m;
                }
            }
            $data['construction_steps'] = $construction_steps;
            $data['cost_factors']       = $cost_factors;

            // Lấy Showcase công trình (nid_cat_news = 3) & FAQs (nid_cat_news = 5)
            $extra_q = $this->db->where_in('nid_cat_news', [3, 5])->where('nstatus', 1)->order_by('cindex', 'ASC')->get(Fget_ap_table('tnews'));
            $ugc_items = [];
            $faqs = [];
            if ($extra_q && $extra_q->num_rows() > 0) {
                foreach ($extra_q->result_array() as $ex) {
                    if ((int)$ex['nid_cat_news'] === 3) $ugc_items[] = $ex;
                    if ((int)$ex['nid_cat_news'] === 5) $faqs[] = $ex;
                }
            }
            $data['ugc_items'] = $ugc_items;
            $data['faqs']      = $faqs;

            apply_page_seo_meta($data, 'page', 'services');

            $this->load->view('service_list', $data);
            return;
        }

        // =====================================================================
        // TRANG TIN TỨC LISTING (/tin-tuc & /tin-tuc/tag/{slug})
        // =====================================================================
        $page_q = (int)$this->input->get('page');
        $cur_page = ($page_q >= 1) ? $page_q : max(1, (int)$this->cur_page);
        $cat_q = trim((string)$this->input->get('cat', true));
        $search_q = trim((string)$this->input->get('q', true));

        $listing = $this->news_listing_model->get_listing_data(array(
            'cat'  => ($this->active_cat_slug !== '') ? $this->active_cat_slug : $cat_q,
            'tag'  => $this->active_tag_slug,
            'q'    => $search_q,
            'page' => $cur_page,
        ));

        foreach ($listing as $lk => $lv) {
            $data[$lk] = $lv;
        }

        if ($listing['listing_mode'] === 'tag' && !empty($listing['active_tag_obj'])) {
            $data['title']       = '#' . $listing['active_tag_obj']['label'] . ' - Tin Tức & Cẩm Nang BASE';
            $data['description'] = 'Tổng hợp bài viết được gắn thẻ #' . $listing['active_tag_obj']['label'] . ' về keo chà ron Epoxy, hướng dẫn và kinh nghiệm thi công từ BASE.';
        } elseif ($listing['listing_mode'] === 'category' && !empty($listing['active_cat_obj'])) {
            $data['title']       = $listing['active_cat_obj']['label'] . ' - Cẩm Nang Ron Gạch BASE';
            $data['description'] = 'Tổng hợp bài viết chuyên mục ' . $listing['active_cat_obj']['label'] . ' từ đội ngũ kỹ thuật BASE.';
        }

        if (function_exists('apply_page_seo_meta')) {
            apply_page_seo_meta($data, 'page', 'news_list');
        }

        $this->load->view('news_list', $data);
    }
    private function destroy_data()
    {
    }
    private function get_where_news_list_string()
    {
        $str = ' WHEREa nid is not null ';
        if ($this->ccat_news != '')
            $str .= ' AND nid_cat_news = ' . $this->nid_cat;
        return $str;
    }
}