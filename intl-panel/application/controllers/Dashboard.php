<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
        $this->load->model('Shipment_model');
        $this->load->model('Customer_model');
        $this->load->model('Master_model');
    }

    public function index() {
        $role_id = $this->session->userdata('role_id');
        $data['page_title'] = 'Dashboard';

        // Load Master Data for International Rate Calculator Modal (Super Admin only)
        if ($role_id == 1) {
            $data['countries']        = $this->Master_model->get_countries();
            $data['courier_partners'] = $this->Master_model->get_courier_partners();
            $data['service_types']    = $this->Master_model->get_service_types();
        }

        if ($role_id == 4) {
            // Customer Dashboard
            $customer_id = $this->session->userdata('customer_id');
            $data['customer'] = $this->Customer_model->get_customers($customer_id);
            $data['has_wallet_funds'] = $this->Customer_model->has_wallet_funds($customer_id);
            $data['wallet_balance'] = $data['has_wallet_funds'] ? $this->Customer_model->get_wallet_balance($customer_id) : 0.00;
            $data['unpaid_outstanding'] = $this->Customer_model->get_unpaid_outstanding($customer_id);
            
            // Counts
            $this->db->where('customer_id', $customer_id);
            $this->db->where('deleted_at IS NULL');
            $data['total_shipments'] = $this->db->count_all_results('shipment_master');

            $this->db->where('customer_id', $customer_id);
            $this->db->where('verification_status', 'Pending');
            $this->db->where('deleted_at IS NULL');
            $data['pending_verifications'] = $this->db->count_all_results('shipment_master');

            // Recent shipments
            $this->db->select('shipment_master.*, countries.country_name as destination_country');
            $this->db->from('shipment_master');
            $this->db->join('countries', 'countries.id = shipment_master.destination_country_id');
            $this->db->where('shipment_master.customer_id', $customer_id);
            $this->db->where('shipment_master.deleted_at IS NULL');
            $this->db->order_by('shipment_master.id', 'DESC');
            $this->db->limit(5);
            $data['recent_shipments'] = $this->db->get()->result();

            // Recent wallet transactions
            $this->db->limit(5);
            $this->db->order_by('id', 'DESC');
            $data['wallet_transactions'] = $this->db->get_where('customer_wallet_transactions', array('customer_id' => $customer_id))->result();

            $data['view_path'] = 'dashboard/customer';
        } else {
            // Admin/Staff Dashboard
            // Today's Bookings
            if ($role_id == 3) {
                $this->db->where('created_by', $this->session->userdata('user_id'));
            } elseif ($role_id == 2) {
                $this->db->where('branch_id', $this->session->userdata('branch_id'));
            }
            $this->db->where('booking_date', date('Y-m-d'));
            $this->db->where('deleted_at IS NULL');
            $data['today_bookings'] = $this->db->count_all_results('shipment_master');

            // Today's Revenue
            $this->db->select_sum('estimated_charges');
            if ($role_id == 3) {
                $this->db->where('created_by', $this->session->userdata('user_id'));
            } elseif ($role_id == 2) {
                $this->db->where('branch_id', $this->session->userdata('branch_id'));
            }
            $this->db->where('booking_date', date('Y-m-d'));
            $this->db->where('deleted_at IS NULL');
            $rev_q = $this->db->get('shipment_master')->row();
            $data['today_revenue'] = $rev_q ? (float)$rev_q->estimated_charges : 0.00;

            // Pending Pickups
            if ($role_id == 3) {
                $this->db->where("shipment_id IN (SELECT id FROM shipment_master WHERE deleted_at IS NULL AND created_by = " . intval($this->session->userdata('user_id')) . ")");
            } elseif ($role_id == 2) {
                $this->db->where("shipment_id IN (SELECT id FROM shipment_master WHERE deleted_at IS NULL AND branch_id = " . intval($this->session->userdata('branch_id')) . ")");
            } else {
                $this->db->where("shipment_id IN (SELECT id FROM shipment_master WHERE deleted_at IS NULL)");
            }
            $this->db->where('status', 'Requested');
            $data['pending_pickups'] = $this->db->count_all_results('pickup_requests');

            // Pending Customer Verification
            if ($role_id == 3) {
                $this->db->where('created_by', $this->session->userdata('user_id'));
            } elseif ($role_id == 2) {
                $this->db->where('branch_id', $this->session->userdata('branch_id'));
            }
            $this->db->where('verification_status', 'Pending');
            $this->db->where('deleted_at IS NULL');
            $data['pending_verification'] = $this->db->count_all_results('shipment_master');

            // Detailed verification status counts
            if ($role_id == 3) {
                $this->db->where('created_by', $this->session->userdata('user_id'));
            } elseif ($role_id == 2) {
                $this->db->where('branch_id', $this->session->userdata('branch_id'));
            }
            $this->db->where('declaration_status', 'Pending')->where('deleted_at IS NULL');
            $data['pending_declaration'] = $this->db->count_all_results('shipment_master');

            if ($role_id == 3) {
                $this->db->where('created_by', $this->session->userdata('user_id'));
            } elseif ($role_id == 2) {
                $this->db->where('branch_id', $this->session->userdata('branch_id'));
            }
            $this->db->where('terms_status', 'Pending')->where('deleted_at IS NULL');
            $data['pending_terms'] = $this->db->count_all_results('shipment_master');

            if ($role_id == 3) {
                $this->db->where('created_by', $this->session->userdata('user_id'));
            } elseif ($role_id == 2) {
                $this->db->where('branch_id', $this->session->userdata('branch_id'));
            }
            $this->db->where('otp_verification_status', 'Pending')->where('deleted_at IS NULL');
            $data['pending_otp'] = $this->db->count_all_results('shipment_master');

            // Ready For Dispatch
            if ($role_id == 3) {
                $this->db->where('created_by', $this->session->userdata('user_id'));
            } elseif ($role_id == 2) {
                $this->db->where('branch_id', $this->session->userdata('branch_id'));
            }
            $this->db->where('status', 'Ready For Dispatch')->where('deleted_at IS NULL');
            $data['ready_for_dispatch'] = $this->db->count_all_results('shipment_master');

            // In Transit
            if ($role_id == 3) {
                $this->db->where('created_by', $this->session->userdata('user_id'));
            } elseif ($role_id == 2) {
                $this->db->where('branch_id', $this->session->userdata('branch_id'));
            }
            $this->db->where_not_in('status', array('Booking Created', 'Verification Pending', 'Ready For Dispatch', 'Delivered', 'Returned', 'Cancelled'));
            $this->db->where('deleted_at IS NULL');
            $data['in_transit'] = $this->db->count_all_results('shipment_master');

            // Delivered
            if ($role_id == 3) {
                $this->db->where('created_by', $this->session->userdata('user_id'));
            } elseif ($role_id == 2) {
                $this->db->where('branch_id', $this->session->userdata('branch_id'));
            }
            $this->db->where('status', 'Delivered')->where('deleted_at IS NULL');
            $data['delivered'] = $this->db->count_all_results('shipment_master');

            // Active Customers
            if ($role_id == 3) {
                $this->db->where("id IN (SELECT DISTINCT customer_id FROM shipment_master WHERE deleted_at IS NULL AND created_by = " . intval($this->session->userdata('user_id')) . ")");
            } elseif ($role_id == 2) {
                $this->db->where("id IN (SELECT DISTINCT customer_id FROM shipment_master WHERE deleted_at IS NULL AND branch_id = " . intval($this->session->userdata('branch_id')) . ")");
            }
            $this->db->where('status', 'Active')->where('deleted_at IS NULL');
            $data['active_customers'] = $this->db->count_all_results('customers');

            // Active Franchises
            $this->db->where('status', 'Active')->where('deleted_at IS NULL');
            if ($role_id == 3 || $role_id == 2) {
                $data['active_franchises'] = 0;
            } else {
                $data['active_franchises'] = $this->db->count_all_results('franchises');
            }

            // Pending KYC & Total bookings
            if ($role_id == 3 || $role_id == 2) {
                if ($role_id == 3) {
                    $this->db->where('created_by', $this->session->userdata('user_id'));
                } else {
                    $this->db->where('branch_id', $this->session->userdata('branch_id'));
                }
                $this->db->where('deleted_at IS NULL');
                $data['total_bookings'] = $this->db->count_all_results('shipment_master');
                $data['pending_kyc'] = 0;
            } else {
                $this->db->where('status', 'pending');
                $this->db->where("customer_id IN (SELECT id FROM customers WHERE deleted_at IS NULL)");
                $data['pending_kyc'] = $this->db->count_all_results('customer_kyc');
                
                $this->db->where('deleted_at IS NULL');
                $data['total_bookings'] = $this->db->count_all_results('shipment_master');
            }

            // Delayed / Idle Shipments
            $idle_sql = "
                SELECT 
                    SUM(CASE WHEN idle_days <= 1 THEN 1 ELSE 0 END) as idle_green,
                    SUM(CASE WHEN idle_days >= 2 AND idle_days <= 3 THEN 1 ELSE 0 END) as idle_yellow,
                    SUM(CASE WHEN idle_days > 3 THEN 1 ELSE 0 END) as idle_red
                FROM (
                    SELECT DATEDIFF(CURRENT_DATE(), DATE(COALESCE(st.date_time, sm.booking_date))) as idle_days
                    FROM shipment_master sm
                    LEFT JOIN (
                        SELECT t1.shipment_id, t1.date_time
                        FROM shipment_tracking t1
                        INNER JOIN (
                            SELECT shipment_id, MAX(date_time) as max_date
                            FROM shipment_tracking
                            GROUP BY shipment_id
                        ) t2 ON t1.shipment_id = t2.shipment_id AND t1.date_time = t2.max_date
                        GROUP BY t1.shipment_id
                    ) st ON sm.id = st.shipment_id
                    WHERE sm.status NOT IN ('Delivered', 'Cancelled')
                    AND sm.deleted_at IS NULL
            ";

            if ($role_id == 3) {
                $idle_sql .= " AND sm.created_by = " . intval($this->session->userdata('user_id'));
            } elseif ($role_id == 2) {
                $idle_sql .= " AND sm.branch_id = " . intval($this->session->userdata('branch_id'));
            }

            $idle_sql .= " ) as counts";

            $idle_query = $this->db->query($idle_sql)->row();
            $data['idle_green'] = $idle_query ? (int)$idle_query->idle_green : 0;
            $data['idle_yellow'] = $idle_query ? (int)$idle_query->idle_yellow : 0;
            $data['idle_red'] = $idle_query ? (int)$idle_query->idle_red : 0;

            $data['view_path'] = 'dashboard/admin';

            // CHARTS COMPILING

            // 1. Monthly Revenue (last 6 months)
            $months = array();
            $revenues = array();
            for ($i = 5; $i >= 0; $i--) {
                $m = date('Y-m', strtotime("-$i months"));
                $months[] = date('M Y', strtotime("-$i months"));
                
                $this->db->select_sum('estimated_charges');
                $this->db->like('booking_date', $m, 'after');
                if ($role_id == 3) {
                    $this->db->where('created_by', $this->session->userdata('user_id'));
                } elseif ($role_id == 2) {
                    $this->db->where('branch_id', $this->session->userdata('branch_id'));
                }
                $this->db->where('deleted_at IS NULL');
                $q = $this->db->get('shipment_master')->row();
                $revenues[] = $q ? (float)$q->estimated_charges : 0.00;
            }
            $data['chart_months'] = json_encode($months);
            $data['chart_revenues'] = json_encode($revenues);

            // 2. Country Wise Shipments (group destination country)
            $this->db->select('countries.country_name, COUNT(shipment_master.id) as count');
            $this->db->from('shipment_master');
            $this->db->join('countries', 'countries.id = shipment_master.destination_country_id');
            if ($role_id == 3) {
                $this->db->where('shipment_master.created_by', $this->session->userdata('user_id'));
            } elseif ($role_id == 2) {
                $this->db->where('shipment_master.branch_id', $this->session->userdata('branch_id'));
            }
            $this->db->where('shipment_master.deleted_at IS NULL');
            $this->db->group_by('shipment_master.destination_country_id');
            $this->db->limit(5);
            $countries_q = $this->db->get()->result();
            
            $country_labels = array();
            $country_counts = array();
            foreach ($countries_q as $row) {
                $country_labels[] = $row->country_name;
                $country_counts[] = (int)$row->count;
            }
            $data['chart_countries'] = json_encode($country_labels);
            $data['chart_country_counts'] = json_encode($country_counts);

            // 3. Courier Partner Performance
            $this->db->select('courier_partners.partner_name, COUNT(shipment_master.id) as count');
            $this->db->from('shipment_master');
            $this->db->join('courier_partners', 'courier_partners.id = shipment_master.courier_partner_id');
            if ($role_id == 3) {
                $this->db->where('shipment_master.created_by', $this->session->userdata('user_id'));
            } elseif ($role_id == 2) {
                $this->db->where('shipment_master.branch_id', $this->session->userdata('branch_id'));
            }
            $this->db->where('shipment_master.deleted_at IS NULL');
            $this->db->group_by('shipment_master.courier_partner_id');
            $couriers_q = $this->db->get()->result();

            $courier_labels = array();
            $courier_counts = array();
            foreach ($couriers_q as $row) {
                $courier_labels[] = $row->partner_name;
                $courier_counts[] = (int)$row->count;
            }
            $data['chart_couriers'] = json_encode($courier_labels);
            $data['chart_courier_counts'] = json_encode($courier_counts);

            // 4. Delivery Success Rate (Delivered vs Exception / Out for Delivery / etc.)
            if ($role_id == 3) {
                $this->db->where('created_by', $this->session->userdata('user_id'));
            } elseif ($role_id == 2) {
                $this->db->where('branch_id', $this->session->userdata('branch_id'));
            }
            $this->db->where('deleted_at IS NULL');
            $total_all = $this->db->count_all_results('shipment_master');
            $success_rate = $total_all > 0 ? round(($data['delivered'] / $total_all) * 100, 1) : 100;
            $data['delivery_success_rate'] = $success_rate;

            $data['view_path'] = 'dashboard/admin';
        }
        $this->load->view('templates/dashboard_layout', $data);
    }

    public function test_mail()
    {
        $this->load->library('email');

        $config['protocol'] = 'smtp'; 
        $config['smtp_host'] = 'smtp.hostinger.com';
        $config['smtp_user'] = 'noreply@couriersyndicate.co.in'; 
        $config['smtp_pass'] = 'bmhz-mlo3-pcwc-e1n0';
        $config['smtp_port'] = 465;
        $config['smtp_crypto'] = 'ssl';
        $config['mailtype'] = 'html';
        $config['charset'] = 'utf-8';
        $config['newline'] = "\r\n";
        $config['crlf'] = "\r\n";
        $config['wordwrap'] = TRUE;
        $this->email->initialize($config);
        $this->email->from('noreply@couriersyndicate.co.in', 'Courier Syndicate'); 
        $this->email->to('selvanramesh@gmail.com');
        $this->email->reply_to("noreply@couriersyndicate.co.in", "Admin - Courier Syndicate");
        $this->email->subject('Test Email - Hostinger SMTP');
        $this->email->message('Hello World! This test mail using Hostinger SMTP');

        if ($this->email->send()) {
            echo 'Email sent successfully';
        } else {
            echo 'Email sending failed';
            echo $this->email->print_debugger();
        }
    }     
    public function ajax_delayed_shipments() {
        //if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        $type = $this->input->post('type');
        $role_id = $this->session->userdata('role_id');

        $sql = "
            SELECT sm.id as shipment_id, sm.awb_number, dest.country_name as destination_country, 
                   c.name as customer_name, sm.status as master_status,
                   st.status as tracking_status, st.date_time as last_update_date,
                   DATEDIFF(CURRENT_DATE(), DATE(COALESCE(st.date_time, sm.booking_date))) as idle_days
            FROM shipment_master sm
            LEFT JOIN customers c ON sm.customer_id = c.id
            LEFT JOIN countries dest ON sm.destination_country_id = dest.id
            LEFT JOIN (
                SELECT t1.shipment_id, t1.date_time, t1.status
                FROM shipment_tracking t1
                INNER JOIN (
                    SELECT shipment_id, MAX(date_time) as max_date
                    FROM shipment_tracking
                    GROUP BY shipment_id
                ) t2 ON t1.shipment_id = t2.shipment_id AND t1.date_time = t2.max_date
                GROUP BY t1.shipment_id
            ) st ON sm.id = st.shipment_id
            WHERE sm.status NOT IN ('Delivered', 'Cancelled')
            AND sm.deleted_at IS NULL
        ";

        if ($role_id == 3) {
            $sql .= " AND sm.created_by = " . intval($this->session->userdata('user_id'));
        } elseif ($role_id == 2) {
            $sql .= " AND sm.branch_id = " . intval($this->session->userdata('branch_id'));
        }

        if ($type == 'green') {
            $sql .= " HAVING idle_days <= 1 ";
        } elseif ($type == 'yellow') {
            $sql .= " HAVING idle_days >= 2 AND idle_days <= 3 ";
        } elseif ($type == 'red') {
            $sql .= " HAVING idle_days > 3 ";
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid type']);
            return;
        }
        
        $sql .= " ORDER BY idle_days DESC, sm.booking_date DESC LIMIT 50";

        $query = $this->db->query($sql);
        $result = $query->result_array();

        echo json_encode(['status' => 'success', 'data' => $result]);
    }

    /**
     * AJAX endpoint for International Rate Calculator Modal on Dashboard
     */
    public function calculate_rate_ajax() {
        if ($this->session->userdata('role_id') != 1) {
            $this->output
                ->set_status_header(403)
                ->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'status'  => 'error',
                    'message' => 'Access Denied. Only Super Admin can use the Rate Calculator.'
                )));
            return;
        }

        $dest_id       = intval($this->input->post('destination_country_id'));
        $shipment_type = $this->input->post('shipment_type') ?: 'Non-Documents';
        $actual_weight = floatval($this->input->post('actual_weight'));
        $length        = floatval($this->input->post('length'));
        $width         = floatval($this->input->post('width'));
        $height        = floatval($this->input->post('height'));
        $partner_id    = intval($this->input->post('courier_partner_id'));
        $service_type  = $this->input->post('service_type') ?: 'All';
        $transit_mode  = $this->input->post('transit_mode') ?: 'All';
        $pincode       = trim($this->input->post('pincode'));
        $city          = trim($this->input->post('city'));
        $shrt_code     = trim($this->input->post('shrt_code'));
        $zone          = trim($this->input->post('zone'));
        $state         = trim($this->input->post('state'));
        $box_weights   = $this->input->post('box_weights');
        if (!is_array($box_weights)) {
            $box_weights = array();
        }

        if (!$dest_id) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Please select a destination country.')));
            return;
        }

        // Calculate volumetric weight: (L x W x H) / 5000 (IATA volumetric standard)
        $volumetric_weight = 0.00;
        if ($length > 0 && $width > 0 && $height > 0) {
            $volumetric_weight = round(($length * $width * $height) / 5000, 3);
        }

        // Chargeable weight is the greater of actual weight or volumetric weight
        $chargeable_weight = max($actual_weight, $volumetric_weight);
        if ($chargeable_weight <= 0) {
            $chargeable_weight = 0.500;
        }

        $result = $this->Master_model->calculate_international_rate_options(
            $dest_id,
            $chargeable_weight,
            $shipment_type,
            $partner_id,
            $service_type,
            $pincode,
            $city,
            $transit_mode,
            $shrt_code,
            $zone,
            $state,
            $box_weights
        );

        if ($result['status'] === 'success') {
            $result['actual_weight']         = $actual_weight;
            $result['volumetric_weight']     = $volumetric_weight;
            $result['is_volumetric_applied'] = ($volumetric_weight > $actual_weight && $volumetric_weight > 0);
            $result['dimensions']            = array(
                'length' => $length,
                'width'  => $width,
                'height' => $height
            );
        }

        $result['csrf_token_name'] = $this->security->get_csrf_token_name();
        $result['csrf_hash']       = $this->security->get_csrf_hash();

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($result));
    }

    /**
     * AJAX endpoint for ODA location suggestions in Rate Calculator
     * Returns matching ODA postal codes and cities based on destination country and typed characters
     */
    public function oda_suggestions_ajax() {
        if ($this->session->userdata('role_id') != 1) {
            $this->output
                ->set_status_header(403)
                ->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'status'  => 'error',
                    'message' => 'Access Denied. Only Super Admin can access Rate Calculator ODA suggestions.',
                    'items'   => array()
                )));
            return;
        }

        $country_id   = intval($this->input->get_post('country_id'));
        $q            = trim($this->input->get_post('q'));
        $type         = trim($this->input->get_post('type')) ?: 'all';
        $transit_mode = trim($this->input->get_post('transit_mode')) ?: '';

        if (!$country_id) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'status'  => 'error',
                    'message' => 'Please select a destination country first.',
                    'items'   => array()
                )));
            return;
        }

        $items = $this->Master_model->search_oda_suggestions($country_id, $q, $type, 30, $transit_mode);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'status'     => 'success',
                'country_id' => $country_id,
                'count'      => count($items),
                'items'      => $items
            )));
    }

    /**
     * AJAX endpoint for live box weight allowance check in Rate Calculator
     */
    public function box_allowance_ajax() {
        if ($this->session->userdata('role_id') != 1) {
            $this->output
                ->set_status_header(403)
                ->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Access Denied.')));
            return;
        }

        $country_id   = intval($this->input->get_post('country_id'));
        $partner_id   = intval($this->input->get_post('partner_id'));
        $service_type = trim((string)$this->input->get_post('service_type'));
        $state        = trim((string)$this->input->get_post('state'));
        $weight       = floatval($this->input->get_post('weight'));

        if ($country_id <= 0 || $partner_id <= 0 || $weight <= 0) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'success', 'box_allowance' => NULL)));
            return;
        }

        $advisory = $this->Master_model->get_advisory_for_calculator($country_id, $partner_id, $service_type, $state);
        $allowance = $this->Master_model->compute_box_allowance($weight, $advisory);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'status'        => 'success',
                'box_allowance' => $allowance
            )));
    }

    /**
     * Super Admin Command Center Preview (Role 1 Only - Not in Left Menu)
     */
    public function super_admin() {
        if ($this->session->userdata('role_id') != 1) {
            show_404();
            return;
        }

        $this->load->model('Super_dashboard_model');
        $range = $this->input->get('range') ?: 'month';
        $from_date = trim((string)$this->input->get('from_date'));
        $to_date   = trim((string)$this->input->get('to_date'));
        if (!in_array($range, array('today', '7d', 'month', '6m', 'all', 'custom'))) {
            $range = 'month';
        }
        if ($range === 'custom' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from_date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to_date))) {
            $range = 'month';
        }

        $data['page_title']       = 'Super Admin Command Center';
        $data['active_range']     = $range;
        $data['from_date']        = $from_date ?: date('Y-m-01');
        $data['to_date']          = $to_date ?: date('Y-m-d');
        $data['countries']        = $this->Master_model->get_countries();
        $data['courier_partners'] = $this->Master_model->get_courier_partners();
        $data['service_types']    = $this->Master_model->get_service_types();

        $data['kpis']             = $this->Super_dashboard_model->get_executive_kpis($range, $from_date, $to_date);
        $data['pipeline']         = $this->Super_dashboard_model->get_pipeline_and_alerts($range, $from_date, $to_date);
        $data['financial_trend']  = $this->Super_dashboard_model->get_financial_trend();
        $data['leaderboard']      = $this->Super_dashboard_model->get_network_leaderboard($range, $from_date, $to_date);
        $data['corridors']        = $this->Super_dashboard_model->get_carrier_and_corridor_stats($range, $from_date, $to_date);
        $data['master_health']    = $this->Super_dashboard_model->get_master_health();
        $data['live_feeds']       = $this->Super_dashboard_model->get_live_feeds();

        $data['view_path']        = 'dashboard/super_admin';
        $this->load->view('templates/dashboard_layout', $data);
    }

    /**
     * AJAX endpoint for Super Admin Command Center timeframe switching
     */
    public function super_admin_data() {
        if ($this->session->userdata('role_id') != 1) {
            $this->output->set_status_header(403)->set_content_type('application/json')
                 ->set_output(json_encode(array('status' => 'error', 'message' => 'Access Denied')));
            return;
        }

        $this->load->model('Super_dashboard_model');
        $range = $this->input->get_post('range') ?: 'month';
        $from_date = trim((string)$this->input->get_post('from_date'));
        $to_date   = trim((string)$this->input->get_post('to_date'));
        if (!in_array($range, array('today', '7d', 'month', '6m', 'all', 'custom'))) {
            $range = 'month';
        }
        if ($range === 'custom' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from_date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to_date))) {
            $range = 'month';
        }

        $payload = array(
            'status'      => 'success',
            'range'       => $range,
            'kpis'        => $this->Super_dashboard_model->get_executive_kpis($range, $from_date, $to_date),
            'pipeline'    => $this->Super_dashboard_model->get_pipeline_and_alerts($range, $from_date, $to_date),
            'leaderboard' => $this->Super_dashboard_model->get_network_leaderboard($range, $from_date, $to_date),
            'corridors'   => $this->Super_dashboard_model->get_carrier_and_corridor_stats($range, $from_date, $to_date)
        );

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($payload));
    }

    /**
     * AJAX endpoint to resolve effective partner rate field flags by Country + Partner + Service Type
     */
    public function rate_field_flags_ajax() {
        if ($this->session->userdata('role_id') != 1) {
            $this->output->set_status_header(403)->set_content_type('application/json')
                 ->set_output(json_encode(array('status' => 'error', 'message' => 'Access Denied.')));
            return;
        }

        $country_id   = intval($this->input->get_post('country_id'));
        $partner_id   = intval($this->input->get_post('partner_id'));
        $service_type = trim((string)$this->input->get_post('service_type'));
        $context      = array(
            'postal_code' => trim((string)$this->input->get_post('postal_code')),
            'state'       => trim((string)$this->input->get_post('state')),
            'zone'        => trim((string)$this->input->get_post('zone')),
            'shrt_code'   => trim((string)$this->input->get_post('shrt_code'))
        );

        $res = $this->Master_model->get_rate_field_options_for_calculator($country_id, $partner_id, $service_type, $context);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'status'  => 'success',
                'flags'   => $res['flags'],
                'options' => $res['options']
            )));
    }

    /**
     * Innovative Super Admin Dashboard v2 (Hidden Data, Leakage, Yield & Risk Intelligence)
     * Preview URL: /intl-panel/dashboard/super-admin-v2 (Role 1 Only)
     */
    public function super_admin_v2() {
        if ($this->session->userdata('role_id') != 1) {
            show_404();
            return;
        }

        $this->load->model('Super_dashboard_v2_model');
        $range     = $this->input->get('range') ?: 'month';
        $from_date = trim((string)$this->input->get('from_date'));
        $to_date   = trim((string)$this->input->get('to_date'));
        if (!in_array($range, array('today', '7d', 'month', '6m', 'all', 'custom'))) {
            $range = 'month';
        }
        if ($range === 'custom' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from_date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to_date))) {
            $range = 'month';
        }

        $data['page_title']       = 'Executive Intelligence Dashboard v2';
        $data['active_range']     = $range;
        $data['from_date']        = $from_date ?: date('Y-m-01');
        $data['to_date']          = $to_date ?: date('Y-m-d');
        $data['countries']        = $this->Master_model->get_countries();
        $data['courier_partners'] = $this->Master_model->get_courier_partners();
        $data['service_types']    = $this->Master_model->get_service_types();

        $data['leakage']          = $this->Super_dashboard_v2_model->get_leakage_and_aging($range, $from_date, $to_date);
        $data['yield']            = $this->Super_dashboard_v2_model->get_weight_and_yield_analytics($range, $from_date, $to_date);
        $data['compliance']       = $this->Super_dashboard_v2_model->get_compliance_and_risk($range, $from_date, $to_date);
        $data['network']          = $this->Super_dashboard_v2_model->get_master_gaps_and_network();
        $data['payment_mix']      = $this->Super_dashboard_v2_model->get_payment_mode_mix($range, $from_date, $to_date);

        $data['view_path']        = 'dashboard/super_admin_v2';
        $this->load->view('templates/dashboard_layout', $data);
    }

    /**
     * AJAX endpoint for Dashboard v2 timeframe switching
     */
    public function super_admin_v2_data() {
        if ($this->session->userdata('role_id') != 1) {
            $this->output->set_status_header(403)->set_content_type('application/json')
                 ->set_output(json_encode(array('status' => 'error', 'message' => 'Access Denied')));
            return;
        }

        $this->load->model('Super_dashboard_v2_model');
        $range     = $this->input->get_post('range') ?: 'month';
        $from_date = trim((string)$this->input->get_post('from_date'));
        $to_date   = trim((string)$this->input->get_post('to_date'));
        if (!in_array($range, array('today', '7d', 'month', '6m', 'all', 'custom'))) {
            $range = 'month';
        }
        if ($range === 'custom' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from_date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to_date))) {
            $range = 'month';
        }

        $payload = array(
            'status'      => 'success',
            'range'       => $range,
            'leakage'     => $this->Super_dashboard_v2_model->get_leakage_and_aging($range, $from_date, $to_date),
            'yield'       => $this->Super_dashboard_v2_model->get_weight_and_yield_analytics($range, $from_date, $to_date),
            'compliance'  => $this->Super_dashboard_v2_model->get_compliance_and_risk($range, $from_date, $to_date),
            'payment_mix' => $this->Super_dashboard_v2_model->get_payment_mode_mix($range, $from_date, $to_date)
        );

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($payload));
    }
}


