<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Super_dashboard_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Resolve date range bounds [start_date, end_date, prev_start, prev_end] for booking_date
     */
    public function get_date_bounds($range = 'month', $custom_from = NULL, $custom_to = NULL) {
        $today = date('Y-m-d');
        switch ($range) {
            case 'custom':
                $is_valid_from = !empty($custom_from) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $custom_from);
                $is_valid_to   = !empty($custom_to) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $custom_to);
                if ($is_valid_from && $is_valid_to) {
                    if ($custom_from > $custom_to) {
                        $tmp = $custom_from;
                        $custom_from = $custom_to;
                        $custom_to = $tmp;
                    }
                    $start = $custom_from;
                    $end   = $custom_to;
                    $days  = max(0, (int)round((strtotime($end) - strtotime($start)) / 86400));
                    $prev_end   = date('Y-m-d', strtotime($start . ' -1 day'));
                    $prev_start = date('Y-m-d', strtotime($prev_end . ' -' . $days . ' days'));
                    $label = date('d M Y', strtotime($start)) . ' – ' . date('d M Y', strtotime($end));
                    break;
                }
                // Fallback to month if invalid custom dates
                $range = 'month';
                $start = date('Y-m-01');
                $end = $today;
                $prev_start = date('Y-m-01', strtotime('-1 month'));
                $prev_end = date('Y-m-t', strtotime('-1 month'));
                $label = 'This Month';
                break;
            case 'today':
                $start = $today;
                $end = $today;
                $prev_start = date('Y-m-d', strtotime('-1 day'));
                $prev_end = $prev_start;
                $label = 'Today';
                break;
            case '7d':
                $start = date('Y-m-d', strtotime('-6 days'));
                $end = $today;
                $prev_start = date('Y-m-d', strtotime('-13 days'));
                $prev_end = date('Y-m-d', strtotime('-7 days'));
                $label = 'Last 7 Days';
                break;
            case '6m':
                $start = date('Y-m-01', strtotime('-5 months'));
                $end = $today;
                $prev_start = date('Y-m-01', strtotime('-11 months'));
                $prev_end = date('Y-m-t', strtotime('-6 months'));
                $label = 'Last 6 Months';
                break;
            case 'all':
                $start = NULL;
                $end = NULL;
                $prev_start = NULL;
                $prev_end = NULL;
                $label = 'All Time';
                break;
            case 'month':
            default:
                $start = date('Y-m-01');
                $end = $today;
                $prev_start = date('Y-m-01', strtotime('-1 month'));
                $prev_end = date('Y-m-t', strtotime('-1 month'));
                $label = 'This Month';
                break;
        }
        return array(
            'range'      => $range,
            'label'      => $label,
            'start'      => $start,
            'end'        => $end,
            'prev_start' => $prev_start,
            'prev_end'   => $prev_end
        );
    }

    /**
     * Executive Pulse KPIs
     */
    public function get_executive_kpis($range = 'month', $custom_from = NULL, $custom_to = NULL) {
        $b = $this->get_date_bounds($range, $custom_from, $custom_to);

        // Current period shipments & revenue (excluding Draft & Cancelled)
        $this->db->select('COUNT(id) as total_bookings, COALESCE(SUM(estimated_charges), 0) as total_revenue, COALESCE(SUM(chargeable_weight), 0) as total_weight');
        $this->db->from('shipment_master');
        $this->db->where('deleted_at IS NULL');
        $this->db->where_not_in('status', array('Draft', 'Cancelled'));
        if ($b['start'] && $b['end']) {
            $this->db->where('booking_date >=', $b['start']);
            $this->db->where('booking_date <=', $b['end']);
        }
        $curr = $this->db->get()->row();

        $total_bookings = $curr ? (int)$curr->total_bookings : 0;
        $total_revenue  = $curr ? (float)$curr->total_revenue : 0.00;
        $total_weight   = $curr ? (float)$curr->total_weight : 0.00;
        $avg_weight     = $total_bookings > 0 ? round($total_weight / $total_bookings, 2) : 0.00;

        // Previous period comparison for growth %
        $revenue_growth = NULL;
        $booking_growth = NULL;
        if ($b['prev_start'] && $b['prev_end']) {
            $this->db->select('COUNT(id) as prev_bookings, COALESCE(SUM(estimated_charges), 0) as prev_revenue');
            $this->db->from('shipment_master');
            $this->db->where('deleted_at IS NULL');
            $this->db->where_not_in('status', array('Draft', 'Cancelled'));
            $this->db->where('booking_date >=', $b['prev_start']);
            $this->db->where('booking_date <=', $b['prev_end']);
            $prev = $this->db->get()->row();
            $prev_rev = $prev ? (float)$prev->prev_revenue : 0.00;
            $prev_cnt = $prev ? (int)$prev->prev_bookings : 0;

            if ($prev_rev > 0) {
                $revenue_growth = round((($total_revenue - $prev_rev) / $prev_rev) * 100, 1);
            } elseif ($total_revenue > 0) {
                $revenue_growth = 100.0;
            } else {
                $revenue_growth = 0.0;
            }

            if ($prev_cnt > 0) {
                $booking_growth = round((($total_bookings - $prev_cnt) / $prev_cnt) * 100, 1);
            } elseif ($total_bookings > 0) {
                $booking_growth = 100.0;
            } else {
                $booking_growth = 0.0;
            }
        }

        // Saved Drafts (all active drafts)
        $draft_count = $this->db->where('deleted_at IS NULL')
                                ->where('status', 'Draft')
                                ->count_all_results('shipment_master');

        // Delivered count in range for SLA %
        $this->db->from('shipment_master');
        $this->db->where('deleted_at IS NULL');
        $this->db->where('status', 'Delivered');
        if ($b['start'] && $b['end']) {
            $this->db->where('booking_date >=', $b['start']);
            $this->db->where('booking_date <=', $b['end']);
        }
        $delivered_count = $this->db->count_all_results();
        $sla_rate = $total_bookings > 0 ? round(($delivered_count / $total_bookings) * 100, 1) : 0.0;

        // Total Unpaid Outstanding across all customers
        $this->db->select('COALESCE(SUM(i.final_amount), 0) as unpaid_total');
        $this->db->from('invoices i');
        $this->db->join('shipment_master s', 's.id = i.shipment_id');
        $this->db->where('s.deleted_at IS NULL');
        $this->db->where('i.status', 'Unpaid');
        $unpaid_row = $this->db->get()->row();
        $unpaid_outstanding = $unpaid_row ? (float)$unpaid_row->unpaid_total : 0.00;

        // Total Wallet Balance held (credits - non-cancelled shipment charges for customers with wallet)
        $wallet_q = $this->db->query("
            SELECT COALESCE(SUM(
                GREATEST(0, cw.balance - COALESCE((
                    SELECT SUM(sm.estimated_charges)
                    FROM shipment_master sm
                    WHERE sm.customer_id = cw.customer_id
                      AND sm.status != 'Cancelled'
                      AND sm.deleted_at IS NULL
                ), 0))
            ), 0) as net_wallet_liability
            FROM customer_wallet cw
        ")->row();
        $wallet_liability = $wallet_q ? (float)$wallet_q->net_wallet_liability : 0.00;

        // Pending Wallet Load Requests
        $wreq_q = $this->db->select('COUNT(id) as cnt, COALESCE(SUM(amount), 0) as total_amt')
                           ->where('status', 'Pending')
                           ->get('wallet_load_requests')->row();

        return array(
            'range_label'            => $b['label'],
            'total_revenue'          => $total_revenue,
            'revenue_growth'         => $revenue_growth,
            'total_bookings'         => $total_bookings,
            'booking_growth'         => $booking_growth,
            'draft_count'            => (int)$draft_count,
            'total_weight'           => round($total_weight, 2),
            'avg_weight'             => $avg_weight,
            'unpaid_outstanding'     => $unpaid_outstanding,
            'wallet_liability'       => $wallet_liability,
            'pending_wallet_count'   => $wreq_q ? (int)$wreq_q->cnt : 0,
            'pending_wallet_amount'  => $wreq_q ? (float)$wreq_q->total_amt : 0.00,
            'delivered_count'        => (int)$delivered_count,
            'sla_rate'               => $sla_rate
        );
    }

    /**
     * Pipeline Funnel & Actionable Bottlenecks
     */
    public function get_pipeline_and_alerts($range = 'month', $custom_from = NULL, $custom_to = NULL) {
        $b = $this->get_date_bounds($range, $custom_from, $custom_to);

        $apply_date = function() use ($b) {
            if ($b['start'] && $b['end']) {
                $this->db->where('booking_date >=', $b['start']);
                $this->db->where('booking_date <=', $b['end']);
            }
        };

        // Stage counts
        $this->db->from('shipment_master')->where('deleted_at IS NULL')->where('status', 'Booking Created');
        $apply_date();
        $booking_created = $this->db->count_all_results();

        $this->db->from('shipment_master')->where('deleted_at IS NULL')->where('verification_status', 'Pending')->where('status !=', 'Draft')->where('status !=', 'Cancelled');
        $apply_date();
        $verification_pending = $this->db->count_all_results();

        $this->db->from('shipment_master')->where('deleted_at IS NULL')->where('status', 'Ready For Dispatch');
        $apply_date();
        $ready_for_dispatch = $this->db->count_all_results();

        $this->db->from('shipment_master')->where('deleted_at IS NULL')->where_not_in('status', array('Draft', 'Booking Created', 'Verification Pending', 'Ready For Dispatch', 'Delivered', 'Returned', 'Cancelled'));
        $apply_date();
        $in_transit = $this->db->count_all_results();

        $this->db->from('shipment_master')->where('deleted_at IS NULL')->where('status', 'Delivered');
        $apply_date();
        $delivered = $this->db->count_all_results();

        $this->db->from('shipment_master')->where('deleted_at IS NULL')->where_in('status', array('Returned', 'Cancelled'));
        $apply_date();
        $returned_cancelled = $this->db->count_all_results();

        // Verification sub-bottlenecks (live queue, all-time active)
        $pending_decl  = $this->db->where('deleted_at IS NULL')->where('status !=', 'Draft')->where('declaration_status', 'Pending')->count_all_results('shipment_master');
        $pending_terms = $this->db->where('deleted_at IS NULL')->where('status !=', 'Draft')->where('terms_status', 'Pending')->count_all_results('shipment_master');
        $pending_otp   = $this->db->where('deleted_at IS NULL')->where('status !=', 'Draft')->where('otp_verification_status', 'Pending')->count_all_results('shipment_master');

        // Pending KYC
        $pending_kyc = $this->db->where('status', 'pending')
                                ->where("customer_id IN (SELECT id FROM customers WHERE deleted_at IS NULL)")
                                ->count_all_results('customer_kyc');

        // Pending Pickup Requests
        $pending_pickups = $this->db->where('status', 'Requested')
                                    ->where("shipment_id IN (SELECT id FROM shipment_master WHERE deleted_at IS NULL)")
                                    ->count_all_results('pickup_requests');

        // Missing Forwarding Number on active non-draft shipments
        $missing_forwarding = $this->db->where('deleted_at IS NULL')
                                       ->where_not_in('status', array('Draft', 'Cancelled'))
                                       ->group_start()
                                           ->where('forwarding_number IS NULL', NULL, FALSE)
                                           ->or_where('forwarding_number', '')
                                       ->group_end()
                                       ->count_all_results('shipment_master');

        // Idle Shipments Aging (all active non-delivered/cancelled/draft)
        $idle_sql = "
            SELECT 
                COALESCE(SUM(CASE WHEN idle_days <= 1 THEN 1 ELSE 0 END), 0) as idle_green,
                COALESCE(SUM(CASE WHEN idle_days >= 2 AND idle_days <= 3 THEN 1 ELSE 0 END), 0) as idle_yellow,
                COALESCE(SUM(CASE WHEN idle_days > 3 THEN 1 ELSE 0 END), 0) as idle_red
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
                WHERE sm.status NOT IN ('Draft', 'Delivered', 'Cancelled')
                AND sm.deleted_at IS NULL
            ) as counts
        ";
        $idle_q = $this->db->query($idle_sql)->row();

        return array(
            'funnel' => array(
                'booking_created'      => (int)$booking_created,
                'verification_pending' => (int)$verification_pending,
                'ready_for_dispatch'   => (int)$ready_for_dispatch,
                'in_transit'           => (int)$in_transit,
                'delivered'            => (int)$delivered,
                'returned_cancelled'   => (int)$returned_cancelled
            ),
            'alerts' => array(
                'pending_decl'       => (int)$pending_decl,
                'pending_terms'      => (int)$pending_terms,
                'pending_otp'        => (int)$pending_otp,
                'pending_kyc'        => (int)$pending_kyc,
                'pending_pickups'    => (int)$pending_pickups,
                'missing_forwarding' => (int)$missing_forwarding,
                'idle_green'         => $idle_q ? (int)$idle_q->idle_green : 0,
                'idle_yellow'        => $idle_q ? (int)$idle_q->idle_yellow : 0,
                'idle_red'           => $idle_q ? (int)$idle_q->idle_red : 0
            )
        );
    }

    /**
     * Last 6 months Revenue (Billed) vs Collected (Payments)
     */
    public function get_financial_trend() {
        $months = array();
        $billed = array();
        $collected = array();

        for ($i = 5; $i >= 0; $i--) {
            $m = date('Y-m', strtotime("-$i months"));
            $months[] = date('M Y', strtotime("-$i months"));

            $q1 = $this->db->select('COALESCE(SUM(estimated_charges), 0) as amt')
                           ->like('booking_date', $m, 'after')
                           ->where('deleted_at IS NULL')
                           ->where_not_in('status', array('Draft', 'Cancelled'))
                           ->get('shipment_master')->row();
            $billed[] = $q1 ? round((float)$q1->amt, 2) : 0;

            $q2 = $this->db->select('COALESCE(SUM(amount), 0) as amt')
                           ->like('payment_date', $m, 'after')
                           ->get('payments')->row();
            $collected[] = $q2 ? round((float)$q2->amt, 2) : 0;
        }

        return array(
            'months'    => $months,
            'billed'    => $billed,
            'collected' => $collected
        );
    }

    /**
     * Branch & Franchise Leaderboard + Top Customers
     */
    public function get_network_leaderboard($range = 'month', $custom_from = NULL, $custom_to = NULL) {
        $b = $this->get_date_bounds($range, $custom_from, $custom_to);
        $date_cond = ($b['start'] && $b['end'])
            ? " AND sm.booking_date >= " . $this->db->escape($b['start']) . " AND sm.booking_date <= " . $this->db->escape($b['end'])
            : "";

        // Branches
        $branches = $this->db->query("
            SELECT br.id, br.name, br.branch_code,
                   COUNT(sm.id) as shipments,
                   COALESCE(SUM(sm.chargeable_weight), 0) as weight,
                   COALESCE(SUM(sm.estimated_charges), 0) as revenue
            FROM branches br
            LEFT JOIN shipment_master sm ON sm.branch_id = br.id
                AND sm.deleted_at IS NULL
                AND sm.status NOT IN ('Draft', 'Cancelled')
                {$date_cond}
            WHERE br.deleted_at IS NULL AND br.status = 'Active'
            GROUP BY br.id
            ORDER BY revenue DESC, shipments DESC
            LIMIT 5
        ")->result();

        // Franchises
        $franchises = $this->db->query("
            SELECT fr.id, fr.name, fr.franchise_code,
                   COUNT(sm.id) as shipments,
                   COALESCE(SUM(sm.chargeable_weight), 0) as weight,
                   COALESCE(SUM(sm.estimated_charges), 0) as revenue
            FROM franchises fr
            LEFT JOIN shipment_master sm ON (sm.franchise_id = fr.id OR (fr.user_id IS NOT NULL AND sm.created_by = fr.user_id))
                AND sm.deleted_at IS NULL
                AND sm.status NOT IN ('Draft', 'Cancelled')
                {$date_cond}
            WHERE fr.deleted_at IS NULL AND fr.status = 'Active'
            GROUP BY fr.id
            ORDER BY revenue DESC, shipments DESC
            LIMIT 5
        ")->result();

        // Top 5 Customers
        $customers = $this->db->query("
            SELECT c.id, c.name, c.company_name,
                   COUNT(sm.id) as shipments,
                   COALESCE(SUM(sm.estimated_charges), 0) as revenue,
                   COALESCE((
                       SELECT SUM(i.final_amount)
                       FROM invoices i
                       JOIN shipment_master s2 ON s2.id = i.shipment_id
                       WHERE s2.customer_id = c.id AND s2.deleted_at IS NULL AND i.status = 'Unpaid'
                   ), 0) as unpaid
            FROM customers c
            JOIN shipment_master sm ON sm.customer_id = c.id
                AND sm.deleted_at IS NULL
                AND sm.status NOT IN ('Draft', 'Cancelled')
                {$date_cond}
            WHERE c.deleted_at IS NULL
            GROUP BY c.id
            ORDER BY revenue DESC
            LIMIT 5
        ")->result();

        return array(
            'branches'   => $branches,
            'franchises' => $franchises,
            'customers'  => $customers
        );
    }

    /**
     * Courier Partners, Top Countries & Shipment Type Breakdown
     */
    public function get_carrier_and_corridor_stats($range = 'month', $custom_from = NULL, $custom_to = NULL) {
        $b = $this->get_date_bounds($range, $custom_from, $custom_to);

        // Courier Partners
        $this->db->select('cp.partner_name, COUNT(sm.id) as count, COALESCE(SUM(sm.estimated_charges), 0) as revenue, COALESCE(SUM(sm.chargeable_weight), 0) as weight');
        $this->db->from('shipment_master sm');
        $this->db->join('courier_partners cp', 'cp.id = sm.courier_partner_id');
        $this->db->where('sm.deleted_at IS NULL');
        $this->db->where_not_in('sm.status', array('Draft', 'Cancelled'));
        if ($b['start'] && $b['end']) {
            $this->db->where('sm.booking_date >=', $b['start']);
            $this->db->where('sm.booking_date <=', $b['end']);
        }
        $this->db->group_by('sm.courier_partner_id');
        $this->db->order_by('count', 'DESC');
        $partners = $this->db->get()->result();

        // Top 8 Countries
        $this->db->select('co.country_name, COUNT(sm.id) as count, COALESCE(SUM(sm.estimated_charges), 0) as revenue');
        $this->db->from('shipment_master sm');
        $this->db->join('countries co', 'co.id = sm.destination_country_id');
        $this->db->where('sm.deleted_at IS NULL');
        $this->db->where_not_in('sm.status', array('Draft', 'Cancelled'));
        if ($b['start'] && $b['end']) {
            $this->db->where('sm.booking_date >=', $b['start']);
            $this->db->where('sm.booking_date <=', $b['end']);
        }
        $this->db->group_by('sm.destination_country_id');
        $this->db->order_by('count', 'DESC');
        $this->db->limit(8);
        $countries = $this->db->get()->result();

        // Shipment Type split (Documents vs Non-Documents)
        $this->db->select('sm.shipment_type, COUNT(sm.id) as count');
        $this->db->from('shipment_master sm');
        $this->db->where('sm.deleted_at IS NULL');
        $this->db->where_not_in('sm.status', array('Draft', 'Cancelled'));
        if ($b['start'] && $b['end']) {
            $this->db->where('sm.booking_date >=', $b['start']);
            $this->db->where('sm.booking_date <=', $b['end']);
        }
        $this->db->group_by('sm.shipment_type');
        $types = $this->db->get()->result();

        return array(
            'partners'  => $partners,
            'countries' => $countries,
            'types'     => $types
        );
    }

    /**
     * Master Data & System Coverage Health
     */
    public function get_master_health() {
        return array(
            'active_customers'  => (int)$this->db->where('status', 'Active')->where('deleted_at IS NULL')->count_all_results('customers'),
            'active_branches'   => (int)$this->db->where('status', 'Active')->where('deleted_at IS NULL')->count_all_results('branches'),
            'active_franchises' => (int)$this->db->where('status', 'Active')->where('deleted_at IS NULL')->count_all_results('franchises'),
            'active_partners'   => (int)$this->db->where('status', 'Active')->count_all_results('courier_partners'),
            'active_countries'  => (int)$this->db->where('status', 'Active')->count_all_results('countries'),
            'rate_slabs_v2'     => (int)$this->db->where('status', 'Active')->where('deleted_at IS NULL')->count_all_results('shipping_rates_v2'),
            'oda_zones'         => (int)$this->db->count_all('master_oda_charges'),
            'partner_advisories'=> (int)$this->db->where('status', 'Active')->where('deleted_at IS NULL')->count_all_results('country_partner_advisories'),
            'restricted_rules'  => (int)$this->db->count_all('country_partner_restricted_items'),
            'domestic_pincodes' => (int)$this->db->where('status', 'Active')->count_all_results('crit_pincode_info')
        );
    }

    /**
     * Live Operations Feed (Recent Shipments, Audit Logs, Online Staff)
     */
    public function get_live_feeds() {
        // Latest 6 Shipments
        $recent_shipments = $this->db->query("
            SELECT sm.id, sm.awb_number, sm.forwarding_number, sm.booking_date,
                   sm.chargeable_weight, sm.estimated_charges, sm.status,
                   c.name as customer_name, co.country_name as destination_country,
                   cp.partner_name
            FROM shipment_master sm
            LEFT JOIN customers c ON c.id = sm.customer_id
            LEFT JOIN countries co ON co.id = sm.destination_country_id
            LEFT JOIN courier_partners cp ON cp.id = sm.courier_partner_id
            WHERE sm.deleted_at IS NULL
            ORDER BY sm.id DESC
            LIMIT 6
        ")->result();

        // Latest 8 Audit Logs
        $recent_audits_q = $this->db->query("
            SELECT al.id, al.action, al.details, al.created_at, u.username as user_name, r.name as role_name
            FROM audit_logs al
            LEFT JOIN users u ON u.id = al.user_id
            LEFT JOIN roles r ON r.id = u.role_id
            ORDER BY al.id DESC
            LIMIT 8
        ");
        $recent_audits = $recent_audits_q ? $recent_audits_q->result() : array();

        // Online Staff (last_active within 5 mins)
        $online_staff = 0;
        if ($this->db->field_exists('last_active', 'users')) {
            $online_staff = (int)$this->db->where('last_active >=', date('Y-m-d H:i:s', strtotime('-5 minutes')))
                                          ->where_in('role_id', array(1, 2, 3))
                                          ->count_all_results('users');
        }

        return array(
            'recent_shipments' => $recent_shipments,
            'recent_audits'    => $recent_audits,
            'online_staff'     => $online_staff
        );
    }
}
