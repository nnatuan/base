<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Contact extends CI_Controller
{
    var $title = 'Liên hệ - BASE';
    var $tags = 'lien he base, bao gia keo cha ron, dat lich khao sat thi cong ron';
    var $description = 'Liên hệ BASE để nhận báo giá sỉ keo chà ron Epoxy chính hãng hoặc đặt lịch khảo sát thi công trọn gói miễn phí tại TP.HCM và các tỉnh lân cận.';
    var $cname = '';
    var $cphone = '';
    var $cemail = '';
    var $cservice = '';
    var $carea = '';
    var $ccontent = '';
    var $langsite = '';
    var $msg = '';
    var $msg_type = '';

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
        $this->load->helper('ap_view');
        $this->load->helper('ap_db');
        $this->load->helper('ap_module');
    }

    function index()
    {
        $this->do_process();
    }

    private function do_process()
    {
        $this->handle_post();
        $this->render_view();
    }

    private function handle_post()
    {
        if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            return;
        }

        $this->cname    = trim((string) $this->input->post('cname', true));
        $this->cphone   = trim((string) $this->input->post('cphone', true));
        $this->cemail   = trim((string) $this->input->post('cemail', true));
        $this->cservice = trim((string) $this->input->post('cservice', true));
        $this->carea    = trim((string) $this->input->post('carea', true));
        $this->ccontent = trim((string) $this->input->post('ccontent', true));

        $is_ajax = $this->input->is_ajax_request();

        if ($this->cname === '' || $this->cphone === '') {
            $err_msg = 'Vui lòng nhập đầy đủ họ tên và số điện thoại / Zalo.';
            if ($is_ajax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['status' => 'error', 'message' => $err_msg]);
                exit;
            }
            $this->msg = $err_msg;
            $this->msg_type = 'error';
            return;
        }

        $note_parts = [];
        if ($this->cemail !== '') {
            $note_parts[] = 'Email: ' . $this->cemail;
        }
        if ($this->ccontent !== '') {
            $note_parts[] = $this->ccontent;
        }
        $final_note = implode(' | ', $note_parts);

        $insert_data = [
            'cfullname'     => $this->cname,
            'cphone'        => $this->cphone,
            'caddress'      => $this->carea !== '' ? $this->carea : 'TP. Hồ Chí Minh',
            'cservice'      => $this->cservice !== '' ? $this->cservice : 'Mua vật tư giá sỉ',
            'careas'        => $this->carea !== '' ? $this->carea : '',
            'ddate_booking' => date('Y-m-d'),
            'ctime_booking' => date('H:i:s'),
            'cnote'         => $final_note,
            'nstatus'       => 0,
            'ddate01'       => date('Y-m-d H:i:s'),
        ];

        $this->db->insert(Fget_ap_table('tschedule'), $insert_data);

        $ok_msg = 'Đã gửi yêu cầu thành công! Đội ngũ BASE sẽ liên hệ lại tư vấn và báo giá cho bạn trong thời gian sớm nhất.';
        if ($is_ajax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['status' => 'success', 'message' => $ok_msg]);
            exit;
        }

        $this->msg = $ok_msg;
        $this->msg_type = 'success';
        $this->cname = '';
        $this->cphone = '';
        $this->cemail = '';
        $this->ccontent = '';
    }

    private function render_view()
    {
        $configs_query = $this->db->where('nstatus', 1)->get(Fget_ap_table('tconfig'));
        $site_configs = [];
        if ($configs_query && $configs_query->num_rows() > 0) {
            foreach ($configs_query->result_array() as $row) {
                if (!empty($row['ccode'])) {
                    $site_configs[$row['ccode']] = $row['cvalue'];
                }
            }
        }

        $this->db->where('ccode', 'product_trust');
        $this->db->where('nstatus', 1);
        $this->db->order_by('cindex+0', 'ASC', false);
        $this->db->limit(4);
        $trust_query = $this->db->get(Fget_ap_table('tmodule'));
        $product_trust_items = ($trust_query && $trust_query->num_rows() > 0) ? $trust_query->result_array() : [];

        $data = [
            'title'               => $this->title,
            'tags'                => $this->tags,
            'description'         => $this->description,
            'menu_cat'            => '',
            'menu_news'           => '',
            'menu_top'            => 'contact',
            'langsite'            => $this->langsite,
            'cname'               => $this->cname,
            'cphone'              => $this->cphone,
            'cemail'              => $this->cemail,
            'cservice'            => $this->cservice,
            'carea'               => $this->carea,
            'ccontent'            => $this->ccontent,
            'msg'                 => $this->msg,
            'msg_type'            => $this->msg_type,
            'site_configs'        => $site_configs,
            'product_trust_items' => $product_trust_items,
        ];

        apply_page_seo_meta($data, 'page', 'contact');

        $this->load->view('contact', $data);
    }
}
