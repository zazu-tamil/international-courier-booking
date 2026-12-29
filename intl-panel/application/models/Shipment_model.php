<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Shipment_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->model('Audit_model');
        $this->load->model('Customer_model');
        $this->load->model('Master_model');
    }

    public function generate_awb_number() {
        $prefix = "INT41";
        
        $this->db->select("MAX(CAST(SUBSTRING(awb_number, " . (strlen($prefix) + 1) . ") AS UNSIGNED)) as max_seq", FALSE);
        $this->db->from('shipment_master');
        $this->db->like('awb_number', $prefix, 'after');
        $query = $this->db->get();

        $max_seq = 0;
        if ($query->num_rows() > 0 && $query->row()->max_seq !== NULL) {
            $max_seq = intval($query->row()->max_seq);
        }

        $seq = $max_seq + 1;

        do {
            $candidate_awb = $prefix . str_pad($seq, 6, '0', STR_PAD_LEFT);
            $check = $this->db->get_where('shipment_master', array('awb_number' => $candidate_awb))->num_rows();
            if ($check > 0) {
                $seq++;
            } else {
                break;
            }
        } while (true);

        return $candidate_awb;
    }

    public function get_shipments($id = NULL, $customer_id = NULL, $from_date = NULL, $to_date = NULL) {
        $this->db->select('shipment_master.*, 
            s.name as sender_name, s.company_name as sender_company, s.mobile as sender_mobile, s.alternate_mobile as sender_alt_mobile, s.whatsapp_number as sender_whatsapp, s.email as sender_email, s.address as sender_address, s.city as sender_city, s.state as sender_state, s.zip_code as sender_zip,
            r.name as receiver_name, r.company_name as receiver_company, r.mobile as receiver_mobile, r.alternate_mobile as receiver_alt_mobile, r.whatsapp_number as receiver_whatsapp, r.email as receiver_email, r.address as receiver_address, r.city as receiver_city, r.state as receiver_state, r.zip_code as receiver_zip,
            co.country_name as origin_country_name, cd.country_name as dest_country_name,
            cp.partner_name as courier_partner_name,
            cust.name as customer_profile_name, cust.customer_type as customer_profile_type,
            ck.status as kyc_status');
        $this->db->from('shipment_master');
        $this->db->join('shipment_sender s', 's.shipment_id = shipment_master.id', 'left');
        $this->db->join('shipment_receiver r', 'r.shipment_id = shipment_master.id', 'left');
        $this->db->join('countries co', 'co.id = shipment_master.origin_country_id', 'left');
        $this->db->join('countries cd', 'cd.id = shipment_master.destination_country_id', 'left');
        $this->db->join('courier_partners cp', 'cp.id = shipment_master.courier_partner_id', 'left');
        $this->db->join('customers cust', 'cust.id = shipment_master.customer_id', 'left');
        $this->db->join('customer_kyc ck', 'ck.customer_id = shipment_master.customer_id', 'left');
        $this->db->where('shipment_master.deleted_at IS NULL');

        if ($this->session->userdata('role_id') == 3) {
            $this->db->where('shipment_master.created_by', $this->session->userdata('user_id'));
        }

        if ($customer_id) {
            $this->db->where('shipment_master.customer_id', $customer_id);
        }

        if (!empty($from_date)) {
            $this->db->where('shipment_master.booking_date >=', $from_date);
        }

        if (!empty($to_date)) {
            $this->db->where('shipment_master.booking_date <=', $to_date);
        }

        if ($id) {
            $this->db->where('shipment_master.id', $id);
            return $this->db->get()->row();
        }
        $this->db->order_by('shipment_master.booking_date', 'DESC');
        $this->db->order_by('shipment_master.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_shipment_by_awb($awb_number) {
        $this->db->select('shipment_master.*, 
            s.name as sender_name, s.company_name as sender_company, s.mobile as sender_mobile, s.alternate_mobile as sender_alt_mobile, s.email as sender_email, s.address as sender_address, s.city as sender_city, s.state as sender_state, s.zip_code as sender_zip,
            r.name as receiver_name, r.company_name as receiver_company, r.mobile as receiver_mobile, r.alternate_mobile as receiver_alt_mobile, r.email as receiver_email, r.address as receiver_address, r.city as receiver_city, r.state as receiver_state, r.zip_code as receiver_zip,
            co.country_name as origin_country_name, cd.country_name as dest_country_name,
            cp.partner_name as courier_partner_name,
            cust.name as customer_profile_name, cust.customer_type as customer_profile_type,
            ck.status as kyc_status');
        $this->db->from('shipment_master');
        $this->db->join('shipment_sender s', 's.shipment_id = shipment_master.id', 'left');
        $this->db->join('shipment_receiver r', 'r.shipment_id = shipment_master.id', 'left');
        $this->db->join('countries co', 'co.id = shipment_master.origin_country_id', 'left');
        $this->db->join('countries cd', 'cd.id = shipment_master.destination_country_id', 'left');
        $this->db->join('courier_partners cp', 'cp.id = shipment_master.courier_partner_id', 'left');
        $this->db->join('customers cust', 'cust.id = shipment_master.customer_id', 'left');
        $this->db->join('customer_kyc ck', 'ck.customer_id = shipment_master.customer_id', 'left');
        $this->db->where('shipment_master.deleted_at IS NULL');
        if ($this->session->userdata('role_id') == 3) {
            $this->db->where('shipment_master.created_by', $this->session->userdata('user_id'));
        }
        $this->db->where('shipment_master.awb_number', $awb_number);
        return $this->db->get()->row();
    }

    public function get_boxes($shipment_id) {
        return $this->db->get_where('shipment_boxes', array('shipment_id' => $shipment_id))->result();
    }

    public function get_items($shipment_id) {
        return $this->db->get_where('shipment_items', array('shipment_id' => $shipment_id))->result();
    }

    public function get_shipment_charges($shipment_id) {
        $this->db->select('shipment_charges.*, master_charge_types.charge_name');
        $this->db->from('shipment_charges');
        $this->db->join('master_charge_types', 'master_charge_types.id = shipment_charges.charge_type_id', 'left');
        $this->db->where('shipment_id', $shipment_id);
        return $this->db->get()->result();
    }

    public function get_documents($shipment_id) {
        return $this->db->get_where('shipment_documents', array('shipment_id' => $shipment_id))->result();
    }

    public function get_tracking_timeline($shipment_id) {
        $this->db->select('shipment_tracking.*, users.username as updater_name, branches.name as branch_name, courier_partners.partner_name');
        $this->db->from('shipment_tracking');
        $this->db->join('users', 'users.id = shipment_tracking.updated_by');
        $this->db->join('branches', 'branches.id = shipment_tracking.branch_id', 'left');
        $this->db->join('courier_partners', 'courier_partners.id = shipment_tracking.courier_partner_id', 'left');
        $this->db->where('shipment_tracking.shipment_id', $shipment_id);
        $this->db->order_by('shipment_tracking.date_time', 'ASC');
        return $this->db->get()->result();
    }

    public function get_pickup_request($shipment_id) {
        return $this->db->get_where('pickup_requests', array('shipment_id' => $shipment_id))->row();
    }

    public function ensure_shipment_master_fields() {
        static $checked = FALSE;
        if ($checked) return;
        $checked = TRUE;

        $cols = array(
            'forwarding_number'   => "VARCHAR(100) NULL DEFAULT NULL AFTER `courier_partner_id`",
            'booked_on_behalf_of' => "VARCHAR(150) NULL DEFAULT NULL AFTER `customer_id`"
        );
        foreach ($cols as $col_name => $col_def) {
            $c = $this->db->query("SHOW COLUMNS FROM `shipment_master` LIKE '{$col_name}'");
            if (!$c || $c->num_rows() == 0) {
                $this->db->query("ALTER TABLE `shipment_master` ADD COLUMN `{$col_name}` {$col_def}");
            }
        }
        $awb_col = $this->db->query("SHOW COLUMNS FROM `shipment_master` LIKE 'awb_number'")->row();
        if ($awb_col && strtoupper($awb_col->Null) === 'NO') {
            $this->db->query("ALTER TABLE `shipment_master` MODIFY COLUMN `awb_number` VARCHAR(50) NULL DEFAULT NULL");
        }

        // Allow NULL on FK columns in Draft mode
        $nullable_master_fks = array('destination_country_id', 'courier_partner_id', 'customer_id');
        foreach ($nullable_master_fks as $fk_col) {
            $c = $this->db->query("SHOW COLUMNS FROM `shipment_master` LIKE '{$fk_col}'")->row();
            if ($c && strtoupper($c->Null) === 'NO') {
                $this->db->query("ALTER TABLE `shipment_master` MODIFY COLUMN `{$fk_col}` INT(11) NULL DEFAULT NULL");
            }
        }
        foreach (array('shipment_sender', 'shipment_receiver') as $tbl) {
            $c = $this->db->query("SHOW COLUMNS FROM `{$tbl}` LIKE 'country_id'")->row();
            if ($c && strtoupper($c->Null) === 'NO') {
                $this->db->query("ALTER TABLE `{$tbl}` MODIFY COLUMN `country_id` INT(11) NULL DEFAULT NULL");
            }
        }
    }

    public function book_shipment($data) {
        $this->ensure_shipment_master_fields();
        $this->db->trans_start();

        $is_draft = !empty($data['is_draft']);

        // 1. Determine AWB (NULL for Draft until finalized)
        if ($is_draft) {
            $awb = NULL;
            if (!empty($data['awb_number'])) {
                $exists = $this->db->get_where('shipment_master', array('awb_number' => $data['awb_number']))->num_rows();
                if ($exists > 0) {
                    $this->db->trans_rollback();
                    return 'DUPLICATE_AWB';
                }
                $awb = $data['awb_number'];
            }
        } elseif (!empty($data['awb_number'])) {
            $awb = $data['awb_number'];
            $exists = $this->db->get_where('shipment_master', array('awb_number' => $awb))->num_rows();
            if ($exists > 0) {
                $this->db->trans_rollback();
                return 'DUPLICATE_AWB';
            }
        } else {
            $awb = $this->generate_awb_number();
        }

        // 2. Insert into shipment_master
        $master_data = array(
            'awb_number' => $awb,
            'booking_date' => $data['booking_date'],
            'service_type' => $data['service_type'],
            'shipment_type' => $data['shipment_type'],
            'origin_country_id' => intval($data['origin_country_id']) > 0 ? intval($data['origin_country_id']) : NULL,
            'destination_country_id' => intval($data['destination_country_id']) > 0 ? intval($data['destination_country_id']) : NULL,
            'courier_partner_id' => intval($data['courier_partner_id']) > 0 ? intval($data['courier_partner_id']) : NULL,
            'forwarding_number' => !empty($data['forwarding_number']) ? trim($data['forwarding_number']) : NULL,
            'customer_id' => intval($data['customer_id']) > 0 ? intval($data['customer_id']) : NULL,
            'booked_on_behalf_of' => !empty($data['booked_on_behalf_of']) ? trim($data['booked_on_behalf_of']) : NULL,
            'total_weight' => $data['total_weight'],
            'total_volumetric_weight' => $data['total_volumetric_weight'],
            'chargeable_weight' => $data['chargeable_weight'],
            'total_declared_value' => $data['total_declared_value'],
            'estimated_charges' => $data['estimated_charges'],
            'status' => $is_draft ? 'Draft' : 'Booking Created',
            'verification_status' => 'Pending',
            'declaration_status' => 'Pending',
            'terms_status' => 'Pending',
            'signature_status' => 'Pending',
            'otp_verification_status' => 'Pending',
            'ready_for_dispatch_status' => 'Pending',
            'created_by' => $this->session->userdata('user_id'),
            'branch_id' => $this->session->userdata('branch_id'),
            'franchise_id' => $this->session->userdata('franchise_id'),
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('shipment_master', $master_data);
        $shipment_id = $this->db->insert_id();

        // 2. Insert into shipment_sender
        $sender_data = array(
            'shipment_id'      => $shipment_id,
            'name'             => (string)($data['sender']['name'] ?? ''),
            'company_name'     => $data['sender']['company_name'] ?? NULL,
            'mobile'           => (string)($data['sender']['mobile'] ?? ''),
            'alternate_mobile' => $data['sender']['alternate_mobile'] ?? NULL,
            'whatsapp_number'  => $data['sender']['whatsapp_number'] ?? NULL,
            'email'            => $data['sender']['email'] ?? NULL,
            'address'          => (string)($data['sender']['address'] ?? ''),
            'city'             => (string)($data['sender']['city'] ?? ''),
            'state'            => (string)($data['sender']['state'] ?? ''),
            'country_id'       => intval($data['sender']['country_id'] ?? 0) > 0 ? intval($data['sender']['country_id']) : NULL,
            'zip_code'         => (string)($data['sender']['zip_code'] ?? '')
        );
        $this->db->insert('shipment_sender', $sender_data);

        // 3. Insert into shipment_receiver
        $receiver_data = array(
            'shipment_id'      => $shipment_id,
            'name'             => (string)($data['receiver']['name'] ?? ''),
            'company_name'     => $data['receiver']['company_name'] ?? NULL,
            'mobile'           => (string)($data['receiver']['mobile'] ?? ''),
            'alternate_mobile' => $data['receiver']['alternate_mobile'] ?? NULL,
            'whatsapp_number'  => $data['receiver']['whatsapp_number'] ?? NULL,
            'email'            => $data['receiver']['email'] ?? NULL,
            'address'          => (string)($data['receiver']['address'] ?? ''),
            'city'             => (string)($data['receiver']['city'] ?? ''),
            'state'            => (string)($data['receiver']['state'] ?? ''),
            'country_id'       => intval($data['receiver']['country_id'] ?? 0) > 0 ? intval($data['receiver']['country_id']) : NULL,
            'zip_code'         => (string)($data['receiver']['zip_code'] ?? '')
        );
        $this->db->insert('shipment_receiver', $receiver_data);

        // 4. Insert dynamic boxes
        foreach ($data['boxes'] as $box) {
            $box_data = array(
                'shipment_id' => $shipment_id,
                'box_number' => intval($box['box_number'] ?? 1) ?: 1,
                'length' => floatval($box['length'] ?? 0),
                'width' => floatval($box['width'] ?? 0),
                'height' => floatval($box['height'] ?? 0),
                'actual_weight' => floatval($box['actual_weight'] ?? 0),
                'volumetric_weight' => floatval($box['volumetric_weight'] ?? 0)
            );
            $this->db->insert('shipment_boxes', $box_data);
        }

        // 5. Insert dynamic items
        foreach ($data['items'] as $item) {
            $desc = trim((string)($item['item_description'] ?? ''));
            if ($desc === '') continue;
            $item_data = array(
                'shipment_id' => $shipment_id,
                'item_description' => $desc,
                'hs_code' => $item['hs_code'] ?? NULL,
                'quantity' => max(1, intval($item['quantity'] ?? 1)),
                'unit_value' => floatval($item['unit_value'] ?? 0),
                'total_value' => floatval($item['total_value'] ?? 0),
                'country_of_origin_id' => intval($item['country_of_origin_id'] ?? 0) > 0 ? intval($item['country_of_origin_id']) : NULL,
                'box_no' => intval($item['box_no'] ?? 1) ?: 1
            );
            $this->db->insert('shipment_items', $item_data);
        }

        // 5.5 Insert dynamic charges
        if (isset($data['charges']) && is_array($data['charges'])) {
            foreach ($data['charges'] as $charge) {
                $charge_data = array(
                    'shipment_id' => $shipment_id,
                    'charge_type_id' => $charge['charge_type_id'],
                    'amount' => $charge['amount']
                );
                $this->db->insert('shipment_charges', $charge_data);
            }
        }

        if (!$is_draft) {
            // 6. Create initial tracking status
            $this->add_tracking_stage($shipment_id, 'Booking Created', 'Shipment booking created in system');
            $this->add_tracking_stage($shipment_id, 'Verification Pending', 'Customer verification checklist is required before transit release');

            // 7. Generate invoice
            $this->Customer_model->generate_invoice($shipment_id, $data['estimated_charges']);
        }

        // 8. If pickup requested, create pickup record
        if (isset($data['pickup']) && $data['pickup']['requested'] == TRUE) {
            $pickup_data = array(
                'shipment_id' => $shipment_id,
                'pickup_date' => $data['pickup']['pickup_date'],
                'pickup_time' => $data['pickup']['pickup_time'],
                'address' => $data['sender']['address'] . ', ' . $data['sender']['city'] . ', ' . $data['sender']['state'] . ', ' . $data['sender']['zip_code'],
                'contact_person' => $data['sender']['name'],
                'mobile' => $data['sender']['mobile'],
                'remarks' => 'Auto-generated pickup from booking creation.',
                'status' => 'Requested',
                'created_at' => date('Y-m-d H:i:s')
            );
            $this->db->insert('pickup_requests', $pickup_data);
            $this->add_tracking_stage($shipment_id, 'Pickup Requested', 'Courier pickup request dispatched for customer location');
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $error = $this->db->error();
            error_log("DB Booking Error: " . print_r($error, true));
            return FALSE;
        }

        $this->Audit_model->log_activity('Shipment Booked', 'AWB: ' . $awb);
        return $shipment_id;
    }

    public function add_tracking_stage($shipment_id, $status, $remarks, $date_time = NULL) {
        $user_id = $this->session->userdata('user_id') ? $this->session->userdata('user_id') : 1;
        $branch_id = $this->session->userdata('branch_id') ? $this->session->userdata('branch_id') : 1;
        
        $shipment = $this->db->get_where('shipment_master', array('id' => $shipment_id))->row();
        $branch_row = $branch_id ? $this->db->get_where('branches', array('id' => $branch_id))->row() : NULL;

        $tracking_data = array(
            'shipment_id' => $shipment_id,
            'date_time' => $date_time ? $date_time : date('Y-m-d H:i:s'),
            'location' => $branch_row ? $branch_row->name : 'System Gateway',
            'remarks' => $remarks,
            'updated_by' => $user_id,
            'branch_id' => $branch_id,
            'courier_partner_id' => $shipment ? $shipment->courier_partner_id : NULL,
            'status' => $status,
            'created_at' => date('Y-m-d H:i:s')
        );

        // Update main shipment status
        $this->db->where('id', $shipment_id);
        $this->db->update('shipment_master', array('status' => $status));

        $this->Audit_model->log_activity('Tracking Updated', 'Shipment ID: ' . $shipment_id . ' Status: ' . $status);
        
        $inserted = $this->db->insert('shipment_tracking', $tracking_data);
        if ($inserted) {
            $this->load->model('Notification_model');
            $this->Notification_model->send_tracking_update_notifications($shipment_id, $status, $remarks);
        }
        return $inserted;
    }

    public function get_tracking_stage($id) {
        return $this->db->get_where('shipment_tracking', array('id' => $id))->row();
    }

    public function update_tracking_stage($id, $status, $remarks, $date_time) {
        $data = array(
            'status' => $status,
            'remarks' => $remarks,
            'date_time' => $date_time
        );
        $this->db->where('id', $id);
        $result = $this->db->update('shipment_tracking', $data);
        
        if ($result) {
            $tracking = $this->get_tracking_stage($id);
            if ($tracking) {
                // Update main shipment status to match the latest tracking stage
                $latest = $this->db->order_by('date_time', 'DESC')->order_by('id', 'DESC')->get_where('shipment_tracking', array('shipment_id' => $tracking->shipment_id))->row();
                if ($latest) {
                    $this->db->where('id', $tracking->shipment_id);
                    $this->db->update('shipment_master', array('status' => $latest->status));
                }
                $this->Audit_model->log_activity('Tracking Edited', 'Tracking ID: ' . $id . ' Status: ' . $status);
            }
        }
        return $result;
    }

    public function delete_tracking_stage($id) {
        $tracking = $this->get_tracking_stage($id);
        if (!$tracking) return false;
        
        $shipment_id = $tracking->shipment_id;
        
        $this->db->where('id', $id);
        $result = $this->db->delete('shipment_tracking');
        
        if ($result) {
            // Update main shipment status to match the latest tracking stage after deletion
            $latest = $this->db->order_by('date_time', 'DESC')->order_by('id', 'DESC')->get_where('shipment_tracking', array('shipment_id' => $shipment_id))->row();
            if ($latest) {
                $this->db->where('id', $shipment_id);
                $this->db->update('shipment_master', array('status' => $latest->status));
            } else {
                $this->db->where('id', $shipment_id);
                $this->db->update('shipment_master', array('status' => 'Booking Created')); // Fallback
            }
            $this->Audit_model->log_activity('Tracking Deleted', 'Tracking ID: ' . $id);
        }
        return $result;
    }

    public function submit_customer_signature($shipment_id, $customer_id, $image_data) {
        $ip_address = $this->input->ip_address();
        $this->load->library('user_agent');
        $browser = $this->agent->platform() . ' - ' . $this->agent->browser() . ' ' . $this->agent->version();

        // Save signature file
        $filteredData = explode(',', $image_data);
        if (count($filteredData) < 2) return FALSE;
        
        $unencodedData = base64_decode($filteredData[1]);
        $folder = './assets/signatures/';
        if (!is_dir($folder)) {
            mkdir($folder, 0777, TRUE);
        }
        $filename = 'sig_' . $shipment_id . '_' . time() . '.png';
        $filepath = $folder . $filename;
        file_put_contents($filepath, $unencodedData);

        $db_path = 'assets/signatures/' . $filename;

        // Insert log
        $sig_data = array(
            'customer_id' => $customer_id,
            'shipment_id' => $shipment_id,
            'signature_image_path' => $db_path,
            'ip_address' => $ip_address,
            'browser_details' => $browser,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('customer_signatures', $sig_data);

        // Update shipment status
        $this->db->where('id', $shipment_id);
        $this->db->update('shipment_master', array('signature_status' => 'Completed'));

        $this->Audit_model->log_activity('Digital Signature Submitted', 'Shipment ID: ' . $shipment_id);
        return TRUE;
    }

    public function submit_terms_declaration_otp($shipment_id, $customer_id, $terms_id, $otp) {
        $ip_address = $this->input->ip_address();
        $this->load->library('user_agent');
        $browser = $this->agent->platform() . ' - ' . $this->agent->browser() . ' ' . $this->agent->version();
        $datetime = date('Y-m-d H:i:s');

        $this->db->trans_start();

        // 1. Log Terms Acceptance
        $this->db->insert('terms_acceptance_log', array(
            'customer_id' => $customer_id,
            'shipment_id' => $shipment_id,
            'terms_version_id' => $terms_id,
            'acceptance_status' => 'Accepted',
            'acceptance_time' => $datetime,
            'ip_address' => $ip_address,
            'browser_details' => $browser,
            'created_at' => $datetime
        ));

        // 2. Log Declaration Acceptance
        $this->db->insert('declaration_acceptance_log', array(
            'customer_id' => $customer_id,
            'shipment_id' => $shipment_id,
            'declaration_status' => 'Accepted',
            'acceptance_time' => $datetime,
            'ip_address' => $ip_address,
            'browser_details' => $browser,
            'created_at' => $datetime
        ));

        // 3. Log OTP Verification
        $this->db->insert('otp_verification_log', array(
            'customer_id' => $customer_id,
            'shipment_id' => $shipment_id,
            'otp_code' => $otp,
            'otp_channel' => 'Email',
            'verification_status' => 'Verified',
            'sent_at' => date('Y-m-d H:i:s', time() - 60),
            'verified_at' => $datetime,
            'ip_address' => $ip_address,
            'browser_details' => $browser,
            'created_at' => $datetime
        ));

        // 4. Update shipment verification statuses
        $update_master = array(
            'declaration_status' => 'Accepted',
            'terms_status' => 'Accepted',
            'otp_verification_status' => 'Verified',
            'verification_status' => 'Completed',
            'verification_completed_at' => $datetime
        );

        // 5. Check if Customer KYC is approved
        $kyc = $this->Customer_model->get_kyc_details($customer_id);
        if ($kyc && $kyc->status == 'approved') {
            $update_master['ready_for_dispatch_status'] = 'Ready';
            $update_master['status'] = 'Ready For Dispatch';
        }

        $this->db->where('id', $shipment_id);
        $this->db->update('shipment_master', $update_master);

        // Add tracking updates
        $this->add_tracking_stage($shipment_id, 'Declaration Accepted', 'Customer approved export item declarations');
        $this->add_tracking_stage($shipment_id, 'Terms Accepted', 'Customer agreed to T&C version: ' . $terms_id);
        $this->add_tracking_stage($shipment_id, 'OTP Verified', 'Multi-factor authentication (OTP) completed successfully');

        if ($kyc && $kyc->status == 'approved') {
            $this->add_tracking_stage($shipment_id, 'Ready For Dispatch', 'Mandatory KYC & digital signatures completed. Shipment cleared for transit release.');
        } else {
            $this->add_tracking_stage($shipment_id, 'Verification Pending', 'Digital signatures accepted. Awaiting KYC approval before transit release.');
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() !== FALSE) {
            $this->load->model('Notification_model');
            $this->Notification_model->send_verified_shipment_details($shipment_id);
        }

        $this->Audit_model->log_activity('Shipment Verification Completed', 'Shipment ID: ' . $shipment_id);
        return $this->db->trans_status();
    }

    public function update_shipment($shipment_id, $data) {
        $this->ensure_shipment_master_fields();
        $this->db->trans_start();

        // 1. Update shipment_master
        $master_data = array(
            'booking_date' => $data['booking_date'],
            'service_type' => $data['service_type'],
            'shipment_type' => $data['shipment_type'],
            'origin_country_id' => intval($data['origin_country_id']) > 0 ? intval($data['origin_country_id']) : NULL,
            'destination_country_id' => intval($data['destination_country_id']) > 0 ? intval($data['destination_country_id']) : NULL,
            'courier_partner_id' => intval($data['courier_partner_id']) > 0 ? intval($data['courier_partner_id']) : NULL,
            'forwarding_number' => !empty($data['forwarding_number']) ? trim($data['forwarding_number']) : NULL,
            'customer_id' => intval($data['customer_id']) > 0 ? intval($data['customer_id']) : NULL,
            'booked_on_behalf_of' => !empty($data['booked_on_behalf_of']) ? trim($data['booked_on_behalf_of']) : NULL,
            'total_weight' => $data['total_weight'],
            'total_volumetric_weight' => $data['total_volumetric_weight'],
            'chargeable_weight' => $data['chargeable_weight'],
            'total_declared_value' => $data['total_declared_value'],
            'estimated_charges' => $data['estimated_charges'],
            'updated_at' => date('Y-m-d H:i:s')
        );

        if (!empty($data['finalize_draft'])) {
            if (!empty($data['awb_number'])) {
                $awb = $data['awb_number'];
                $exists = $this->db->where('awb_number', $awb)->where('id !=', intval($shipment_id))->get('shipment_master')->num_rows();
                if ($exists > 0) {
                    $this->db->trans_rollback();
                    return 'DUPLICATE_AWB';
                }
            } else {
                $awb = $this->generate_awb_number();
            }
            $master_data['awb_number'] = $awb;
            $master_data['status'] = 'Booking Created';
        } elseif (!empty($data['is_draft_save'])) {
            if (!empty($data['awb_number'])) {
                $awb = $data['awb_number'];
                $exists = $this->db->where('awb_number', $awb)->where('id !=', intval($shipment_id))->get('shipment_master')->num_rows();
                if ($exists > 0) {
                    $this->db->trans_rollback();
                    return 'DUPLICATE_AWB';
                }
                $master_data['awb_number'] = $awb;
            } else {
                $master_data['awb_number'] = NULL;
            }
        }

        $this->db->where('id', $shipment_id);
        $this->db->update('shipment_master', $master_data);

        // 2. Update shipment_sender
        $sender_email_clean = isset($data['sender']['email']) ? trim((string)$data['sender']['email']) : '';
        $sender_data = array(
            'name'             => (string)($data['sender']['name'] ?? ''),
            'company_name'     => $data['sender']['company_name'] ?? NULL,
            'mobile'           => (string)($data['sender']['mobile'] ?? ''),
            'alternate_mobile' => $data['sender']['alternate_mobile'] ?? NULL,
            'whatsapp_number'  => $data['sender']['whatsapp_number'] ?? NULL,
            'email'            => $data['sender']['email'] ?? NULL,
            'address'          => (string)($data['sender']['address'] ?? ''),
            'city'             => (string)($data['sender']['city'] ?? ''),
            'state'            => (string)($data['sender']['state'] ?? ''),
            'country_id'       => intval($data['sender']['country_id'] ?? 0) > 0 ? intval($data['sender']['country_id']) : NULL,
            'zip_code'         => (string)($data['sender']['zip_code'] ?? '')
        );
        $this->db->where('shipment_id', $shipment_id);
        $this->db->update('shipment_sender', $sender_data);

        if (!empty($data['customer_id']) && $sender_email_clean !== '') {
            $this->sync_customer_email($data['customer_id'], $sender_email_clean);
        }

        // 3. Update shipment_receiver
        $receiver_data = array(
            'name'             => (string)($data['receiver']['name'] ?? ''),
            'company_name'     => $data['receiver']['company_name'] ?? NULL,
            'mobile'           => (string)($data['receiver']['mobile'] ?? ''),
            'alternate_mobile' => $data['receiver']['alternate_mobile'] ?? NULL,
            'whatsapp_number'  => $data['receiver']['whatsapp_number'] ?? NULL,
            'email'            => $data['receiver']['email'] ?? NULL,
            'address'          => (string)($data['receiver']['address'] ?? ''),
            'city'             => (string)($data['receiver']['city'] ?? ''),
            'state'            => (string)($data['receiver']['state'] ?? ''),
            'country_id'       => intval($data['receiver']['country_id'] ?? 0) > 0 ? intval($data['receiver']['country_id']) : NULL,
            'zip_code'         => (string)($data['receiver']['zip_code'] ?? '')
        );
        $this->db->where('shipment_id', $shipment_id);
        $this->db->update('shipment_receiver', $receiver_data);

        // 4. Delete and re-insert boxes
        $this->db->where('shipment_id', $shipment_id);
        $this->db->delete('shipment_boxes');
        foreach ($data['boxes'] as $box) {
            $box_data = array(
                'shipment_id' => $shipment_id,
                'box_number' => intval($box['box_number'] ?? 1) ?: 1,
                'length' => floatval($box['length'] ?? 0),
                'width' => floatval($box['width'] ?? 0),
                'height' => floatval($box['height'] ?? 0),
                'actual_weight' => floatval($box['actual_weight'] ?? 0),
                'volumetric_weight' => floatval($box['volumetric_weight'] ?? 0)
            );
            $this->db->insert('shipment_boxes', $box_data);
        }

        // 5. Delete and re-insert items
        $this->db->where('shipment_id', $shipment_id);
        $this->db->delete('shipment_items');
        foreach ($data['items'] as $item) {
            $desc = trim((string)($item['item_description'] ?? ''));
            if ($desc === '') continue;
            $item_data = array(
                'shipment_id' => $shipment_id,
                'item_description' => $desc,
                'hs_code' => $item['hs_code'] ?? NULL,
                'quantity' => max(1, intval($item['quantity'] ?? 1)),
                'unit_value' => floatval($item['unit_value'] ?? 0),
                'total_value' => floatval($item['total_value'] ?? 0),
                'country_of_origin_id' => intval($item['country_of_origin_id'] ?? 0) > 0 ? intval($item['country_of_origin_id']) : NULL,
                'box_no' => intval($item['box_no'] ?? 1) ?: 1
            );
            $this->db->insert('shipment_items', $item_data);
        }

        // 5.5 Delete and re-insert dynamic charges
        $this->db->where('shipment_id', $shipment_id);
        $this->db->delete('shipment_charges');
        if (isset($data['charges']) && is_array($data['charges'])) {
            foreach ($data['charges'] as $charge) {
                $charge_data = array(
                    'shipment_id' => $shipment_id,
                    'charge_type_id' => $charge['charge_type_id'],
                    'amount' => $charge['amount']
                );
                $this->db->insert('shipment_charges', $charge_data);
            }
        }

        // 6. Update invoice if exists (or create on draft finalization)
        $invoice = $this->db->get_where('invoices', array('shipment_id' => $shipment_id))->row();
        if (!empty($data['finalize_draft'])) {
            $this->add_tracking_stage($shipment_id, 'Booking Created', 'Shipment draft finalized into active booking');
            $this->add_tracking_stage($shipment_id, 'Verification Pending', 'Customer verification checklist is required before transit release');
            if (!$invoice) {
                $this->Customer_model->generate_invoice($shipment_id, $data['estimated_charges']);
            }
        }
        if ($invoice) {
            $final_amount = round(floatval($data['estimated_charges']), 2);
            $base_amount  = round($final_amount / 1.18, 2);
            $tax_amount   = round($final_amount - $base_amount, 2);

            $this->db->where('id', $invoice->id);
            $this->db->update('invoices', array(
                'total_amount' => $base_amount,
                'tax_amount' => $tax_amount,
                'final_amount' => $final_amount,
                'updated_at' => date('Y-m-d H:i:s')
            ));
            
            // Update customer ledger
            $this->db->where('reference_id', $invoice->invoice_number);
            $this->db->where('entry_type', 'Invoice');
            $this->db->update('customer_ledger', array(
                'debit_amount' => $final_amount,
                'running_balance' => $final_amount
            ));
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return FALSE;
        }

        $this->Audit_model->log_activity('Shipment Updated', 'ID: ' . $shipment_id);
        return TRUE;
    }

    /**
     * Sync customer & linked user login email when sender email is updated on a shipment
     */
    public function sync_customer_email($customer_id, $new_email) {
        $customer_id = intval($customer_id);
        $new_email   = trim((string)$new_email);
        if ($customer_id <= 0 || $new_email === '' || !filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
            return FALSE;
        }

        $customer = $this->db->get_where('customers', array('id' => $customer_id))->row();
        if (!$customer) {
            return FALSE;
        }

        if (strcasecmp(trim((string)$customer->email), $new_email) === 0) {
            if (!empty($customer->user_id)) {
                $user = $this->db->get_where('users', array('id' => $customer->user_id))->row();
                if ($user && strcasecmp(trim((string)$user->email), $new_email) !== 0) {
                    $conflict = $this->db->where('id !=', intval($customer->user_id))
                                         ->group_start()
                                             ->where('email', $new_email)
                                             ->or_where('username', $new_email)
                                         ->group_end()
                                         ->count_all_results('users');
                    if ($conflict == 0) {
                        $this->db->where('id', $customer->user_id)->update('users', array(
                            'email'    => $new_email,
                            'username' => $new_email
                        ));
                    }
                }
            }
            return TRUE;
        }

        if (!empty($customer->user_id)) {
            $conflict = $this->db->where('id !=', intval($customer->user_id))
                                 ->group_start()
                                     ->where('email', $new_email)
                                     ->or_where('username', $new_email)
                                 ->group_end()
                                 ->count_all_results('users');
            if ($conflict > 0) {
                return FALSE;
            }
            $this->db->where('id', $customer->user_id)->update('users', array(
                'email'    => $new_email,
                'username' => $new_email
            ));
        }

        $this->db->where('id', $customer_id)->update('customers', array('email' => $new_email));
        return TRUE;
    }

    public function delete_shipment($id) {
        $this->db->where('id', $id);
        $result = $this->db->update('shipment_master', array('deleted_at' => date('Y-m-d H:i:s')));
        $this->Audit_model->log_activity('Delete Shipment', 'Shipment ID: ' . $id);
        return $result;
    }
}
