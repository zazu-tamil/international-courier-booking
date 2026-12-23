<style>
  .sa-wrap { padding-bottom: 24px; }
  .sa-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #1d4ed8 100%);
    border-radius: 10px;
    padding: 18px 22px;
    color: #fff;
    margin-bottom: 18px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.18);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
  }
  .sa-hero h3 { margin: 0 0 4px 0; font-weight: 700; font-size: 20px; letter-spacing: -0.3px; }
  .sa-hero p { margin: 0; font-size: 12.5px; color: rgba(255,255,255,0.82); }
  .sa-range-group .btn {
    background: rgba(255,255,255,0.12);
    color: #e2e8f0;
    border: 1px solid rgba(255,255,255,0.2);
    font-size: 12px;
    font-weight: 600;
    padding: 6px 12px;
  }
  .sa-range-group .btn:hover,
  .sa-range-group .btn.active {
    background: #facc15;
    color: #0f172a;
    border-color: #facc15;
  }
  .sa-quick-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 18px;
  }
  .sa-quick-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 6px 14px;
    font-size: 12.5px;
    font-weight: 600;
    color: #1e293b;
    box-shadow: 0 2px 6px rgba(15,23,42,0.04);
    text-decoration: none;
    transition: all 0.15s ease;
  }
  .sa-quick-pill:hover {
    background: #f8fafc;
    border-color: #3b82f6;
    color: #1d4ed8;
    text-decoration: none;
    transform: translateY(-1px);
  }
  .sa-kpi-card {
    background: #fff;
    border-radius: 10px;
    padding: 15px 16px;
    margin-bottom: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 3px 10px rgba(15,23,42,0.04);
    position: relative;
    overflow: hidden;
  }
  .sa-kpi-card::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    background: var(--accent, #2563eb);
  }
  .sa-kpi-top { display: flex; justify-content: space-between; align-items: flex-start; }
  .sa-kpi-label { font-size: 11.5px; text-transform: uppercase; font-weight: 700; color: #64748b; letter-spacing: 0.4px; }
  .sa-kpi-icon {
    width: 34px; height: 34px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    background: #f1f5f9; color: var(--accent, #2563eb); font-size: 15px;
  }
  .sa-kpi-value { font-size: 22px; font-weight: 800; color: #0f172a; margin: 6px 0 4px 0; }
  .sa-kpi-sub { font-size: 11.5px; color: #64748b; display: flex; align-items: center; justify-content: space-between; gap: 6px; flex-wrap: wrap; }
  .sa-badge-up { color: #16a34a; font-weight: 700; }
  .sa-badge-down { color: #dc2626; font-weight: 700; }
  .sa-card {
    background: #fff;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 3px 10px rgba(15,23,42,0.04);
    margin-bottom: 18px;
  }
  .sa-card-header {
    padding: 13px 16px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .sa-card-title { margin: 0; font-size: 14px; font-weight: 700; color: #0f172a; }
  .sa-card-body { padding: 15px 16px; }
  .sa-funnel-step {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 12px;
    border-radius: 8px;
    background: #f8fafc;
    margin-bottom: 8px;
    border-left: 4px solid var(--step-color, #3b82f6);
  }
  .sa-funnel-step:last-child { margin-bottom: 0; }
  .sa-alert-tile {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 12px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    margin-bottom: 8px;
    background: #fff;
    text-decoration: none;
    color: #0f172a;
  }
  .sa-alert-tile:hover { background: #f8fafc; text-decoration: none; }
  .sa-master-pill {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 10px 12px;
    text-align: center;
    margin-bottom: 10px;
  }
  .sa-master-pill .num { font-size: 18px; font-weight: 800; color: #0f172a; display: block; }
  .sa-master-pill .lbl { font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600; }
  .sa-table th { font-size: 11px; text-transform: uppercase; color: #64748b; border-top: none !important; }
  .sa-table td { font-size: 12.5px; vertical-align: middle !important; }
</style>

<div class="sa-wrap">
  <!-- Tier 1: Command Header -->
  <div class="sa-hero">
    <div>
      <h3><i class="fa fa-compass" style="color:#facc15; margin-right:8px;"></i> Super Admin Command Center <span class="label label-warning" style="font-size:10px; vertical-align:middle; margin-left:6px;">PREVIEW</span></h3>
      <p>Unified real-time intelligence across international &amp; domestic operations, financials, carriers, and compliance. Showing: <strong id="saRangeLabel"><?php echo htmlspecialchars($kpis['range_label']); ?></strong></p>
    </div>
    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
      <div class="btn-group sa-range-group" role="group">
        <?php
          $ranges = array('today' => 'Today', '7d' => '7 Days', 'month' => 'This Month', '6m' => '6 Months', 'all' => 'All Time');
          foreach ($ranges as $rk => $rl):
        ?>
          <button type="button" class="btn sa-range-btn <?php echo ($active_range === $rk) ? 'active' : ''; ?>" data-range="<?php echo $rk; ?>"><?php echo $rl; ?></button>
        <?php endforeach; ?>
      </div>
      <div style="display:flex; align-items:center; gap:4px; background:rgba(255,255,255,0.12); padding:3px 6px; border-radius:6px; border:1px solid rgba(255,255,255,0.2);">
        <input type="date" id="saFromDate" value="<?php echo htmlspecialchars($from_date); ?>" style="background:transparent; border:none; color:#fff; font-size:12px; width:115px; outline:none;" title="From Date">
        <span style="color:#cbd5e1; font-size:11px;">to</span>
        <input type="date" id="saToDate" value="<?php echo htmlspecialchars($to_date); ?>" style="background:transparent; border:none; color:#fff; font-size:12px; width:115px; outline:none;" title="To Date">
        <button type="button" id="saApplyCustomRange" class="btn btn-xs <?php echo ($active_range === 'custom') ? 'btn-warning' : 'btn-default'; ?>" style="font-weight:700; padding:3px 8px;">Apply</button>
      </div>
      <button type="button" class="btn btn-warning btn-sm" onclick="openRateCalculatorModal(event);" style="font-weight:700; padding:7px 14px; border-radius:6px;">
        <i class="fa fa-calculator"></i> Rate Calculator
      </button>
    </div>
  </div>

  <!-- Quick Launchers -->
  <div class="sa-quick-bar">
    <a href="<?php echo site_url('shipments/book'); ?>" class="sa-quick-pill"><i class="fa fa-plus-circle text-primary"></i> New Booking</a>
    <a href="<?php echo site_url('shipments'); ?>" class="sa-quick-pill"><i class="fa fa-cubes text-info"></i> All Shipments <span class="badge bg-aqua" id="qbDrafts"><?php echo $kpis['draft_count']; ?> Drafts</span></a>
    <a href="<?php echo site_url('kyc-requests'); ?>" class="sa-quick-pill"><i class="fa fa-id-card text-warning"></i> Pending KYC <span class="badge bg-yellow" id="qbKyc"><?php echo $pipeline['alerts']['pending_kyc']; ?></span></a>
    <a href="<?php echo site_url('customer/wallet-requests'); ?>" class="sa-quick-pill"><i class="fa fa-credit-card text-success"></i> Wallet Requests <span class="badge bg-green" id="qbWalletReq"><?php echo $kpis['pending_wallet_count']; ?></span></a>
    <a href="<?php echo site_url('rates'); ?>" class="sa-quick-pill"><i class="fa fa-table text-purple"></i> Rate Matrix v2</a>
    <a href="<?php echo site_url('reports/tracking_idle'); ?>" class="sa-quick-pill"><i class="fa fa-clock-o text-muted"></i> Idle Tracking Report</a>
    <a href="<?php echo site_url('reports/audit-logs'); ?>" class="sa-quick-pill"><i class="fa fa-history text-muted"></i> Audit Logs</a>
    <span class="sa-quick-pill" style="margin-left:auto; background:#ecfdf5; border-color:#a7f3d0; color:#065f46;">
      <i class="fa fa-circle" style="color:#10b981; font-size:9px;"></i> Staff Online: <strong><?php echo $live_feeds['online_staff']; ?></strong>
    </span>
  </div>

  <!-- Tier 2: Executive Pulse (6 Hero KPI Cards) -->
  <div class="row">
    <div class="col-md-2 col-sm-4 col-xs-6">
      <div class="sa-kpi-card" style="--accent:#2563eb;">
        <div class="sa-kpi-top">
          <span class="sa-kpi-label">Gross Revenue</span>
          <span class="sa-kpi-icon"><i class="fa fa-inr"></i></span>
        </div>
        <div class="sa-kpi-value" id="kpiRevenue">₹<?php echo number_format($kpis['total_revenue'], 0); ?></div>
        <div class="sa-kpi-sub" id="kpiRevGrowth">
          <?php if ($kpis['revenue_growth'] !== NULL): ?>
            <span class="<?php echo $kpis['revenue_growth'] >= 0 ? 'sa-badge-up' : 'sa-badge-down'; ?>">
              <i class="fa fa-arrow-<?php echo $kpis['revenue_growth'] >= 0 ? 'up' : 'down'; ?>"></i> <?php echo abs($kpis['revenue_growth']); ?>%
            </span> vs prev
          <?php else: ?>
            <span>Cumulative</span>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
      <div class="sa-kpi-card" style="--accent:#0891b2;">
        <div class="sa-kpi-top">
          <span class="sa-kpi-label">Bookings</span>
          <span class="sa-kpi-icon"><i class="fa fa-plane"></i></span>
        </div>
        <div class="sa-kpi-value" id="kpiBookings"><?php echo number_format($kpis['total_bookings']); ?></div>
        <div class="sa-kpi-sub">
          <span id="kpiBookGrowth">
            <?php if ($kpis['booking_growth'] !== NULL): ?>
              <span class="<?php echo $kpis['booking_growth'] >= 0 ? 'sa-badge-up' : 'sa-badge-down'; ?>"><?php echo ($kpis['booking_growth'] >= 0 ? '+' : '') . $kpis['booking_growth']; ?>%</span>
            <?php else: ?>Active<?php endif; ?>
          </span>
          <span class="label label-default" id="kpiDrafts"><?php echo $kpis['draft_count']; ?> Drafts</span>
        </div>
      </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
      <div class="sa-kpi-card" style="--accent:#7c3aed;">
        <div class="sa-kpi-top">
          <span class="sa-kpi-label">Chargeable Wt</span>
          <span class="sa-kpi-icon"><i class="fa fa-balance-scale"></i></span>
        </div>
        <div class="sa-kpi-value" id="kpiWeight"><?php echo number_format($kpis['total_weight'], 1); ?> <small style="font-size:12px;">kg</small></div>
        <div class="sa-kpi-sub">Avg <strong id="kpiAvgWeight"><?php echo $kpis['avg_weight']; ?> kg</strong> / shpt</div>
      </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
      <div class="sa-kpi-card" style="--accent:#dc2626;">
        <div class="sa-kpi-top">
          <span class="sa-kpi-label">Unpaid Due</span>
          <span class="sa-kpi-icon"><i class="fa fa-exclamation-circle"></i></span>
        </div>
        <div class="sa-kpi-value" id="kpiUnpaid">₹<?php echo number_format($kpis['unpaid_outstanding'], 0); ?></div>
        <div class="sa-kpi-sub">Open customer invoices</div>
      </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
      <div class="sa-kpi-card" style="--accent:#d97706;">
        <div class="sa-kpi-top">
          <span class="sa-kpi-label">Wallet Liability</span>
          <span class="sa-kpi-icon"><i class="fa fa-google-wallet"></i></span>
        </div>
        <div class="sa-kpi-value" id="kpiWallet">₹<?php echo number_format($kpis['wallet_liability'], 0); ?></div>
        <div class="sa-kpi-sub"><span id="kpiWalletReq"><?php echo $kpis['pending_wallet_count']; ?></span> pending (₹<span id="kpiWalletReqAmt"><?php echo number_format($kpis['pending_wallet_amount'], 0); ?></span>)</div>
      </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
      <div class="sa-kpi-card" style="--accent:#16a34a;">
        <div class="sa-kpi-top">
          <span class="sa-kpi-label">Delivery SLA</span>
          <span class="sa-kpi-icon"><i class="fa fa-check-circle"></i></span>
        </div>
        <div class="sa-kpi-value" id="kpiSla"><?php echo $kpis['sla_rate']; ?>%</div>
        <div class="sa-kpi-sub"><span id="kpiDelivered"><?php echo $kpis['delivered_count']; ?></span> delivered</div>
      </div>
    </div>
  </div>

  <!-- Tier 3: Bottleneck & Action Radar -->
  <div class="row">
    <div class="col-md-6">
      <div class="sa-card">
        <div class="sa-card-header">
          <h4 class="sa-card-title"><i class="fa fa-filter text-primary"></i> Shipment Pipeline Funnel</h4>
          <a href="<?php echo site_url('shipments'); ?>" class="text-muted" style="font-size:12px;">View All &rarr;</a>
        </div>
        <div class="sa-card-body">
          <div class="sa-funnel-step" style="--step-color:#64748b;">
            <span><i class="fa fa-file-text-o"></i> Booking Created</span>
            <strong id="fnCreated"><?php echo $pipeline['funnel']['booking_created']; ?></strong>
          </div>
          <div class="sa-funnel-step" style="--step-color:#dc2626;">
            <span><i class="fa fa-shield"></i> Verification Pending</span>
            <strong id="fnVerify"><?php echo $pipeline['funnel']['verification_pending']; ?></strong>
          </div>
          <div class="sa-funnel-step" style="--step-color:#f59e0b;">
            <span><i class="fa fa-truck"></i> Ready For Dispatch</span>
            <strong id="fnDispatch"><?php echo $pipeline['funnel']['ready_for_dispatch']; ?></strong>
          </div>
          <div class="sa-funnel-step" style="--step-color:#0284c7;">
            <span><i class="fa fa-plane"></i> In Transit / Customs</span>
            <strong id="fnTransit"><?php echo $pipeline['funnel']['in_transit']; ?></strong>
          </div>
          <div class="sa-funnel-step" style="--step-color:#16a34a;">
            <span><i class="fa fa-check-circle"></i> Delivered</span>
            <strong id="fnDelivered"><?php echo $pipeline['funnel']['delivered']; ?></strong>
          </div>
          <div class="sa-funnel-step" style="--step-color:#991b1b;">
            <span><i class="fa fa-undo"></i> Returned / Cancelled</span>
            <strong id="fnReturned"><?php echo $pipeline['funnel']['returned_cancelled']; ?></strong>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="sa-card">
        <div class="sa-card-header">
          <h4 class="sa-card-title"><i class="fa fa-bell text-danger"></i> SLA &amp; Compliance Action Radar</h4>
          <span class="label label-danger">Live Queues</span>
        </div>
        <div class="sa-card-body">
          <div class="row" style="margin-bottom:10px;">
            <div class="col-xs-4">
              <div class="sa-master-pill" style="background:#ecfdf5; border-color:#a7f3d0; margin-bottom:0;">
                <span class="num text-success" id="alIdleGreen"><?php echo $pipeline['alerts']['idle_green']; ?></span>
                <span class="lbl">Idle 0–1d</span>
              </div>
            </div>
            <div class="col-xs-4">
              <div class="sa-master-pill" style="background:#fffbeb; border-color:#fde68a; margin-bottom:0;">
                <span class="num text-warning" id="alIdleYellow"><?php echo $pipeline['alerts']['idle_yellow']; ?></span>
                <span class="lbl">Idle 2–3d</span>
              </div>
            </div>
            <div class="col-xs-4">
              <div class="sa-master-pill" style="background:#fef2f2; border-color:#fecaca; margin-bottom:0;">
                <span class="num text-danger" id="alIdleRed"><?php echo $pipeline['alerts']['idle_red']; ?></span>
                <span class="lbl">Critical &gt;3d</span>
              </div>
            </div>
          </div>

          <a href="<?php echo site_url('shipments'); ?>" class="sa-alert-tile">
            <span><i class="fa fa-key text-warning"></i> Customer Verification Bottlenecks (Decl / Terms / OTP)</span>
            <span>
              <span class="label label-warning" id="alDecl"><?php echo $pipeline['alerts']['pending_decl']; ?></span>
              <span class="label label-info" id="alTerms"><?php echo $pipeline['alerts']['pending_terms']; ?></span>
              <span class="label label-danger" id="alOtp"><?php echo $pipeline['alerts']['pending_otp']; ?></span>
            </span>
          </a>
          <a href="<?php echo site_url('shipments'); ?>" class="sa-alert-tile">
            <span><i class="fa fa-barcode text-primary"></i> Active Shipments Missing Forwarding No.</span>
            <strong class="text-danger" id="alMissingFwd"><?php echo $pipeline['alerts']['missing_forwarding']; ?></strong>
          </a>
          <a href="<?php echo site_url('shipments'); ?>" class="sa-alert-tile">
            <span><i class="fa fa-motorcycle text-info"></i> Pending Pickup Requests</span>
            <strong id="alPickups"><?php echo $pipeline['alerts']['pending_pickups']; ?></strong>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Tier 4: Financial & Network Intelligence -->
  <div class="row">
    <div class="col-md-5">
      <div class="sa-card">
        <div class="sa-card-header">
          <h4 class="sa-card-title"><i class="fa fa-line-chart text-success"></i> Revenue Billed vs. Collected (6 Months)</h4>
        </div>
        <div class="sa-card-body">
          <canvas id="saFinancialChart" style="height:240px;"></canvas>
          <div style="margin-top:8px; font-size:11.5px; color:#64748b;">
            <span style="display:inline-block; width:10px; height:10px; background:#2563eb; margin-right:4px;"></span> Billed (Estimated Charges)
            <span style="display:inline-block; width:10px; height:10px; background:#16a34a; margin:0 4px 0 14px;"></span> Collected (Payments)
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-7">
      <div class="sa-card">
        <div class="sa-card-header">
          <h4 class="sa-card-title"><i class="fa fa-trophy text-warning"></i> Network Leaderboard (Branches, Franchises &amp; Top Customers)</h4>
        </div>
        <div class="sa-card-body" style="padding:0;">
          <ul class="nav nav-tabs" style="padding:6px 12px 0 12px; background:#f8fafc;">
            <li class="active"><a href="#tabBranches" data-toggle="tab">Branches</a></li>
            <li><a href="#tabFranchises" data-toggle="tab">Franchises</a></li>
            <li><a href="#tabCustomers" data-toggle="tab">Top Customers</a></li>
          </ul>
          <div class="tab-content" style="padding:10px 14px;">
            <div class="tab-pane active" id="tabBranches">
              <table class="table table-condensed sa-table" id="tblBranches">
                <thead><tr><th>Branch</th><th class="text-right">Shipments</th><th class="text-right">Weight (kg)</th><th class="text-right">Revenue</th></tr></thead>
                <tbody>
                  <?php if (!empty($leaderboard['branches'])): foreach ($leaderboard['branches'] as $br): ?>
                    <tr>
                      <td><strong><?php echo htmlspecialchars($br->name); ?></strong> <small class="text-muted">(<?php echo htmlspecialchars($br->branch_code); ?>)</small></td>
                      <td class="text-right"><?php echo (int)$br->shipments; ?></td>
                      <td class="text-right"><?php echo number_format((float)$br->weight, 1); ?></td>
                      <td class="text-right"><strong>₹<?php echo number_format((float)$br->revenue, 0); ?></strong></td>
                    </tr>
                  <?php endforeach; else: ?>
                    <tr><td colspan="4" class="text-center text-muted">No branch activity in this period.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
            <div class="tab-pane" id="tabFranchises">
              <table class="table table-condensed sa-table" id="tblFranchises">
                <thead><tr><th>Franchise</th><th class="text-right">Shipments</th><th class="text-right">Weight (kg)</th><th class="text-right">Revenue</th></tr></thead>
                <tbody>
                  <?php if (!empty($leaderboard['franchises'])): foreach ($leaderboard['franchises'] as $fr): ?>
                    <tr>
                      <td><strong><?php echo htmlspecialchars($fr->name); ?></strong> <small class="text-muted">(<?php echo htmlspecialchars($fr->franchise_code); ?>)</small></td>
                      <td class="text-right"><?php echo (int)$fr->shipments; ?></td>
                      <td class="text-right"><?php echo number_format((float)$fr->weight, 1); ?></td>
                      <td class="text-right"><strong>₹<?php echo number_format((float)$fr->revenue, 0); ?></strong></td>
                    </tr>
                  <?php endforeach; else: ?>
                    <tr><td colspan="4" class="text-center text-muted">No franchise activity in this period.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
            <div class="tab-pane" id="tabCustomers">
              <table class="table table-condensed sa-table" id="tblCustomers">
                <thead><tr><th>Customer</th><th class="text-right">Shipments</th><th class="text-right">Revenue</th><th class="text-right">Unpaid Due</th></tr></thead>
                <tbody>
                  <?php if (!empty($leaderboard['customers'])): foreach ($leaderboard['customers'] as $cu): ?>
                    <tr>
                      <td><strong><?php echo htmlspecialchars($cu->name); ?></strong><?php if ($cu->company_name): ?> <small class="text-muted">- <?php echo htmlspecialchars($cu->company_name); ?></small><?php endif; ?></td>
                      <td class="text-right"><?php echo (int)$cu->shipments; ?></td>
                      <td class="text-right"><strong>₹<?php echo number_format((float)$cu->revenue, 0); ?></strong></td>
                      <td class="text-right"><?php echo ((float)$cu->unpaid > 0) ? '<span class="text-danger">₹' . number_format((float)$cu->unpaid, 0) . '</span>' : '<span class="text-success">Clear</span>'; ?></td>
                    </tr>
                  <?php endforeach; else: ?>
                    <tr><td colspan="4" class="text-center text-muted">No customer bookings in this period.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tier 5: Carrier, Corridor & Master Data Coverage -->
  <div class="row">
    <div class="col-md-4">
      <div class="sa-card">
        <div class="sa-card-header">
          <h4 class="sa-card-title"><i class="fa fa-pie-chart text-info"></i> Courier Partner Share</h4>
        </div>
        <div class="sa-card-body">
          <canvas id="saPartnerChart" style="height:210px;"></canvas>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="sa-card">
        <div class="sa-card-header">
          <h4 class="sa-card-title"><i class="fa fa-globe text-primary"></i> Top Destination Countries</h4>
        </div>
        <div class="sa-card-body">
          <canvas id="saCountryChart" style="height:210px;"></canvas>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="sa-card">
        <div class="sa-card-header">
          <h4 class="sa-card-title"><i class="fa fa-database text-purple"></i> Master Data &amp; System Coverage</h4>
        </div>
        <div class="sa-card-body">
          <div class="row">
            <div class="col-xs-6"><div class="sa-master-pill"><span class="num"><?php echo number_format($master_health['rate_slabs_v2']); ?></span><span class="lbl">Rate Slabs v2</span></div></div>
            <div class="col-xs-6"><div class="sa-master-pill"><span class="num"><?php echo number_format($master_health['oda_zones']); ?></span><span class="lbl">ODA Zones</span></div></div>
            <div class="col-xs-6"><div class="sa-master-pill"><span class="num"><?php echo number_format($master_health['partner_advisories']); ?></span><span class="lbl">Advisories</span></div></div>
            <div class="col-xs-6"><div class="sa-master-pill"><span class="num"><?php echo number_format($master_health['restricted_rules']); ?></span><span class="lbl">Restricted Rules</span></div></div>
            <div class="col-xs-4"><div class="sa-master-pill"><span class="num"><?php echo $master_health['active_branches']; ?></span><span class="lbl">Branches</span></div></div>
            <div class="col-xs-4"><div class="sa-master-pill"><span class="num"><?php echo $master_health['active_franchises']; ?></span><span class="lbl">Franchises</span></div></div>
            <div class="col-xs-4"><div class="sa-master-pill"><span class="num"><?php echo number_format($master_health['domestic_pincodes']); ?></span><span class="lbl">Pincodes</span></div></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tier 6: Live Operations Feed -->
  <div class="row">
    <div class="col-md-7">
      <div class="sa-card">
        <div class="sa-card-header">
          <h4 class="sa-card-title"><i class="fa fa-bolt text-warning"></i> Latest Shipments</h4>
          <a href="<?php echo site_url('shipments'); ?>" style="font-size:12px;">Manage Shipments &rarr;</a>
        </div>
        <div class="sa-card-body" style="padding:0;">
          <table class="table table-striped table-condensed sa-table" style="margin-bottom:0;">
            <thead><tr><th>AWB / Fwd</th><th>Customer</th><th>Route / Partner</th><th class="text-right">Wt / Amt</th><th>Status</th></tr></thead>
            <tbody>
              <?php if (!empty($live_feeds['recent_shipments'])): foreach ($live_feeds['recent_shipments'] as $sh): ?>
                <tr>
                  <td>
                    <a href="<?php echo site_url('shipments/view/' . $sh->id); ?>"><strong><?php echo htmlspecialchars($sh->awb_number ?: 'DRAFT-' . $sh->id); ?></strong></a>
                    <?php if (!empty($sh->forwarding_number)): ?><br><small class="text-muted">Fwd: <?php echo htmlspecialchars($sh->forwarding_number); ?></small><?php endif; ?>
                  </td>
                  <td><?php echo htmlspecialchars($sh->customer_name ?: 'Walk-in'); ?></td>
                  <td><?php echo htmlspecialchars($sh->destination_country ?: '-'); ?><br><small class="text-muted"><?php echo htmlspecialchars($sh->partner_name ?: '-'); ?></small></td>
                  <td class="text-right"><?php echo number_format((float)$sh->chargeable_weight, 1); ?> kg<br><strong>₹<?php echo number_format((float)$sh->estimated_charges, 0); ?></strong></td>
                  <td><span class="label label-info"><?php echo htmlspecialchars($sh->status); ?></span></td>
                </tr>
              <?php endforeach; else: ?>
                <tr><td colspan="5" class="text-center text-muted">No recent shipments.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-md-5">
      <div class="sa-card">
        <div class="sa-card-header">
          <h4 class="sa-card-title"><i class="fa fa-history text-muted"></i> Recent System Audit Trail</h4>
          <a href="<?php echo site_url('reports/audit-logs'); ?>" style="font-size:12px;">Full Log &rarr;</a>
        </div>
        <div class="sa-card-body" style="padding:10px 14px; max-height:290px; overflow-y:auto;">
          <?php if (!empty($live_feeds['recent_audits'])): foreach ($live_feeds['recent_audits'] as $au): ?>
            <div style="border-bottom:1px solid #f1f5f9; padding:7px 0;">
              <div style="display:flex; justify-content:space-between; font-size:12px;">
                <strong><?php echo htmlspecialchars($au->action); ?></strong>
                <small class="text-muted"><?php echo date('d M H:i', strtotime($au->created_at)); ?></small>
              </div>
              <div style="font-size:11.5px; color:#64748b;">
                <?php echo htmlspecialchars($au->user_name ?: 'System'); ?>
                <?php if (!empty($au->details)): ?> — <?php echo htmlspecialchars(mb_strimwidth($au->details, 0, 75, '...')); ?><?php endif; ?>
              </div>
            </div>
          <?php endforeach; else: ?>
            <p class="text-muted text-center">No audit entries yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
$(function () {
  // 1. Revenue Billed vs Collected Chart
  var finCanvas = $('#saFinancialChart').get(0).getContext('2d');
  new Chart(finCanvas).Line({
    labels: <?php echo json_encode($financial_trend['months']); ?>,
    datasets: [
      {
        label: 'Billed',
        fillColor: 'rgba(37, 99, 235, 0.15)',
        strokeColor: '#2563eb',
        pointColor: '#2563eb',
        pointStrokeColor: '#fff',
        data: <?php echo json_encode($financial_trend['billed']); ?>
      },
      {
        label: 'Collected',
        fillColor: 'rgba(22, 163, 74, 0.15)',
        strokeColor: '#16a34a',
        pointColor: '#16a34a',
        pointStrokeColor: '#fff',
        data: <?php echo json_encode($financial_trend['collected']); ?>
      }
    ]
  }, { responsive: true, maintainAspectRatio: false, bezierCurve: true, pointDot: true });

  var partnerChartInst = null;
  var countryChartInst = null;

  function renderCorridorCharts(corridors) {
    var palette = ['#2563eb', '#16a34a', '#f59e0b', '#dc2626', '#7c3aed', '#0891b2', '#db2777', '#64748b'];
    var pData = [];
    (corridors.partners || []).forEach(function (p, idx) {
      pData.push({
        value: parseInt(p.count, 10) || 0,
        color: palette[idx % palette.length],
        highlight: palette[idx % palette.length],
        label: p.partner_name
      });
    });
    if (partnerChartInst && typeof partnerChartInst.destroy === 'function') partnerChartInst.destroy();
    var pCanvas = $('#saPartnerChart').get(0).getContext('2d');
    partnerChartInst = new Chart(pCanvas).Doughnut(pData, { responsive: true, maintainAspectRatio: false, percentageInnerCutout: 50 });

    var cLabels = [], cCounts = [];
    (corridors.countries || []).forEach(function (c) {
      cLabels.push(c.country_name);
      cCounts.push(parseInt(c.count, 10) || 0);
    });
    if (countryChartInst && typeof countryChartInst.destroy === 'function') countryChartInst.destroy();
    var cCanvas = $('#saCountryChart').get(0).getContext('2d');
    countryChartInst = new Chart(cCanvas).Bar({
      labels: cLabels,
      datasets: [{
        label: 'Shipments',
        fillColor: 'rgba(37, 99, 235, 0.8)',
        strokeColor: '#1d4ed8',
        data: cCounts
      }]
    }, { responsive: true, maintainAspectRatio: false, scaleBeginAtZero: true });
  }

  renderCorridorCharts(<?php echo json_encode($corridors); ?>);

  function fmtNum(n) { return Math.round(Number(n || 0)).toLocaleString('en-IN'); }

  function escHtml(s) {
    return $('<div>').text(s || '').html();
  }

  function renderLeaderboardTables(lb) {
    var bHtml = '';
    if (lb.branches && lb.branches.length) {
      lb.branches.forEach(function (br) {
        bHtml += '<tr><td><strong>' + escHtml(br.name) + '</strong> <small class="text-muted">(' + escHtml(br.branch_code) + ')</small></td>' +
                 '<td class="text-right">' + parseInt(br.shipments || 0, 10) + '</td>' +
                 '<td class="text-right">' + Number(br.weight || 0).toFixed(1) + '</td>' +
                 '<td class="text-right"><strong>₹' + fmtNum(br.revenue) + '</strong></td></tr>';
      });
    } else {
      bHtml = '<tr><td colspan="4" class="text-center text-muted">No branch activity in this period.</td></tr>';
    }
    $('#tblBranches tbody').html(bHtml);

    var fHtml = '';
    if (lb.franchises && lb.franchises.length) {
      lb.franchises.forEach(function (fr) {
        fHtml += '<tr><td><strong>' + escHtml(fr.name) + '</strong> <small class="text-muted">(' + escHtml(fr.franchise_code) + ')</small></td>' +
                 '<td class="text-right">' + parseInt(fr.shipments || 0, 10) + '</td>' +
                 '<td class="text-right">' + Number(fr.weight || 0).toFixed(1) + '</td>' +
                 '<td class="text-right"><strong>₹' + fmtNum(fr.revenue) + '</strong></td></tr>';
      });
    } else {
      fHtml = '<tr><td colspan="4" class="text-center text-muted">No franchise activity in this period.</td></tr>';
    }
    $('#tblFranchises tbody').html(fHtml);

    var cHtml = '';
    if (lb.customers && lb.customers.length) {
      lb.customers.forEach(function (cu) {
        var comp = cu.company_name ? ' <small class="text-muted">- ' + escHtml(cu.company_name) + '</small>' : '';
        var unpaid = Number(cu.unpaid || 0) > 0 ? '<span class="text-danger">₹' + fmtNum(cu.unpaid) + '</span>' : '<span class="text-success">Clear</span>';
        cHtml += '<tr><td><strong>' + escHtml(cu.name) + '</strong>' + comp + '</td>' +
                 '<td class="text-right">' + parseInt(cu.shipments || 0, 10) + '</td>' +
                 '<td class="text-right"><strong>₹' + fmtNum(cu.revenue) + '</strong></td>' +
                 '<td class="text-right">' + unpaid + '</td></tr>';
      });
    } else {
      cHtml = '<tr><td colspan="4" class="text-center text-muted">No customer bookings in this period.</td></tr>';
    }
    $('#tblCustomers tbody').html(cHtml);
  }

  function loadDashboardRange(params) {
    $.getJSON('<?php echo site_url('dashboard/super-admin-data'); ?>', params, function (res) {
      if (!res || res.status !== 'success') return;
      var k = res.kpis, p = res.pipeline;
      $('#saRangeLabel').text(k.range_label);
      $('#kpiRevenue').text('₹' + fmtNum(k.total_revenue));
      $('#kpiBookings').text(fmtNum(k.total_bookings));
      $('#kpiDrafts').text(k.draft_count + ' Drafts');
      $('#qbDrafts').text(k.draft_count + ' Drafts');
      $('#kpiWeight').html(Number(k.total_weight).toFixed(1) + ' <small style="font-size:12px;">kg</small>');
      $('#kpiAvgWeight').text(k.avg_weight + ' kg');
      $('#kpiUnpaid').text('₹' + fmtNum(k.unpaid_outstanding));
      $('#kpiWallet').text('₹' + fmtNum(k.wallet_liability));
      $('#kpiWalletReq').text(k.pending_wallet_count);
      $('#kpiWalletReqAmt').text(fmtNum(k.pending_wallet_amount));
      $('#kpiSla').text(k.sla_rate + '%');
      $('#kpiDelivered').text(k.delivered_count);

      if (k.revenue_growth !== null) {
        var cls = k.revenue_growth >= 0 ? 'sa-badge-up' : 'sa-badge-down';
        var ico = k.revenue_growth >= 0 ? 'up' : 'down';
        $('#kpiRevGrowth').html('<span class="' + cls + '"><i class="fa fa-arrow-' + ico + '"></i> ' + Math.abs(k.revenue_growth) + '%</span> vs prev');
      } else {
        $('#kpiRevGrowth').html('<span>Cumulative</span>');
      }

      if (k.booking_growth !== null) {
        var bCls = k.booking_growth >= 0 ? 'sa-badge-up' : 'sa-badge-down';
        $('#kpiBookGrowth').html('<span class="' + bCls + '">' + (k.booking_growth >= 0 ? '+' : '') + k.booking_growth + '%</span>');
      } else {
        $('#kpiBookGrowth').text('Active');
      }

      $('#fnCreated').text(p.funnel.booking_created);
      $('#fnVerify').text(p.funnel.verification_pending);
      $('#fnDispatch').text(p.funnel.ready_for_dispatch);
      $('#fnTransit').text(p.funnel.in_transit);
      $('#fnDelivered').text(p.funnel.delivered);
      $('#fnReturned').text(p.funnel.returned_cancelled);

      renderLeaderboardTables(res.leaderboard || {});
      renderCorridorCharts(res.corridors);
    });
  }

  // Preset timeframe switcher via AJAX
  $('.sa-range-btn').on('click', function () {
    var $btn = $(this);
    var range = $btn.data('range');
    $('.sa-range-btn').removeClass('active');
    $btn.addClass('active');
    $('#saApplyCustomRange').removeClass('btn-warning').addClass('btn-default');
    loadDashboardRange({ range: range });
  });

  // Custom date range Apply via AJAX
  $('#saApplyCustomRange').on('click', function () {
    var fromDate = $('#saFromDate').val();
    var toDate = $('#saToDate').val();
    if (!fromDate || !toDate) {
      alert('Please select both From Date and To Date.');
      return;
    }
    $('.sa-range-btn').removeClass('active');
    $(this).removeClass('btn-default').addClass('btn-warning');
    loadDashboardRange({ range: 'custom', from_date: fromDate, to_date: toDate });
  });
});
</script>
