<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Super_dashboard_v2_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->model('Super_dashboard_model');
    }

    public function get_date_bounds($range = 'month', $custom_from = NULL, $custom_to = NULL) {
        return $this->Super_dashboard_model->get_date_bounds($range, $custom_from, $custom_to);
    }

    private function date_sql($alias, $col, $b) {
        if (!empty($b['start']) && !empty($b['end'])) {
            return " AND {$alias}.{$col} >= " . $this->db->escape($b['start']) . " AND {$alias}.{$col} <= " . $this->db->escape($b['end']);
        }
        return '';
    }

    /**
     * 1. Revenue Leakage, Invoice Aging, Credit Breaches & Stale Drafts
     */
    public function get_leakage_and_aging($range = 'month', $custom_from = NULL, $custom_to = NULL) {
        $b = $this->get_date_bounds($range, $custom_from, $custom_to);
        $d_cond = $this->date_sql('sm', 'booking_date', $b);

        // Unbilled Shipments (active non-draft/non-cancelled without an invoice)
        $unbilled_summary = $this->db->query("
            SELECT COUNT(sm.id) AS cnt, COALESCE(SUM(sm.estimated_charges), 0) AS amt
            FROM shipment_master sm
            LEFT JOIN invoices i ON i.shipment_id = sm.id AND i.status != 'Cancelled'
            WHERE sm.deleted_at IS NULL
              AND sm.status NOT IN ('Draft', 'Cancelled')
              AND i.id IS NULL
              {$d_cond}
        ")->row();

        $unbilled_list = $this->db->query("
            SELECT sm.id, sm.awb_number, sm.booking_date, sm.estimated_charges, sm.status,
                   c.name AS customer_name, co.country_name
            FROM shipment_master sm
            LEFT JOIN invoices i ON i.shipment_id = sm.id AND i.status != 'Cancelled'
            LEFT JOIN customers c ON c.id = sm.customer_id
            LEFT JOIN countries co ON co.id = sm.destination_country_id
            WHERE sm.deleted_at IS NULL
              AND sm.status NOT IN ('Draft', 'Cancelled')
              AND i.id IS NULL
              {$d_cond}
            ORDER BY sm.id DESC
            LIMIT 10
        ")->result();

        // Invoice Aging Buckets (all open Unpaid invoices)
        $aging = $this->db->query("
            SELECT
                COALESCE(SUM(CASE WHEN DATEDIFF(CURRENT_DATE(), i.invoice_date) <= 7 THEN i.final_amount ELSE 0 END), 0) AS b_0_7,
                COALESCE(SUM(CASE WHEN DATEDIFF(CURRENT_DATE(), i.invoice_date) BETWEEN 8 AND 15 THEN i.final_amount ELSE 0 END), 0) AS b_8_15,
                COALESCE(SUM(CASE WHEN DATEDIFF(CURRENT_DATE(), i.invoice_date) BETWEEN 16 AND 30 THEN i.final_amount ELSE 0 END), 0) AS b_16_30,
                COALESCE(SUM(CASE WHEN DATEDIFF(CURRENT_DATE(), i.invoice_date) > 30 THEN i.final_amount ELSE 0 END), 0) AS b_30_plus,
                COALESCE(SUM(CASE WHEN DATEDIFF(CURRENT_DATE(), i.invoice_date) > 30 THEN 1 ELSE 0 END), 0) AS cnt_30_plus
            FROM invoices i
            JOIN shipment_master sm ON sm.id = i.shipment_id
            WHERE sm.deleted_at IS NULL AND i.status = 'Unpaid'
        ")->row();

        // Credit Limit Breaches
        $credit_breaches = $this->db->query("
            SELECT c.id, c.name, c.company_name, c.credit_limit, c.credit_days,
                   COALESCE((
                       SELECT SUM(i.final_amount)
                       FROM invoices i
                       JOIN shipment_master s2 ON s2.id = i.shipment_id
                       WHERE s2.customer_id = c.id AND s2.deleted_at IS NULL AND i.status = 'Unpaid'
                   ), 0) AS unpaid_due
            FROM customers c
            WHERE c.deleted_at IS NULL AND c.status = 'Active' AND c.credit_limit > 0
            HAVING unpaid_due > c.credit_limit
            ORDER BY (unpaid_due - c.credit_limit) DESC
            LIMIT 10
        ")->result();

        // Stale Drafts (> 24h and > 72h)
        $drafts = $this->db->query("
            SELECT
                COUNT(id) AS total_drafts,
                COALESCE(SUM(estimated_charges), 0) AS total_draft_amt,
                COALESCE(SUM(CASE WHEN created_at <= DATE_SUB(NOW(), INTERVAL 24 HOUR) THEN 1 ELSE 0 END), 0) AS drafts_24h,
                COALESCE(SUM(CASE WHEN created_at <= DATE_SUB(NOW(), INTERVAL 72 HOUR) THEN 1 ELSE 0 END), 0) AS drafts_72h
            FROM shipment_master
            WHERE deleted_at IS NULL AND status = 'Draft'
        ")->row();

        return array(
            'range_label'      => $b['label'],
            'unbilled_count'   => $unbilled_summary ? (int)$unbilled_summary->cnt : 0,
            'unbilled_amount'  => $unbilled_summary ? (float)$unbilled_summary->amt : 0.00,
            'unbilled_list'    => $unbilled_list,
            'aging'            => $aging,
            'credit_breaches'  => $credit_breaches,
            'drafts'           => $drafts
        );
    }

    /**
     * 2. Weight Uplift, Yield (Rs/kg) & Charge Composition
     */
    public function get_weight_and_yield_analytics($range = 'month', $custom_from = NULL, $custom_to = NULL) {
        $b = $this->get_date_bounds($range, $custom_from, $custom_to);
        $d_cond = $this->date_sql('sm', 'booking_date', $b);

        $wt = $this->db->query("
            SELECT
                COUNT(sm.id) AS total_shpt,
                COALESCE(SUM(sm.total_weight), 0) AS dead_kg,
                COALESCE(SUM(sm.total_volumetric_weight), 0) AS vol_kg,
                COALESCE(SUM(sm.chargeable_weight), 0) AS chg_kg,
                COALESCE(SUM(GREATEST(0, sm.chargeable_weight - GREATEST(sm.total_weight, sm.total_volumetric_weight))), 0) AS rounding_uplift_kg,
                COALESCE(SUM(GREATEST(0, sm.total_volumetric_weight - sm.total_weight)), 0) AS vol_uplift_kg,
                COALESCE(SUM(sm.estimated_charges), 0) AS total_rev
            FROM shipment_master sm
            WHERE sm.deleted_at IS NULL
              AND sm.status NOT IN ('Draft', 'Cancelled')
              {$d_cond}
        ")->row();

        // Multi-box count
        $box_stats = $this->db->query("
            SELECT
                COALESCE(SUM(CASE WHEN box_cnt > 1 THEN 1 ELSE 0 END), 0) AS multi_box_shpt,
                COALESCE(SUM(box_cnt), 0) AS total_boxes
            FROM (
                SELECT sm.id, COUNT(sb.id) AS box_cnt
                FROM shipment_master sm
                LEFT JOIN shipment_boxes sb ON sb.shipment_id = sm.id
                WHERE sm.deleted_at IS NULL
                  AND sm.status NOT IN ('Draft', 'Cancelled')
                  {$d_cond}
                GROUP BY sm.id
            ) t
        ")->row();

        // Yield per KG by Courier Partner
        $partner_yield = $this->db->query("
            SELECT p.partner_name,
                   COUNT(sm.id) AS shipments,
                   COALESCE(SUM(sm.chargeable_weight), 0) AS total_kg,
                   COALESCE(SUM(sm.estimated_charges), 0) AS total_rev,
                   CASE WHEN SUM(sm.chargeable_weight) > 0
                        THEN ROUND(SUM(sm.estimated_charges) / SUM(sm.chargeable_weight), 2)
                        ELSE 0 END AS yield_per_kg
            FROM shipment_master sm
            JOIN courier_partners p ON p.id = sm.courier_partner_id
            WHERE sm.deleted_at IS NULL
              AND sm.status NOT IN ('Draft', 'Cancelled')
              {$d_cond}
            GROUP BY sm.courier_partner_id
            ORDER BY yield_per_kg DESC
            LIMIT 8
        ")->result();

        // Charge Breakup (from shipment_charges)
        $charge_breakup = $this->db->query("
            SELECT mct.charge_name, COALESCE(SUM(sc.amount), 0) AS total_amt
            FROM shipment_charges sc
            JOIN master_charge_types mct ON mct.id = sc.charge_type_id
            JOIN shipment_master sm ON sm.id = sc.shipment_id
            WHERE sm.deleted_at IS NULL
              AND sm.status NOT IN ('Draft', 'Cancelled')
              {$d_cond}
            GROUP BY sc.charge_type_id
            HAVING total_amt > 0
            ORDER BY total_amt DESC
            LIMIT 8
        ")->result();

        return array(
            'weight_summary' => $wt,
            'box_stats'      => $box_stats,
            'partner_yield'  => $partner_yield,
            'charge_breakup' => $charge_breakup
        );
    }

    /**
     * 3. Compliance, Customs Risk, Verification TAT & Notification Health
     */
    public function get_compliance_and_risk($range = 'month', $custom_from = NULL, $custom_to = NULL) {
        $b = $this->get_date_bounds($range, $custom_from, $custom_to);
        $d_cond = $this->date_sql('sm', 'booking_date', $b);

        // Missing HS Codes on customs-required destination countries
        $missing_hs = $this->db->query("
            SELECT sm.id, sm.awb_number, sm.booking_date, co.country_name,
                   COUNT(si.id) AS missing_items
            FROM shipment_items si
            JOIN shipment_master sm ON sm.id = si.shipment_id
            JOIN countries co ON co.id = sm.destination_country_id
            WHERE sm.deleted_at IS NULL
              AND sm.status NOT IN ('Draft', 'Cancelled')
              AND co.customs_required = 1
              AND (si.hs_code IS NULL OR TRIM(si.hs_code) = '')
              {$d_cond}
            GROUP BY sm.id
            ORDER BY sm.id DESC
            LIMIT 10
        ")->result();

        // Average Verification Turnaround (hours)
        $verif_tat = $this->db->query("
            SELECT
                ROUND(AVG(TIMESTAMPDIFF(HOUR, sm.created_at, sm.verification_completed_at)), 1) AS avg_hours,
                COUNT(sm.id) AS verified_cnt
            FROM shipment_master sm
            WHERE sm.deleted_at IS NULL
              AND sm.verification_status = 'Completed'
              AND sm.verification_completed_at IS NOT NULL
              {$d_cond}
        ")->row();

        // Dormant Active Customers (no bookings in last 30 days)
        $dormant_customers = (int)$this->db->query("
            SELECT COUNT(c.id) AS cnt
            FROM customers c
            WHERE c.deleted_at IS NULL AND c.status = 'Active'
              AND c.id NOT IN (
                  SELECT DISTINCT customer_id
                  FROM shipment_master
                  WHERE deleted_at IS NULL
                    AND customer_id IS NOT NULL
                    AND booking_date >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
              )
        ")->row()->cnt;

        // Customers without approved KYC
        $unverified_kyc_cust = (int)$this->db->query("
            SELECT COUNT(c.id) AS cnt
            FROM customers c
            WHERE c.deleted_at IS NULL AND c.status = 'Active'
              AND c.id NOT IN (
                  SELECT DISTINCT customer_id FROM customer_kyc WHERE status = 'approved'
              )
        ")->row()->cnt;

        // Failed Notifications
        $failed_notif_cnt = (int)$this->db->where('status', 'Failed')->count_all_results('notifications');
        $failed_notifs = $this->db->select('id, type, recipient_contact, subject, created_at')
                                  ->where('status', 'Failed')
                                  ->order_by('id', 'DESC')
                                  ->limit(8)
                                  ->get('notifications')->result();

        return array(
            'missing_hs_list'     => $missing_hs,
            'missing_hs_shipments'=> count($missing_hs),
            'verif_avg_hours'     => ($verif_tat && $verif_tat->avg_hours !== NULL) ? (float)$verif_tat->avg_hours : 0.0,
            'dormant_customers'   => $dormant_customers,
            'unverified_kyc_cust' => $unverified_kyc_cust,
            'failed_notif_cnt'    => $failed_notif_cnt,
            'failed_notifs'       => $failed_notifs
        );
    }

    /**
     * 4. Master Data Coverage Gaps, Franchise Utilization & Domestic Network
     */
    public function get_master_gaps_and_network() {
        // Active countries with rates_v2 slabs missing advisories, ODA, or restricted rules
        $corridor_gaps = $this->db->query("
            SELECT co.id, co.country_name, co.country_code,
                   COUNT(DISTINCT r.id) AS rate_slabs,
                   (SELECT COUNT(a.id) FROM country_partner_advisories a WHERE a.destination_country_id = co.id AND a.deleted_at IS NULL AND a.status = 'Active') AS adv_cnt,
                   (SELECT COUNT(o.id) FROM master_oda_charges o WHERE o.destination_country_id = co.id AND o.deleted_at IS NULL AND o.status = 'Active') AS oda_cnt,
                   (SELECT COUNT(ri.id) FROM country_partner_restricted_items ri WHERE ri.country_id = co.id AND ri.deleted_at IS NULL AND ri.status = 'Active') AS rest_cnt
            FROM countries co
            JOIN shipping_rates_v2 r ON r.destination_country_id = co.id AND r.deleted_at IS NULL AND r.status = 'Active'
            WHERE co.status = 'Active'
            GROUP BY co.id
            HAVING adv_cnt = 0 OR oda_cnt = 0 OR rest_cnt = 0
            ORDER BY rate_slabs DESC
            LIMIT 12
        ")->result();

        // Franchise deposit & commission overview
        $franchises = $this->db->query("
            SELECT fr.id, fr.name, fr.franchise_code, fr.deposit_amount,
                   fr.revenue_sharing_percentage, fr.commission_percentage,
                   COUNT(sm.id) AS total_shpt,
                   COALESCE(SUM(sm.estimated_charges), 0) AS total_rev
            FROM franchises fr
            LEFT JOIN shipment_master sm ON (sm.franchise_id = fr.id OR (fr.user_id IS NOT NULL AND sm.created_by = fr.user_id))
                AND sm.deleted_at IS NULL AND sm.status NOT IN ('Draft', 'Cancelled')
            WHERE fr.deleted_at IS NULL AND fr.status = 'Active'
            GROUP BY fr.id
            ORDER BY total_rev DESC
            LIMIT 8
        ")->result();

        // Domestic network pulse
        $dom_pin = $this->db->query("
            SELECT
                COUNT(pincode_id) AS total_pincodes,
                COALESCE(SUM(CASE WHEN UPPER(metro) = 'Y' THEN 1 ELSE 0 END), 0) AS metro_pincodes
            FROM crit_pincode_info
            WHERE status = 'Active'
        ")->row();
        $dom_rates = (int)$this->db->where('status', 'Active')->count_all_results('crit_domestic_rate_info_v3');
        $dom_cats  = (int)$this->db->where('status', 'Active')->count_all_results('crit_product_category_info');

        return array(
            'corridor_gaps' => $corridor_gaps,
            'franchises'    => $franchises,
            'domestic'      => array(
                'total_pincodes' => $dom_pin ? (int)$dom_pin->total_pincodes : 0,
                'metro_pincodes' => $dom_pin ? (int)$dom_pin->metro_pincodes : 0,
                'active_rates'   => $dom_rates,
                'categories'     => $dom_cats
            )
        );
    }

    /**
     * 5. Payment Mode Mix
     */
    public function get_payment_mode_mix($range = 'month', $custom_from = NULL, $custom_to = NULL) {
        $b = $this->get_date_bounds($range, $custom_from, $custom_to);
        $this->db->select('payment_mode, COUNT(id) AS cnt, COALESCE(SUM(amount), 0) AS total_amt');
        $this->db->from('payments');
        if (!empty($b['start']) && !empty($b['end'])) {
            $this->db->where('payment_date >=', $b['start']);
            $this->db->where('payment_date <=', $b['end']);
        }
        $this->db->group_by('payment_mode');
        $this->db->order_by('total_amt', 'DESC');
        $q = $this->db->get();
        return $q ? $q->result() : array();
    }
}
