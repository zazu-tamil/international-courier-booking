<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->model('Audit_model');
    }

    // --- CHARGE TYPES ---
    public function get_charge_types($id = NULL) {
        if ($id) {
            return $this->db->get_where('master_charge_types', array('id' => $id))->row();
        }
        $this->db->order_by('id', 'ASC');
        return $this->db->get('master_charge_types')->result();
    }

    public function get_active_charge_types() {
        $this->db->where('status', 'Active');
        $this->db->order_by('id', 'ASC');
        return $this->db->get('master_charge_types')->result();
    }

    public function add_charge_type($data) {
        return $this->db->insert('master_charge_types', $data);
    }

    public function update_charge_type($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('master_charge_types', $data);
    }

    public function delete_charge_type($id) {
        $this->db->where('id', $id);
        return $this->db->delete('master_charge_types');
    }

    // --- BRANCHES ---
    public function get_branches($id = NULL) {
        $this->db->select('*');
        $this->db->from('branches');
        $this->db->where('deleted_at IS NULL');
        if ($id) {
            $this->db->where('id', $id);
            return $this->db->get()->row();
        }
        return $this->db->get()->result();
    }

    public function add_branch($data) {
        $this->db->insert('branches', $data);
        $id = $this->db->insert_id();
        $this->Audit_model->log_activity('Add Branch', 'Branch Code: ' . $data['branch_code']);
        return $id;
    }

    public function update_branch($id, $data) {
        $this->db->where('id', $id);
        $result = $this->db->update('branches', $data);
        $this->Audit_model->log_activity('Update Branch', 'Branch ID: ' . $id);
        return $result;
    }

    public function delete_branch($id) {
        $this->db->where('id', $id);
        $result = $this->db->update('branches', array('deleted_at' => date('Y-m-d H:i:s'), 'status' => 'Inactive'));
        $this->Audit_model->log_activity('Delete Branch', 'Branch ID: ' . $id);
        return $result;
    }

    public function add_branch_user($user_data) {
        $user_data['password'] = password_hash($user_data['password'], PASSWORD_BCRYPT);
        $user_data['status'] = 'Active';
        $user_data['created_at'] = date('Y-m-d H:i:s');
        if (!$this->db->insert('users', $user_data)) {
            log_message('error', 'Add Branch User failed: ' . print_r($this->db->error(), true));
            return false;
        }
        $id = $this->db->insert_id();
        $this->Audit_model->log_activity('Add Branch User', 'User: ' . $user_data['username'] . ' for Branch ID: ' . $user_data['branch_id']);
        return $id;
    }

    public function get_branch_users($branch_id) {
        $this->db->select('users.*, roles.name as role_name');
        $this->db->from('users');
        $this->db->join('roles', 'roles.id = users.role_id');
        $this->db->where('users.branch_id', $branch_id);
        $this->db->where('users.deleted_at IS NULL');
        return $this->db->get()->result();
    }

    public function add_franchise_user($user_data) {
        $user_data['password'] = password_hash($user_data['password'], PASSWORD_BCRYPT);
        $user_data['status'] = 'Active';
        $user_data['created_at'] = date('Y-m-d H:i:s');
        if (!$this->db->insert('users', $user_data)) {
            log_message('error', 'Add Franchise User failed: ' . print_r($this->db->error(), true));
            return false;
        }
        $id = $this->db->insert_id();
        $this->Audit_model->log_activity('Add Franchise User', 'User: ' . $user_data['username'] . ' for Franchise ID: ' . $user_data['franchise_id']);
        return $id;
    }

    public function get_franchise_users($franchise_id) {
        $this->db->select('users.*, roles.name as role_name');
        $this->db->from('users');
        $this->db->join('roles', 'roles.id = users.role_id');
        $this->db->where('users.franchise_id', $franchise_id);
        $this->db->where('users.deleted_at IS NULL');
        return $this->db->get()->result();
    }

    public function get_user($id) {
        $this->db->where('id', $id);
        $this->db->where('deleted_at IS NULL');
        return $this->db->get('users')->row();
    }

    public function update_user($id, $data) {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        } else {
            unset($data['password']); // do not update if empty
        }
        $this->db->where('id', $id);
        $result = $this->db->update('users', $data);
        $this->Audit_model->log_activity('Update User', 'User ID: ' . $id);
        return $result;
    }

    public function delete_user($id) {
        $this->db->where('id', $id);
        $result = $this->db->update('users', array('deleted_at' => date('Y-m-d H:i:s'), 'status' => 'Inactive'));
        $this->Audit_model->log_activity('Delete User', 'User ID: ' . $id);
        return $result;
    }

    // --- FRANCHISES ---
    public function get_franchises($id = NULL) {
        $this->db->select('franchises.*, users.email as user_email');
        $this->db->from('franchises');
        $this->db->join('users', 'users.id = franchises.user_id', 'left');
        $this->db->where('franchises.deleted_at IS NULL');
        if ($id) {
            $this->db->where('franchises.id', $id);
            return $this->db->get()->row();
        }
        return $this->db->get()->result();
    }

    public function add_franchise($data, $user_data) {
        $this->db->trans_start();

        // Create user for franchise
        $user_data['password'] = password_hash($user_data['password'], PASSWORD_BCRYPT);
        $user_data['role_id'] = 3; // Franchise User
        $user_data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('users', $user_data);
        $user_id = $this->db->insert_id();

        // Create franchise record
        $data['user_id'] = $user_id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('franchises', $data);
        $franchise_id = $this->db->insert_id();

        // Update user to link franchise_id
        $this->db->where('id', $user_id);
        $this->db->update('users', array('franchise_id' => $franchise_id));

        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            return FALSE;
        }

        $this->Audit_model->log_activity('Add Franchise', 'Franchise Code: ' . $data['franchise_code']);
        return $franchise_id;
    }

    public function update_franchise($id, $data, $user_data = array()) {
        $this->db->trans_start();
        
        $this->db->where('id', $id);
        $this->db->update('franchises', $data);

        if (!empty($user_data)) {
            if (isset($user_data['password']) && !empty($user_data['password'])) {
                $user_data['password'] = password_hash($user_data['password'], PASSWORD_BCRYPT);
            } else {
                unset($user_data['password']);
            }
            $franchise = $this->get_franchises($id);
            if ($franchise && $franchise->user_id) {
                $this->db->where('id', $franchise->user_id);
                $this->db->update('users', $user_data);
            }
        }

        $this->db->trans_complete();

        $this->Audit_model->log_activity('Update Franchise', 'Franchise ID: ' . $id);
        return $this->db->trans_status();
    }

    public function delete_franchise($id) {
        $franchise = $this->get_franchises($id);
        if ($franchise) {
            $this->db->trans_start();
            $this->db->where('id', $id);
            $this->db->update('franchises', array('deleted_at' => date('Y-m-d H:i:s'), 'status' => 'Inactive'));
            
            if ($franchise->user_id) {
                $this->db->where('id', $franchise->user_id);
                $this->db->update('users', array('deleted_at' => date('Y-m-d H:i:s'), 'status' => 'Inactive'));
            }
            $this->db->trans_complete();
            
            $this->Audit_model->log_activity('Delete Franchise', 'Franchise ID: ' . $id);
            return $this->db->trans_status();
        }
        return FALSE;
    }

    // --- COUNTRIES ---
    public function get_countries($id = NULL) {
        if ($id) {
            return $this->db->get_where('countries', array('id' => $id))->row();
        }
        return $this->db->get('countries')->result();
    }

    public function add_country($data) {
        $result = $this->db->insert('countries', $data);
        $this->Audit_model->log_activity('Add Country', 'Country: ' . $data['country_name']);
        return $result;
    }

    public function update_country($id, $data) {
        $this->db->where('id', $id);
        $result = $this->db->update('countries', $data);
        $this->Audit_model->log_activity('Update Country', 'Country ID: ' . $id);
        return $result;
    }

    // --- COURIER PARTNERS ---
    public function ensure_partners_schema() {
        static $checked = FALSE;
        if ($checked) return;
        $checked = TRUE;

        $flag_cols = array('shrt_code', 'zone', 'postal_code', 'state', 'city');
        foreach ($flag_cols as $col) {
            $col_check = $this->db->query("SHOW COLUMNS FROM `courier_partners` LIKE '{$col}'");
            if (!$col_check || $col_check->num_rows() == 0) {
                $this->db->query("ALTER TABLE `courier_partners` ADD COLUMN `{$col}` TINYINT(1) NOT NULL DEFAULT 0 AFTER `service_types`");
            }
        }
    }

    public function get_courier_partners($id = NULL) {
        $this->ensure_partners_schema();
        if ($id) {
            return $this->db->get_where('courier_partners', array('id' => $id))->row();
        }
        return $this->db->get('courier_partners')->result();
    }

    public function add_courier_partner($data) {
        $this->ensure_partners_schema();
        $insert_data = array(
            'partner_name'    => trim($data['partner_name']),
            'api_credentials' => isset($data['api_credentials']) ? $data['api_credentials'] : NULL,
            'tracking_url'    => isset($data['tracking_url']) ? trim($data['tracking_url']) : NULL,
            'service_types'   => isset($data['service_types']) ? trim($data['service_types']) : NULL,
            'shrt_code'       => !empty($data['shrt_code']) ? 1 : 0,
            'zone'            => !empty($data['zone']) ? 1 : 0,
            'postal_code'     => !empty($data['postal_code']) ? 1 : 0,
            'state'           => !empty($data['state']) ? 1 : 0,
            'city'            => !empty($data['city']) ? 1 : 0
        );
        $result = $this->db->insert('courier_partners', $insert_data);
        $this->Audit_model->log_activity('Add Courier Partner', 'Partner: ' . $insert_data['partner_name']);
        return $result;
    }

    public function update_courier_partner($id, $data) {
        $this->ensure_partners_schema();
        $update_data = array(
            'partner_name'    => trim($data['partner_name']),
            'api_credentials' => isset($data['api_credentials']) ? $data['api_credentials'] : NULL,
            'tracking_url'    => isset($data['tracking_url']) ? trim($data['tracking_url']) : NULL,
            'service_types'   => isset($data['service_types']) ? trim($data['service_types']) : NULL,
            'shrt_code'       => !empty($data['shrt_code']) ? 1 : 0,
            'zone'            => !empty($data['zone']) ? 1 : 0,
            'postal_code'     => !empty($data['postal_code']) ? 1 : 0,
            'state'           => !empty($data['state']) ? 1 : 0,
            'city'            => !empty($data['city']) ? 1 : 0,
            'status'          => (!empty($data['status']) && in_array($data['status'], array('Active', 'Inactive'))) ? $data['status'] : 'Active'
        );
        $this->db->where('id', $id);
        $result = $this->db->update('courier_partners', $update_data);
        $this->Audit_model->log_activity('Update Courier Partner', 'Partner ID: ' . $id);
        return $result;
    }

    // --- RATES MATRIX ---
    public function get_rates($id = NULL) {
        $this->db->select('rate_master.*, o.country_name as origin_country, d.country_name as destination_country');
        $this->db->from('rate_master');
        $this->db->join('countries o', 'o.id = rate_master.origin_country_id');
        $this->db->join('countries d', 'd.id = rate_master.destination_country_id');
        if ($id) {
            $this->db->where('rate_master.id', $id);
            return $this->db->get()->row();
        }
        return $this->db->get()->result();
    }

    public function add_rate($data) {
        $result = $this->db->insert('rate_master', $data);
        $this->Audit_model->log_activity('Add Shipping Rate', 'From Country: ' . $data['origin_country_id'] . ' To: ' . $data['destination_country_id']);
        return $result;
    }

    public function update_rate($id, $data) {
        $this->db->where('id', $id);
        $result = $this->db->update('rate_master', $data);
        $this->Audit_model->log_activity('Update Shipping Rate', 'Rate ID: ' . $id);
        return $result;
    }

    public function delete_rate($id) {
        $this->db->where('id', $id);
        $result = $this->db->delete('rate_master');
        $this->Audit_model->log_activity('Delete Shipping Rate', 'Rate ID: ' . $id);
        return $result;
    }

    // =========================================================================
    // --- SHIPPING RATES MATRIX V2 ---
    // Fields: Destination Country, Service Type, Shipment Type, Courier Partner, Weight, Rate, Status
    // =========================================================================

    public function ensure_rates_v2_schema() {
        static $checked = FALSE;
        if ($checked) return;
        $checked = TRUE;

        $table_check = $this->db->query("SHOW TABLES LIKE 'shipping_rates_v2'");
        if (!$table_check || $table_check->num_rows() == 0) {
            $create_sql = "CREATE TABLE IF NOT EXISTS `shipping_rates_v2` (
              `id` INT(11) NOT NULL AUTO_INCREMENT,
              `destination_country_id` INT(11) NOT NULL,
              `service_type` VARCHAR(50) NOT NULL,
              `shipment_type` VARCHAR(100) NOT NULL,
              `shrt_code` TEXT NULL DEFAULT NULL,
              `zone` TEXT NULL DEFAULT NULL,
              `postal_code` TEXT NULL DEFAULT NULL,
              `state` TEXT NULL DEFAULT NULL,
              `city` TEXT NULL DEFAULT NULL,
              `courier_partner_id` INT(11) NOT NULL,
              `weight` DECIMAL(8,3) NOT NULL,
              `base_rate` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
              `peak_surcharge_type` ENUM('fixed','percent') NOT NULL DEFAULT 'fixed',
              `peak_surcharge_value` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
              `peak_surcharge_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
              `fuel_surcharge_percent` DECIMAL(6,2) NOT NULL DEFAULT 0.00,
              `fuel_surcharge_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
              `markup_type` ENUM('flat','percent') NOT NULL DEFAULT 'flat',
              `markup_value` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
              `markup_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
              `gst_percent` DECIMAL(5,2) NOT NULL DEFAULT 18.00,
              `gst_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
              `rate` DECIMAL(12,2) NOT NULL,
              `status` ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              `deleted_at` DATETIME NULL DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `idx_dest_country` (`destination_country_id`),
              KEY `idx_partner` (`courier_partner_id`),
              KEY `idx_service` (`service_type`),
              KEY `idx_shipment_type` (`shipment_type`),
              KEY `idx_status` (`status`),
              KEY `idx_deleted_at` (`deleted_at`),
              KEY `idx_composite_lookup` (`destination_country_id`, `courier_partner_id`, `service_type`, `shipment_type`, `weight`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
            $this->db->query($create_sql);

            // Seed initial records if empty
            $c_res = $this->db->query("SELECT id, country_name FROM countries WHERE country_name IN ('United States', 'United Kingdom', 'United Arab Emirates', 'Canada', 'Australia')");
            $countries = array();
            if ($c_res && $c_res->num_rows() > 0) {
                foreach ($c_res->result() as $c) {
                    $countries[$c->country_name] = $c->id;
                }
            }
            $p_res = $this->db->query("SELECT id, partner_name FROM courier_partners LIMIT 4");
            $partners = array();
            if ($p_res && $p_res->num_rows() > 0) {
                foreach ($p_res->result() as $p) {
                    $partners[$p->partner_name] = $p->id;
                }
            }
            if (!empty($countries) && !empty($partners)) {
                $sample_data = array(
                    array('United States', 'Express', 'Documents (Paper / Files)', 'DHL Express', 0.500, 1450.00),
                    array('United States', 'Express', 'Documents (Paper / Files)', 'DHL Express', 1.000, 2150.00),
                    array('United States', 'Express', 'Non-Documents (Commercial Goods / Parcels)', 'DHL Express', 0.500, 1850.00),
                    array('United States', 'Express', 'Non-Documents (Commercial Goods / Parcels)', 'DHL Express', 1.000, 2650.00),
                    array('United States', 'Economy', 'Non-Documents (Commercial Goods / Parcels)', 'FedEx', 1.000, 2200.00),
                    array('United Kingdom', 'Express', 'Documents (Paper / Files)', 'DHL Express', 0.500, 1350.00),
                    array('United Kingdom', 'Express', 'Documents (Paper / Files)', 'DHL Express', 1.000, 1950.00),
                    array('United Arab Emirates', 'Express', 'Documents (Paper / Files)', 'Aramex', 0.500, 950.00),
                    array('United Arab Emirates', 'Express', 'Non-Documents (Commercial Goods / Parcels)', 'Aramex', 1.000, 1750.00),
                );
                foreach ($sample_data as $item) {
                    $c_id = isset($countries[$item[0]]) ? $countries[$item[0]] : reset($countries);
                    $p_id = isset($partners[$item[3]]) ? $partners[$item[3]] : reset($partners);
                    $this->db->insert('shipping_rates_v2', array(
                        'destination_country_id' => $c_id,
                        'service_type'           => $item[1],
                        'shipment_type'          => $item[2],
                        'courier_partner_id'     => $p_id,
                        'weight'                 => $item[4],
                        'rate'                   => $item[5],
                        'status'                 => 'Active'
                    ));
                }
            }
        } else {
            // Table exists: verify deleted_at column exists
            $col_check = $this->db->query("SHOW COLUMNS FROM `shipping_rates_v2` LIKE 'deleted_at'");
            if (!$col_check || $col_check->num_rows() == 0) {
                $this->db->query("ALTER TABLE `shipping_rates_v2` ADD COLUMN `deleted_at` DATETIME NULL DEFAULT NULL AFTER `updated_at`, ADD KEY `idx_deleted_at` (`deleted_at`)");
            }

            $extra_cols = array(
                'shrt_code'   => 'shipment_type',
                'zone'        => 'shrt_code',
                'postal_code' => 'zone',
                'state'       => 'postal_code',
                'city'        => 'state'
            );
            foreach ($extra_cols as $col_name => $after_col) {
                $c_check = $this->db->query("SHOW COLUMNS FROM `shipping_rates_v2` LIKE '{$col_name}'");
                if (!$c_check || $c_check->num_rows() == 0) {
                    $this->db->query("ALTER TABLE `shipping_rates_v2` ADD COLUMN `{$col_name}` TEXT NULL DEFAULT NULL AFTER `{$after_col}`");
                }
            }

            $breakdown_cols = array(
                'base_rate'              => "DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `weight`",
                'peak_surcharge_type'    => "ENUM('fixed','percent') NOT NULL DEFAULT 'fixed' AFTER `base_rate`",
                'peak_surcharge_value'   => "DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `peak_surcharge_type`",
                'peak_surcharge_amount'  => "DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `peak_surcharge_value`",
                'fuel_surcharge_percent' => "DECIMAL(6,2) NOT NULL DEFAULT 0.00 AFTER `peak_surcharge_amount`",
                'fuel_surcharge_amount'  => "DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `fuel_surcharge_percent`",
                'markup_type'            => "ENUM('flat','percent') NOT NULL DEFAULT 'flat' AFTER `fuel_surcharge_amount`",
                'markup_value'           => "DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `markup_type`",
                'markup_amount'          => "DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `markup_value`",
                'gst_percent'            => "DECIMAL(5,2) NOT NULL DEFAULT 18.00 AFTER `markup_amount`",
                'gst_amount'             => "DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `gst_percent`"
            );
            foreach ($breakdown_cols as $col_name => $col_def) {
                $c_check = $this->db->query("SHOW COLUMNS FROM `shipping_rates_v2` LIKE '{$col_name}'");
                if (!$c_check || $c_check->num_rows() == 0) {
                    $this->db->query("ALTER TABLE `shipping_rates_v2` ADD COLUMN `{$col_name}` {$col_def}");
                }
            }
        }
    }

    /**
     * Compute rate breakdown:
     * A. Base Rate
     * B. Peak Surcharge (fixed amount or % on A)
     * C. Fuel Surcharge (% of A + B)
     * D. Mark up (flat or % on A + B + C)
     * E. GST (18% of A + B + C + D)
     * F. Total Amount (A + B + C + D + E) -> stored in `rate`
     */
    public function compute_rate_breakdown($data) {
        $base_rate = isset($data['base_rate']) && is_numeric($data['base_rate'])
            ? max(0, floatval($data['base_rate']))
            : (isset($data['rate']) && is_numeric($data['rate']) ? max(0, floatval($data['rate'])) : 0.00);

        $peak_type = (isset($data['peak_surcharge_type']) && strtolower(trim((string)$data['peak_surcharge_type'])) === 'percent') ? 'percent' : 'fixed';
        $peak_val  = (isset($data['peak_surcharge_value']) && is_numeric($data['peak_surcharge_value'])) ? max(0, floatval($data['peak_surcharge_value'])) : 0.00;
        $peak_amt  = ($peak_type === 'percent') ? round($base_rate * ($peak_val / 100), 2) : round($peak_val, 2);

        $fuel_pct  = (isset($data['fuel_surcharge_percent']) && is_numeric($data['fuel_surcharge_percent'])) ? max(0, floatval($data['fuel_surcharge_percent'])) : 0.00;
        $fuel_amt  = round(($base_rate + $peak_amt) * ($fuel_pct / 100), 2);

        $markup_type = (isset($data['markup_type']) && strtolower(trim((string)$data['markup_type'])) === 'percent') ? 'percent' : 'flat';
        $markup_val  = (isset($data['markup_value']) && is_numeric($data['markup_value'])) ? max(0, floatval($data['markup_value'])) : 0.00;
        $markup_amt  = ($markup_type === 'percent') ? round(($base_rate + $peak_amt + $fuel_amt) * ($markup_val / 100), 2) : round($markup_val, 2);

        $gst_pct = 18.00;
        $gst_amt = round(($base_rate + $peak_amt + $fuel_amt + $markup_amt) * ($gst_pct / 100), 2);
        $total   = round($base_rate + $peak_amt + $fuel_amt + $markup_amt + $gst_amt, 2);

        return array(
            'base_rate'              => round($base_rate, 2),
            'peak_surcharge_type'    => $peak_type,
            'peak_surcharge_value'   => round($peak_val, 2),
            'peak_surcharge_amount'  => $peak_amt,
            'fuel_surcharge_percent' => round($fuel_pct, 2),
            'fuel_surcharge_amount'  => $fuel_amt,
            'markup_type'            => $markup_type,
            'markup_value'           => round($markup_val, 2),
            'markup_amount'          => $markup_amt,
            'gst_percent'            => $gst_pct,
            'gst_amount'             => $gst_amt,
            'rate'                   => $total
        );
    }

    public function get_rates_v2($filters = array(), $id = NULL) {
        $this->ensure_rates_v2_schema();

        $this->db->select('r.*, c.country_name as destination_country, c.country_code as destination_country_code, p.partner_name as courier_partner_name');
        $this->db->from('shipping_rates_v2 r');
        $this->db->join('countries c', 'c.id = r.destination_country_id', 'left');
        $this->db->join('courier_partners p', 'p.id = r.courier_partner_id', 'left');
        $this->db->where('r.deleted_at IS NULL');

        if ($id) {
            $this->db->where('r.id', $id);
            $query = $this->db->get();
            return ($query && $query->num_rows() > 0) ? $query->row() : NULL;
        }

        if (!empty($filters['destination_country_id'])) {
            $this->db->where('r.destination_country_id', $filters['destination_country_id']);
        }
        if (!empty($filters['courier_partner_id'])) {
            $this->db->where('r.courier_partner_id', $filters['courier_partner_id']);
        }
        if (!empty($filters['service_type'])) {
            $this->db->where('r.service_type', $filters['service_type']);
        }
        if (!empty($filters['shipment_type'])) {
            $this->db->where('r.shipment_type', $filters['shipment_type']);
        }
        if (!empty($filters['status'])) {
            $this->db->where('r.status', $filters['status']);
        }

        $this->db->order_by('c.country_name', 'ASC');
        $this->db->order_by('p.partner_name', 'ASC');
        $this->db->order_by('r.service_type', 'ASC');
        $this->db->order_by('r.weight', 'ASC');

        $query = $this->db->get();
        return ($query) ? $query->result() : array();
    }

    public function get_rate_v2($id) {
        return $this->get_rates_v2(array(), $id);
    }

    public function get_rates_v2_stats() {
        $this->ensure_rates_v2_schema();
        $row = $this->db->query("
            SELECT 
                COUNT(id) AS total_count,
                COALESCE(SUM(CASE WHEN status = 'Active' THEN 1 ELSE 0 END), 0) AS active_count,
                COUNT(DISTINCT destination_country_id) AS countries_count,
                COUNT(DISTINCT courier_partner_id) AS partners_count
            FROM shipping_rates_v2
            WHERE deleted_at IS NULL
        ")->row();

        return array(
            'total_count'     => $row ? (int)$row->total_count : 0,
            'active_count'    => $row ? (int)$row->active_count : 0,
            'countries_count' => $row ? (int)$row->countries_count : 0,
            'partners_count'  => $row ? (int)$row->partners_count : 0
        );
    }

    private function apply_rates_v2_datatable_filters($filters = array(), $search = '') {
        $this->db->from('shipping_rates_v2 r');
        $this->db->join('countries c', 'c.id = r.destination_country_id', 'left');
        $this->db->join('courier_partners p', 'p.id = r.courier_partner_id', 'left');
        $this->db->where('r.deleted_at IS NULL');
        $this->db->where('r.destination_country_id', intval($filters['destination_country_id']));
        $this->db->where('r.courier_partner_id', intval($filters['courier_partner_id']));

        if (!empty($filters['service_type'])) {
            $this->db->where('r.service_type', $filters['service_type']);
        }
        if (!empty($filters['shipment_type'])) {
            $this->db->where('r.shipment_type', $filters['shipment_type']);
        }
        if (!empty($filters['status'])) {
            $this->db->where('r.status', $filters['status']);
        }

        if ($search !== '') {
            $this->db->group_start()
                     ->like('r.service_type', $search)
                     ->or_like('r.shipment_type', $search)
                     ->or_like('r.shrt_code', $search)
                     ->or_like('r.zone', $search)
                     ->or_like('r.postal_code', $search)
                     ->or_like('r.state', $search)
                     ->or_like('r.city', $search)
                     ->or_like('r.weight', $search)
                     ->or_like('r.rate', $search)
                     ->group_end();
        }
    }

    public function count_rates_v2($filters = array()) {
        if (empty($filters['destination_country_id']) || empty($filters['courier_partner_id'])) {
            return 0;
        }
        $this->apply_rates_v2_datatable_filters($filters, '');
        return (int)$this->db->count_all_results();
    }

    public function count_filtered_rates_v2($filters = array(), $search = '') {
        if (empty($filters['destination_country_id']) || empty($filters['courier_partner_id'])) {
            return 0;
        }
        $this->apply_rates_v2_datatable_filters($filters, $search);
        return (int)$this->db->count_all_results();
    }

    public function get_rates_v2_datatable($filters = array(), $search = '', $limit = 25, $start = 0, $order_col = 'r.weight', $order_dir = 'ASC') {
        if (empty($filters['destination_country_id']) || empty($filters['courier_partner_id'])) {
            return array();
        }

        $allowed_cols = array(
            2 => 'c.country_name',
            3 => 'p.partner_name',
            4 => 'r.service_type',
            5 => 'r.shipment_type',
            6 => 'r.shrt_code',
            7 => 'r.zone',
            8 => 'r.postal_code',
            9 => 'r.state',
            10 => 'r.city',
            11 => 'r.weight',
            12 => 'r.rate'
        );
        $order_by = isset($allowed_cols[$order_col]) ? $allowed_cols[$order_col] : 'r.weight';
        $dir = (strtoupper($order_dir) === 'DESC') ? 'DESC' : 'ASC';

        $this->db->select('r.*, c.country_name as destination_country, c.country_code as destination_country_code, p.partner_name as courier_partner_name');
        $this->apply_rates_v2_datatable_filters($filters, $search);
        $this->db->order_by($order_by, $dir);
        if ($order_by !== 'r.weight') {
            $this->db->order_by('r.weight', 'ASC');
        }
        if ($limit > 0) {
            $this->db->limit((int)$limit, (int)$start);
        }

        $query = $this->db->get();
        return ($query) ? $query->result() : array();
    }

    public function add_rate_v2($data) {
        $this->ensure_rates_v2_schema();
        $breakdown = $this->compute_rate_breakdown($data);
        $insert_data = array_merge(array(
            'destination_country_id' => intval($data['destination_country_id']),
            'service_type'           => trim($data['service_type']),
            'shipment_type'          => trim($data['shipment_type']),
            'shrt_code'              => (isset($data['shrt_code']) && trim($data['shrt_code']) !== '') ? trim($data['shrt_code']) : NULL,
            'zone'                   => (isset($data['zone']) && trim($data['zone']) !== '') ? trim($data['zone']) : NULL,
            'postal_code'            => (isset($data['postal_code']) && trim($data['postal_code']) !== '') ? trim($data['postal_code']) : NULL,
            'state'                  => (isset($data['state']) && trim($data['state']) !== '') ? trim($data['state']) : NULL,
            'city'                   => (isset($data['city']) && trim($data['city']) !== '') ? trim($data['city']) : NULL,
            'courier_partner_id'     => intval($data['courier_partner_id']),
            'weight'                 => floatval($data['weight']),
            'status'                 => (!empty($data['status']) && in_array($data['status'], array('Active', 'Inactive'))) ? $data['status'] : 'Active',
            'created_at'             => date('Y-m-d H:i:s'),
            'updated_at'             => date('Y-m-d H:i:s')
        ), $breakdown);

        $result = $this->db->insert('shipping_rates_v2', $insert_data);
        if ($result && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Add Shipping Rate v2', 'Country ID: ' . $insert_data['destination_country_id'] . ', Partner: ' . $insert_data['courier_partner_id']);
        }
        return $result;
    }

    public function update_rate_v2($id, $data) {
        $this->ensure_rates_v2_schema();
        $breakdown = $this->compute_rate_breakdown($data);
        $update_data = array_merge(array(
            'destination_country_id' => intval($data['destination_country_id']),
            'service_type'           => trim($data['service_type']),
            'shipment_type'          => trim($data['shipment_type']),
            'shrt_code'              => (isset($data['shrt_code']) && trim($data['shrt_code']) !== '') ? trim($data['shrt_code']) : NULL,
            'zone'                   => (isset($data['zone']) && trim($data['zone']) !== '') ? trim($data['zone']) : NULL,
            'postal_code'            => (isset($data['postal_code']) && trim($data['postal_code']) !== '') ? trim($data['postal_code']) : NULL,
            'state'                  => (isset($data['state']) && trim($data['state']) !== '') ? trim($data['state']) : NULL,
            'city'                   => (isset($data['city']) && trim($data['city']) !== '') ? trim($data['city']) : NULL,
            'courier_partner_id'     => intval($data['courier_partner_id']),
            'weight'                 => floatval($data['weight']),
            'status'                 => (!empty($data['status']) && in_array($data['status'], array('Active', 'Inactive'))) ? $data['status'] : 'Active',
            'updated_at'             => date('Y-m-d H:i:s')
        ), $breakdown);

        $this->db->where('id', $id);
        $result = $this->db->update('shipping_rates_v2', $update_data);
        if ($result && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Update Shipping Rate v2', 'Rate ID: ' . $id);
        }
        return $result;
    }

    public function delete_rate_v2($id) {
        $this->ensure_rates_v2_schema();
        $this->db->where('id', $id);
        $result = $this->db->update('shipping_rates_v2', array(
            'deleted_at' => date('Y-m-d H:i:s'),
            'status'     => 'Inactive'
        ));
        if ($result && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Soft Delete Shipping Rate v2', 'Rate ID: ' . $id);
        }
        return $result;
    }

    public function bulk_delete_rates_by_ids($ids) {
        $this->ensure_rates_v2_schema();
        if (empty($ids) || !is_array($ids)) return 0;
        $clean_ids = array_values(array_filter(array_map('intval', $ids), function($v) { return $v > 0; }));
        if (empty($clean_ids)) return 0;

        $this->db->where_in('id', $clean_ids);
        $this->db->where('deleted_at IS NULL');
        $this->db->update('shipping_rates_v2', array(
            'deleted_at' => date('Y-m-d H:i:s'),
            'status'     => 'Inactive'
        ));
        $affected = $this->db->affected_rows();
        if ($affected > 0 && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Bulk Soft Delete Shipping Rates v2', 'Deleted ' . $affected . ' rate(s) by selection');
        }
        return $affected;
    }

    public function bulk_delete_rates_by_filters($filters = array()) {
        $this->ensure_rates_v2_schema();
        $this->db->where('deleted_at IS NULL');

        if (!empty($filters['destination_country_id'])) {
            $this->db->where('destination_country_id', intval($filters['destination_country_id']));
        }
        if (!empty($filters['courier_partner_id'])) {
            $this->db->where('courier_partner_id', intval($filters['courier_partner_id']));
        }
        if (!empty($filters['service_type'])) {
            $this->db->where('service_type', trim($filters['service_type']));
        }
        if (!empty($filters['shipment_type'])) {
            $this->db->where('shipment_type', trim($filters['shipment_type']));
        }
        if (!empty($filters['status'])) {
            $this->db->where('status', trim($filters['status']));
        }
        if (isset($filters['min_weight']) && $filters['min_weight'] !== '' && is_numeric($filters['min_weight'])) {
            $this->db->where('weight >=', floatval($filters['min_weight']));
        }
        if (isset($filters['max_weight']) && $filters['max_weight'] !== '' && is_numeric($filters['max_weight'])) {
            $this->db->where('weight <=', floatval($filters['max_weight']));
        }

        $this->db->update('shipping_rates_v2', array(
            'deleted_at' => date('Y-m-d H:i:s'),
            'status'     => 'Inactive'
        ));
        $affected = $this->db->affected_rows();
        if ($affected > 0 && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Bulk Soft Delete Shipping Rates v2', 'Deleted ' . $affected . ' rate(s) by filter');
        }
        return $affected;
    }

    public function toggle_rate_status_v2($id) {
        $this->ensure_rates_v2_schema();
        $rate = $this->db->select('id, status')->where('id', $id)->where('deleted_at IS NULL')->get('shipping_rates_v2')->row();
        if ($rate) {
            $new_status = ($rate->status === 'Active') ? 'Inactive' : 'Active';
            $this->db->where('id', $id)->update('shipping_rates_v2', array('status' => $new_status, 'updated_at' => date('Y-m-d H:i:s')));
            return $new_status;
        }
        return FALSE;
    }

    public function get_all_rates_for_export_v2($filters = array()) {
        $this->ensure_rates_v2_schema();

        $this->db->select('r.*, c.country_name as destination_country, c.country_code as destination_country_code, p.partner_name as courier_partner_name');
        $this->db->from('shipping_rates_v2 r');
        $this->db->join('countries c', 'c.id = r.destination_country_id', 'left');
        $this->db->join('courier_partners p', 'p.id = r.courier_partner_id', 'left');
        $this->db->where('r.deleted_at IS NULL');

        if (!empty($filters['destination_country_id'])) {
            $this->db->where('r.destination_country_id', $filters['destination_country_id']);
        }
        if (!empty($filters['courier_partner_id'])) {
            $this->db->where('r.courier_partner_id', $filters['courier_partner_id']);
        }
        if (!empty($filters['service_type'])) {
            $this->db->where('r.service_type', $filters['service_type']);
        }
        if (!empty($filters['shipment_type'])) {
            $this->db->where('r.shipment_type', $filters['shipment_type']);
        }
        if (!empty($filters['status'])) {
            $this->db->where('r.status', $filters['status']);
        }

        $this->db->order_by('c.country_name', 'ASC');
        $this->db->order_by('p.partner_name', 'ASC');
        $this->db->order_by('r.service_type', 'ASC');
        $this->db->order_by('r.weight', 'ASC');

        $query = $this->db->get();
        return ($query) ? $query->result_array() : array();
    }

    public function bulk_import_rates_v2($records, $strategy = 'update') {
        $this->ensure_rates_v2_schema();
        $this->ensure_partners_schema();
        // Pre-fetch Country maps
        $all_countries = $this->db->select('id, country_name, country_code')->get('countries')->result();
        $country_map = array();
        foreach ($all_countries as $c) {
            $country_map[strtolower(trim($c->country_name))] = $c->id;
            $country_map[strtolower(trim($c->country_code))] = $c->id;
        }

        // Pre-fetch Courier Partner maps & enabled Rate Fields flags
        $all_partners = $this->db->select('id, partner_name, shrt_code, zone, postal_code, state, city')->get('courier_partners')->result();
        $partner_map = array();
        $partner_flags_map = array();
        foreach ($all_partners as $p) {
            $partner_map[strtolower(trim($p->partner_name))] = $p->id;
            $partner_flags_map[$p->id] = array(
                'shrt_code'   => !empty($p->shrt_code) ? 1 : 0,
                'zone'        => !empty($p->zone) ? 1 : 0,
                'postal_code' => !empty($p->postal_code) ? 1 : 0,
                'state'       => !empty($p->state) ? 1 : 0,
                'city'        => !empty($p->city) ? 1 : 0
            );
        }

        $inserted = 0;
        $updated = 0;
        $skipped = 0;
        $errors = array();

        $this->db->trans_start();

        foreach ($records as $index => $row) {
            $row_num = $index + 2; // Assuming row 1 is header

            $country_input = trim($row['destination_country'] ?? '');
            $service_type  = trim($row['service_type'] ?? '');
            $shipment_type = trim($row['shipment_type'] ?? '');
            $shrt_code     = trim($row['shrt_code'] ?? '');
            $zone          = trim($row['zone'] ?? '');
            $postal_code   = trim($row['postal_code'] ?? '');
            $state         = trim($row['state'] ?? '');
            $city          = trim($row['city'] ?? '');
            $partner_input = trim($row['courier_partner'] ?? '');
            $weight_input  = trim($row['weight'] ?? '');
            $base_input    = trim($row['base_rate'] ?? '');
            $rate_input    = trim($row['rate'] ?? '');
            $status_input  = trim($row['status'] ?? 'Active');

            if (empty($country_input) && empty($partner_input) && empty($weight_input)) {
                continue; // Skip empty row
            }

            // 1. Resolve Country
            $country_key = strtolower($country_input);
            if (!isset($country_map[$country_key])) {
                $errors[] = "Row {$row_num}: Unknown destination country '{$country_input}'";
                continue;
            }
            $country_id = $country_map[$country_key];

            // 2. Resolve Partner
            $partner_key = strtolower($partner_input);
            if (!isset($partner_map[$partner_key])) {
                $errors[] = "Row {$row_num}: Unknown courier partner '{$partner_input}'";
                continue;
            }
            $partner_id = $partner_map[$partner_key];

            // 3. Resolve Service Type
            if (empty($service_type)) {
                $service_type = 'Express';
            }

            // 4. Resolve Shipment Type
            if (empty($shipment_type)) {
                $shipment_type = 'Documents (Paper / Files)';
            }

            // 5. Validate Weight & Base Rate
            if (!is_numeric($weight_input) || floatval($weight_input) <= 0) {
                $errors[] = "Row {$row_num}: Invalid weight '{$weight_input}'. Must be numeric > 0.";
                continue;
            }
            $effective_base = ($base_input !== '' && is_numeric($base_input)) ? $base_input : $rate_input;
            if (!is_numeric($effective_base) || floatval($effective_base) < 0) {
                $errors[] = "Row {$row_num}: Invalid base rate '{$effective_base}'. Must be numeric >= 0.";
                continue;
            }

            $weight = floatval($weight_input);
            $breakdown = $this->compute_rate_breakdown(array(
                'base_rate'              => $effective_base,
                'peak_surcharge_type'    => $row['peak_surcharge_type'] ?? 'fixed',
                'peak_surcharge_value'   => $row['peak_surcharge_value'] ?? 0,
                'fuel_surcharge_percent' => $row['fuel_surcharge_percent'] ?? 0,
                'markup_type'            => $row['markup_type'] ?? 'flat',
                'markup_value'           => $row['markup_value'] ?? 0
            ));
            $status = (strcasecmp($status_input, 'Inactive') === 0) ? 'Inactive' : 'Active';

            // 6. Check existing matching rate (including enabled Courier Partner Rate Fields)
            $this->db->where('destination_country_id', $country_id);
            $this->db->where('courier_partner_id', $partner_id);
            $this->db->where('service_type', $service_type);
            $this->db->where('shipment_type', $shipment_type);
            $this->db->where('weight', $weight);

            $p_flags = isset($partner_flags_map[$partner_id]) ? $partner_flags_map[$partner_id] : array();
            $rate_field_vals = array(
                'shrt_code'   => $shrt_code,
                'zone'        => $zone,
                'postal_code' => $postal_code,
                'state'       => $state,
                'city'        => $city
            );
            foreach ($rate_field_vals as $rf_col => $rf_val) {
                if ($rf_val !== '') {
                    $this->db->where("LOWER(TRIM({$rf_col})) =", strtolower($rf_val));
                } elseif (!empty($p_flags[$rf_col])) {
                    $this->db->where("({$rf_col} IS NULL OR TRIM({$rf_col}) = '')", NULL, FALSE);
                }
            }

            $existing = $this->db->get('shipping_rates_v2')->row();

            if ($existing) {
                if ($strategy === 'update') {
                    $this->db->where('id', $existing->id)->update('shipping_rates_v2', array_merge(array(
                        'shrt_code'   => ($shrt_code !== '') ? $shrt_code : NULL,
                        'zone'        => ($zone !== '') ? $zone : NULL,
                        'postal_code' => ($postal_code !== '') ? $postal_code : NULL,
                        'state'       => ($state !== '') ? $state : NULL,
                        'city'        => ($city !== '') ? $city : NULL,
                        'status'      => $status,
                        'deleted_at'  => NULL,
                        'updated_at'  => date('Y-m-d H:i:s')
                    ), $breakdown));
                    $updated++;
                } else {
                    $skipped++;
                }
            } else {
                $this->db->insert('shipping_rates_v2', array_merge(array(
                    'destination_country_id' => $country_id,
                    'courier_partner_id'     => $partner_id,
                    'service_type'           => $service_type,
                    'shipment_type'          => $shipment_type,
                    'shrt_code'              => ($shrt_code !== '') ? $shrt_code : NULL,
                    'zone'                   => ($zone !== '') ? $zone : NULL,
                    'postal_code'            => ($postal_code !== '') ? $postal_code : NULL,
                    'state'                  => ($state !== '') ? $state : NULL,
                    'city'                   => ($city !== '') ? $city : NULL,
                    'weight'                 => $weight,
                    'status'                 => $status,
                    'created_at'             => date('Y-m-d H:i:s'),
                    'updated_at'             => date('Y-m-d H:i:s')
                ), $breakdown));
                $inserted++;
            }
        }

        $this->db->trans_complete();

        if (isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Import Shipping Rates v2', "Inserted: $inserted, Updated: $updated, Skipped: $skipped");
        }

        return array(
            'success'  => true,
            'inserted' => $inserted,
            'updated'  => $updated,
            'skipped'  => $skipped,
            'errors'   => $errors
        );
    }

    // =========================================================================
    // --- IN-SYSTEM BULK RATE ADJUSTMENT (PARTNER / COUNTRY / WEIGHT RANGE) ---
    // =========================================================================

    private function apply_bulk_rate_filters($filters = array()) {
        $this->db->from('shipping_rates_v2 r');
        $this->db->join('countries c', 'c.id = r.destination_country_id', 'left');
        $this->db->join('courier_partners p', 'p.id = r.courier_partner_id', 'left');
        $this->db->where('r.deleted_at IS NULL');

        if (!empty($filters['destination_country_id'])) {
            $this->db->where('r.destination_country_id', intval($filters['destination_country_id']));
        }
        if (!empty($filters['courier_partner_id'])) {
            $this->db->where('r.courier_partner_id', intval($filters['courier_partner_id']));
        }
        if (isset($filters['min_weight']) && $filters['min_weight'] !== '' && is_numeric($filters['min_weight'])) {
            $this->db->where('r.weight >=', floatval($filters['min_weight']));
        }
        if (isset($filters['max_weight']) && $filters['max_weight'] !== '' && is_numeric($filters['max_weight'])) {
            $this->db->where('r.weight <=', floatval($filters['max_weight']));
        }
        if (!empty($filters['service_type'])) {
            $this->db->where('LOWER(TRIM(r.service_type)) =', strtolower(trim($filters['service_type'])));
        }
        if (!empty($filters['shipment_type'])) {
            $st_clean = strtolower(trim($filters['shipment_type']));
            if (strpos($st_clean, 'non') !== FALSE && strpos($st_clean, 'commercial') !== FALSE && strpos($st_clean, 'non commercial') !== FALSE || strpos($st_clean, 'non-commercial') !== FALSE) {
                $this->db->group_start()
                         ->where('LOWER(TRIM(r.shipment_type)) =', $st_clean)
                         ->or_where('LOWER(TRIM(r.shipment_type)) =', 'non-documents (non commercial goods / parcels)')
                         ->or_where('LOWER(TRIM(r.shipment_type)) =', 'non documents ( non commercial goods )')
                         ->group_end();
            } else {
                $this->db->where('LOWER(TRIM(r.shipment_type)) =', $st_clean);
            }
        }
        if (!empty($filters['status'])) {
            $this->db->where('r.status', trim($filters['status']));
        }
    }

    public function get_matching_rates_for_bulk($filters = array(), $limit = 0) {
        $this->ensure_rates_v2_schema();

        $this->db->select('r.*, c.country_name as destination_country, p.partner_name as courier_partner_name');
        $this->apply_bulk_rate_filters($filters);

        $this->db->order_by('c.country_name', 'ASC');
        $this->db->order_by('p.partner_name', 'ASC');
        $this->db->order_by('r.service_type', 'ASC');
        $this->db->order_by('r.weight', 'ASC');

        if ($limit > 0) {
            $this->db->limit((int)$limit);
        }

        $q = $this->db->get();
        return ($q) ? $q->result() : array();
    }

    public function get_distinct_rate_v2_filter_values() {
        $this->ensure_rates_v2_schema();
        $services_q = $this->db->query("SELECT DISTINCT TRIM(service_type) AS val FROM shipping_rates_v2 WHERE deleted_at IS NULL AND service_type IS NOT NULL AND TRIM(service_type) != '' ORDER BY val ASC");
        $shipments_q = $this->db->query("SELECT DISTINCT TRIM(shipment_type) AS val FROM shipping_rates_v2 WHERE deleted_at IS NULL AND shipment_type IS NOT NULL AND TRIM(shipment_type) != '' ORDER BY val ASC");
        return array(
            'service_types'  => $services_q ? array_column($services_q->result_array(), 'val') : array(),
            'shipment_types' => $shipments_q ? array_column($shipments_q->result_array(), 'val') : array()
        );
    }

    public function calculate_adjusted_row($row, $adjustments) {
        $current_base = (isset($row->base_rate) && floatval($row->base_rate) > 0)
            ? floatval($row->base_rate)
            : floatval($row->rate);

        $base_mode = isset($adjustments['base_mode']) ? $adjustments['base_mode'] : 'none';
        $base_val  = (isset($adjustments['base_value']) && is_numeric($adjustments['base_value'])) ? floatval($adjustments['base_value']) : 0.0;

        $new_base = $current_base;
        switch ($base_mode) {
            case 'inc_pct':
                $new_base = $current_base * (1 + ($base_val / 100));
                break;
            case 'dec_pct':
                $new_base = $current_base * (1 - ($base_val / 100));
                break;
            case 'inc_flat':
                $new_base = $current_base + $base_val;
                break;
            case 'dec_flat':
                $new_base = $current_base - $base_val;
                break;
            case 'set_fixed':
                $new_base = $base_val;
                break;
        }
        $new_base = max(0, round($new_base, 2));

        $peak_type = !empty($adjustments['update_peak'])
            ? ($adjustments['peak_surcharge_type'] ?? 'fixed')
            : ($row->peak_surcharge_type ?? 'fixed');
        $peak_val = !empty($adjustments['update_peak'])
            ? ($adjustments['peak_surcharge_value'] ?? 0)
            : ($row->peak_surcharge_value ?? 0);

        $fuel_pct = !empty($adjustments['update_fuel'])
            ? ($adjustments['fuel_surcharge_percent'] ?? 0)
            : ($row->fuel_surcharge_percent ?? 0);

        $markup_type = !empty($adjustments['update_markup'])
            ? ($adjustments['markup_type'] ?? 'flat')
            : ($row->markup_type ?? 'flat');
        $markup_val = !empty($adjustments['update_markup'])
            ? ($adjustments['markup_value'] ?? 0)
            : ($row->markup_value ?? 0);

        $breakdown = $this->compute_rate_breakdown(array(
            'base_rate'              => $new_base,
            'peak_surcharge_type'    => $peak_type,
            'peak_surcharge_value'   => $peak_val,
            'fuel_surcharge_percent' => $fuel_pct,
            'markup_type'            => $markup_type,
            'markup_value'           => $markup_val
        ));

        return $breakdown;
    }

    public function preview_bulk_rate_update($filters, $adjustments, $limit = 15) {
        $this->ensure_rates_v2_schema();
        $this->apply_bulk_rate_filters($filters);
        $total_count = (int)$this->db->count_all_results();

        $rows = ($total_count > 0) ? $this->get_matching_rates_for_bulk($filters, $limit) : array();
        $preview = array();

        foreach ($rows as $r) {
            $old_base = (isset($r->base_rate) && floatval($r->base_rate) > 0) ? floatval($r->base_rate) : floatval($r->rate);
            $new_b = $this->calculate_adjusted_row($r, $adjustments);
            $preview[] = array(
                'id'            => $r->id,
                'country'       => $r->destination_country,
                'partner'       => $r->courier_partner_name,
                'service_type'  => $r->service_type,
                'shipment_type' => $r->shipment_type,
                'weight'        => number_format($r->weight, 3),
                'old_base'      => number_format($old_base, 2),
                'new_base'      => number_format($new_b['base_rate'], 2),
                'old_total'     => number_format($r->rate, 2),
                'new_total'     => number_format($new_b['rate'], 2)
            );
        }

        return array(
            'total_matched' => $total_count,
            'samples'       => $preview
        );
    }

    public function apply_bulk_rate_update($filters, $adjustments) {
        $rows = $this->get_matching_rates_for_bulk($filters);
        if (empty($rows)) {
            return array('updated' => 0);
        }

        $new_status = (!empty($adjustments['new_status']) && in_array($adjustments['new_status'], array('Active', 'Inactive')))
            ? $adjustments['new_status']
            : NULL;

        $this->db->trans_start();
        $updated = 0;
        foreach ($rows as $r) {
            $breakdown = $this->calculate_adjusted_row($r, $adjustments);
            $update_data = array_merge($breakdown, array(
                'updated_at' => date('Y-m-d H:i:s')
            ));
            if ($new_status !== NULL) {
                $update_data['status'] = $new_status;
            }
            $this->db->where('id', $r->id)->update('shipping_rates_v2', $update_data);
            $updated++;
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() && isset($this->Audit_model)) {
            $summary = 'Updated ' . $updated . ' rate slabs'
                . (!empty($filters['destination_country_id']) ? ', Country ID: ' . $filters['destination_country_id'] : ', All Countries')
                . (!empty($filters['courier_partner_id']) ? ', Partner ID: ' . $filters['courier_partner_id'] : ', All Partners')
                . (!empty($adjustments['base_mode']) && $adjustments['base_mode'] !== 'none' ? ', Base: ' . $adjustments['base_mode'] . ' ' . ($adjustments['base_value'] ?? 0) : '');
            $this->Audit_model->log_activity('Bulk Update Shipping Rates v2', $summary);
        }

        return array('updated' => $updated);
    }

    public function calculate_shipping_charges($origin_id, $dest_id, $service_type, $chargeable_weight) {
        $this->db->select('*');
        $this->db->from('rate_master');
        $this->db->where('origin_country_id', $origin_id);
        $this->db->where('destination_country_id', $dest_id);
        $this->db->where('service_type', $service_type);
        $this->db->where('weight_slab_start <=', $chargeable_weight);
        $this->db->order_by('weight_slab_end', 'ASC');
        $query = $this->db->get();
        
        $matched_rate = NULL;
        foreach ($query->result() as $rate) {
            if ($chargeable_weight <= $rate->weight_slab_end) {
                $matched_rate = $rate;
                break;
            }
        }
        
        // If no slab matches, take the largest slab available
        if (!$matched_rate && $query->num_rows() > 0) {
            $matched_rate = $query->row($query->num_rows() - 1);
        }

        if ($matched_rate) {
            $base_rate = $matched_rate->base_rate;
            $fuel_percent = $matched_rate->fuel_surcharge;
            $fuel_surcharge = ($base_rate * $fuel_percent) / 100;
            $handling = $matched_rate->handling_charges;
            $insurance = $matched_rate->insurance_charges;
            $total = $base_rate + $fuel_surcharge + $handling + $insurance;

            return array(
                'base_rate' => $base_rate,
                'fuel_surcharge' => $fuel_surcharge,
                'fuel_percentage' => $fuel_percent,
                'handling_charges' => $handling,
                'insurance_charges' => $insurance,
                'total_charges' => $total
            );
        }
        return FALSE;
    }

    // --- TERMS & CONDITIONS ---
    public function get_terms($id = NULL) {
        if ($id) {
            return $this->db->get_where('terms_conditions_master', array('id' => $id))->row();
        }
        return $this->db->get('terms_conditions_master')->result();
    }

    public function get_active_terms() {
        return $this->db->get_where('terms_conditions_master', array('status' => 'Published'))->row();
    }

    public function add_terms($data) {
        if ($data['status'] == 'Published') {
            // Unpublish other versions
            $this->db->update('terms_conditions_master', array('status' => 'Archived'), array('status' => 'Published'));
        }
        $result = $this->db->insert('terms_conditions_master', $data);
        $this->Audit_model->log_activity('Add Terms version', 'Version: ' . $data['version_number']);
        return $result;
    }

    public function update_terms($id, $data) {
        if (isset($data['status']) && $data['status'] == 'Published') {
            // Unpublish other versions
            $this->db->where('id !=', $id);
            $this->db->update('terms_conditions_master', array('status' => 'Archived'), array('status' => 'Published'));
        }
        $this->db->where('id', $id);
        $result = $this->db->update('terms_conditions_master', $data);
        $this->Audit_model->log_activity('Update Terms version', 'Terms ID: ' . $id);
        return $result;
    }

    // --- APP SETTINGS ---
    public function get_app_settings() {
        $this->db->select('*');
        $this->db->from('app_settings');
        $query = $this->db->get();
        $settings = array();
        foreach ($query->result() as $row) {
            $settings[$row->key] = $row->value;
        }
        return $settings;
    }

    public function update_app_settings($data) {
        $this->db->trans_start();
        foreach ($data as $key => $value) {
            $this->db->where('key', $key);
            $query = $this->db->get('app_settings');
            if ($query->num_rows() > 0) {
                $this->db->where('key', $key);
                $this->db->update('app_settings', array('value' => $value));
            } else {
                $this->db->insert('app_settings', array('key' => $key, 'value' => $value));
            }
        }
        $this->db->trans_complete();
        $this->Audit_model->log_activity('Update App Settings', 'Updated app settings keys');
        return $this->db->trans_status();
    }

    // --- ROLES & PERMISSIONS ---
    public function get_roles($id = NULL) {
        if ($id) {
            return $this->db->get_where('roles', array('id' => $id))->row();
        }
        return $this->db->get('roles')->result();
    }

    public function get_permissions() {
        return $this->db->get('permissions')->result();
    }

    public function get_role_permissions($role_id) {
        $this->db->select('permission_id');
        $this->db->from('role_permissions');
        $this->db->where('role_id', $role_id);
        $query = $this->db->get()->result();
        
        $permissions = array();
        foreach ($query as $row) {
            $permissions[] = $row->permission_id;
        }
        return $permissions;
    }

    public function update_role_permissions($role_id, $permission_ids = array()) {
        $this->db->trans_start();
        
        // Remove existing mapping
        $this->db->where('role_id', $role_id);
        $this->db->delete('role_permissions');
        
        // Insert new mapping
        if (!empty($permission_ids)) {
            foreach ($permission_ids as $perm_id) {
                $this->db->insert('role_permissions', array(
                    'role_id' => $role_id,
                    'permission_id' => $perm_id
                ));
            }
        }
        
        $this->db->trans_complete();
        $this->Audit_model->log_activity('Update Role Permissions', 'Role ID: ' . $role_id);
        return $this->db->trans_status();
    }

    public function add_role($data) {
        $this->db->insert('roles', $data);
        $id = $this->db->insert_id();
        $this->Audit_model->log_activity('Add Role', 'Role: ' . $data['name']);
        return $id;
    }

    public function update_role($id, $data) {
        $this->db->where('id', $id);
        $result = $this->db->update('roles', $data);
        $this->Audit_model->log_activity('Update Role', 'Role ID: ' . $id);
        return $result;
    }

    public function delete_role($id) {
        $this->db->trans_start();
        $this->db->where('role_id', $id);
        $this->db->delete('role_permissions');
        
        $this->db->where('id', $id);
        $result = $this->db->delete('roles');
        
        $this->db->trans_complete();
        $this->Audit_model->log_activity('Delete Role', 'Role ID: ' . $id);
        return $result;
    }

    // --- MOVEMENT STAGES ---
    public function get_movement_stages($id = NULL) {
        $this->db->order_by('id', 'ASC');
        if ($id) {
            $this->db->where('id', $id);
            return $this->db->get('movement_stages')->row();
        }
        return $this->db->get('movement_stages')->result();
    }

    public function add_movement_stage($data) {
        $this->db->insert('movement_stages', $data);
        $this->Audit_model->log_activity('Add Movement Stage', 'Stage Name: ' . $data['stage_name']);
        return $this->db->insert_id();
    }

    public function update_movement_stage($id, $data) {
        $this->db->where('id', $id);
        $result = $this->db->update('movement_stages', $data);
        $this->Audit_model->log_activity('Update Movement Stage', 'Stage ID: ' . $id);
        return $result;
    }

    public function delete_movement_stage($id) {
        $stage = $this->get_movement_stages($id);
        $this->db->where('id', $id);
        $result = $this->db->delete('movement_stages');
        if ($stage) {
            $this->Audit_model->log_activity('Delete Movement Stage', 'Stage Name: ' . $stage->stage_name);
        }
        return $result;
    }

    // --- SERVICE TYPES ---
    public function get_service_types($id = NULL) {
        $this->db->select('*');
        $this->db->from('service_types');
        if ($id) {
            $this->db->where('id', $id);
            return $this->db->get()->row();
        }
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result();
    }

    public function add_service_type($data) {
        $result = $this->db->insert('service_types', $data);
        $this->Audit_model->log_activity('Add Service Type', 'Service Name: ' . $data['service_name']);
        return $result;
    }

    public function update_service_type($id, $data) {
        $this->db->where('id', $id);
        $result = $this->db->update('service_types', $data);
        $this->Audit_model->log_activity('Update Service Type', 'Service ID: ' . $id);
        return $result;
    }

    public function delete_service_type($id) {
        $service = $this->get_service_types($id);
        $this->db->where('id', $id);
        $result = $this->db->delete('service_types');
        if ($service) {
            $this->Audit_model->log_activity('Delete Service Type', 'Service Name: ' . $service->service_name);
        }
        return $result;
    }

    // --- DOCUMENT TYPES ---
    public function get_document_types($id = NULL) {
        $this->db->select('*');
        $this->db->from('document_types');
        if ($id) {
            $this->db->where('id', $id);
            return $this->db->get()->row();
        }
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result();
    }

    public function add_document_type($data) {
        $result = $this->db->insert('document_types', $data);
        $this->Audit_model->log_activity('Add Document Type', 'Document Name: ' . $data['doc_type_name']);
        return $result;
    }

    public function update_document_type($id, $data) {
        $this->db->where('id', $id);
        $result = $this->db->update('document_types', $data);
        $this->Audit_model->log_activity('Update Document Type', 'Document ID: ' . $id);
        return $result;
    }

    public function delete_document_type($id) {
        $doc = $this->get_document_types($id);
        $this->db->where('id', $id);
        $result = $this->db->delete('document_types');
        if ($doc) {
            $this->Audit_model->log_activity('Delete Document Type', 'Document Name: ' . $doc->doc_type_name);
        }
        return $result;
    }

    // --- GEO LOCATIONS (01_geo_location_info) ---
    public function get_geo_locations($id = NULL) {
        if ($id) {
            $this->db->where('id', $id);
            return $this->db->get('01_geo_location_info')->row();
        }
        $this->db->order_by('id', 'DESC');
        return $this->db->get('01_geo_location_info')->result();
    }

    public function get_geo_locations_datatable($limit, $start, $search = null, $order_col = 'id', $order_dir = 'DESC') {
        $this->db->select('*');
        $this->db->from('01_geo_location_info');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('country_name', $search);
            $this->db->or_like('country_code', $search);
            $this->db->or_like('country_code3', $search);
            $this->db->or_like('state_name', $search);
            $this->db->or_like('state_code', $search);
            $this->db->or_like('district_name', $search);
            $this->db->or_like('city_name', $search);
            $this->db->or_like('postal_code', $search);
            $this->db->or_like('postal_name', $search);
            $this->db->group_end();
        }

        $allowed_cols = array(
            'id', 'country_name', 'state_name', 'district_name', 'city_name', 'postal_code', 'latitude', 'is_active'
        );
        if (in_array($order_col, $allowed_cols)) {
            $this->db->order_by($order_col, $order_dir);
        } else {
            $this->db->order_by('id', 'DESC');
        }

        $this->db->limit($limit, $start);
        return $this->db->get()->result();
    }

    public function count_all_geo_locations() {
        return $this->db->count_all('01_geo_location_info');
    }

    public function count_filtered_geo_locations($search = null) {
        $this->db->from('01_geo_location_info');
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('country_name', $search);
            $this->db->or_like('country_code', $search);
            $this->db->or_like('country_code3', $search);
            $this->db->or_like('state_name', $search);
            $this->db->or_like('state_code', $search);
            $this->db->or_like('district_name', $search);
            $this->db->or_like('city_name', $search);
            $this->db->or_like('postal_code', $search);
            $this->db->or_like('postal_name', $search);
            $this->db->group_end();
        }
        return $this->db->count_all_results();
    }

    public function add_geo_location($data) {
        $result = $this->db->insert('01_geo_location_info', $data);
        $id = $this->db->insert_id();
        $this->Audit_model->log_activity('Add Geo Location', 'Location ID: ' . $id . ', Postal: ' . (isset($data['postal_code']) ? $data['postal_code'] : ''));
        return $id;
    }

    public function update_geo_location($id, $data) {
        $this->db->where('id', $id);
        $result = $this->db->update('01_geo_location_info', $data);
        $this->Audit_model->log_activity('Update Geo Location', 'Location ID: ' . $id);
        return $result;
    }

    public function delete_geo_location($id) {
        $geo = $this->get_geo_locations($id);
        $this->db->where('id', $id);
        $result = $this->db->delete('01_geo_location_info');
        if ($geo) {
            $this->Audit_model->log_activity('Delete Geo Location', 'Location ID: ' . $id . ', Postal: ' . $geo->postal_code);
        }
        return $result;
    }

    public function get_all_geo_locations_for_export($limit = 100000) {
        $this->db->select('*');
        $this->db->from('01_geo_location_info');
        $this->db->order_by('id', 'ASC');
        $this->db->limit($limit);
        return $this->db->get()->result_array();
    }

    public function upsert_geo_location($data) {
        if (!empty($data['postal_code']) && !empty($data['country_name'])) {
            $this->db->where('postal_code', $data['postal_code']);
            $this->db->where('country_name', $data['country_name']);
            if (!empty($data['city_name'])) {
                $this->db->where('city_name', $data['city_name']);
            }
            $existing = $this->db->get('01_geo_location_info')->row();
            if ($existing) {
                $data['updated_at'] = date('Y-m-d H:i:s');
                $this->db->where('id', $existing->id);
                $this->db->update('01_geo_location_info', $data);
                return 'updated';
            }
        }
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('01_geo_location_info', $data);
        return 'inserted';
    }

    // =========================================================================
    // --- ODA (OUT OF DELIVERY AREA) CHARGES MASTER ---
    // Fields: Destination Country, Courier Partner, Location (Pincode/Range/City),
    //         Calculation Type, Min Charge, Per KG Rate, Flat Charge, Status
    // =========================================================================

    public function ensure_oda_charges_schema() {
        static $checked = FALSE;
        if ($checked) return;
        $checked = TRUE;

        $table_check = $this->db->query("SHOW TABLES LIKE 'master_oda_charges'");
        if (!$table_check || $table_check->num_rows() == 0) {
            $create_sql = "CREATE TABLE IF NOT EXISTS `master_oda_charges` (
              `id` INT(11) NOT NULL AUTO_INCREMENT,
              `destination_country_id` INT(11) NOT NULL COMMENT 'References countries.id',
              `courier_partner_id` INT(11) NOT NULL DEFAULT 0 COMMENT 'References courier_partners.id (0 = All Partners)',
              `service_type` VARCHAR(50) NOT NULL DEFAULT 'All',
              `tier_zone` VARCHAR(100) NULL DEFAULT NULL COMMENT 'Tier / Zone classification',
              `transit_mode` VARCHAR(50) NOT NULL DEFAULT 'courier' COMMENT 'Transit Mode: courier, commercial',
              `is_non_deliverable` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = Non-Deliverable Location, 0 = Deliverable (ODA)',
              `location_type` ENUM('pincode', 'pincode_range', 'city', 'pincode_city', 'pincode_range_city') NOT NULL DEFAULT 'pincode',
              `postal_code` VARCHAR(30) NULL COMMENT 'Single postal code or exact match',
              `postal_code_from` VARCHAR(30) NULL COMMENT 'Starting postal code in range',
              `postal_code_to` VARCHAR(30) NULL COMMENT 'Ending postal code in range',
              `city_name` VARCHAR(150) NULL COMMENT 'City, Town, or Island name',
              `state_name` VARCHAR(150) NULL COMMENT 'State / Province (optional)',
              `calculation_type` ENUM('higher_of', 'flat', 'per_kg') NOT NULL DEFAULT 'higher_of',
              `min_charge` DECIMAL(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Minimum base ODA surcharge',
              `per_kg_rate` DECIMAL(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Rate per kg for ODA',
              `flat_charge` DECIMAL(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Fixed charge if calculation_type is flat',
              `status` ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
              `created_by` INT(11) NULL,
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              `deleted_at` DATETIME NULL DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `idx_oda_dest_country` (`destination_country_id`),
              KEY `idx_oda_partner` (`courier_partner_id`),
              KEY `idx_oda_service_type` (`service_type`),
              KEY `idx_oda_tier_zone` (`tier_zone`),
              KEY `idx_oda_transit_mode` (`transit_mode`),
              KEY `idx_oda_is_non_deliverable` (`is_non_deliverable`),
              KEY `idx_oda_postal` (`postal_code`),
              KEY `idx_oda_postal_range` (`postal_code_from`, `postal_code_to`),
              KEY `idx_oda_city` (`city_name`),
              KEY `idx_oda_status` (`status`),
              KEY `idx_oda_deleted_at` (`deleted_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
            $this->db->query($create_sql);
        }

        // Ensure service_type column exists
        $col_check = $this->db->query("SHOW COLUMNS FROM `master_oda_charges` LIKE 'service_type'");
        if (!$col_check || $col_check->num_rows() == 0) {
            $this->db->query("ALTER TABLE `master_oda_charges` ADD COLUMN `service_type` VARCHAR(50) NOT NULL DEFAULT 'All' AFTER `courier_partner_id`, ADD KEY `idx_oda_service_type` (`service_type`)");
        }

        // Ensure tier_zone column exists
        $tier_check = $this->db->query("SHOW COLUMNS FROM `master_oda_charges` LIKE 'tier_zone'");
        if (!$tier_check || $tier_check->num_rows() == 0) {
            $this->db->query("ALTER TABLE `master_oda_charges` ADD COLUMN `tier_zone` VARCHAR(100) NULL DEFAULT NULL AFTER `service_type`, ADD KEY `idx_oda_tier_zone` (`tier_zone`)");
        }

        // Ensure transit_mode column exists
        $tm_check = $this->db->query("SHOW COLUMNS FROM `master_oda_charges` LIKE 'transit_mode'");
        if (!$tm_check || $tm_check->num_rows() == 0) {
            $this->db->query("ALTER TABLE `master_oda_charges` ADD COLUMN `transit_mode` VARCHAR(50) NOT NULL DEFAULT 'courier' COMMENT 'Transit Mode: courier, commercial' AFTER `tier_zone`, ADD KEY `idx_oda_transit_mode` (`transit_mode`)");
            $has_comm = $this->db->query("SHOW COLUMNS FROM `master_oda_charges` LIKE 'commercial_mode'")->num_rows() > 0;
            if ($has_comm) {
                $this->db->query("UPDATE `master_oda_charges` SET `transit_mode` = CASE WHEN LOWER(`commercial_mode`) = 'commercial' THEN 'commercial' ELSE 'courier' END");
            }
        }

        // Drop obsolete courier_mode and commercial_mode columns if present
        $cm_check = $this->db->query("SHOW COLUMNS FROM `master_oda_charges` LIKE 'courier_mode'");
        if ($cm_check && $cm_check->num_rows() > 0) {
            $this->db->query("ALTER TABLE `master_oda_charges` DROP COLUMN `courier_mode`");
        }
        $comm_check = $this->db->query("SHOW COLUMNS FROM `master_oda_charges` LIKE 'commercial_mode'");
        if ($comm_check && $comm_check->num_rows() > 0) {
            $this->db->query("ALTER TABLE `master_oda_charges` DROP COLUMN `commercial_mode`");
        }

        // Ensure is_non_deliverable column exists
        $nd_check = $this->db->query("SHOW COLUMNS FROM `master_oda_charges` LIKE 'is_non_deliverable'");
        if (!$nd_check || $nd_check->num_rows() == 0) {
            $this->db->query("ALTER TABLE `master_oda_charges` ADD COLUMN `is_non_deliverable` TINYINT(1) NOT NULL DEFAULT 0 AFTER `transit_mode`, ADD KEY `idx_oda_is_non_deliverable` (`is_non_deliverable`)");
        }

        // Ensure geo_location_id column exists
        $geo_check = $this->db->query("SHOW COLUMNS FROM `master_oda_charges` LIKE 'geo_location_id'");
        if (!$geo_check || $geo_check->num_rows() == 0) {
            $this->db->query("ALTER TABLE `master_oda_charges` ADD COLUMN `geo_location_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL AFTER `location_type`, ADD KEY `idx_oda_geo_location_id` (`geo_location_id`)");
        }

        // Ensure location_type ENUM supports combined pincode_city and pincode_range_city
        $loc_col = $this->db->query("SHOW COLUMNS FROM `master_oda_charges` LIKE 'location_type'")->row();
        if ($loc_col && stripos($loc_col->Type, 'pincode_city') === FALSE) {
            $this->db->query("ALTER TABLE `master_oda_charges` MODIFY COLUMN `location_type` ENUM('pincode', 'pincode_range', 'city', 'pincode_city', 'pincode_range_city') NOT NULL DEFAULT 'pincode'");
        }

        // Seed initial sample ODA entries if empty
        $count = $this->db->where('deleted_at IS NULL')->count_all_results('master_oda_charges');
        if ($count == 0) {
            $c_res = $this->db->query("SELECT id, country_name FROM countries WHERE country_name IN ('United States', 'United Kingdom', 'United Arab Emirates', 'Canada', 'Australia', 'Greece')");
            $countries = array();
            if ($c_res && $c_res->num_rows() > 0) {
                foreach ($c_res->result() as $c) {
                    $countries[$c->country_name] = $c->id;
                }
            }
            $p_res = $this->db->query("SELECT id, partner_name FROM courier_partners LIMIT 5");
            $partners = array();
            if ($p_res && $p_res->num_rows() > 0) {
                foreach ($p_res->result() as $p) {
                    $partners[$p->partner_name] = $p->id;
                }
            }

            if (!empty($countries)) {
                $sample_oda = array(
                    array('United Arab Emirates', 'Aramex', 'All', 'Tier 1', 'Air', 'All', 'city', '', '', '', 'Hatta', 'Dubai', 'flat', 0.00, 0.00, 1500.00),
                    array('United Arab Emirates', 'DHL Express', 'Express', 'Zone A', 'Express', 'Commercial', 'city', '', '', '', 'Al Madam', 'Sharjah', 'higher_of', 1800.00, 35.00, 0.00),
                    array('United States', 'DHL Express', 'All', 'Zone 4', 'Express', 'Non-Commercial', 'pincode', '99501', '', '', 'Anchorage', 'Alaska', 'higher_of', 2100.00, 42.00, 0.00),
                    array('United States', 'FedEx', 'All', 'Remote Zone', 'Surface', 'Commercial', 'pincode_range', '', '99502', '99950', 'Remote Alaska', 'Alaska', 'higher_of', 2150.00, 45.00, 0.00),
                    array('United Kingdom', 'DHL Express', 'All', 'Zone 2', 'Air', 'All', 'pincode_range', '', 'IV1', 'IV63', 'Highlands & Islands', 'Inverness', 'higher_of', 1850.00, 35.00, 0.00),
                    array('Australia', 'FedEx', 'All', 'Outback Tier 3', 'Economy', 'Commercial', 'pincode', '0870', '', '', 'Alice Springs', 'Northern Territory', 'higher_of', 2200.00, 48.00, 0.00)
                );

                foreach ($sample_oda as $item) {
                    $c_id = isset($countries[$item[0]]) ? $countries[$item[0]] : reset($countries);
                    $p_id = isset($partners[$item[1]]) ? $partners[$item[1]] : 0;
                    $this->db->insert('master_oda_charges', array(
                        'destination_country_id' => $c_id,
                        'courier_partner_id'     => $p_id,
                        'service_type'           => $item[2],
                        'tier_zone'              => $item[3],
                        'transit_mode'           => (strtolower($item[5]) === 'commercial' ? 'commercial' : 'courier'),
                        'location_type'          => $item[6],
                        'postal_code'            => $item[7] ? $item[7] : NULL,
                        'postal_code_from'       => $item[8] ? $item[8] : NULL,
                        'postal_code_to'         => $item[9] ? $item[9] : NULL,
                        'city_name'              => $item[10] ? $item[10] : NULL,
                        'state_name'             => $item[11] ? $item[11] : NULL,
                        'calculation_type'       => $item[12],
                        'min_charge'             => $item[13],
                        'per_kg_rate'            => $item[14],
                        'flat_charge'            => $item[15],
                        'status'                 => 'Active',
                        'created_at'             => date('Y-m-d H:i:s')
                    ));
                }
            }
        }
    }

    /**
     * Get ODA charges for DataTables server-side processing
     */
    private function _apply_oda_search($search) {
        $search = trim((string)$search);
        if ($search === '') {
            return;
        }
        $tokens = preg_split('/\s+/', $search, -1, PREG_SPLIT_NO_EMPTY);
        foreach ($tokens as $tok) {
            $this->db->group_start();
            $this->db->like('c.country_name', $tok);
            $this->db->or_like('p.partner_name', $tok);
            $this->db->or_like('o.service_type', $tok);
            $this->db->or_like('o.tier_zone', $tok);
            $this->db->or_like('o.transit_mode', $tok);
            $this->db->or_like('o.postal_code', $tok);
            $this->db->or_like('o.postal_code_from', $tok);
            $this->db->or_like('o.postal_code_to', $tok);
            $this->db->or_like('o.city_name', $tok);
            $this->db->or_like('o.state_name', $tok);
            $this->db->or_like('g.postal_name', $tok);
            $this->db->or_like('g.district_name', $tok);
            $this->db->group_end();
        }
    }

    public function get_oda_charges_datatable($filters, $limit, $start, $search = null, $order_col = 'id', $order_dir = 'DESC') {
        $this->ensure_oda_charges_schema();

        $this->db->select('o.*, c.country_name as destination_country, c.country_code as destination_country_code, p.partner_name as courier_partner_name, g.district_name as geo_district_name, g.postal_name as geo_postal_name');
        $this->db->from('master_oda_charges o');
        $this->db->join('countries c', 'c.id = o.destination_country_id', 'left');
        $this->db->join('courier_partners p', 'p.id = o.courier_partner_id', 'left');
        $this->db->join('01_geo_location_info g', 'g.id = o.geo_location_id', 'left');
        $this->db->where('o.deleted_at IS NULL');

        $this->_apply_oda_filters($filters);
        $this->_apply_oda_search($search);

        // Map column ordering (12 columns)
        $col_map = array(
            0 => 'o.id',
            1 => 'c.country_name',
            2 => 'p.partner_name',
            3 => 'o.service_type',
            4 => 'o.tier_zone',
            5 => 'o.transit_mode',
            6 => 'o.is_non_deliverable',
            7 => 'o.location_type',
            8 => 'o.postal_code',
            9 => 'o.calculation_type',
            10 => 'o.status',
            11 => 'o.id'
        );
        $order_by_col = isset($col_map[$order_col]) ? $col_map[$order_col] : 'o.id';
        $this->db->order_by($order_by_col, $order_dir);

        $this->db->limit($limit, $start);
        $query = $this->db->get();
        return ($query) ? $query->result() : array();
    }

    public function count_all_oda_charges($filters = array()) {
        $this->ensure_oda_charges_schema();
        $this->db->from('master_oda_charges o');
        $this->db->where('o.deleted_at IS NULL');
        $this->_apply_oda_filters($filters);
        return $this->db->count_all_results();
    }

    public function count_filtered_oda_charges($filters = array(), $search = null) {
        $this->ensure_oda_charges_schema();
        $this->db->from('master_oda_charges o');
        $this->db->join('countries c', 'c.id = o.destination_country_id', 'left');
        $this->db->join('courier_partners p', 'p.id = o.courier_partner_id', 'left');
        $this->db->join('01_geo_location_info g', 'g.id = o.geo_location_id', 'left');
        $this->db->where('o.deleted_at IS NULL');

        $this->_apply_oda_filters($filters);
        $this->_apply_oda_search($search);
        return $this->db->count_all_results();
    }

    private function _apply_oda_filters($filters) {
        if (!empty($filters['destination_country_id'])) {
            $this->db->where('o.destination_country_id', intval($filters['destination_country_id']));
        }
        if (isset($filters['courier_partner_id']) && $filters['courier_partner_id'] !== '') {
            $this->db->where('o.courier_partner_id', intval($filters['courier_partner_id']));
        }
        if (!empty($filters['service_type']) && $filters['service_type'] !== 'All') {
            $this->db->where('o.service_type', $filters['service_type']);
        }
        if (!empty($filters['tier_zone'])) {
            $this->db->where('o.tier_zone', $filters['tier_zone']);
        }
        if (!empty($filters['transit_mode'])) {
            $this->db->where('o.transit_mode', strtolower(trim($filters['transit_mode'])));
        }
        if (isset($filters['is_non_deliverable']) && $filters['is_non_deliverable'] !== '') {
            $this->db->where('o.is_non_deliverable', intval($filters['is_non_deliverable']));
        }
        if (!empty($filters['location_type'])) {
            $this->db->where('o.location_type', $filters['location_type']);
        }
        if (!empty($filters['calculation_type'])) {
            $this->db->where('o.calculation_type', $filters['calculation_type']);
        }
        if (!empty($filters['status'])) {
            $this->db->where('o.status', $filters['status']);
        }
    }

    public function get_distinct_oda_tier_zones() {
        $this->ensure_oda_charges_schema();
        $this->db->distinct();
        $this->db->select('tier_zone');
        $this->db->from('master_oda_charges');
        $this->db->where('deleted_at IS NULL');
        $this->db->where('tier_zone IS NOT NULL');
        $this->db->where('tier_zone !=', '');
        $this->db->order_by('tier_zone', 'ASC');
        $q = $this->db->get();
        if (!$q || $q->num_rows() === 0) {
            return array();
        }
        $list = array();
        foreach ($q->result() as $row) {
            if (!empty($row->tier_zone)) {
                $list[] = trim($row->tier_zone);
            }
        }
        return array_values(array_unique($list));
    }

    public function get_distinct_oda_transit_modes() {
        $this->ensure_oda_charges_schema();
        $this->db->distinct();
        $this->db->select('transit_mode');
        $this->db->from('master_oda_charges');
        $this->db->where('deleted_at IS NULL');
        $this->db->where('transit_mode IS NOT NULL');
        $this->db->where('transit_mode !=', '');
        $this->db->order_by('transit_mode', 'ASC');
        $q = $this->db->get();
        $list = array();
        if ($q && $q->num_rows() > 0) {
            foreach ($q->result() as $row) {
                if (!empty($row->transit_mode)) {
                    $list[] = strtolower(trim($row->transit_mode));
                }
            }
        }
        return array_values(array_unique(array_merge($list, array('courier', 'commercial'))));
    }

    public function get_oda_charge_by_id($id) {
        $this->ensure_oda_charges_schema();
        $this->db->select('o.*, c.country_name as destination_country, p.partner_name as courier_partner_name, g.postal_code as geo_postal_code, g.city_name as geo_city_name, g.state_name as geo_state_name, g.district_name as geo_district_name, g.postal_name as geo_postal_name');
        $this->db->from('master_oda_charges o');
        $this->db->join('countries c', 'c.id = o.destination_country_id', 'left');
        $this->db->join('courier_partners p', 'p.id = o.courier_partner_id', 'left');
        $this->db->join('01_geo_location_info g', 'g.id = o.geo_location_id', 'left');
        $this->db->where('o.id', intval($id));
        $this->db->where('o.deleted_at IS NULL');
        $query = $this->db->get();
        return ($query && $query->num_rows() > 0) ? $query->row() : NULL;
    }

    /**
     * Search verified geo locations from 01_geo_location_info
     */
    public function search_geo_locations($q = '', $country_id = null, $limit = 30) {
        $country = NULL;
        if (!empty($country_id)) {
            $country_query = $this->db->get_where('countries', array('id' => intval($country_id)));
            $country = ($country_query && is_object($country_query) && $country_query->num_rows() > 0) ? $country_query->row() : NULL;
        }

        $this->db->select('g.id, g.country_name, g.country_code, g.country_code3, g.state_name, g.state_code, g.district_name, g.city_name, g.postal_code, g.postal_name, g.latitude, g.longitude');
        $this->db->from('01_geo_location_info g');
        $this->db->where('g.is_active', 1);

        $has_country_filter = false;
        if ($country) {
            $has_country_filter = true;
            $this->db->group_start();
            $this->db->where('g.country_name', $country->country_name);
            if (!empty($country->iso_code)) {
                $this->db->or_where('g.country_code3', $country->iso_code);
                $this->db->or_where('g.country_code', $country->iso_code);
            }
            if (!empty($country->country_code)) {
                $this->db->or_where('g.country_code', $country->country_code);
            }
            $this->db->group_end();
        }

        if (!empty($q)) {
            $this->db->group_start();
            $this->db->like('g.postal_code', $q);
            $this->db->or_like('g.city_name', $q);
            $this->db->or_like('g.state_name', $q);
            $this->db->or_like('g.postal_name', $q);
            $this->db->or_like('g.district_name', $q);
            $this->db->group_end();
        }

        $this->db->order_by('g.country_name', 'ASC');
        $this->db->order_by('g.city_name', 'ASC');
        $this->db->limit($limit);
        $query = $this->db->get();
        $results = ($query) ? $query->result() : array();

        // If specific country was selected but returned 0 results and $q was provided,
        // fallback to searching all countries so user still finds matching location
        if (empty($results) && $has_country_filter && !empty($q)) {
            $this->db->select('g.id, g.country_name, g.country_code, g.country_code3, g.state_name, g.state_code, g.district_name, g.city_name, g.postal_code, g.postal_name, g.latitude, g.longitude');
            $this->db->from('01_geo_location_info g');
            $this->db->where('g.is_active', 1);
            $this->db->group_start();
            $this->db->like('g.postal_code', $q);
            $this->db->or_like('g.city_name', $q);
            $this->db->or_like('g.state_name', $q);
            $this->db->or_like('g.postal_name', $q);
            $this->db->or_like('g.district_name', $q);
            $this->db->group_end();
            $this->db->order_by('g.country_name', 'ASC');
            $this->db->order_by('g.city_name', 'ASC');
            $this->db->limit($limit);
            $fb_query = $this->db->get();
            if ($fb_query && $fb_query->num_rows() > 0) {
                return $fb_query->result();
            }
        }

        return $results;
    }

    public function add_oda_charge($data) {
        $this->ensure_oda_charges_schema();
        $insert_data = array(
            'destination_country_id' => intval($data['destination_country_id']),
            'courier_partner_id'     => intval($data['courier_partner_id']),
            'service_type'           => !empty($data['service_type']) ? trim($data['service_type']) : 'All',
            'tier_zone'              => !empty($data['tier_zone']) ? trim($data['tier_zone']) : NULL,
            'transit_mode'           => (!empty($data['transit_mode']) && in_array(strtolower(trim($data['transit_mode'])), array('commercial', 'courier'))) ? strtolower(trim($data['transit_mode'])) : 'courier',
            'is_non_deliverable'     => !empty($data['is_non_deliverable']) ? 1 : 0,
            'location_type'          => in_array($data['location_type'], array('pincode', 'pincode_range', 'city')) ? $data['location_type'] : 'pincode',
            'geo_location_id'        => !empty($data['geo_location_id']) ? intval($data['geo_location_id']) : NULL,
            'postal_code'            => !empty($data['postal_code']) ? trim($data['postal_code']) : NULL,
            'postal_code_from'       => !empty($data['postal_code_from']) ? trim($data['postal_code_from']) : NULL,
            'postal_code_to'         => !empty($data['postal_code_to']) ? trim($data['postal_code_to']) : NULL,
            'city_name'              => !empty($data['city_name']) ? trim($data['city_name']) : NULL,
            'state_name'             => !empty($data['state_name']) ? trim($data['state_name']) : NULL,
            'calculation_type'       => in_array($data['calculation_type'], array('higher_of', 'flat', 'per_kg')) ? $data['calculation_type'] : 'higher_of',
            'min_charge'             => floatval($data['min_charge']),
            'per_kg_rate'            => floatval($data['per_kg_rate']),
            'flat_charge'            => floatval($data['flat_charge']),
            'status'                 => (!empty($data['status']) && in_array($data['status'], array('Active', 'Inactive'))) ? $data['status'] : 'Active',
            'created_by'             => isset($data['created_by']) ? intval($data['created_by']) : NULL,
            'created_at'             => date('Y-m-d H:i:s'),
            'updated_at'             => date('Y-m-d H:i:s')
        );

        $result = $this->db->insert('master_oda_charges', $insert_data);
        if ($result && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Add ODA Charge', 'Country ID: ' . $insert_data['destination_country_id'] . ', Partner: ' . $insert_data['courier_partner_id'] . ', Service: ' . $insert_data['service_type']);
        }
        return $result;
    }

    public function update_oda_charge($id, $data) {
        $this->ensure_oda_charges_schema();
        $update_data = array(
            'destination_country_id' => intval($data['destination_country_id']),
            'courier_partner_id'     => intval($data['courier_partner_id']),
            'service_type'           => !empty($data['service_type']) ? trim($data['service_type']) : 'All',
            'tier_zone'              => !empty($data['tier_zone']) ? trim($data['tier_zone']) : NULL,
            'transit_mode'           => (!empty($data['transit_mode']) && in_array(strtolower(trim($data['transit_mode'])), array('commercial', 'courier'))) ? strtolower(trim($data['transit_mode'])) : 'courier',
            'is_non_deliverable'     => !empty($data['is_non_deliverable']) ? 1 : 0,
            'location_type'          => in_array($data['location_type'], array('pincode', 'pincode_range', 'city')) ? $data['location_type'] : 'pincode',
            'geo_location_id'        => !empty($data['geo_location_id']) ? intval($data['geo_location_id']) : NULL,
            'postal_code'            => !empty($data['postal_code']) ? trim($data['postal_code']) : NULL,
            'postal_code_from'       => !empty($data['postal_code_from']) ? trim($data['postal_code_from']) : NULL,
            'postal_code_to'         => !empty($data['postal_code_to']) ? trim($data['postal_code_to']) : NULL,
            'city_name'              => !empty($data['city_name']) ? trim($data['city_name']) : NULL,
            'state_name'             => !empty($data['state_name']) ? trim($data['state_name']) : NULL,
            'calculation_type'       => in_array($data['calculation_type'], array('higher_of', 'flat', 'per_kg')) ? $data['calculation_type'] : 'higher_of',
            'min_charge'             => floatval($data['min_charge']),
            'per_kg_rate'            => floatval($data['per_kg_rate']),
            'flat_charge'            => floatval($data['flat_charge']),
            'status'                 => (!empty($data['status']) && in_array($data['status'], array('Active', 'Inactive'))) ? $data['status'] : 'Active',
            'updated_at'             => date('Y-m-d H:i:s')
        );

        $this->db->where('id', intval($id));
        $this->db->where('deleted_at IS NULL');
        $result = $this->db->update('master_oda_charges', $update_data);
        if ($result && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Update ODA Charge', 'ID: ' . $id);
        }
        return $result;
    }

    public function delete_oda_charge($id) {
        $this->ensure_oda_charges_schema();
        $this->db->where('id', intval($id));
        $result = $this->db->update('master_oda_charges', array(
            'deleted_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ));
        if ($result && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Delete ODA Charge (Soft)', 'ID: ' . $id);
        }
        return $result;
    }

    public function bulk_delete_oda_by_ids($ids) {
        $this->ensure_oda_charges_schema();
        if (empty($ids) || !is_array($ids)) return 0;
        $clean_ids = array_values(array_filter(array_map('intval', $ids), function($v) { return $v > 0; }));
        if (empty($clean_ids)) return 0;

        $now = date('Y-m-d H:i:s');
        $this->db->where_in('id', $clean_ids);
        $this->db->where('deleted_at IS NULL');
        $this->db->update('master_oda_charges', array(
            'deleted_at' => $now,
            'updated_at' => $now
        ));
        $affected = $this->db->affected_rows();
        if ($affected > 0 && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Bulk Delete ODA Charges (Soft)', 'Deleted ' . $affected . ' rule(s) by selection');
        }
        return $affected;
    }

    public function bulk_delete_oda_by_filters($filters = array()) {
        $this->ensure_oda_charges_schema();
        $this->db->where('deleted_at IS NULL');

        if (!empty($filters['destination_country_id'])) {
            $this->db->where('destination_country_id', intval($filters['destination_country_id']));
        }
        if (isset($filters['courier_partner_id']) && $filters['courier_partner_id'] !== '' && $filters['courier_partner_id'] !== NULL) {
            $this->db->where('courier_partner_id', intval($filters['courier_partner_id']));
        }
        if (!empty($filters['service_type'])) {
            $this->db->where('service_type', trim($filters['service_type']));
        }
        if (!empty($filters['tier_zone'])) {
            $this->db->where('tier_zone', trim($filters['tier_zone']));
        }
        if (!empty($filters['transit_mode'])) {
            $this->db->where('transit_mode', trim($filters['transit_mode']));
        }
        if (!empty($filters['status'])) {
            $this->db->where('status', trim($filters['status']));
        }

        $now = date('Y-m-d H:i:s');
        $this->db->update('master_oda_charges', array(
            'deleted_at' => $now,
            'updated_at' => $now
        ));
        $affected = $this->db->affected_rows();
        if ($affected > 0 && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Bulk Delete ODA Charges (Soft)', 'Deleted ' . $affected . ' rule(s) by filter');
        }
        return $affected;
    }

    public function toggle_oda_charge_status($id) {
        $this->ensure_oda_charges_schema();
        $charge = $this->get_oda_charge_by_id($id);
        if ($charge) {
            $new_status = ($charge->status === 'Active') ? 'Inactive' : 'Active';
            $this->db->where('id', intval($id))->update('master_oda_charges', array('status' => $new_status, 'updated_at' => date('Y-m-d H:i:s')));
            return $new_status;
        }
        return FALSE;
    }

    public function get_all_oda_charges_for_export($filters = array()) {
        $this->ensure_oda_charges_schema();
        $this->db->select('o.*, c.country_name as destination_country, p.partner_name as courier_partner_name, g.postal_name as geo_postal_name, g.district_name as geo_district_name');
        $this->db->from('master_oda_charges o');
        $this->db->join('countries c', 'c.id = o.destination_country_id', 'left');
        $this->db->join('courier_partners p', 'p.id = o.courier_partner_id', 'left');
        $this->db->join('01_geo_location_info g', 'g.id = o.geo_location_id', 'left');
        $this->db->where('o.deleted_at IS NULL');

        $this->_apply_oda_filters($filters);
        $this->db->order_by('c.country_name', 'ASC');
        $this->db->order_by('p.partner_name', 'ASC');
        $this->db->order_by('o.id', 'ASC');
        $query = $this->db->get();
        return ($query) ? $query->result_array() : array();
    }
    public function bulk_import_oda_charges($records, $strategy = 'update') {
        $this->ensure_oda_charges_schema();

        // Pre-fetch Country and Partner maps
        $all_countries = $this->db->select('id, country_name, country_code')->get('countries')->result();
        $country_map = array();
        foreach ($all_countries as $c) {
            $c_name_lower = strtolower(trim($c->country_name));
            $c_code_lower = strtolower(trim($c->country_code));
            $country_map[$c_name_lower] = $c->id;
            $country_map[$c_code_lower] = $c->id;
            $country_map[preg_replace('/[^a-z0-9]/', '', $c_name_lower)] = $c->id;
        }

        $all_partners = $this->db->select('id, partner_name')->get('courier_partners')->result();
        $partner_map = array();
        foreach ($all_partners as $p) {
            $p_name_lower = strtolower(trim($p->partner_name));
            $partner_map[$p_name_lower] = $p->id;
            $partner_map[preg_replace('/[^a-z0-9]/', '', $p_name_lower)] = $p->id;
        }

        $inserted   = 0;
        $updated    = 0;
        $duplicates = 0;
        $rejected   = 0;
        $errors     = array();

        $this->db->trans_start();

        foreach ($records as $idx => $row) {
            $row_num = $idx + 2;

            $country_raw = isset($row['destination_country']) ? trim($row['destination_country']) : (isset($row['country']) ? trim($row['country']) : '');
            $partner_raw = isset($row['courier_partner']) ? trim($row['courier_partner']) : (isset($row['partner']) ? trim($row['partner']) : '');

            $country_key   = strtolower($country_raw);
            $country_clean = preg_replace('/[^a-z0-9]/', '', $country_key);

            if (isset($country_map[$country_key])) {
                $dest_country_id = $country_map[$country_key];
            } elseif ($country_clean && isset($country_map[$country_clean])) {
                $dest_country_id = $country_map[$country_clean];
            } else {
                $errors[] = "Row {$row_num}: Unknown destination country '{$country_raw}'.";
                $rejected++;
                continue;
            }

            $courier_partner_id = 0; // 0 = All Partners
            if (!empty($partner_raw) && strtolower($partner_raw) !== 'all' && strtolower($partner_raw) !== 'all partners') {
                $partner_key   = strtolower($partner_raw);
                $partner_clean = preg_replace('/[^a-z0-9]/', '', $partner_key);
                if (isset($partner_map[$partner_key])) {
                    $courier_partner_id = $partner_map[$partner_key];
                } elseif ($partner_clean && isset($partner_map[$partner_clean])) {
                    $courier_partner_id = $partner_map[$partner_clean];
                }
            }

            $service_type = isset($row['service_type']) ? trim($row['service_type']) : (isset($row['service']) ? trim($row['service']) : 'All');
            if (empty($service_type)) {
                $service_type = 'All';
            }

            $tier_zone    = isset($row['tier_zone']) ? trim($row['tier_zone']) : (isset($row['tier']) ? trim($row['tier']) : (isset($row['zone']) ? trim($row['zone']) : NULL));
            $transit_mode = 'courier';
            if (isset($row['transit_mode'])) {
                $tm_raw = strtolower(trim($row['transit_mode']));
                if ((strpos($tm_raw, 'commercial') !== false || $tm_raw === 'comm') && strpos($tm_raw, 'non') === false) {
                    $transit_mode = 'commercial';
                } else {
                    $transit_mode = 'courier';
                }
            } elseif (isset($row['commercial_mode'])) {
                $cm_raw = strtolower(trim($row['commercial_mode']));
                if ((strpos($cm_raw, 'commercial') !== false || $cm_raw === 'comm') && strpos($cm_raw, 'non') === false) {
                    $transit_mode = 'commercial';
                }
            } elseif (isset($row['mode'])) {
                $m_raw = strtolower(trim($row['mode']));
                if ((strpos($m_raw, 'commercial') !== false || $m_raw === 'comm') && strpos($m_raw, 'non') === false) {
                    $transit_mode = 'commercial';
                }
            }

            $is_non_deliv = 0;
            if (isset($row['is_non_deliverable'])) {
                $nd_raw = strtolower(trim($row['is_non_deliverable']));
                $is_non_deliv = in_array($nd_raw, array('1', 'yes', 'y', 'true', 'non-deliverable', 'non deliverable')) ? 1 : 0;
            } elseif (isset($row['non_deliverable_location'])) {
                $nd_raw = strtolower(trim($row['non_deliverable_location']));
                $is_non_deliv = in_array($nd_raw, array('1', 'yes', 'y', 'true', 'non-deliverable', 'non deliverable')) ? 1 : 0;
            } elseif (isset($row['non_deliverable'])) {
                $nd_raw = strtolower(trim($row['non_deliverable']));
                $is_non_deliv = in_array($nd_raw, array('1', 'yes', 'y', 'true', 'non-deliverable', 'non deliverable')) ? 1 : 0;
            }

            $geo_location_id  = !empty($row['geo_location_id']) ? intval($row['geo_location_id']) : NULL;
            $postal_code      = isset($row['postal_code']) ? trim($row['postal_code']) : NULL;
            $postal_code_from = isset($row['postal_code_from']) ? trim($row['postal_code_from']) : NULL;
            $postal_code_to   = isset($row['postal_code_to']) ? trim($row['postal_code_to']) : NULL;
            $city_name        = isset($row['city_name']) ? trim($row['city_name']) : (isset($row['city']) ? trim($row['city']) : NULL);
            $state_name       = isset($row['state_name']) ? trim($row['state_name']) : (isset($row['state']) ? trim($row['state']) : NULL);

            $loc_type_raw = isset($row['location_type']) ? strtolower(trim($row['location_type'])) : '';
            if (in_array($loc_type_raw, array('pincode_city', 'pincode_range_city'))) {
                $loc_type = $loc_type_raw;
            } elseif (!empty($postal_code_from) && !empty($postal_code_to) && !empty($city_name)) {
                $loc_type = 'pincode_range_city';
            } elseif (!empty($postal_code) && !empty($city_name)) {
                $loc_type = 'pincode_city';
            } elseif (in_array($loc_type_raw, array('pincode', 'pincode_range', 'city'))) {
                $loc_type = $loc_type_raw;
            } elseif (!empty($postal_code_from) && !empty($postal_code_to)) {
                $loc_type = 'pincode_range';
            } elseif (!empty($city_name)) {
                $loc_type = 'city';
            } else {
                $loc_type = 'pincode';
            }

            // Auto-link to 01_geo_location_info if postal_code provided and geo_location_id missing
            if (empty($geo_location_id) && !empty($postal_code)) {
                $this->db->select('id');
                $this->db->from('01_geo_location_info');
                $this->db->where('postal_code', $postal_code);
                $this->db->where('is_active', 1);
                $geo_match = $this->db->limit(1)->get()->row();
                if ($geo_match) {
                    $geo_location_id = $geo_match->id;
                }
            }

            $calc_type = isset($row['calculation_type']) ? strtolower(trim($row['calculation_type'])) : 'higher_of';
            if (!in_array($calc_type, array('higher_of', 'flat', 'per_kg'))) {
                $calc_type = 'higher_of';
            }

            $min_charge  = isset($row['min_charge']) ? floatval($row['min_charge']) : 0.00;
            $per_kg_rate = isset($row['per_kg_rate']) ? floatval($row['per_kg_rate']) : 0.00;
            $flat_charge = isset($row['flat_charge']) ? floatval($row['flat_charge']) : 0.00;
            $status      = (isset($row['status']) && in_array(ucfirst(strtolower(trim($row['status']))), array('Active', 'Inactive'))) ? ucfirst(strtolower(trim($row['status']))) : 'Active';

            // Validate required location fields per location_type
            $loc_valid = TRUE;
            if ($loc_type === 'pincode' && empty($postal_code)) {
                $loc_valid = FALSE;
            } elseif ($loc_type === 'pincode_range' && (empty($postal_code_from) || empty($postal_code_to))) {
                $loc_valid = FALSE;
            } elseif ($loc_type === 'city' && empty($city_name)) {
                $loc_valid = FALSE;
            } elseif ($loc_type === 'pincode_city' && (empty($postal_code) || empty($city_name))) {
                $loc_valid = FALSE;
            } elseif ($loc_type === 'pincode_range_city' && (empty($postal_code_from) || empty($postal_code_to) || empty($city_name))) {
                $loc_valid = FALSE;
            }
            if (!$loc_valid) {
                $errors[] = "Row {$row_num}: Missing required location fields for type '{$loc_type}'.";
                $rejected++;
                continue;
            }

            // Check if existing record matches across Country + Partner + Service + State + City + Postcode/Range
            $this->db->where('destination_country_id', $dest_country_id);
            $this->db->where('courier_partner_id', $courier_partner_id);
            $this->db->where('LOWER(TRIM(service_type)) =', strtolower(trim((string)$service_type)));
            $this->db->where('transit_mode', $transit_mode);
            $this->db->where('location_type', $loc_type);
            $this->db->where("LOWER(TRIM(COALESCE(state_name, ''))) =", strtolower(trim((string)$state_name)));
            $this->db->where('deleted_at IS NULL');
            if ($loc_type === 'pincode') {
                $this->db->where('postal_code', $postal_code);
            } elseif ($loc_type === 'pincode_range') {
                $this->db->where('postal_code_from', $postal_code_from);
                $this->db->where('postal_code_to', $postal_code_to);
            } elseif ($loc_type === 'pincode_city') {
                $this->db->where('postal_code', $postal_code);
                $this->db->where('LOWER(TRIM(city_name)) =', strtolower(trim((string)$city_name)));
            } elseif ($loc_type === 'pincode_range_city') {
                $this->db->where('postal_code_from', $postal_code_from);
                $this->db->where('postal_code_to', $postal_code_to);
                $this->db->where('LOWER(TRIM(city_name)) =', strtolower(trim((string)$city_name)));
            } else {
                $this->db->where('LOWER(TRIM(city_name)) =', strtolower(trim((string)$city_name)));
            }
            $existing = $this->db->get('master_oda_charges')->row();

            $save_data = array(
                'destination_country_id' => $dest_country_id,
                'courier_partner_id'     => $courier_partner_id,
                'service_type'           => $service_type,
                'tier_zone'              => !empty($tier_zone) ? $tier_zone : NULL,
                'transit_mode'           => $transit_mode,
                'is_non_deliverable'     => $is_non_deliv,
                'location_type'          => $loc_type,
                'geo_location_id'        => $geo_location_id,
                'postal_code'            => $postal_code,
                'postal_code_from'       => $postal_code_from,
                'postal_code_to'         => $postal_code_to,
                'city_name'              => $city_name,
                'state_name'             => $state_name,
                'calculation_type'       => $calc_type,
                'min_charge'             => $min_charge,
                'per_kg_rate'            => $per_kg_rate,
                'flat_charge'            => $flat_charge,
                'status'                 => $status,
                'updated_at'             => date('Y-m-d H:i:s')
            );

            if ($existing) {
                if ($strategy === 'skip') {
                    $duplicates++;
                } else {
                    $this->db->where('id', $existing->id)->update('master_oda_charges', $save_data);
                    $updated++;
                }
            } else {
                $save_data['created_at'] = date('Y-m-d H:i:s');
                $this->db->insert('master_oda_charges', $save_data);
                $inserted++;
            }
        }

        $this->db->trans_complete();

        return array(
            'inserted'   => $inserted,
            'updated'    => $updated,
            'duplicates' => $duplicates,
            'rejected'   => $rejected,
            'skipped'    => $duplicates + $rejected,
            'errors'     => $errors
        );
    }

    /**
     * Core ODA Detection and Rate Calculation Engine
     * Matches receiver location against active ODA rules, taking into account
     * destination country, courier partner, service type, and 01_geo_location_info.
     */
    public function check_oda_status($country_id, $partner_id = 0, $pincode = '', $city = '', $weight = 0, $service_type = '', $transit_mode = 'All') {
        $this->ensure_oda_charges_schema();

        $country_id   = intval($country_id);
        $partner_id   = intval($partner_id);
        $pincode      = strtoupper(trim($pincode));
        $city         = trim($city);
        $weight       = floatval($weight);
        $service_type = trim($service_type);
        $transit_mode = trim($transit_mode);

        if ($country_id <= 0) {
            return array('is_oda' => FALSE, 'oda_amount' => 0.00, 'is_non_deliverable' => FALSE);
        }

        // Fetch country info first, safely before starting the geo location query builder
        $country_query = $this->db->get_where('countries', array('id' => $country_id));
        $country = ($country_query && is_object($country_query) && $country_query->num_rows() > 0) ? $country_query->row() : NULL;

        // Enrich location information using 01_geo_location_info if available
        $geo_record = NULL;
        if (!empty($pincode) || !empty($city)) {
            $this->db->select('g.id, g.country_name, g.country_code, g.state_name, g.city_name, g.postal_code');
            $this->db->from('01_geo_location_info g');
            $this->db->where('g.is_active', 1);

            if ($country) {
                $this->db->group_start();
                if (!empty($country->country_name)) {
                    $this->db->where('g.country_name', $country->country_name);
                }
                if (!empty($country->iso_code)) {
                    $this->db->or_where('g.country_code', $country->iso_code);
                }
                if (!empty($country->country_code)) {
                    $this->db->or_where('g.country_code', $country->country_code);
                }
                $this->db->group_end();
            }

            if (!empty($pincode) && !empty($city)) {
                $this->db->group_start();
                $this->db->where('g.postal_code', $pincode);
                $this->db->or_like('g.city_name', $city);
                $this->db->group_end();
            } elseif (!empty($pincode)) {
                $this->db->where('g.postal_code', $pincode);
            } elseif (!empty($city)) {
                $this->db->like('g.city_name', $city);
            }

            $geo_query = $this->db->limit(1)->get();
            $geo_record = ($geo_query && is_object($geo_query) && $geo_query->num_rows() > 0) ? $geo_query->row() : NULL;
            if ($geo_record) {
                if (empty($city) && !empty($geo_record->city_name)) {
                    $city = $geo_record->city_name;
                }
                if (empty($pincode) && !empty($geo_record->postal_code)) {
                    $pincode = strtoupper(trim($geo_record->postal_code));
                }
            }
        }

        // Fetch candidate active rules for country & partner (or universal partner_id = 0)
        $this->db->select('o.*, p.partner_name as courier_partner_name, c.country_name, g.postal_name as geo_postal_name, g.district_name as geo_district_name');
        $this->db->from('master_oda_charges o');
        $this->db->join('countries c', 'c.id = o.destination_country_id', 'left');
        $this->db->join('courier_partners p', 'p.id = o.courier_partner_id', 'left');
        $this->db->join('01_geo_location_info g', 'g.id = o.geo_location_id', 'left');
        $this->db->where('o.destination_country_id', $country_id);
        $this->db->where('o.status', 'Active');
        $this->db->where('o.deleted_at IS NULL');

        if ($partner_id > 0) {
            $this->db->where_in('o.courier_partner_id', array($partner_id, 0));
        }

        if (!empty($service_type) && strtolower($service_type) !== 'all') {
            $this->db->where_in('o.service_type', array($service_type, 'All', ''));
        }

        if (!empty($transit_mode) && strtolower($transit_mode) !== 'all') {
            $this->db->where_in('o.transit_mode', array(strtolower($transit_mode), 'courier'));
        }

        // Priority ordering:
        // 1. Specific courier partner before universal 0
        // 2. Specific service_type before 'All'
        // 3. Specific transit_mode before generic fallback
        if ($partner_id > 0) {
            $this->db->order_by('o.courier_partner_id', 'DESC');
        }
        if (!empty($service_type) && strtolower($service_type) !== 'all') {
            $this->db->order_by("CASE WHEN o.service_type = ".$this->db->escape($service_type)." THEN 1 ELSE 2 END", 'ASC', FALSE);
        }
        if (!empty($transit_mode) && strtolower($transit_mode) !== 'all') {
            $this->db->order_by("CASE WHEN o.transit_mode = ".$this->db->escape(strtolower($transit_mode))." THEN 1 ELSE 2 END", 'ASC', FALSE);
        }
        if (!empty($service_type) && strtolower($service_type) !== 'all') {
            $this->db->order_by("CASE WHEN o.service_type = ".$this->db->escape($service_type)." THEN 1 ELSE 2 END", 'ASC', FALSE);
        }
        $this->db->order_by('o.id', 'ASC');

        $rules_query = $this->db->get();
        $rules = ($rules_query && is_object($rules_query)) ? $rules_query->result() : array();
        if (empty($rules)) {
            return array('is_oda' => FALSE, 'oda_amount' => 0.00, 'is_non_deliverable' => FALSE);
        }

        $matched_rule = NULL;
        $match_reason = '';

        // Priority 0: Exact Geo Location ID Match (linked from 01_geo_location_info)
        if ($geo_record && !empty($geo_record->id)) {
            foreach ($rules as $r) {
                if (!empty($r->geo_location_id) && intval($r->geo_location_id) === intval($geo_record->id)) {
                    $matched_rule = $r;
                    $match_reason = "Verified Geo Location match [ID #{$geo_record->id}: {$geo_record->city_name}, {$geo_record->postal_code}]";
                    break;
                }
            }
        }

        // Priority 0B: Combined Pincode + City Match (handles multiple cities sharing one pincode)
        if (!$matched_rule && !empty($pincode) && !empty($city)) {
            $city_lower = strtolower($city);
            foreach ($rules as $r) {
                if ($r->location_type === 'pincode_city' && !empty($r->postal_code) && !empty($r->city_name)) {
                    $postal_codes = array_map('trim', explode(',', strtoupper($r->postal_code)));
                    $rule_city = strtolower(trim($r->city_name));
                    $city_ok = ($city_lower === $rule_city || strpos($city_lower, $rule_city) !== false || strpos($rule_city, $city_lower) !== false);
                    if (in_array($pincode, $postal_codes) && $city_ok) {
                        $matched_rule = $r;
                        $match_reason = "Postal code '{$pincode}' + City '{$r->city_name}' matched as ODA";
                        break;
                    }
                }
            }
        }

        // Priority 0C: Combined Pincode Range + City Match
        if (!$matched_rule && !empty($pincode) && !empty($city)) {
            $city_lower = strtolower($city);
            foreach ($rules as $r) {
                if ($r->location_type === 'pincode_range_city' && !empty($r->postal_code_from) && !empty($r->postal_code_to) && !empty($r->city_name)) {
                    $from = strtoupper(trim($r->postal_code_from));
                    $to   = strtoupper(trim($r->postal_code_to));
                    $in_range = (is_numeric($from) && is_numeric($to) && is_numeric($pincode))
                        ? (floatval($pincode) >= floatval($from) && floatval($pincode) <= floatval($to))
                        : (strnatcasecmp($pincode, $from) >= 0 && strnatcasecmp($pincode, $to) <= 0);
                    $rule_city = strtolower(trim($r->city_name));
                    $city_ok = ($city_lower === $rule_city || strpos($city_lower, $rule_city) !== false || strpos($rule_city, $city_lower) !== false);
                    if ($in_range && $city_ok) {
                        $matched_rule = $r;
                        $match_reason = "Postal range [{$from} - {$to}] + City '{$r->city_name}' matched as ODA";
                        break;
                    }
                }
            }
        }

        // Priority 1: Exact Pincode Match
        if (!$matched_rule && !empty($pincode)) {
            foreach ($rules as $r) {
                if ($r->location_type === 'pincode' && !empty($r->postal_code)) {
                    // Check exact or comma-separated list
                    $postal_codes = array_map('trim', explode(',', strtoupper($r->postal_code)));
                    if (in_array($pincode, $postal_codes)) {
                        $matched_rule = $r;
                        $match_reason = "Postal code '{$pincode}' is mapped as ODA";
                        break;
                    }
                }
            }
        }

        // Priority 2: Pincode Range Match (e.g. from 99501 to 99950)
        if (!$matched_rule && !empty($pincode)) {
            foreach ($rules as $r) {
                if ($r->location_type === 'pincode_range' && !empty($r->postal_code_from) && !empty($r->postal_code_to)) {
                    $from = strtoupper(trim($r->postal_code_from));
                    $to   = strtoupper(trim($r->postal_code_to));

                    // Numeric comparison if both are numeric, otherwise natural string comparison
                    if (is_numeric($from) && is_numeric($to) && is_numeric($pincode)) {
                        $num_pin = floatval($pincode);
                        if ($num_pin >= floatval($from) && $num_pin <= floatval($to)) {
                            $matched_rule = $r;
                            $match_reason = "Postal code '{$pincode}' falls in ODA range [{$from} - {$to}]";
                            break;
                        }
                    } else {
                        // String prefix / natural comparison
                        if (strnatcasecmp($pincode, $from) >= 0 && strnatcasecmp($pincode, $to) <= 0) {
                            $matched_rule = $r;
                            $match_reason = "Postal code '{$pincode}' matches ODA range [{$from} - {$to}]";
                            break;
                        }
                    }
                }
            }
        }

        // Priority 3: City / Area Name Match
        if (!$matched_rule && !empty($city)) {
            $city_lower = strtolower($city);
            foreach ($rules as $r) {
                if ($r->location_type === 'city' && !empty($r->city_name)) {
                    $rule_city = strtolower(trim($r->city_name));
                    if ($city_lower === $rule_city || strpos($city_lower, $rule_city) !== false || strpos($rule_city, $city_lower) !== false) {
                        $matched_rule = $r;
                        $match_reason = "City '{$city}' is categorized as ODA location ({$r->city_name})";
                        break;
                    }
                }
            }
        }

        if ($matched_rule) {
            $oda_amount = 0.00;
            $formula_note = '';

            if ($matched_rule->calculation_type === 'higher_of') {
                $calc_kg = $weight * floatval($matched_rule->per_kg_rate);
                $min_c   = floatval($matched_rule->min_charge);
                if ($calc_kg > $min_c) {
                    $oda_amount = $calc_kg;
                    $formula_note = "₹{$matched_rule->per_kg_rate}/kg × {$weight} kg = ₹" . number_format($calc_kg, 2) . " (Higher of min ₹" . number_format($min_c, 2) . ")";
                } else {
                    $oda_amount = $min_c;
                    $formula_note = "Minimum fixed ODA charge ₹" . number_format($min_c, 2) . " applied (vs ₹" . number_format($calc_kg, 2) . " by weight)";
                }
            } elseif ($matched_rule->calculation_type === 'flat') {
                $oda_amount = floatval($matched_rule->flat_charge);
                $formula_note = "Flat ODA surcharge of ₹" . number_format($oda_amount, 2);
            } elseif ($matched_rule->calculation_type === 'per_kg') {
                $oda_amount = $weight * floatval($matched_rule->per_kg_rate);
                $formula_note = "₹{$matched_rule->per_kg_rate}/kg × {$weight} kg = ₹" . number_format($oda_amount, 2);
            }

            return array(
                'is_oda'             => TRUE,
                'rule_id'            => $matched_rule->id,
                'service_type'       => !empty($matched_rule->service_type) ? $matched_rule->service_type : 'All',
                'tier_zone'          => !empty($matched_rule->tier_zone) ? $matched_rule->tier_zone : NULL,
                'transit_mode'       => !empty($matched_rule->transit_mode) ? $matched_rule->transit_mode : 'courier',
                'is_non_deliverable' => !empty($matched_rule->is_non_deliverable) ? TRUE : FALSE,
                'geo_location_id'    => !empty($matched_rule->geo_location_id) ? $matched_rule->geo_location_id : NULL,
                'partner_name'       => !empty($matched_rule->courier_partner_name) ? $matched_rule->courier_partner_name : 'All Courier Partners',
                'location_matched'   => $match_reason,
                'calculation_type'   => $matched_rule->calculation_type,
                'min_charge'         => floatval($matched_rule->min_charge),
                'per_kg_rate'        => floatval($matched_rule->per_kg_rate),
                'flat_charge'        => floatval($matched_rule->flat_charge),
                'oda_amount'         => round($oda_amount, 2),
                'formula_note'       => $formula_note
            );
        }

        return array('is_oda' => FALSE, 'oda_amount' => 0.00, 'is_non_deliverable' => FALSE);
    }

    /**
     * Search ODA surcharge records for live suggestion autocomplete
     * Queries master_oda_charges (filtered by destination country and query term)
     */
    public function search_oda_suggestions($country_id, $q = '', $type = 'all', $limit = 30, $transit_mode = '') {
        $this->ensure_oda_charges_schema();

        $country_id   = intval($country_id);
        $q            = trim($q);
        $type         = strtolower(trim($type));
        $transit_mode = trim($transit_mode);

        if ($country_id <= 0) {
            return array();
        }

        $this->db->select('o.id, o.destination_country_id, o.courier_partner_id, o.service_type, o.tier_zone, o.transit_mode, o.is_non_deliverable, o.location_type, o.postal_code, o.postal_code_from, o.postal_code_to, o.city_name, o.state_name, o.calculation_type, o.min_charge, o.per_kg_rate, o.flat_charge, o.status, p.partner_name, c.country_name, c.country_code, g.postal_code as geo_postal_code, g.city_name as geo_city_name, g.district_name as geo_district_name, g.state_name as geo_state_name');
        $this->db->from('master_oda_charges o');
        $this->db->join('countries c', 'c.id = o.destination_country_id', 'left');
        $this->db->join('courier_partners p', 'p.id = o.courier_partner_id', 'left');
        $this->db->join('01_geo_location_info g', 'g.id = o.geo_location_id', 'left');
        $this->db->where('o.destination_country_id', $country_id);
        $this->db->where('o.status', 'Active');
        $this->db->where('o.deleted_at IS NULL');

        if (!empty($transit_mode) && strtolower($transit_mode) !== 'all') {
            $this->db->where('o.transit_mode', strtolower($transit_mode));
        }

        if (!empty($q)) {
            $this->db->group_start();
            if ($type === 'zip' || $type === 'pincode') {
                $this->db->like('o.postal_code', $q);
                $this->db->or_like('o.postal_code_from', $q);
                $this->db->or_like('o.postal_code_to', $q);
                $this->db->or_like('g.postal_code', $q);
            } elseif ($type === 'city') {
                $this->db->like('o.city_name', $q);
                $this->db->or_like('o.state_name', $q);
                $this->db->or_like('g.city_name', $q);
                $this->db->or_like('g.district_name', $q);
                $this->db->or_like('g.postal_name', $q);
                $this->db->or_like('g.state_name', $q);
            } else {
                $this->db->like('o.postal_code', $q);
                $this->db->or_like('o.postal_code_from', $q);
                $this->db->or_like('o.postal_code_to', $q);
                $this->db->or_like('o.city_name', $q);
                $this->db->or_like('o.state_name', $q);
                $this->db->or_like('g.postal_code', $q);
                $this->db->or_like('g.city_name', $q);
            }
            $this->db->group_end();
        }

        // Order by location type, city, and postal code
        $this->db->order_by('o.location_type', 'ASC');
        $this->db->order_by('o.city_name', 'ASC');
        $this->db->order_by('o.postal_code', 'ASC');
        $this->db->order_by('o.postal_code_from', 'ASC');
        $this->db->limit($limit);

        $results = $this->db->get()->result();
        $formatted = array();

        foreach ($results as $r) {
            $display_zip = '';
            $value_zip   = '';
            if ($r->location_type === 'pincode') {
                $display_zip = !empty($r->postal_code) ? $r->postal_code : ($r->geo_postal_code ?: '');
                $value_zip   = $display_zip;
            } elseif ($r->location_type === 'pincode_range' || $r->location_type === 'pincode_range_city') {
                $from = $r->postal_code_from ?: '';
                $to   = $r->postal_code_to ?: '';
                if ($from === $to || empty($to)) {
                    $display_zip = $from;
                    $value_zip   = $from;
                } else {
                    $display_zip = $from . ' – ' . $to;
                    $value_zip   = $from;
                }
            } else {
                $display_zip = !empty($r->postal_code) ? $r->postal_code : ($r->geo_postal_code ?: '');
                $value_zip   = $display_zip;
            }

            $display_city  = !empty($r->city_name) ? $r->city_name : ($r->geo_city_name ?: ($r->geo_district_name ?: ''));
            $display_state = !empty($r->state_name) ? $r->state_name : ($r->geo_state_name ?: '');

            $partner_display = !empty($r->partner_name) ? $r->partner_name : 'All Partners';
            $service_display = (!empty($r->service_type) && strtolower($r->service_type) !== 'all') ? $r->service_type : '';

            $rate_badge = '';
            if ($r->calculation_type === 'flat') {
                $rate_badge = 'Flat ₹' . number_format($r->flat_charge, 2);
            } elseif ($r->calculation_type === 'per_kg') {
                $rate_badge = '₹' . number_format($r->per_kg_rate, 2) . '/kg';
            } else {
                $rate_badge = 'Higher of ₹' . number_format($r->min_charge, 2) . ' or ₹' . number_format($r->per_kg_rate, 2) . '/kg';
            }

            $formatted[] = array(
                'id'            => $r->id,
                'location_type' => $r->location_type,
                'postal_code'   => $value_zip,
                'display_zip'   => $display_zip,
                'city_name'     => $display_city,
                'state_name'    => $display_state,
                'partner_name'  => $partner_display,
                'service_type'  => $service_display,
                'transit_mode'  => !empty($r->transit_mode) ? ucfirst(strtolower($r->transit_mode)) : 'Courier',
                'calc_type'     => $r->calculation_type,
                'rate_summary'  => $rate_badge
            );
        }

        return $formatted;
    }

    /**
     * Calculate International Rate Options for Dashboard Modal Calculator
     */
    public function calculate_international_rate_options($dest_id, $weight, $shipment_type = 'Documents', $partner_id = 0, $service_type = 'All', $pincode = '', $city = '', $transit_mode = 'All', $shrt_code = '', $zone = '', $state = '', $box_weights = array()) {
        $this->ensure_rates_v2_schema();
        $this->ensure_partners_schema();

        $country_query = $this->db->get_where('countries', array('id' => intval($dest_id)));
        $country = ($country_query && is_object($country_query) && $country_query->num_rows() > 0) ? $country_query->row() : NULL;
        if (!$country) {
            return array('status' => 'error', 'message' => 'Please select a valid destination country.');
        }

        $weight = floatval($weight);
        if ($weight <= 0) {
            $weight = 0.500;
        }

        $shrt_code = trim((string)$shrt_code);
        $zone      = trim((string)$zone);
        $pincode   = trim((string)$pincode);
        $state     = trim((string)$state);
        $city      = trim((string)$city);

        // Query active rates in shipping_rates_v2 along with partner field flags
        $this->db->select('r.*, p.partner_name, p.shrt_code as partner_uses_shrt_code, p.zone as partner_uses_zone, p.postal_code as partner_uses_postal_code, p.state as partner_uses_state, p.city as partner_uses_city');
        $this->db->from('shipping_rates_v2 r');
        $this->db->join('courier_partners p', 'p.id = r.courier_partner_id');
        $this->db->where('r.destination_country_id', intval($dest_id));
        $this->db->where('r.status', 'Active');
        $this->db->where('r.deleted_at IS NULL');

        if ($partner_id > 0) {
            $this->db->where('r.courier_partner_id', intval($partner_id));
        }

        if (!empty($service_type) && $service_type !== 'All') {
            $this->db->where('r.service_type', $service_type);
        }

        // Shipment type matching
        if (stripos($shipment_type, 'Non Commercial') !== false || stripos($shipment_type, 'Non-Commercial') !== false) {
            $this->db->like('r.shipment_type', 'Non Commercial');
        } elseif (stripos($shipment_type, 'Documents') !== false && stripos($shipment_type, 'Non') === false) {
            $this->db->like('r.shipment_type', 'Documents');
            $this->db->not_like('r.shipment_type', 'Non-Documents');
            $this->db->not_like('r.shipment_type', 'Non Documents');
        } else {
            $this->db->like('r.shipment_type', 'Non-Documents');
        }

        $all_rates = $this->db->get()->result();

        // Group rates by carrier partner + service type first so specificity scoring picks exact over generic
        $partner_groups = array();
        foreach ($all_rates as $r) {
            $pkey = $r->courier_partner_id . '_' . $r->service_type;
            if (!isset($partner_groups[$pkey])) {
                $partner_groups[$pkey] = array();
            }
            $partner_groups[$pkey][] = $r;
        }

        $grouped = array();
        foreach ($partner_groups as $pkey => $rates_list) {
            $sample = $rates_list[0];
            $eff_flags = $this->get_effective_rate_field_flags($dest_id, $sample->courier_partner_id, $sample->service_type);

            $active_filters = array();
            if (!empty($eff_flags['shrt_code']) && $shrt_code !== '') {
                $active_filters['shrt_code'] = $shrt_code;
            }
            if (!empty($eff_flags['zone']) && $zone !== '') {
                $active_filters['zone'] = $zone;
            }
            if (!empty($eff_flags['postal_code']) && $pincode !== '') {
                $active_filters['postal_code'] = $pincode;
            }
            if (!empty($eff_flags['state']) && $state !== '') {
                $active_filters['state'] = $state;
            }
            if (!empty($eff_flags['city']) && $city !== '') {
                $active_filters['city'] = $city;
            }

            if (!empty($active_filters)) {
                $best_score = -1;
                $scored_matches = array();

                foreach ($rates_list as $slab) {
                    $score = 0;
                    $conflict = false;

                    foreach ($active_filters as $col => $val) {
                        $slab_val = isset($slab->$col) ? trim((string)$slab->$col) : '';
                        if ($slab_val === '') {
                            continue;
                        }
                        if (strcasecmp($slab_val, $val) === 0) {
                            $score++;
                        } else {
                            $conflict = true;
                            break;
                        }
                    }

                    if (!$conflict) {
                        if ($score > $best_score) {
                            $best_score = $score;
                            $scored_matches = array($slab);
                        } elseif ($score === $best_score) {
                            $scored_matches[] = $slab;
                        }
                    }
                }

                if (empty($scored_matches)) {
                    continue;
                }
                $rates_list = $scored_matches;
            }

            // Sub-group winning slabs by enabled location fields so distinct zones/codes appear separately
            foreach ($rates_list as $r) {
                $loc_parts = array();
                if (!empty($eff_flags['shrt_code']))   $loc_parts[] = strtolower(trim((string)($r->shrt_code ?? '')));
                if (!empty($eff_flags['zone']))        $loc_parts[] = strtolower(trim((string)($r->zone ?? '')));
                if (!empty($eff_flags['postal_code'])) $loc_parts[] = strtolower(trim((string)($r->postal_code ?? '')));
                if (!empty($eff_flags['state']))       $loc_parts[] = strtolower(trim((string)($r->state ?? '')));
                if (!empty($eff_flags['city']))        $loc_parts[] = strtolower(trim((string)($r->city ?? '')));

                $sub_key = $pkey . '_' . implode('|', $loc_parts);
                if (!isset($grouped[$sub_key])) {
                    $grouped[$sub_key] = array();
                }
                $grouped[$sub_key][] = $r;
            }
        }

        $quotes = array();

        foreach ($grouped as $key => $rates_list) {

            // Sort slabs by weight ascending
            usort($rates_list, function($a, $b) {
                return floatval($a->weight) <=> floatval($b->weight);
            });

            $partner_id_curr = $rates_list[0]->courier_partner_id;
            $partner_name_curr = $rates_list[0]->partner_name;
            $service_type_curr = $rates_list[0]->service_type;

            $advisory = $this->get_advisory_for_calculator($dest_id, $partner_id_curr, $service_type_curr, $state);
            $box_allowance = $this->compute_box_allowance($weight, $advisory);

            $limit_kg = ($box_allowance && !empty($box_allowance['limit_kg'])) ? floatval($box_allowance['limit_kg']) : 0.0;
            $addl_box_charge = ($advisory && isset($advisory->additional_box_awb_charge)) ? round(floatval($advisory->additional_box_awb_charge), 2) : 0.0;

            // Ignore existing rate slabs exceeding the configured max weight limit
            if ($limit_kg > 0) {
                $rates_list = array_values(array_filter($rates_list, function($slab) use ($limit_kg) {
                    return floatval($slab->weight) <= $limit_kg + 0.0001;
                }));
                if (empty($rates_list)) {
                    continue;
                }
            }

            // Normalize optional individual box weights
            $clean_boxes = array();
            if (is_array($box_weights)) {
                foreach ($box_weights as $bw) {
                    if (is_numeric($bw) && floatval($bw) > 0) {
                        $clean_boxes[] = round(floatval($bw), 3);
                    }
                }
            }

            $requires_box_weights = FALSE;
            $box_breakdown = NULL;
            $additional_awb_charges = 0.00;
            $base_rate = 0.00;
            $slab_weight = 0.00;
            $is_extrapolated = FALSE;
            $applied_slab = $rates_list[0];

            if ($limit_kg > 0 && ($weight > $limit_kg || count($clean_boxes) > 1)) {
                $all_boxes_valid = !empty($clean_boxes);
                foreach ($clean_boxes as $cbw) {
                    if ($cbw > $limit_kg + 0.0001) {
                        $all_boxes_valid = FALSE;
                        break;
                    }
                }

                if ($all_boxes_valid) {
                    $box_items = array();
                    foreach ($clean_boxes as $b_idx => $cbw) {
                        $m_res = $this->match_slab_rate_for_single_weight($rates_list, $cbw);
                        $base_rate += $m_res['rate'];
                        if ($m_res['is_extrapolated']) $is_extrapolated = TRUE;
                        $applied_slab = $m_res['slab'];
                        $slab_weight += $m_res['slab_weight'];
                        $box_items[] = array(
                            'box_no'      => $b_idx + 1,
                            'weight_kg'   => $cbw,
                            'rate'        => $m_res['rate'],
                            'slab_weight' => $m_res['slab_weight']
                        );
                    }
                    $additional_boxes = max(0, count($clean_boxes) - 1);
                    $additional_awb_charges = round($additional_boxes * $addl_box_charge, 2);
                    $box_breakdown = array(
                        'boxes'                  => $box_items,
                        'total_boxes'            => count($clean_boxes),
                        'additional_boxes'       => $additional_boxes,
                        'per_box_awb_charge'     => $addl_box_charge,
                        'additional_awb_charges' => $additional_awb_charges,
                        'boxes_shipping_total'   => round($base_rate, 2)
                    );
                } else {
                    $requires_box_weights = TRUE;
                    $m_res = $this->match_slab_rate_for_single_weight($rates_list, $weight);
                    $base_rate = $m_res['rate'];
                    $slab_weight = $m_res['slab_weight'];
                    $is_extrapolated = $m_res['is_extrapolated'];
                    $applied_slab = $m_res['slab'];
                }
            } else {
                $m_res = $this->match_slab_rate_for_single_weight($rates_list, $weight);
                $base_rate = $m_res['rate'];
                $slab_weight = $m_res['slab_weight'];
                $is_extrapolated = $m_res['is_extrapolated'];
                $applied_slab = $m_res['slab'];
            }

            // ODA Check if receiver pincode or city provided
            $oda_amount = 0.00;
            $oda_note = '';
            $is_oda = FALSE;
            $is_non_deliverable = FALSE;

            if (!empty($pincode) || !empty($city)) {
                $oda_check = $this->check_oda_status($dest_id, $partner_id_curr, $pincode, $city, $weight, $service_type_curr, $transit_mode);
                if (!empty($oda_check['is_oda'])) {
                    $is_oda = TRUE;
                    $oda_amount = floatval($oda_check['oda_amount']);
                    $oda_note = !empty($oda_check['formula_note']) ? $oda_check['formula_note'] : 'Out of Delivery Area Surcharge';
                }
                if (!empty($oda_check['is_non_deliverable'])) {
                    $is_non_deliverable = TRUE;
                }
            }

            // Total is base shipping charges + additional box AWB charges + ODA charge
            $total = $base_rate + $additional_awb_charges + $oda_amount;

            $ra_items = $this->get_restricted_and_allowed_for_calculator($dest_id, $partner_id_curr, isset($country->restricted_items) ? (string)$country->restricted_items : '');

            $quotes[] = array(
                'partner_id'             => $partner_id_curr,
                'partner_name'           => $partner_name_curr,
                'service_type'           => $service_type_curr,
                'base_rate'              => round($base_rate, 2),
                'slab_weight'            => $slab_weight,
                'is_extrapolated'        => $is_extrapolated,
                'is_oda'                 => $is_oda,
                'oda_amount'             => $oda_amount,
                'oda_note'               => $oda_note,
                'is_non_deliverable'     => $is_non_deliverable,
                'additional_awb_charges' => $additional_awb_charges,
                'requires_box_weights'   => $requires_box_weights,
                'box_breakdown'          => $box_breakdown,
                'total_charges'          => round($total, 2),
                'transit_estimate'   => ($advisory && !empty($advisory->tat)) ? $advisory->tat : ((strtolower($service_type_curr) === 'express') ? '2 - 4 Business Days' : '5 - 8 Business Days'),
                'shrt_code'          => ($applied_slab && !empty($applied_slab->shrt_code)) ? $applied_slab->shrt_code : '',
                'zone'               => ($applied_slab && !empty($applied_slab->zone)) ? $applied_slab->zone : '',
                'postal_code'        => ($applied_slab && !empty($applied_slab->postal_code)) ? $applied_slab->postal_code : '',
                'state'              => ($applied_slab && !empty($applied_slab->state)) ? $applied_slab->state : '',
                'city'               => ($applied_slab && !empty($applied_slab->city)) ? $applied_slab->city : '',
                'restricted_items'   => $ra_items['restricted_items'],
                'allowed_items'      => $ra_items['allowed_items'],
                'box_allowance'      => $box_allowance,
                'advisory'           => $advisory ? array(
                    'max_weight_per_box' => $advisory->max_weight_per_box ?: '',
                    'max_box_weight_kg'  => $advisory->max_box_weight_kg ?: '',
                    'service_type'       => $advisory->service_type ?: '',
                    'state'              => $advisory->state ?: '',
                    'extra_charges'      => $advisory->extra_charges ?: '',
                    'tat'                => $advisory->tat ?: '',
                    'notes'              => $advisory->notes ?: ''
                ) : NULL
            );
        }

        // Sort quotes by total ascending (best price first)
        usort($quotes, function($a, $b) {
            return $a['total_charges'] <=> $b['total_charges'];
        });

        if (!empty($quotes)) {
            $quotes[0]['is_cheapest'] = TRUE;
        }

        $selected_advisory = ($partner_id > 0) ? $this->get_advisory_for_calculator($dest_id, $partner_id, $service_type, $state) : NULL;
        $selected_box_allowance = ($partner_id > 0) ? $this->compute_box_allowance($weight, $selected_advisory) : NULL;
        $top_ra = $this->get_restricted_and_allowed_for_calculator($dest_id, $partner_id, isset($country->restricted_items) ? (string)$country->restricted_items : '');

        return array(
            'status'              => 'success',
            'destination_country' => $country->country_name,
            'country_code'        => $country->country_code,
            'restricted_items'    => $top_ra['restricted_items'],
            'allowed_items'       => $top_ra['allowed_items'],
            'customs_required'    => !empty($country->customs_required) ? 1 : 0,
            'selected_box_allowance' => $selected_box_allowance,
            'selected_advisory'   => $selected_advisory ? array(
                'max_weight_per_box' => $selected_advisory->max_weight_per_box ?: '',
                'max_box_weight_kg'  => $selected_advisory->max_box_weight_kg ?: '',
                'service_type'       => $selected_advisory->service_type ?: '',
                'state'              => $selected_advisory->state ?: '',
                'extra_charges'      => $selected_advisory->extra_charges ?: '',
                'tat'                => $selected_advisory->tat ?: '',
                'notes'              => $selected_advisory->notes ?: ''
            ) : NULL,
            'chargeable_weight'   => $weight,
            'quotes_count'        => count($quotes),
            'quotes'              => $quotes
        );
    }

    // --- PRODUCT CATEGORIES (crit_product_category_info) ---
    public function get_product_categories($id = NULL) {
        if ($id === NULL) {
            $this->db->where('status !=', 'Delete');
            $this->db->order_by('category_name', 'ASC');
            return $this->db->get('crit_product_category_info')->result();
        }
        $this->db->where('category_id', intval($id));
        return $this->db->get('crit_product_category_info')->row();
    }

    public function add_product_category($data) {
        $result = $this->db->insert('crit_product_category_info', $data);
        $insert_id = $this->db->insert_id();
        if ($result && $this->Audit_model) {
            $this->Audit_model->log_activity('Add Product Category', 'Category: ' . ($data['category_name'] ?? '') . ', ID: ' . $insert_id);
        }
        return $insert_id;
    }

    public function update_product_category($id, $data) {
        $this->db->where('category_id', intval($id));
        $result = $this->db->update('crit_product_category_info', $data);
        if ($result && $this->Audit_model) {
            $this->Audit_model->log_activity('Update Product Category', 'Category ID: ' . $id);
        }
        return $result;
    }

    public function delete_product_category($id) {
        $cat = $this->get_product_categories($id);
        $this->db->where('category_id', intval($id));
        $result = $this->db->update('crit_product_category_info', array('status' => 'Delete'));
        if ($result && $this->Audit_model) {
            $name = $cat ? $cat->category_name : $id;
            $this->Audit_model->log_activity('Delete Product Category', 'Category: ' . $name . ', ID: ' . $id);
        }
        return $result;
    }

    public function get_product_category_stats() {
        $sql = "SELECT 
            COUNT(*) as total_categories,
            SUM(CASE WHEN status = 'Active' THEN 1 ELSE 0 END) as active_categories,
            SUM(CASE WHEN status = 'InActive' THEN 1 ELSE 0 END) as inactive_categories,
            SUM(CASE WHEN extra_charge > 0 AND status != 'Delete' THEN 1 ELSE 0 END) as extra_charge_categories
        FROM crit_product_category_info
        WHERE status != 'Delete'";
        return $this->db->query($sql)->row();
    }

    // =========================================================================
    // --- COUNTRY & PARTNER ADVISORIES (Max Weight, Extra Charges, TAT) ---
    // =========================================================================

    public function ensure_advisories_schema() {
        static $checked = FALSE;
        if ($checked) return;
        $checked = TRUE;

        $table_check = $this->db->query("SHOW TABLES LIKE 'country_partner_advisories'");
        if (!$table_check || $table_check->num_rows() == 0) {
            $sql = "CREATE TABLE IF NOT EXISTS `country_partner_advisories` (
              `id` INT(11) NOT NULL AUTO_INCREMENT,
              `destination_country_id` INT(11) NOT NULL,
              `courier_partner_id` INT(11) NOT NULL DEFAULT 0,
              `service_type` VARCHAR(50) NULL DEFAULT NULL,
              `state` VARCHAR(100) NULL DEFAULT NULL,
              `max_box_weight_kg` DECIMAL(8,3) NULL DEFAULT NULL,
              `additional_box_awb_charge` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
              `max_weight_per_box` VARCHAR(100) NULL DEFAULT NULL,
              `extra_charges` TEXT NULL DEFAULT NULL,
              `tat` VARCHAR(100) NULL DEFAULT NULL,
              `notes` TEXT NULL DEFAULT NULL,
              `status` ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              `deleted_at` DATETIME NULL DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `idx_adv_country_partner` (`destination_country_id`, `courier_partner_id`),
              KEY `idx_adv_status` (`status`),
              KEY `idx_adv_deleted` (`deleted_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
            $this->db->query($sql);
        } else {
            $adv_cols = array(
                'service_type'              => "VARCHAR(50) NULL DEFAULT NULL AFTER `courier_partner_id`",
                'state'                     => "VARCHAR(100) NULL DEFAULT NULL AFTER `service_type`",
                'max_box_weight_kg'         => "DECIMAL(8,3) NULL DEFAULT NULL AFTER `state`",
                'additional_box_awb_charge' => "DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER `max_box_weight_kg`"
            );
            foreach ($adv_cols as $col_name => $col_def) {
                $c_check = $this->db->query("SHOW COLUMNS FROM `country_partner_advisories` LIKE '{$col_name}'");
                if (!$c_check || $c_check->num_rows() == 0) {
                    $this->db->query("ALTER TABLE `country_partner_advisories` ADD COLUMN `{$col_name}` {$col_def}");
                }
            }
        }
    }

    public function get_partner_advisories($id = NULL) {
        $this->ensure_advisories_schema();
        $this->db->select('a.*, c.country_name, c.country_code, c.restricted_items, c.customs_required, p.partner_name');
        $this->db->from('country_partner_advisories a');
        $this->db->join('countries c', 'c.id = a.destination_country_id', 'left');
        $this->db->join('courier_partners p', 'p.id = a.courier_partner_id', 'left');
        $this->db->where('a.deleted_at IS NULL');

        if ($id) {
            $this->db->where('a.id', intval($id));
            $q = $this->db->get();
            return ($q && $q->num_rows() > 0) ? $q->row() : NULL;
        }

        $this->db->order_by('c.country_name', 'ASC');
        $this->db->order_by('p.partner_name', 'ASC');
        $q = $this->db->get();
        return ($q) ? $q->result() : array();
    }

    public function get_advisory_for_calculator($country_id, $partner_id = 0, $service_type = '', $state = '') {
        $this->ensure_advisories_schema();
        $country_id = intval($country_id);
        $partner_id = intval($partner_id);
        $service_type = trim((string)$service_type);
        $state = trim((string)$state);
        if ($country_id <= 0) return NULL;

        $this->db->where('destination_country_id', $country_id);
        if ($partner_id > 0) {
            $this->db->where_in('courier_partner_id', array($partner_id, 0));
        } else {
            $this->db->where('courier_partner_id', 0);
        }
        $this->db->where('status', 'Active');
        $this->db->where('deleted_at IS NULL');
        $rows = $this->db->get('country_partner_advisories')->result();

        if (empty($rows)) return NULL;

        $best_row = NULL;
        $best_score = -1;
        foreach ($rows as $row) {
            $row_srv   = trim((string)($row->service_type ?? ''));
            $row_state = trim((string)($row->state ?? ''));

            // Skip if row specifies a different service_type or state
            if ($row_srv !== '' && ($service_type === '' || $service_type === 'All' || strcasecmp($row_srv, $service_type) !== 0)) {
                continue;
            }
            if ($row_state !== '' && ($state === '' || strcasecmp($row_state, $state) !== 0)) {
                continue;
            }

            $score = 0;
            if (intval($row->courier_partner_id) === $partner_id && $partner_id > 0) $score += 4;
            if ($row_srv !== '')   $score += 2;
            if ($row_state !== '') $score += 1;

            if ($score > $best_score) {
                $best_score = $score;
                $best_row = $row;
            }
        }

        return $best_row;
    }

    private function match_slab_rate_for_single_weight($rates_list, $weight) {
        $matched_slab = NULL;
        foreach ($rates_list as $slab) {
            if (floatval($slab->weight) >= $weight) {
                $matched_slab = $slab;
                break;
            }
        }
        if ($matched_slab) {
            return array(
                'slab'            => $matched_slab,
                'rate'            => round(floatval($matched_slab->rate), 2),
                'slab_weight'     => floatval($matched_slab->weight),
                'is_extrapolated' => FALSE
            );
        }
        $max_slab = end($rates_list);
        $slab_w = floatval($max_slab->weight);
        $slab_r = floatval($max_slab->rate);
        $rate = ($slab_w > 0) ? round(($slab_r / $slab_w) * $weight, 2) : 0.00;
        return array(
            'slab'            => $max_slab,
            'rate'            => $rate,
            'slab_weight'     => $slab_w,
            'is_extrapolated' => TRUE
        );
    }

    public function compute_box_allowance($weight, $advisory) {
        if (!$advisory) return NULL;
        $limit = 0.0;
        if (!empty($advisory->max_box_weight_kg) && floatval($advisory->max_box_weight_kg) > 0) {
            $limit = floatval($advisory->max_box_weight_kg);
        } elseif (!empty($advisory->max_weight_per_box) && preg_match('/([0-9]+(?:\.[0-9]+)?)/', $advisory->max_weight_per_box, $m)) {
            $limit = floatval($m[1]);
        }

        if ($limit <= 0) return NULL;

        $weight = floatval($weight);
        $exceeded = ($weight > $limit);
        $full_boxes = (int) floor($weight / $limit);
        $remainder = round($weight - ($full_boxes * $limit), 3);
        $total_boxes = $exceeded ? ($full_boxes + ($remainder > 0 ? 1 : 0)) : 1;
        $addl_charge = isset($advisory->additional_box_awb_charge) ? round(floatval($advisory->additional_box_awb_charge), 2) : 0.00;

        $split_parts = array();
        $suggested_boxes = array();
        if ($exceeded) {
            for ($bi = 0; $bi < $full_boxes; $bi++) {
                $suggested_boxes[] = $limit;
            }
            if ($remainder > 0) {
                $suggested_boxes[] = $remainder;
            }
            if ($full_boxes > 0) {
                $split_parts[] = $full_boxes . ' x ' . rtrim(rtrim(number_format($limit, 3, '.', ''), '0'), '.') . ' kg';
            }
            if ($remainder > 0) {
                $split_parts[] = '1 x ' . rtrim(rtrim(number_format($remainder, 3, '.', ''), '0'), '.') . ' kg';
            }
        }
        $split_summary = implode(' + ', $split_parts);
        $limit_disp = rtrim(rtrim(number_format($limit, 3, '.', ''), '0'), '.');
        $charge_disp = rtrim(rtrim(number_format($addl_charge, 2, '.', ''), '0'), '.');
        $alert_msg = $exceeded
            ? "Maximum weight permitted per box is {$limit_disp} kg. Please enter the individual box weight to calculate the exact shipping charges." . ($addl_charge > 0 ? " An additional AWB charge of Rs.{$charge_disp} including GST applies for each additional box." : "")
            : "Within single-box limit (Max {$limit_disp} kg/box).";

        return array(
            'limit_kg'                  => $limit,
            'weight_kg'                 => $weight,
            'exceeded'                  => $exceeded,
            'total_boxes'               => $total_boxes,
            'split_summary'             => $split_summary,
            'suggested_boxes'           => $suggested_boxes,
            'additional_box_awb_charge' => $addl_charge,
            'alert_message'             => $alert_msg
        );
    }

    public function add_partner_advisory($data) {
        $this->ensure_advisories_schema();
        $max_kg = (isset($data['max_box_weight_kg']) && is_numeric($data['max_box_weight_kg']) && floatval($data['max_box_weight_kg']) > 0)
            ? round(floatval($data['max_box_weight_kg']), 3)
            : NULL;
        $max_label = (isset($data['max_weight_per_box']) && trim($data['max_weight_per_box']) !== '')
            ? trim($data['max_weight_per_box'])
            : ($max_kg !== NULL ? rtrim(rtrim(number_format($max_kg, 3, '.', ''), '0'), '.') . ' kg / box' : NULL);

        $insert_data = array(
            'destination_country_id' => intval($data['destination_country_id']),
            'courier_partner_id'     => intval($data['courier_partner_id'] ?? 0),
            'service_type'           => (isset($data['service_type']) && trim($data['service_type']) !== '') ? trim($data['service_type']) : NULL,
            'state'                  => (isset($data['state']) && trim($data['state']) !== '') ? trim($data['state']) : NULL,
            'max_box_weight_kg'         => $max_kg,
            'additional_box_awb_charge' => (isset($data['additional_box_awb_charge']) && is_numeric($data['additional_box_awb_charge']) && floatval($data['additional_box_awb_charge']) >= 0) ? round(floatval($data['additional_box_awb_charge']), 2) : 0.00,
            'max_weight_per_box'        => $max_label,
            'extra_charges'          => (isset($data['extra_charges']) && trim($data['extra_charges']) !== '') ? trim($data['extra_charges']) : NULL,
            'tat'                    => (isset($data['tat']) && trim($data['tat']) !== '') ? trim($data['tat']) : NULL,
            'notes'                  => (isset($data['notes']) && trim($data['notes']) !== '') ? trim($data['notes']) : NULL,
            'status'                 => (!empty($data['status']) && in_array($data['status'], array('Active', 'Inactive'))) ? $data['status'] : 'Active',
            'created_at'             => date('Y-m-d H:i:s'),
            'updated_at'             => date('Y-m-d H:i:s')
        );
        $res = $this->db->insert('country_partner_advisories', $insert_data);
        if ($res && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Add Partner Advisory', 'Country ID: ' . $insert_data['destination_country_id'] . ', Partner ID: ' . $insert_data['courier_partner_id']);
        }
        return $res;
    }

    public function update_partner_advisory($id, $data) {
        $this->ensure_advisories_schema();
        $max_kg = (isset($data['max_box_weight_kg']) && is_numeric($data['max_box_weight_kg']) && floatval($data['max_box_weight_kg']) > 0)
            ? round(floatval($data['max_box_weight_kg']), 3)
            : NULL;
        $max_label = (isset($data['max_weight_per_box']) && trim($data['max_weight_per_box']) !== '')
            ? trim($data['max_weight_per_box'])
            : ($max_kg !== NULL ? rtrim(rtrim(number_format($max_kg, 3, '.', ''), '0'), '.') . ' kg / box' : NULL);

        $update_data = array(
            'destination_country_id' => intval($data['destination_country_id']),
            'courier_partner_id'     => intval($data['courier_partner_id'] ?? 0),
            'service_type'           => (isset($data['service_type']) && trim($data['service_type']) !== '') ? trim($data['service_type']) : NULL,
            'state'                  => (isset($data['state']) && trim($data['state']) !== '') ? trim($data['state']) : NULL,
            'max_box_weight_kg'         => $max_kg,
            'additional_box_awb_charge' => (isset($data['additional_box_awb_charge']) && is_numeric($data['additional_box_awb_charge']) && floatval($data['additional_box_awb_charge']) >= 0) ? round(floatval($data['additional_box_awb_charge']), 2) : 0.00,
            'max_weight_per_box'        => $max_label,
            'extra_charges'          => (isset($data['extra_charges']) && trim($data['extra_charges']) !== '') ? trim($data['extra_charges']) : NULL,
            'tat'                    => (isset($data['tat']) && trim($data['tat']) !== '') ? trim($data['tat']) : NULL,
            'notes'                  => (isset($data['notes']) && trim($data['notes']) !== '') ? trim($data['notes']) : NULL,
            'status'                 => (!empty($data['status']) && in_array($data['status'], array('Active', 'Inactive'))) ? $data['status'] : 'Active',
            'updated_at'             => date('Y-m-d H:i:s')
        );
        $this->db->where('id', intval($id));
        $res = $this->db->update('country_partner_advisories', $update_data);
        if ($res && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Update Partner Advisory', 'Advisory ID: ' . $id);
        }
        return $res;
    }

    public function delete_partner_advisory($id) {
        $this->ensure_advisories_schema();
        $this->db->where('id', intval($id));
        $res = $this->db->update('country_partner_advisories', array(
            'deleted_at' => date('Y-m-d H:i:s'),
            'status'     => 'Inactive'
        ));
        if ($res && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Delete Partner Advisory', 'Advisory ID: ' . $id);
        }
        return $res;
    }

    public function toggle_partner_advisory_status($id) {
        $this->ensure_advisories_schema();
        $row = $this->db->select('id, status')->where('id', intval($id))->where('deleted_at IS NULL')->get('country_partner_advisories')->row();
        if ($row) {
            $new_status = ($row->status === 'Active') ? 'Inactive' : 'Active';
            $this->db->where('id', intval($id))->update('country_partner_advisories', array('status' => $new_status, 'updated_at' => date('Y-m-d H:i:s')));
            return $new_status;
        }
        return FALSE;
    }

    // =========================================================================
    // --- COUNTRY + PARTNER RESTRICTED & ALLOWED ITEMS ---
    // =========================================================================

    public function ensure_partner_restricted_schema() {
        static $checked = FALSE;
        if ($checked) return;
        $checked = TRUE;

        $table_check = $this->db->query("SHOW TABLES LIKE 'country_partner_restricted_items'");
        if (!$table_check || $table_check->num_rows() == 0) {
            $sql = "CREATE TABLE IF NOT EXISTS `country_partner_restricted_items` (
              `id` INT(11) NOT NULL AUTO_INCREMENT,
              `country_id` INT(11) NOT NULL,
              `courier_partner_id` INT(11) NOT NULL DEFAULT 0,
              `restricted_items` TEXT NULL DEFAULT NULL,
              `allowed_items` TEXT NULL DEFAULT NULL,
              `status` ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              `deleted_at` DATETIME NULL DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `idx_cpri_country_partner` (`country_id`, `courier_partner_id`),
              KEY `idx_cpri_status` (`status`),
              KEY `idx_cpri_deleted` (`deleted_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
            $this->db->query($sql);
        }
    }

    public function get_partner_restricted_rules($id = NULL) {
        $this->ensure_partner_restricted_schema();
        $this->db->select('r.*, c.country_name, c.iso_code, p.partner_name');
        $this->db->from('country_partner_restricted_items r');
        $this->db->join('countries c', 'c.id = r.country_id', 'left');
        $this->db->join('courier_partners p', 'p.id = r.courier_partner_id', 'left');
        $this->db->where('r.deleted_at IS NULL');

        if ($id) {
            $this->db->where('r.id', intval($id));
            $q = $this->db->get();
            return ($q && $q->num_rows() > 0) ? $q->row() : NULL;
        }

        $this->db->order_by('c.country_name', 'ASC');
        $this->db->order_by('p.partner_name', 'ASC');
        $q = $this->db->get();
        return ($q) ? $q->result() : array();
    }

    public function get_restricted_and_allowed_for_calculator($country_id, $partner_id = 0, $country_fallback_restricted = '') {
        $this->ensure_partner_restricted_schema();
        $country_id = intval($country_id);
        $partner_id = intval($partner_id);
        $restricted = trim((string)$country_fallback_restricted);
        $allowed    = '';

        if ($country_id <= 0) {
            return array('restricted_items' => $restricted, 'allowed_items' => $allowed);
        }

        $rule = NULL;
        if ($partner_id > 0) {
            $q = $this->db->where('country_id', $country_id)
                          ->where('courier_partner_id', $partner_id)
                          ->where('status', 'Active')
                          ->where('deleted_at IS NULL')
                          ->limit(1)
                          ->get('country_partner_restricted_items');
            if ($q && $q->num_rows() > 0) {
                $rule = $q->row();
            }
        }

        if (!$rule) {
            $q = $this->db->where('country_id', $country_id)
                          ->where('courier_partner_id', 0)
                          ->where('status', 'Active')
                          ->where('deleted_at IS NULL')
                          ->limit(1)
                          ->get('country_partner_restricted_items');
            if ($q && $q->num_rows() > 0) {
                $rule = $q->row();
            }
        }

        if ($rule) {
            if (trim((string)$rule->restricted_items) !== '') {
                $restricted = trim((string)$rule->restricted_items);
            }
            if (trim((string)$rule->allowed_items) !== '') {
                $allowed = trim((string)$rule->allowed_items);
            }
        }

        return array(
            'restricted_items' => $restricted,
            'allowed_items'    => $allowed
        );
    }

    public function add_partner_restricted_rule($data) {
        $this->ensure_partner_restricted_schema();
        $insert_data = array(
            'country_id'         => intval($data['country_id']),
            'courier_partner_id' => intval($data['courier_partner_id'] ?? 0),
            'restricted_items'   => (isset($data['restricted_items']) && trim($data['restricted_items']) !== '') ? trim($data['restricted_items']) : NULL,
            'allowed_items'      => (isset($data['allowed_items']) && trim($data['allowed_items']) !== '') ? trim($data['allowed_items']) : NULL,
            'status'             => (!empty($data['status']) && in_array($data['status'], array('Active', 'Inactive'))) ? $data['status'] : 'Active',
            'created_at'         => date('Y-m-d H:i:s'),
            'updated_at'         => date('Y-m-d H:i:s')
        );
        $res = $this->db->insert('country_partner_restricted_items', $insert_data);
        if ($res && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Add Partner Restricted/Allowed Rule', 'Country ID: ' . $insert_data['country_id'] . ', Partner ID: ' . $insert_data['courier_partner_id']);
        }
        return $res;
    }

    public function update_partner_restricted_rule($id, $data) {
        $this->ensure_partner_restricted_schema();
        $update_data = array(
            'country_id'         => intval($data['country_id']),
            'courier_partner_id' => intval($data['courier_partner_id'] ?? 0),
            'restricted_items'   => (isset($data['restricted_items']) && trim($data['restricted_items']) !== '') ? trim($data['restricted_items']) : NULL,
            'allowed_items'      => (isset($data['allowed_items']) && trim($data['allowed_items']) !== '') ? trim($data['allowed_items']) : NULL,
            'status'             => (!empty($data['status']) && in_array($data['status'], array('Active', 'Inactive'))) ? $data['status'] : 'Active',
            'updated_at'         => date('Y-m-d H:i:s')
        );
        $this->db->where('id', intval($id));
        $res = $this->db->update('country_partner_restricted_items', $update_data);
        if ($res && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Update Partner Restricted/Allowed Rule', 'Rule ID: ' . $id);
        }
        return $res;
    }

    public function delete_partner_restricted_rule($id) {
        $this->ensure_partner_restricted_schema();
        $this->db->where('id', intval($id));
        $res = $this->db->update('country_partner_restricted_items', array(
            'deleted_at' => date('Y-m-d H:i:s'),
            'status'     => 'Inactive'
        ));
        if ($res && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Delete Partner Restricted/Allowed Rule', 'Rule ID: ' . $id);
        }
        return $res;
    }

    // =========================================================================
    // PARTNER-SPECIFIC RATE FIELDS (COUNTRY + PARTNER + SERVICE TYPE)
    // Stores comma-separated rate_fields (shrt_code,zone,postal_code,state,city)
    // =========================================================================

    public function ensure_partner_rate_fields_schema() {
        static $checked = FALSE;
        if ($checked) {
            return;
        }
        $checked = TRUE;

        if (!$this->db->table_exists('partner_rate_fields')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `partner_rate_fields` (
                  `id` INT(11) NOT NULL AUTO_INCREMENT,
                  `destination_country_id` INT(11) NOT NULL,
                  `courier_partner_id` INT(11) NOT NULL,
                  `service_type` TEXT NULL DEFAULT NULL,
                  `rate_fields` VARCHAR(255) NULL DEFAULT NULL,
                  `status` ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
                  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                  `deleted_at` DATETIME NULL DEFAULT NULL,
                  PRIMARY KEY (`id`),
                  KEY `idx_prf_lookup` (`destination_country_id`, `courier_partner_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        } else {
            $col = $this->db->query("SHOW COLUMNS FROM `partner_rate_fields` LIKE 'service_type'")->row();
            if ($col && stripos($col->Type, 'varchar') !== FALSE) {
                $this->db->query("ALTER TABLE `partner_rate_fields` MODIFY COLUMN `service_type` TEXT NULL DEFAULT NULL");
            }
        }
    }

    public function normalize_service_types_csv($input) {
        if (is_string($input)) {
            $input = explode(',', $input);
        }
        if (!is_array($input)) {
            return NULL;
        }
        $clean = array();
        foreach ($input as $val) {
            $v = trim((string)$val);
            if ($v === '' || strcasecmp($v, 'All Services') === 0) {
                return NULL;
            }
            if (!in_array($v, $clean, TRUE)) {
                $clean[] = $v;
            }
        }
        return !empty($clean) ? implode(',', $clean) : NULL;
    }

    public function normalize_rate_fields_csv($input) {
        $allowed = array('shrt_code', 'zone', 'postal_code', 'state', 'city');
        if (is_string($input)) {
            $input = explode(',', $input);
        }
        if (!is_array($input)) {
            return NULL;
        }
        $clean = array();
        foreach ($input as $val) {
            $v = strtolower(trim((string)$val));
            if (in_array($v, $allowed, TRUE) && !in_array($v, $clean, TRUE)) {
                $clean[] = $v;
            }
        }
        return !empty($clean) ? implode(',', $clean) : NULL;
    }

    public function parse_rate_fields_csv($csv) {
        $flags = array(
            'shrt_code'   => 0,
            'zone'        => 0,
            'postal_code' => 0,
            'state'       => 0,
            'city'        => 0
        );
        if (!empty($csv)) {
            foreach (explode(',', (string)$csv) as $item) {
                $k = strtolower(trim($item));
                if (array_key_exists($k, $flags)) {
                    $flags[$k] = 1;
                }
            }
        }
        return $flags;
    }

    public function get_partner_rate_fields($filters = array(), $id = NULL) {
        $this->ensure_partner_rate_fields_schema();

        $this->db->select('prf.*, c.country_name, c.country_code, p.partner_name');
        $this->db->from('partner_rate_fields prf');
        $this->db->join('countries c', 'c.id = prf.destination_country_id', 'left');
        $this->db->join('courier_partners p', 'p.id = prf.courier_partner_id', 'left');
        $this->db->where('prf.deleted_at IS NULL');

        if ($id) {
            $this->db->where('prf.id', intval($id));
            $q = $this->db->get();
            return ($q && $q->num_rows() > 0) ? $q->row() : NULL;
        }

        if (!empty($filters['destination_country_id'])) {
            $this->db->where('prf.destination_country_id', intval($filters['destination_country_id']));
        }
        if (!empty($filters['courier_partner_id'])) {
            $this->db->where('prf.courier_partner_id', intval($filters['courier_partner_id']));
        }
        if (!empty($filters['service_type'])) {
            $st_esc = $this->db->escape_str(trim($filters['service_type']));
            $this->db->where("(prf.service_type IS NULL OR prf.service_type = '' OR FIND_IN_SET('{$st_esc}', prf.service_type) > 0)", NULL, FALSE);
        }
        if (!empty($filters['status'])) {
            $this->db->where('prf.status', $filters['status']);
        }

        $this->db->order_by('c.country_name', 'ASC');
        $this->db->order_by('p.partner_name', 'ASC');
        $this->db->order_by('prf.service_type', 'ASC');
        $q = $this->db->get();
        return $q ? $q->result() : array();
    }

    public function save_partner_rate_field($data, $id = NULL) {
        $this->ensure_partner_rate_fields_schema();

        $country_id   = intval($data['destination_country_id'] ?? 0);
        $partner_id   = intval($data['courier_partner_id'] ?? 0);
        $service_type = $this->normalize_service_types_csv($data['service_type'] ?? array());
        $rate_fields_csv = $this->normalize_rate_fields_csv($data['rate_fields'] ?? array());
        $status = (!empty($data['status']) && in_array($data['status'], array('Active', 'Inactive'))) ? $data['status'] : 'Active';

        // Check duplicate rule for same country + partner + service_type
        $this->db->where('destination_country_id', $country_id);
        $this->db->where('courier_partner_id', $partner_id);
        $this->db->where('deleted_at IS NULL');
        if ($service_type !== NULL) {
            $this->db->where('service_type', $service_type);
        } else {
            $this->db->where("(service_type IS NULL OR service_type = '')", NULL, FALSE);
        }
        if ($id) {
            $this->db->where('id !=', intval($id));
        }
        $dup = $this->db->get('partner_rate_fields')->row();
        if ($dup) {
            return 'DUPLICATE';
        }

        $payload = array(
            'destination_country_id' => $country_id,
            'courier_partner_id'     => $partner_id,
            'service_type'           => $service_type,
            'rate_fields'            => $rate_fields_csv,
            'status'                 => $status,
            'updated_at'             => date('Y-m-d H:i:s')
        );

        if ($id) {
            $this->db->where('id', intval($id));
            $res = $this->db->update('partner_rate_fields', $payload);
            if ($res && isset($this->Audit_model)) {
                $this->Audit_model->log_activity('Update Partner Rate Fields', 'Rule ID: ' . $id . ', Fields: ' . ($rate_fields_csv ?: 'None'));
            }
            return $res;
        }

        $payload['created_at'] = date('Y-m-d H:i:s');
        $res = $this->db->insert('partner_rate_fields', $payload);
        if ($res && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Add Partner Rate Fields', 'Country ID: ' . $country_id . ', Partner ID: ' . $partner_id . ', Fields: ' . ($rate_fields_csv ?: 'None'));
        }
        return $res;
    }

    public function delete_partner_rate_field($id) {
        $this->ensure_partner_rate_fields_schema();
        $this->db->where('id', intval($id));
        $res = $this->db->update('partner_rate_fields', array(
            'deleted_at' => date('Y-m-d H:i:s'),
            'status'     => 'Inactive'
        ));
        if ($res && isset($this->Audit_model)) {
            $this->Audit_model->log_activity('Delete Partner Rate Fields', 'Rule ID: ' . $id);
        }
        return $res;
    }

    public function toggle_partner_rate_field_status($id) {
        $this->ensure_partner_rate_fields_schema();
        $row = $this->get_partner_rate_fields(array(), $id);
        if (!$row) {
            return FALSE;
        }
        $new_status = ($row->status === 'Active') ? 'Inactive' : 'Active';
        $this->db->where('id', intval($id))->update('partner_rate_fields', array(
            'status'     => $new_status,
            'updated_at' => date('Y-m-d H:i:s')
        ));
        return $new_status;
    }

    /**
     * Resolve effective rate field flags by (country_id, partner_id, service_type)
     * Priority:
     *   1. partner_rate_fields exact match (country + partner + service_type)
     *   2. partner_rate_fields wildcard (country + partner + All Services/NULL)
     *   3. courier_partners default flags
     */
    public function get_effective_rate_field_flags($country_id, $partner_id, $service_type = '') {
        $this->ensure_partner_rate_fields_schema();
        $this->ensure_partners_schema();

        $country_id   = intval($country_id);
        $partner_id   = intval($partner_id);
        $service_type = trim((string)$service_type);

        if ($country_id > 0 && $partner_id > 0) {
            if ($service_type !== '' && strcasecmp($service_type, 'All') !== 0 && strcasecmp($service_type, 'All Services') !== 0) {
                $st_esc = $this->db->escape_str($service_type);
                $exact = $this->db->where('destination_country_id', $country_id)
                                  ->where('courier_partner_id', $partner_id)
                                  ->where("FIND_IN_SET('{$st_esc}', service_type) >", 0)
                                  ->where('status', 'Active')
                                  ->where('deleted_at IS NULL')
                                  ->get('partner_rate_fields')->row();
                if ($exact) {
                    return $this->parse_rate_fields_csv($exact->rate_fields);
                }
            }

            $wildcard = $this->db->where('destination_country_id', $country_id)
                                 ->where('courier_partner_id', $partner_id)
                                 ->where("(service_type IS NULL OR service_type = '')", NULL, FALSE)
                                 ->where('status', 'Active')
                                 ->where('deleted_at IS NULL')
                                 ->get('partner_rate_fields')->row();
            if ($wildcard) {
                return $this->parse_rate_fields_csv($wildcard->rate_fields);
            }
        }

        if ($partner_id > 0) {
            $p = $this->db->select('shrt_code, zone, postal_code, state, city')
                          ->where('id', $partner_id)
                          ->get('courier_partners')->row();
            if ($p) {
                return array(
                    'shrt_code'   => !empty($p->shrt_code) ? 1 : 0,
                    'zone'        => !empty($p->zone) ? 1 : 0,
                    'postal_code' => !empty($p->postal_code) ? 1 : 0,
                    'state'       => !empty($p->state) ? 1 : 0,
                    'city'        => !empty($p->city) ? 1 : 0
                );
            }
        }

        return array('shrt_code' => 0, 'zone' => 0, 'postal_code' => 0, 'state' => 0, 'city' => 0);
    }

    /**
     * Fetch distinct rate field options from shipping_rates_v2 for enabled partner rate fields
     */
    public function get_rate_field_options_for_calculator($country_id, $partner_id, $service_type = '', $context = array()) {
        $flags = $this->get_effective_rate_field_flags($country_id, $partner_id, $service_type);
        $options = array(
            'shrt_code'   => array(),
            'zone'        => array(),
            'postal_code' => array(),
            'state'       => array(),
            'city'        => array()
        );

        $country_id   = intval($country_id);
        $partner_id   = intval($partner_id);
        $service_type = trim((string)$service_type);

        if ($country_id <= 0 || $partner_id <= 0) {
            return array('flags' => $flags, 'options' => $options);
        }

        $ctx_clean = array();
        foreach (array('shrt_code', 'zone', 'postal_code', 'state') as $ck) {
            if (!empty($context[$ck]) && trim((string)$context[$ck]) !== '') {
                $ctx_clean[$ck] = trim((string)$context[$ck]);
            }
        }

        foreach ($flags as $col => $enabled) {
            if (empty($enabled)) {
                continue;
            }
            $this->db->distinct();
            $this->db->select($col);
            $this->db->from('shipping_rates_v2');
            $this->db->where('destination_country_id', $country_id);
            $this->db->where('courier_partner_id', $partner_id);
            $this->db->where('status', 'Active');
            $this->db->where('deleted_at IS NULL');
            if ($service_type !== '' && strcasecmp($service_type, 'All') !== 0 && strcasecmp($service_type, 'All Services') !== 0) {
                $this->db->where('service_type', $service_type);
            }

            // Cascade parent filters to child fields (e.g., postal_code -> city)
            if ($col === 'city') {
                foreach (array('postal_code', 'state', 'zone', 'shrt_code') as $pf) {
                    if (!empty($ctx_clean[$pf])) {
                        $this->db->where("LOWER(TRIM({$pf})) =", strtolower($ctx_clean[$pf]));
                    }
                }
            } elseif ($col === 'postal_code') {
                foreach (array('state', 'zone', 'shrt_code') as $pf) {
                    if (!empty($ctx_clean[$pf])) {
                        $this->db->where("LOWER(TRIM({$pf})) =", strtolower($ctx_clean[$pf]));
                    }
                }
            }

            $this->db->where("{$col} IS NOT NULL", NULL, FALSE);
            $this->db->where("TRIM({$col}) !=", '');
            $this->db->order_by($col, 'ASC');
            $this->db->limit(!empty($ctx_clean) ? 500 : 200);
            $rows = $this->db->get()->result();
            foreach ($rows as $r) {
                $options[$col][] = trim((string)$r->$col);
            }
        }

        return array('flags' => $flags, 'options' => $options);
    }
}
