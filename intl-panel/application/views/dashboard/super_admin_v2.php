<style>
  .v2-wrap { padding-bottom: 24px; }
  .v2-hero {
    background: linear-gradient(135deg, #0f172a 0%, #312e81 55%, #4338ca 100%);
    border-radius: 10px;
    padding: 18px 22px;
    color: #fff;
    margin-bottom: 18px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.2);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
  }
  .v2-hero h3 { margin: 0 0 4px 0; font-weight: 700; font-size: 20px; }
  .v2-hero p { margin: 0; font-size: 12.5px; color: rgba(255,255,255,0.82); }
  .v2-range-group .btn {
    background: rgba(255,255,255,0.12);
    color: #e2e8f0;
    border: 1px solid rgba(255,255,255,0.2);
    font-size: 12px;
    font-weight: 600;
    padding: 6px 11px;
  }
  .v2-range-group .btn:hover,
  .v2-range-group .btn.active { background: #facc15; color: #0f172a; border-color: #facc15; }
  .v2-kpi {
    background: #fff;
    border-radius: 10px;
    padding: 14px 15px;
    margin-bottom: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 3px 10px rgba(15,23,42,0.04);
    border-top: 4px solid var(--accent, #4338ca);
  }
  .v2-kpi-lbl { font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; }
  .v2-kpi-val { font-size: 21px; font-weight: 800; color: #0f172a; margin: 5px 0 3px 0; }
  .v2-kpi-sub { font-size: 11.5px; color: #64748b; }
  .v2-card {
    background: #fff;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 3px 10px rgba(15,23,42,0.04);
    margin-bottom: 18px;
  }
  .v2-card-hdr {
    padding: 12px 16px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .v2-card-title { margin: 0; font-size: 14px; font-weight: 700; color: #0f172a; }
  .v2-card-body { padding: 14px 16px; }
  .v2-stat-pill {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 10px 12px;
    margin-bottom: 10px;
  }
  .v2-stat-pill .num { font-size: 17px; font-weight: 800; color: #0f172a; display: block; }
  .v2-stat-pill .lbl { font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase; }
  .v2-table th { font-size: 11px; text-transform: uppercase; color: #64748b; border-top: none !important; }
  .v2-table td { font-size: 12.5px; vertical-align: middle !important; }
</style>

<div class="v2-wrap">
  <!-- Command Header -->
  <div class="v2-hero">
    <div>
      <h3><i class="fa fa-diamond" style="color:#facc15; margin-right:8px;"></i> Executive Intelligence Dashboard v2 <span class="label label-warning" style="font-size:10px; vertical-align:middle; margin-left:6px;">HIDDEN DATA &amp; LEAKAGE</span></h3>
      <p>Deep audit of revenue leakage, volumetric/rounding yield, invoice aging, customs compliance &amp; master coverage gaps. Period: <strong id="v2RangeLabel"><?php echo htmlspecialchars($leakage['range_label']); ?></strong></p>
    </div>
    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
      <div class="btn-group v2-range-group" role="group">
        <?php
          $ranges = array('today' => 'Today', '7d' => '7 Days', 'month' => 'This Month', '6m' => '6 Months', 'all' => 'All Time');
          foreach ($ranges as $rk => $rl):
        ?>
          <button type="button" class="btn v2-range-btn <?php echo ($active_range === $rk) ? 'active' : ''; ?>" data-range="<?php echo $rk; ?>"><?php echo $rl; ?></button>
        <?php endforeach; ?>
      </div>
      <div style="display:flex; align-items:center; gap:4px; background:rgba(255,255,255,0.12); padding:3px 6px; border-radius:6px; border:1px solid rgba(255,255,255,0.2);">
        <input type="date" id="v2FromDate" value="<?php echo htmlspecialchars($from_date); ?>" style="background:transparent; border:none; color:#fff; font-size:12px; width:112px; outline:none;">
        <span style="color:#cbd5e1; font-size:11px;">to</span>
        <input type="date" id="v2ToDate" value="<?php echo htmlspecialchars($to_date); ?>" style="background:transparent; border:none; color:#fff; font-size:12px; width:112px; outline:none;">
        <button type="button" id="v2ApplyCustom" class="btn btn-xs <?php echo ($active_range === 'custom') ? 'btn-warning' : 'btn-default'; ?>" style="font-weight:700; padding:3px 8px;">Apply</button>
      </div>
      <a href="<?php echo site_url('dashboard/super-admin'); ?>" class="btn btn-default btn-sm" style="font-weight:600;"><i class="fa fa-compass"></i> v1</a>
      <button type="button" class="btn btn-warning btn-sm" onclick="openRateCalculatorModal(event);" style="font-weight:700;"><i class="fa fa-calculator"></i> Rates</button>
    </div>
  </div>

  <!-- Row 1: Hidden Leakage & Risk Strip -->
  <div class="row">
    <div class="col-md-2 col-sm-4 col-xs-6">
      <div class="v2-kpi" style="--accent:#dc2626;">
        <div class="v2-kpi-lbl">Unbilled Shipments</div>
        <div class="v2-kpi-val" id="v2UnbilledAmt">₹<?php echo number_format($leakage['unbilled_amount'], 0); ?></div>
        <div class="v2-kpi-sub"><strong id="v2UnbilledCnt"><?php echo $leakage['unbilled_count']; ?></strong> active without invoice</div>
      </div>
    </div>
    <div class="col-md-2 col-sm-4 col-xs-6">
      <div class="v2-kpi" style="--accent:#ea580c;">
        <div class="v2-kpi-lbl">30+ Days Overdue</div>
        <div class="v2-kpi-val" id="v2OverdueAmt">₹<?php echo number_format($leakage['aging']->b_30_plus ?? 0, 0); ?></div>
        <div class="v2-kpi-sub"><strong id="v2OverdueCnt"><?php echo (int)($leakage['aging']->cnt_30_plus ?? 0); ?></strong> unpaid &gt; 30d</div>
      </div>
    </div>
    <div class="col-md-2 col-sm-4 col-xs-6">
      <div class="v2-kpi" style="--accent:#b91c1c;">
        <div class="v2-kpi-lbl">Credit Breaches</div>
        <div class="v2-kpi-val" id="v2CreditBreachCnt"><?php echo count($leakage['credit_breaches']); ?></div>
        <div class="v2-kpi-sub">Customers over credit limit</div>
      </div>
    </div>
    <div class="col-md-2 col-sm-4 col-xs-6">
      <div class="v2-kpi" style="--accent:#d97706;">
        <div class="v2-kpi-lbl">Missing HS Codes</div>
        <div class="v2-kpi-val" id="v2MissingHsCnt"><?php echo $compliance['missing_hs_shipments']; ?></div>
        <div class="v2-kpi-sub">On customs-required routes</div>
      </div>
    </div>
    <div class="col-md-2 col-sm-4 col-xs-6">
      <div class="v2-kpi" style="--accent:#7c3aed;">
        <div class="v2-kpi-lbl">Failed Alerts</div>
        <div class="v2-kpi-val" id="v2FailedNotifCnt"><?php echo $compliance['failed_notif_cnt']; ?></div>
        <div class="v2-kpi-sub">Email / SMS / WhatsApp</div>
      </div>
    </div>
    <div class="col-md-2 col-sm-4 col-xs-6">
      <div class="v2-kpi" style="--accent:#0284c7;">
        <div class="v2-kpi-lbl">Stale Drafts (&gt;24h)</div>
        <div class="v2-kpi-val" id="v2Draft24h"><?php echo (int)($leakage['drafts']->drafts_24h ?? 0); ?></div>
        <div class="v2-kpi-sub">₹<?php echo number_format($leakage['drafts']->total_draft_amt ?? 0, 0); ?> total draft value</div>
      </div>
    </div>
  </div>

  <!-- Row 2: Weight Uplift, Yield & Charge Composition -->
  <div class="row">
    <div class="col-md-4">
      <div class="v2-card">
        <div class="v2-card-hdr">
          <h4 class="v2-card-title"><i class="fa fa-balance-scale text-primary"></i> Weight &amp; Rounding Uplift</h4>
          <span class="label label-primary">Margin Lens</span>
        </div>
        <div class="v2-card-body">
          <?php $ws = $yield['weight_summary']; $bs = $yield['box_stats']; ?>
          <div class="row">
            <div class="col-xs-6"><div class="v2-stat-pill"><span class="num" id="v2DeadKg"><?php echo number_format($ws->dead_kg ?? 0, 1); ?> kg</span><span class="lbl">Dead / Scale Wt</span></div></div>
            <div class="col-xs-6"><div class="v2-stat-pill"><span class="num" id="v2ChgKg"><?php echo number_format($ws->chg_kg ?? 0, 1); ?> kg</span><span class="lbl">Billed Chargeable</span></div></div>
            <div class="col-xs-6"><div class="v2-stat-pill" style="background:#eff6ff; border-color:#bfdbfe;"><span class="num text-primary" id="v2VolUplift">+<?php echo number_format($ws->vol_uplift_kg ?? 0, 1); ?> kg</span><span class="lbl">Volumetric Gain</span></div></div>
            <div class="col-xs-6"><div class="v2-stat-pill" style="background:#ecfdf5; border-color:#a7f3d0;"><span class="num text-success" id="v2RoundUplift">+<?php echo number_format($ws->rounding_uplift_kg ?? 0, 1); ?> kg</span><span class="lbl">Per-Box Rounding</span></div></div>
            <div class="col-xs-6"><div class="v2-stat-pill"><span class="num" id="v2MultiBox"><?php echo (int)($bs->multi_box_shpt ?? 0); ?></span><span class="lbl">Multi-Box Shpts</span></div></div>
            <div class="col-xs-6"><div class="v2-stat-pill"><span class="num" id="v2VerifTat"><?php echo number_format($compliance['verif_avg_hours'], 1); ?> hrs</span><span class="lbl">Avg Verif. TAT</span></div></div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="v2-card">
        <div class="v2-card-hdr">
          <h4 class="v2-card-title"><i class="fa fa-bar-chart text-success"></i> Partner Yield (₹ / kg)</h4>
        </div>
        <div class="v2-card-body">
          <canvas id="v2YieldChart" style="height:245px;"></canvas>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="v2-card">
        <div class="v2-card-hdr">
          <h4 class="v2-card-title"><i class="fa fa-pie-chart text-warning"></i> Billing Charge Composition</h4>
        </div>
        <div class="v2-card-body">
          <canvas id="v2ChargeChart" style="height:245px;"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Row 3: Invoice Aging, Payment Mix & Customer/Domestic Pulse -->
  <div class="row">
    <div class="col-md-4">
      <div class="v2-card">
        <div class="v2-card-hdr">
          <h4 class="v2-card-title"><i class="fa fa-hourglass-half text-danger"></i> Unpaid Invoice Aging</h4>
        </div>
        <div class="v2-card-body">
          <?php $ag = $leakage['aging']; ?>
          <div class="v2-stat-pill" style="display:flex; justify-content:space-between;"><span>0 – 7 Days</span><strong>₹<?php echo number_format($ag->b_0_7 ?? 0, 0); ?></strong></div>
          <div class="v2-stat-pill" style="display:flex; justify-content:space-between;"><span>8 – 15 Days</span><strong>₹<?php echo number_format($ag->b_8_15 ?? 0, 0); ?></strong></div>
          <div class="v2-stat-pill" style="display:flex; justify-content:space-between; background:#fffbeb;"><span>16 – 30 Days</span><strong class="text-warning">₹<?php echo number_format($ag->b_16_30 ?? 0, 0); ?></strong></div>
          <div class="v2-stat-pill" style="display:flex; justify-content:space-between; background:#fef2f2; margin-bottom:0;"><span>30+ Days Overdue</span><strong class="text-danger">₹<?php echo number_format($ag->b_30_plus ?? 0, 0); ?></strong></div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="v2-card">
        <div class="v2-card-hdr">
          <h4 class="v2-card-title"><i class="fa fa-credit-card text-info"></i> Payment Mode Mix</h4>
        </div>
        <div class="v2-card-body">
          <canvas id="v2PaymentChart" style="height:205px;"></canvas>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="v2-card">
        <div class="v2-card-hdr">
          <h4 class="v2-card-title"><i class="fa fa-heartbeat text-purple"></i> Customer &amp; Domestic Pulse</h4>
        </div>
        <div class="v2-card-body">
          <div class="row">
            <div class="col-xs-6"><div class="v2-stat-pill"><span class="num text-warning"><?php echo $compliance['dormant_customers']; ?></span><span class="lbl">Dormant (30d+)</span></div></div>
            <div class="col-xs-6"><div class="v2-stat-pill"><span class="num text-danger"><?php echo $compliance['unverified_kyc_cust']; ?></span><span class="lbl">No Approved KYC</span></div></div>
            <div class="col-xs-6"><div class="v2-stat-pill"><span class="num"><?php echo number_format($network['domestic']['total_pincodes']); ?></span><span class="lbl">Dom. Pincodes (<?php echo number_format($network['domestic']['metro_pincodes']); ?> Metro)</span></div></div>
            <div class="col-xs-6"><div class="v2-stat-pill"><span class="num"><?php echo number_format($network['domestic']['active_rates']); ?> / <?php echo (int)$network['domestic']['categories']; ?></span><span class="lbl">Dom. Rates / Cats</span></div></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Row 4: Tabbed Hidden-Data Deep-Dive Tables -->
  <div class="v2-card">
    <div class="v2-card-hdr">
      <h4 class="v2-card-title"><i class="fa fa-search-plus text-primary"></i> Actionable Deep-Dive Audits</h4>
    </div>
    <div class="v2-card-body" style="padding:0;">
      <ul class="nav nav-tabs" style="padding:8px 14px 0 14px; background:#f8fafc;">
        <li class="active"><a href="#v2TabUnbilled" data-toggle="tab">Unbilled Shipments <span class="badge bg-red"><?php echo $leakage['unbilled_count']; ?></span></a></li>
        <li><a href="#v2TabCredit" data-toggle="tab">Credit Breaches <span class="badge bg-red"><?php echo count($leakage['credit_breaches']); ?></span></a></li>
        <li><a href="#v2TabHs" data-toggle="tab">Missing HS Codes <span class="badge bg-yellow"><?php echo $compliance['missing_hs_shipments']; ?></span></a></li>
        <li><a href="#v2TabGaps" data-toggle="tab">Corridor Coverage Gaps <span class="badge bg-aqua"><?php echo count($network['corridor_gaps']); ?></span></a></li>
        <li><a href="#v2TabNotif" data-toggle="tab">Failed Notifications <span class="badge bg-purple"><?php echo $compliance['failed_notif_cnt']; ?></span></a></li>
        <li><a href="#v2TabFranchise" data-toggle="tab">Franchise Deposit &amp; Share</a></li>
      </ul>
      <div class="tab-content" style="padding:12px 16px;">
        <div class="tab-pane active" id="v2TabUnbilled">
          <table class="table table-condensed table-striped v2-table" id="v2TblUnbilled">
            <thead><tr><th>AWB</th><th>Date</th><th>Customer</th><th>Destination</th><th>Status</th><th class="text-right">Unbilled Value</th></tr></thead>
            <tbody>
              <?php if (!empty($leakage['unbilled_list'])): foreach ($leakage['unbilled_list'] as $u): ?>
                <tr>
                  <td><a href="<?php echo site_url('shipments/view/' . $u->id); ?>"><strong><?php echo htmlspecialchars($u->awb_number ?: 'ID-' . $u->id); ?></strong></a></td>
                  <td><?php echo htmlspecialchars($u->booking_date); ?></td>
                  <td><?php echo htmlspecialchars($u->customer_name ?: '-'); ?></td>
                  <td><?php echo htmlspecialchars($u->country_name ?: '-'); ?></td>
                  <td><span class="label label-info"><?php echo htmlspecialchars($u->status); ?></span></td>
                  <td class="text-right text-danger"><strong>₹<?php echo number_format((float)$u->estimated_charges, 2); ?></strong></td>
                </tr>
              <?php endforeach; else: ?>
                <tr><td colspan="6" class="text-center text-success">No unbilled active shipments found.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="tab-pane" id="v2TabCredit">
          <table class="table table-condensed table-striped v2-table">
            <thead><tr><th>Customer</th><th class="text-right">Credit Limit</th><th class="text-right">Unpaid Due</th><th class="text-right">Over Limit By</th></tr></thead>
            <tbody>
              <?php if (!empty($leakage['credit_breaches'])): foreach ($leakage['credit_breaches'] as $cb): ?>
                <tr>
                  <td><strong><?php echo htmlspecialchars($cb->name); ?></strong> <?php if ($cb->company_name): ?><small class="text-muted">(<?php echo htmlspecialchars($cb->company_name); ?>)</small><?php endif; ?></td>
                  <td class="text-right">₹<?php echo number_format((float)$cb->credit_limit, 0); ?></td>
                  <td class="text-right text-danger"><strong>₹<?php echo number_format((float)$cb->unpaid_due, 0); ?></strong></td>
                  <td class="text-right"><span class="label label-danger">+₹<?php echo number_format((float)$cb->unpaid_due - (float)$cb->credit_limit, 0); ?></span></td>
                </tr>
              <?php endforeach; else: ?>
                <tr><td colspan="4" class="text-center text-success">No customers exceeding credit limits.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="tab-pane" id="v2TabHs">
          <table class="table table-condensed table-striped v2-table">
            <thead><tr><th>AWB</th><th>Date</th><th>Destination (Customs Req.)</th><th class="text-right">Items Missing HS Code</th></tr></thead>
            <tbody>
              <?php if (!empty($compliance['missing_hs_list'])): foreach ($compliance['missing_hs_list'] as $hs): ?>
                <tr>
                  <td><a href="<?php echo site_url('shipments/edit/' . $hs->id); ?>"><strong><?php echo htmlspecialchars($hs->awb_number ?: 'ID-' . $hs->id); ?></strong></a></td>
                  <td><?php echo htmlspecialchars($hs->booking_date); ?></td>
                  <td><?php echo htmlspecialchars($hs->country_name); ?></td>
                  <td class="text-right"><span class="label label-warning"><?php echo (int)$hs->missing_items; ?> items</span></td>
                </tr>
              <?php endforeach; else: ?>
                <tr><td colspan="4" class="text-center text-success">All customs-required shipment items have HS codes.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="tab-pane" id="v2TabGaps">
          <table class="table table-condensed table-striped v2-table">
            <thead><tr><th>Active Country (Has Rates)</th><th class="text-right">Rate Slabs</th><th class="text-center">Advisories</th><th class="text-center">ODA Rules</th><th class="text-center">Restricted Rules</th></tr></thead>
            <tbody>
              <?php if (!empty($network['corridor_gaps'])): foreach ($network['corridor_gaps'] as $cg): ?>
                <tr>
                  <td><strong><?php echo htmlspecialchars($cg->country_name); ?></strong> <small class="text-muted">(<?php echo htmlspecialchars($cg->country_code); ?>)</small></td>
                  <td class="text-right"><?php echo (int)$cg->rate_slabs; ?></td>
                  <td class="text-center"><?php echo ((int)$cg->adv_cnt > 0) ? '<span class="label label-success">'.$cg->adv_cnt.'</span>' : '<span class="label label-danger">Missing</span>'; ?></td>
                  <td class="text-center"><?php echo ((int)$cg->oda_cnt > 0) ? '<span class="label label-success">'.$cg->oda_cnt.'</span>' : '<span class="label label-warning">Missing</span>'; ?></td>
                  <td class="text-center"><?php echo ((int)$cg->rest_cnt > 0) ? '<span class="label label-success">'.$cg->rest_cnt.'</span>' : '<span class="label label-warning">Missing</span>'; ?></td>
                </tr>
              <?php endforeach; else: ?>
                <tr><td colspan="5" class="text-center text-success">All active rate corridors have advisories, ODA, and restricted rules configured.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="tab-pane" id="v2TabNotif">
          <table class="table table-condensed table-striped v2-table">
            <thead><tr><th>Channel</th><th>Recipient</th><th>Subject</th><th>Date</th></tr></thead>
            <tbody>
              <?php if (!empty($compliance['failed_notifs'])): foreach ($compliance['failed_notifs'] as $fn): ?>
                <tr>
                  <td><span class="label label-danger"><?php echo htmlspecialchars($fn->type); ?></span></td>
                  <td><?php echo htmlspecialchars($fn->recipient_contact); ?></td>
                  <td><?php echo htmlspecialchars($fn->subject ?: '-'); ?></td>
                  <td><?php echo date('d M Y H:i', strtotime($fn->created_at)); ?></td>
                </tr>
              <?php endforeach; else: ?>
                <tr><td colspan="4" class="text-center text-success">No failed notifications logged.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="tab-pane" id="v2TabFranchise">
          <table class="table table-condensed table-striped v2-table">
            <thead><tr><th>Franchise</th><th class="text-right">Deposit</th><th class="text-right">Rev Share / Comm</th><th class="text-right">Shipments</th><th class="text-right">Total Billed</th></tr></thead>
            <tbody>
              <?php if (!empty($network['franchises'])): foreach ($network['franchises'] as $fr): ?>
                <tr>
                  <td><strong><?php echo htmlspecialchars($fr->name); ?></strong> <small class="text-muted">(<?php echo htmlspecialchars($fr->franchise_code); ?>)</small></td>
                  <td class="text-right">₹<?php echo number_format((float)$fr->deposit_amount, 0); ?></td>
                  <td class="text-right"><?php echo number_format((float)$fr->revenue_sharing_percentage, 1); ?>% / <?php echo number_format((float)$fr->commission_percentage, 1); ?>%</td>
                  <td class="text-right"><?php echo (int)$fr->total_shpt; ?></td>
                  <td class="text-right"><strong>₹<?php echo number_format((float)$fr->total_rev, 0); ?></strong></td>
                </tr>
              <?php endforeach; else: ?>
                <tr><td colspan="5" class="text-center text-muted">No active franchises found.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
$(function () {
  var yieldChartInst = null, chargeChartInst = null, payChartInst = null;
  var palette = ['#4338ca', '#16a34a', '#f59e0b', '#dc2626', '#0891b2', '#7c3aed', '#db2777', '#64748b'];

  function renderV2Charts(yieldData, paymentMix) {
    var pyLabels = [], pyVals = [];
    (yieldData.partner_yield || []).forEach(function (r) {
      pyLabels.push(r.partner_name);
      pyVals.push(parseFloat(r.yield_per_kg || 0));
    });
    if (yieldChartInst && typeof yieldChartInst.destroy === 'function') yieldChartInst.destroy();
    yieldChartInst = new Chart($('#v2YieldChart').get(0).getContext('2d')).Bar({
      labels: pyLabels,
      datasets: [{ label: 'Rs/kg', fillColor: 'rgba(67,56,202,0.8)', strokeColor: '#3730a3', data: pyVals }]
    }, { responsive: true, maintainAspectRatio: false, scaleBeginAtZero: true });

    var cbData = [];
    (yieldData.charge_breakup || []).forEach(function (c, i) {
      cbData.push({ value: parseFloat(c.total_amt || 0), color: palette[i % palette.length], highlight: palette[i % palette.length], label: c.charge_name });
    });
    if (chargeChartInst && typeof chargeChartInst.destroy === 'function') chargeChartInst.destroy();
    chargeChartInst = new Chart($('#v2ChargeChart').get(0).getContext('2d')).Doughnut(cbData, { responsive: true, maintainAspectRatio: false, percentageInnerCutout: 50 });

    var pmData = [];
    (paymentMix || []).forEach(function (p, i) {
      pmData.push({ value: parseFloat(p.total_amt || 0), color: palette[i % palette.length], highlight: palette[i % palette.length], label: p.payment_mode });
    });
    if (payChartInst && typeof payChartInst.destroy === 'function') payChartInst.destroy();
    payChartInst = new Chart($('#v2PaymentChart').get(0).getContext('2d')).Doughnut(pmData, { responsive: true, maintainAspectRatio: false, percentageInnerCutout: 50 });
  }

  renderV2Charts(<?php echo json_encode($yield); ?>, <?php echo json_encode($payment_mix); ?>);

  function fmtN(n) { return Math.round(Number(n || 0)).toLocaleString('en-IN'); }

  function loadV2Range(params) {
    $.getJSON('<?php echo site_url('dashboard/super-admin-v2-data'); ?>', params, function (res) {
      if (!res || res.status !== 'success') return;
      var l = res.leakage, y = res.yield, c = res.compliance;
      $('#v2RangeLabel').text(l.range_label);
      $('#v2UnbilledAmt').text('₹' + fmtN(l.unbilled_amount));
      $('#v2UnbilledCnt').text(l.unbilled_count);
      $('#v2CreditBreachCnt').text((l.credit_breaches || []).length);
      $('#v2MissingHsCnt').text(c.missing_hs_shipments);
      $('#v2FailedNotifCnt').text(c.failed_notif_cnt);
      $('#v2Draft24h').text((l.drafts && l.drafts.drafts_24h) ? l.drafts.drafts_24h : 0);

      var ws = y.weight_summary || {}, bs = y.box_stats || {};
      $('#v2DeadKg').text(Number(ws.dead_kg || 0).toFixed(1) + ' kg');
      $('#v2ChgKg').text(Number(ws.chg_kg || 0).toFixed(1) + ' kg');
      $('#v2VolUplift').text('+' + Number(ws.vol_uplift_kg || 0).toFixed(1) + ' kg');
      $('#v2RoundUplift').text('+' + Number(ws.rounding_uplift_kg || 0).toFixed(1) + ' kg');
      $('#v2MultiBox').text(bs.multi_box_shpt || 0);
      $('#v2VerifTat').text(Number(c.verif_avg_hours || 0).toFixed(1) + ' hrs');

      renderV2Charts(y, res.payment_mix);
    });
  }

  $('.v2-range-btn').on('click', function () {
    $('.v2-range-btn').removeClass('active');
    $(this).addClass('active');
    $('#v2ApplyCustom').removeClass('btn-warning').addClass('btn-default');
    loadV2Range({ range: $(this).data('range') });
  });

  $('#v2ApplyCustom').on('click', function () {
    var f = $('#v2FromDate').val(), t = $('#v2ToDate').val();
    if (!f || !t) { alert('Select both From and To dates.'); return; }
    $('.v2-range-btn').removeClass('active');
    $(this).removeClass('btn-default').addClass('btn-warning');
    loadV2Range({ range: 'custom', from_date: f, to_date: t });
  });
});
</script>
