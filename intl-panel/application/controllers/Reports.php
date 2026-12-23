<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
        
        // Restrict to Super Admin (1) and Branch Admin (2)
        $role_id = $this->session->userdata('role_id');
        if (!in_array($role_id, array(1, 2))) {
            $this->session->set_flashdata('error', 'You do not have permission to access reports.');
            redirect('dashboard');
        }
        
        $this->load->model('Report_model');
    }

    public function tracking_idle() {
        $data['page_title'] = 'Tracking Idle Report';
        $data['view_path'] = 'reports/tracking_idle';
        
        $from_date = $this->input->post('from_date');
        $to_date = $this->input->post('to_date');
        
        if (empty($from_date)) {
            $from_date = date('Y-m-d', strtotime('-30 days')); // Default to last 30 days
        }
        if (empty($to_date)) {
            $to_date = date('Y-m-d'); 
        }
        
        $data['from_date'] = $from_date;
        $data['to_date'] = $to_date;
        $data['results'] = $this->Report_model->get_tracking_idle_report($from_date, $to_date);

        $this->load->view('templates/dashboard_layout', $data);
    }

    public function audit_logs() {
        if ($this->session->userdata('role_id') != 1) {
            $this->session->set_flashdata('error', 'Only Super Admin can access System Audit Logs.');
            redirect('dashboard');
            return;
        }

        $from_date = trim((string)$this->input->post('from_date')) ?: date('Y-m-d', strtotime('-7 days'));
        $to_date   = trim((string)$this->input->post('to_date')) ?: date('Y-m-d');
        $user_id   = intval($this->input->post('user_id'));
        $keyword   = trim((string)$this->input->post('keyword'));

        $this->db->select('al.*, u.username, r.name as role_name');
        $this->db->from('audit_logs al');
        $this->db->join('users u', 'u.id = al.user_id', 'left');
        $this->db->join('roles r', 'r.id = u.role_id', 'left');
        $this->db->where('DATE(al.created_at) >=', $from_date);
        $this->db->where('DATE(al.created_at) <=', $to_date);
        if ($user_id > 0) {
            $this->db->where('al.user_id', $user_id);
        }
        if ($keyword !== '') {
            $this->db->group_start()
                     ->like('al.action', $keyword)
                     ->or_like('al.details', $keyword)
                     ->or_like('al.ip_address', $keyword)
                     ->group_end();
        }
        $this->db->order_by('al.id', 'DESC');
        $this->db->limit(500);
        $data['logs'] = $this->db->get()->result();

        $data['users_list'] = $this->db->select('id, username')
                                       ->where('deleted_at IS NULL')
                                       ->order_by('username', 'ASC')
                                       ->get('users')->result();

        $data['from_date']  = $from_date;
        $data['to_date']    = $to_date;
        $data['user_id']    = $user_id;
        $data['keyword']    = $keyword;
        $data['page_title'] = 'System Audit Logs';
        $data['view_path']  = 'reports/audit_logs';

        $this->load->view('templates/dashboard_layout', $data);
    }
}
