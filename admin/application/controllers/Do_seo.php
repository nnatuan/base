<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Do_seo extends CI_Controller
{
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
    }

    private function check_auth()
    {
        $user_id = Fget_userdata('session_nid_user');
        if (empty($user_id)) {
            redirect(base_url() . 'index.php/do_login');
            return false;
        }
        return true;
    }

    function index($group = 'page', $item_key = '')
    {
        if (!$this->check_auth()) return;

        $groups = admin_get_seo_groups();
        $static_pages = admin_get_static_seo_pages();

        // Tương thích ngược URL cũ /do_seo/index/about -> group='page', item_key='about'
        if (!isset($groups[$group])) {
            if (isset($static_pages[$group])) {
                $item_key = $group;
                $group = 'page';
            } else {
                $group = 'page';
                $item_key = 'home';
            }
        }

        $items = admin_get_seo_items_by_group($group);
        if (empty($items)) {
            $active_key = '';
            $active_item = null;
        } else {
            if ($item_key === '' || !isset($items[$item_key])) {
                $keys = array_keys($items);
                $active_key = $keys[0];
            } else {
                $active_key = $item_key;
            }
            $active_item = $items[$active_key];
        }

        $saved_msg = '';
        if ($active_item !== null && strtoupper(isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET') === 'POST' && isset($_POST['seo_meta_submitted'])) {
            admin_save_seo_meta($active_item['entity_type'], $active_item['entity_key'], $_POST);
            $saved_msg = 'Đã lưu đồng bộ cấu hình SEO Meta Tags & Schema cho "' . $active_item['label'] . '" thành công!';
            // Nạp lại dữ liệu sau khi lưu
            $items = admin_get_seo_items_by_group($group);
            if (isset($items[$active_key])) {
                $active_item = $items[$active_key];
            }
        }

        $data = array(
            'groups'       => $groups,
            'active_group' => $group,
            'items'        => $items,
            'active_key'   => $active_key,
            'active_item'  => $active_item,
            'seo_meta'     => ($active_item !== null && isset($active_item['seo_meta'])) ? $active_item['seo_meta'] : array(),
            'saved_msg'    => $saved_msg,
        );

        $this->load->view('seo_view/index', $data);
    }
}
