<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Do_banner_edit extends CI_Controller
{
    var $m_nid_user_login     = '';
    var $m_nid                = '';
    var $m_event              = '';
    var $m_button_click       = '';
    var $m_link_page          = '';
    var $m_link_cancel        = '';
    var $m_form_title         = '';
    var $m_error_msg          = '';

    var $m_txt_cbanner_images = '';
    var $m_txt_ccode          = '';
    var $m_txt_cindex         = '';
    var $m_txt_cnote          = '';
    var $m_txt_cthumb_img     = '';
    var $m_hidden_image_old   = '';

    function __construct()
    {
        parent::__construct();
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $this->load->database();
        $this->load->helper('ap_db');
        $this->load->helper('ap_function');
        $this->load->helper('ap_html');
        $this->load->helper('ap_view');
        $this->load->helper('ap_object');
        $this->config->check_system_login = '1';
        $this->load->model('banner_images_model');
    }

    function index()
    {
        redirect(base_url() . 'index.php/do_banner_images_listview');
    }

    function f_edit($nid)
    {
        $this->m_event = 'edit';
        $this->m_nid   = $nid;
        $this->do_process();
    }

    function f_update_edit()
    {
        $this->m_event = 'update_edit';
        $this->do_process();
    }

    function f_add()
    {
        $this->m_event = 'add';
        $this->m_nid   = '0';
        $this->do_process();
    }

    function f_update_add()
    {
        $this->m_event = 'update_add';
        $this->do_process();
    }

    private function do_process()
    {
        $this->m_nid_user_login = Fget_userdata('session_nid_user');
        if (empty($this->m_nid_user_login)) {
            redirect(base_url() . 'index.php/do_login');
            return;
        }
        $this->get_data();
        $this->caculate_data();
        $this->do_business();
    }

    private function get_data()
    {
        $this->load->language('ap', 'eng');

        // Upload ảnh Banner (hỗ trợ đầy đủ WebP, JPG, PNG, GIF, SVG tới 10MB)
        if (isset($_FILES['txt_cthumb_img']) && !empty($_FILES['txt_cthumb_img']['name'])) {
            $upload_dir = '.././upload/banner/';
            $this->m_txt_cthumb_img = Fupload_resize_img($_FILES['txt_cthumb_img'], $upload_dir, 1920, 1080);
        }

        if (isset($_POST['txt_cbanner_images'])) {
            $this->m_txt_cbanner_images = trim((string)$_POST['txt_cbanner_images']);
        }
        if (isset($_POST['txt_ccode'])) {
            $this->m_txt_ccode = trim((string)$_POST['txt_ccode']);
        }
        if (isset($_POST['txt_cindex'])) {
            $this->m_txt_cindex = trim((string)$_POST['txt_cindex']);
        }
        if (isset($_POST['txt_cnote'])) {
            $this->m_txt_cnote = (string)$_POST['txt_cnote'];
        }
        if (isset($_POST['hidden_nid'])) {
            $this->m_nid = $_POST['hidden_nid'];
        }
        if (isset($_POST['hidden_event'])) {
            $this->m_event = $_POST['hidden_event'];
        }
        if (isset($_POST['hidden_button'])) {
            $this->m_button_click = $_POST['hidden_button'];
        }
        if (isset($_POST['hidden_image_old'])) {
            $this->m_hidden_image_old = trim((string)$_POST['hidden_image_old']);
        }
    }

    private function caculate_data()
    {
        $this->m_link_cancel = base_url() . 'index.php/do_banner_images_listview';

        switch ($this->m_event) {
            case 'edit':
                $this->m_form_title = 'Chỉnh sửa Slide / Banner';
                $row = $this->banner_images_model->get_byid($this->m_nid);
                if (!empty($row)) {
                    $this->m_txt_cbanner_images = isset($row['cbanner_images']) ? $row['cbanner_images'] : '';
                    $this->m_txt_ccode          = isset($row['ccode']) ? $row['ccode'] : '';
                    $this->m_txt_cindex         = isset($row['cindex']) ? $row['cindex'] : '';
                    $this->m_txt_cnote          = isset($row['cnote']) ? $row['cnote'] : '';
                    $this->m_txt_cthumb_img     = isset($row['cimage']) ? $row['cimage'] : '';
                    $this->m_hidden_image_old   = $this->m_txt_cthumb_img;
                }
                $this->m_link_page = base_url() . 'index.php/do_banner_images/f_update_edit';
                $this->m_event     = 'update_edit';
                break;

            case 'add':
                $this->m_form_title = 'Thêm mới Slide / Banner';
                $this->m_link_page  = base_url() . 'index.php/do_banner_images/f_update_add';
                $this->m_event      = 'update_add';
                break;

            case 'update_edit':
                $this->m_form_title = 'Chỉnh sửa Slide / Banner';
                $this->m_link_page  = base_url() . 'index.php/do_banner_images/f_update_edit';
                if ($this->m_button_click == 'btn_submit') {
                    if ($this->update_data() === TRUE) {
                        redirect('do_banner_images_listview');
                    }
                }
                break;

            case 'update_add':
                $this->m_form_title = 'Thêm mới Slide / Banner';
                $this->m_link_page  = base_url() . 'index.php/do_banner_images/f_update_add';
                if ($this->m_button_click == 'btn_submit') {
                    if ($this->insert_data() === TRUE) {
                        redirect('do_banner_images_listview');
                    }
                }
                break;
        }
    }

    private function do_business()
    {
        $data = array();
        $data['event']              = $this->m_event;
        $data['lbl_form_title']     = $this->m_form_title;
        $data['link_page']          = $this->m_link_page;
        $data['link_cancel']        = $this->m_link_cancel;
        $data['btn_update']         = $this->lang->line('btn.0000.Update');
        $data['btn_cancel']         = $this->lang->line('btn.0000.Cancel');
        $data['fr_img']             = Fstr_replace('admin/', '', base_url());
        $data['nid']                = $this->m_nid;
        $data['txt_cbanner_images'] = $this->m_txt_cbanner_images;
        $data['txt_ccode']          = $this->m_txt_ccode;
        $data['txt_cindex']         = $this->m_txt_cindex;
        $data['txt_cnote']          = $this->m_txt_cnote;
        $data['txt_cthumb_img']     = ($this->m_txt_cthumb_img !== '') ? $this->m_txt_cthumb_img : $this->m_hidden_image_old;
        $data['m_message']          = $this->m_error_msg;
        $data['menu_active']        = 'banner_images';

        $this->load->view('banner_images_view/index.php', $data);
    }

    private function check_valid_not_null()
    {
        if (trim((string)$this->m_txt_cbanner_images) === '') {
            $this->m_error_msg = 'Vui lòng nhập tiêu đề Banner / Slide.';
            return FALSE;
        }
        return TRUE;
    }

    private function insert_data()
    {
        if ($this->check_valid_not_null() !== TRUE) {
            return FALSE;
        }
        $data = array(
            'cbanner_images' => $this->m_txt_cbanner_images,
            'ccode'          => $this->m_txt_ccode,
            'cindex'         => ($this->m_txt_cindex !== '') ? $this->m_txt_cindex : '1',
            'cnote'          => $this->m_txt_cnote,
            'cimage'         => $this->m_txt_cthumb_img,
            'nstatus'        => 1,
            'niduser01'      => $this->m_nid_user_login,
            'niduser02'      => $this->m_nid_user_login,
            'ddate01'        => dbget_current_date(),
            'ddate02'        => dbget_current_date(),
        );
        $this->banner_images_model->insert($data);
        return TRUE;
    }

    private function update_data()
    {
        if ($this->check_valid_not_null() !== TRUE) {
            return FALSE;
        }
        $data = array(
            'cbanner_images' => $this->m_txt_cbanner_images,
            'ccode'          => $this->m_txt_ccode,
            'cindex'         => ($this->m_txt_cindex !== '') ? $this->m_txt_cindex : '1',
            'cnote'          => $this->m_txt_cnote,
            'niduser02'      => $this->m_nid_user_login,
            'ddate02'        => dbget_current_date(),
        );
        if ($this->m_txt_cthumb_img !== '') {
            $path = '.././upload/banner/';
            if ($this->m_hidden_image_old !== '' && file_exists($path . $this->m_hidden_image_old)) {
                delfile($path . $this->m_hidden_image_old);
            }
            $data['cimage'] = $this->m_txt_cthumb_img;
        }
        $this->banner_images_model->update_bynid($this->m_nid, $data);
        return TRUE;
    }
}
