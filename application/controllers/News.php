<?php 
class News extends CI_Controller {

var $event 				= '';
var	$obj_news			= '';
var	$obj_all_news		= '';
var $m_nid				= '';
var $m_language			= 'vni';
var $m_nid_sec			= '';
var $m_ccode_cat		= '';
var $m_ccode_sec		= '';
var $m_ccode			= '';
var $cat_news			= '';
var $sec_news			= '';
var $ckey_word			= '';
var $ctitle				= '';
/* Paging*/
var $ctr_name			= '';
var	$ncurrent_page		= 1;
var	$nrow_per_page		= 10;
var $ntotal_row			= 0;


/* Paging*/
var $nid_section		= '';
var $nid_cat			= '';
var $img_cpt			= '';

var	$title					= '';
var	$tags					= '';
var	$description			= ''; 

var $txt_name			= '';
var	$txt_title			= '';
var $txt_content		= '';

var $tag_detail			= '';
var $title_detail		= '';
var $short_detail		= '';
var $view_folder = '';
var $xem_truoc = 0;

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

// Dinh nghia ham rut gon khi set language cho cac label.
// 
private function m_language_key($str_key)
{
	return $this->lang->line('lbl.news.'.$str_key);
}

function detail($ccode)
{
	
	//update hit for article
	//$data_news = get_news_byccode_detail($ccode);
//	$arr_data = array(								
//				'nhit'				=> $data_news['nhit']+1
//		        );
//	$this->db->where('ccode', $ccode);
//	$this->db->update(Fget_ap_table('tnews'), $arr_data);

	$this->m_nid = $ccode;
	$this->event = 'detail';
	$this->do_process();
}
function xem_truoc($ccode)
{
	
	//update hit for article
	//$data_news = get_news_byccode_detail($ccode);
//	$arr_data = array(								
//				'nhit'				=> $data_news['nhit']+1
//		        );
//	$this->db->where('ccode', $ccode);
//	$this->db->update(Fget_ap_table('tnews'), $arr_data);
	$this->xem_truoc = 1;
	$this->m_nid = $ccode;
	$this->event = 'detail';
	$this->do_process();
}
function news_byid($nid)
{
	
	//update hit for article
	$data_news = get_news_byid_detail($nid);
	$arr_data = array(								
				'nhit'				=> $data_news['nhit']+1
		        );
	$this->db->where('nid', $nid);
	$this->db->update(Fget_ap_table('tnews'), $arr_data);

	$this->m_nid = $data_news['ccode'];
	$this->event = 'detail';
	$this->do_process();
}

function page($current_page)
{	
	$this->ncurrent_page			= $current_page;
	$this->do_process();
}

function index()
{
	$this->do_process();
}

function page_cat($ccode,$current_page)
{
	$this->event	 = 'cat';
	$this->m_ccode_cat = $ccode;
	$this->ncurrent_page			= $current_page;
	$this->do_process();	
}

function cat($ccode)
{
	$this->event	 = 'cat';
	$this->m_ccode_cat = $ccode;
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
//	if(isset($_POST['txt_name']))
//	{
//		$this->txt_name = $_POST['txt_name'];
//		$this->txt_title = $_POST['txt_title'];
//		$this->txt_content = $_POST['txt_content'];
//		$arr_data =	array(						
//			'nid_news'			=> $this->m_nid,	
//			'status'			=>	1,
//			'cname'				=> $this->txt_name,
//			'ctitle'			=> $this->txt_title,
//			'ccomment'			=> $this->txt_content,
//			'ddate01'			=> dbget_current_date()
//		);
//		$this->db->insert(Fget_ap_table('tcomment'), $arr_data);	
//		redirect ('news/detail/'.$this->m_nid);	
//	//	$this->db->update(Fget_ap_table('tcomment'), $arr_data);
//	}	
}
	
private function caculate_data()
{
	$this->load->language('ap', $this->m_language);
	if($this->event == 'sec')
	{	
		$this->sec_news			= $this->news_model->get_name_sec($this->m_ccode_sec);
		$nid_sec				= $this->news_model->get_id_sec_new($this->m_ccode_sec);
		$this->m_nid_sec		= $nid_sec['nid'];
		$this->ntotal_row		= $this->news_model->count_record_sec($this->m_nid_sec);
		$this->ctr_name			= 'news/page_sec/'.$this->m_ccode_sec;
		$this->obj_news			= $this->news_model->get_listview($this->get_where_news_string(),'ddate01','asc',$this->nrow_per_page,$this->ncurrent_page,$this->ntotal_row);
	}	
	else if($this->event == 'cat')
	{

		$this->cat_news			= $this->news_model->get_name_cat($this->m_ccode_cat);
		$this->ntotal_row		= $this->news_model->count_record_cat($this->m_ccode_cat);

		$this->ctr_name			= 'news/page_cat/'.$this->m_ccode_cat;
		$this->obj_all_news		= $this->news_model->get_listall($this->m_ccode_cat);
		$this->obj_news			= $this->news_model->get_listview($this->get_where_news_string(),'ddate01','asc',$this->nrow_per_page,$this->ncurrent_page,$this->ntotal_row);

		
	}
	else if($this->event == 'detail')
	{
		$this->load->model('News_listing_model', 'news_listing_model');
		$this->obj_news = get_news_byccode_detail($this->m_nid);
		if (empty($this->obj_news)) {
			// Kiểm tra xem /tin-tuc/{slug} có phải trang Category tin tức không
			$matched_cat = $this->news_listing_model->find_category_by_slug($this->m_nid);
			if (!empty($matched_cat)) {
				$this->event = 'blog_category';
				$this->cat_news = $matched_cat;
			}
		} else {
			$this->nid_section = $this->obj_news['nid_section_news'];
			$this->nid_cat     = $this->obj_news['nid_cat_news'];
			$this->title       = $this->obj_news['ctitle'];
			$this->description = strip_tags((string)$this->obj_news['cshort_content']);
			$this->tags        = $this->obj_news['ctag'];
		}
	}
 	$this->event			= $this->event == ''?'view':$this->event;
	
	
}

private function do_business()
{	
	$data['nid_sec']	= $this->m_nid_sec;
	$data['nid_cat']	= $this->m_ccode_cat;
	$data['event']		= $this->event;
	/*
	$data_news = get_news_by_id_detail($this->m_nid);
	if($data_news['nstatus']==0 && $this->xem_truoc==0)
		redirect(base_url().'page-not-found.html');
	*/
	$data['obj_news']		= $this->obj_news;
	$data['obj_all_news']	= $this->obj_all_news;
	$data['lbl_tinmoi']	= $this->m_language_key('tinmoi');
	$data['lbl_tin']	= $this->m_language_key('tin');
	$data['paging']		= Hpaging($this->ntotal_row,$this->ncurrent_page,$this->nrow_per_page,$this->ctr_name,'');
	$data['link_page']	= base_url().'index.php/news';
	
	$data['menu_sec']		= '';
	$data['menu_cat']		= '';
	$data['g_ishome']		= 0;
	if ($this->nid_cat == 2)
        $data['menu_top'] = 'services';
    else
        $data['menu_top'] = 'news';
	if($this->event == 'sec')
		{
		$data['ccode']		= $this->sec_news['ccode'];
		$data['sec_news']	= $this->sec_news['csec_news'];
		$data['title']		= $this->sec_news['csec_news'];
		$data['tags']		= $this->sec_news['cnote'];
		$data['description']= $this->description;
		}
	else if($this->event == 'cat')
		{
		
		$data['ccode']		= $this->cat_news['ccode_cat'];
		$data['cat_news']	= $this->cat_news['ccat_news'];
		$data['title']		= $this->cat_news['ccat_news'];
		$data['tags']		= $this->cat_news['cnote'];
		$data['ccode_sec']	= $this->cat_news['ccode_sec'];
		$data['description']= $this->cat_news['cnote'];
		}
	else if($this->event == 'cat_news')
		{
		
		$data['cat_news']	= $this->cat_news['ccat_news'];
		$data['title']		= $this->cat_news['ccat_news'];
		$data['tags']		= $this->cat_news['ctag'];
		$data['ccode_sec']	= $this->cat_news['ccode_sec'];
		$data['ccode']		= $this->cat_news['ccode_cat'];
		$data['description']= $this->cat_news['cnote'];
		}
	else if($this->event == 'detail')
	{
		$is_service = ($this->nid_cat == 2);
		$slug_prefix = $is_service ? 'dich-vu' : 'tin-tuc';
		$cat_title   = $is_service ? 'Dịch vụ' : 'Tin tức';

		$data['slug_prefix'] = $slug_prefix;
		$data['cat_title']   = $cat_title;
		$data['ccode_cat']	= $this->m_ccode_cat;
		$data['ccode_sec']	= $this->m_ccode_sec;
		$data['cat_news']	= $this->cat_news;
		$data['title']		= $this->title;
		$data['tags']		= $this->tags;
		$data['clink']		= base_url().$slug_prefix.'/'.$this->m_nid;
		$data['ccode']		= $this->m_nid;
		$data['description']= $this->description;
		$data['related_news'] = get_news_by_cat($this->nid_cat, 6, 1);
		$data['menu_top']    = $is_service ? 'services' : 'news';
	}
	$data['view_folder']    = $this->view_folder;
	if (empty($data['menu_top'])) {
		$data['menu_top'] = ($this->nid_cat == 2) ? 'services' : 'news';
	}

	// Lấy cấu hình trang từ base_tconfig
	$configs_query = $this->db->where('nstatus', 1)->get(Fget_ap_table('tconfig'));
	$site_configs = [];
	if ($configs_query && $configs_query->num_rows() > 0) {
		foreach ($configs_query->result_array() as $row) {
			$site_configs[$row['nid']] = $row['cvalue'];
			if (!empty($row['ccode'])) {
				$site_configs[$row['ccode']] = $row['cvalue'];
			}
		}
	}
	$data['site_configs'] = $site_configs;

	if ($this->event == 'detail' && !empty($this->obj_news['nid']) && function_exists('apply_page_seo_meta')) {
		apply_page_seo_meta($data, 'news', (string)$this->obj_news['nid']);
	}

	// Nếu là chi tiết Dịch vụ (nid_cat = 2), nạp thêm dữ liệu landing page & load view riêng không sidebar
	if ($this->event == 'detail' && (int)$this->nid_cat === 2) {
		// Phương án thi công & yếu tố chi phí từ base_tmodule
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

		// Showcase công trình (cat=3), FAQs chung (cat=5), Dịch vụ khác (cat=2)
		$extra_q = $this->db->where_in('nid_cat_news', [2, 3, 5])->where('nstatus', 1)->order_by('cindex', 'ASC')->get(Fget_ap_table('tnews'));
		$other_services = [];
		$ugc_items = [];
		$faqs = [];
		if ($extra_q && $extra_q->num_rows() > 0) {
			foreach ($extra_q->result_array() as $ex) {
				$cat_id = (int)$ex['nid_cat_news'];
				if ($cat_id === 2 && (!empty($this->obj_news['nid']) ? (int)$ex['nid'] !== (int)$this->obj_news['nid'] : true)) {
					$other_services[] = $ex;
				} elseif ($cat_id === 3) {
					$ugc_items[] = $ex;
				} elseif ($cat_id === 5) {
					$faqs[] = $ex;
				}
			}
		}
		$data['other_services'] = $other_services;
		$data['ugc_items']      = $ugc_items;
		$data['faqs']           = $faqs;

		// Vật tư khuyên dùng (ưu tiên theo cproduct_str_id của dịch vụ, fallback 3 SP nổi bật)
		$rec_products = [];
		$str_ids = !empty($this->obj_news['cproduct_str_id']) ? trim((string)$this->obj_news['cproduct_str_id']) : '';
		if ($str_ids !== '') {
			$ids = array_values(array_filter(array_map('intval', explode(',', $str_ids))));
			if (!empty($ids)) {
				$this->db->select('p.*, c.ccat_products as cat_name, b.cbrand_products as brand_name');
				$this->db->from(Fget_ap_table('tproducts') . ' as p');
				$this->db->join(Fget_ap_table('tcat_products') . ' as c', 'p.nid_cat_products = c.nid', 'left');
				$this->db->join(Fget_ap_table('tbrand_products') . ' as b', 'p.nid_brand_products = b.nid', 'left');
				$this->db->where_in('p.nid', $ids);
				$this->db->where('p.nstatus', 1);
				$this->db->limit(4);
				$rp_q = $this->db->get();
				if ($rp_q && $rp_q->num_rows() > 0) {
					$rec_products = $rp_q->result_array();
				}
			}
		}
		if (empty($rec_products)) {
			$this->db->select('p.*, c.ccat_products as cat_name, b.cbrand_products as brand_name');
			$this->db->from(Fget_ap_table('tproducts') . ' as p');
			$this->db->join(Fget_ap_table('tcat_products') . ' as c', 'p.nid_cat_products = c.nid', 'left');
			$this->db->join(Fget_ap_table('tbrand_products') . ' as b', 'p.nid_brand_products = b.nid', 'left');
			$this->db->where('p.nstatus', 1);
			$this->db->order_by('p.nspecial', 'DESC');
			$this->db->order_by('p.cindex', 'ASC');
			$this->db->limit(3);
			$rp_q = $this->db->get();
			if ($rp_q && $rp_q->num_rows() > 0) {
				$rec_products = $rp_q->result_array();
			}
		}
		$data['recommended_products'] = $rec_products;

		$this->load->view('news/service_detail', $data);
		return;
	}
	
	// Nếu URL /tin-tuc/{slug} khớp với chuyên mục tin tức -> render trang listing theo category
	if ($this->event == 'blog_category' && !empty($this->cat_news)) {
		$page_q   = max(1, (int)$this->input->get('page'));
		$search_q = trim((string)$this->input->get('q', true));
		$listing  = $this->news_listing_model->get_listing_data(array(
			'cat'  => $this->cat_news['slug'],
			'q'    => $search_q,
			'page' => $page_q,
		));
		foreach ($listing as $lk => $lv) {
			$data[$lk] = $lv;
		}
		$data['slug_prefix'] = 'tin-tuc';
		$data['page_title']  = $this->cat_news['label'];
		$data['title']       = $this->cat_news['label'] . ' - Cẩm Nang Ron Gạch BASE';
		$data['description'] = 'Tổng hợp bài viết chuyên mục ' . $this->cat_news['label'] . ' về keo chà ron Epoxy và kinh nghiệm thi công từ BASE.';
		$data['menu_top']    = 'news';
		if (function_exists('apply_page_seo_meta')) {
			if (!empty($this->cat_news['nid'])) {
				apply_page_seo_meta($data, 'news_cat', (string)$this->cat_news['nid'], 'page', 'news_list');
			} else {
				apply_page_seo_meta($data, 'page', 'news_list');
			}
		}
		$this->load->view('news_list', $data);
		return;
	}

	// Nếu là bài viết chi tiết mục Tin tức (nid_cat != 2)
	if ($this->event == 'detail' && !empty($this->obj_news)) {
		$all_cats = $this->news_listing_model->get_categories();
		$enriched_article = $this->news_listing_model->enrich_post($this->obj_news, $all_cats);
		$data['obj_news']        = $enriched_article;
		$data['article_tags']    = $enriched_article['parsed_tags'];
		$data['article_cat']     = array(
			'slug'  => $enriched_article['display_cat_slug'],
			'label' => $enriched_article['display_cat_label'],
		);
		$data['read_minutes']    = $enriched_article['read_minutes'];
		$data['related_by_tags'] = $this->news_listing_model->get_related_by_tags($enriched_article, 3);

		// Xử lý nội dung bài viết (media YouTube/TikTok + shortcode reusable [product], [service_cta], [tip])
		$raw_html = !empty($enriched_article['ccontent']) ? $enriched_article['ccontent'] : '';
		$processed_html = function_exists('render_rich_content_media') ? render_rich_content_media($raw_html) : fix_content_images($raw_html);
		$has_manual_product_sc = (stripos($processed_html, '[product') !== false || stripos($processed_html, '[san_pham') !== false);
		$has_manual_service_sc = (stripos($processed_html, '[service_cta') !== false || stripos($processed_html, '[dich_vu_cta') !== false);
		$processed_html = $this->news_listing_model->process_article_shortcodes($processed_html);
		$data['processed_content']     = $processed_html;
		$data['has_manual_product_sc'] = $has_manual_product_sc;
		$data['has_manual_service_sc'] = $has_manual_service_sc;

		// Vật tư liên quan tự động hiển thị (nếu admin nhập ID ở cproduct_str_id mà không gõ shortcode)
		$inline_prods = array();
		if (!$has_manual_product_sc && !empty($enriched_article['cproduct_str_id'])) {
			$inline_prods = $this->news_listing_model->get_products_by_ids($enriched_article['cproduct_str_id'], 1);
		}
		$data['inline_product_html'] = !empty($inline_prods[0]) ? $this->news_listing_model->render_reusable_product_card($inline_prods[0]) : '';
		$data['inline_service_html'] = !$has_manual_service_sc ? $this->news_listing_model->render_reusable_service_cta() : '';
	}

	$this->load->view('news/index',$data);
	
}
	
private function destroy_data()
{
			
}
private function get_where_news_string()
{
		$str		= ' WHERE nid is not null ';
		
		if($this->m_nid_sec != '')
			$str  .= ' AND ccode_cat like "%'.$this->m_nid_sec.'%" ';	
		
		if($this->m_ccode_cat != '')
			$str  .= ' AND ccode_cat like "%'.$this->m_ccode_cat.'%"';	
		
		if($this->m_nid !='')
			$str	   .= ' AND ccode = "'.$this->m_nid.'" ';
//Dieu kien get record nstatus
//0:Khong active
//1:Active
		return $str ;
}

}