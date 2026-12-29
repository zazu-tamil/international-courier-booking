<!-- ============================================================== -->
<!-- INTERNATIONAL RATE CALCULATOR MODAL -->
<!-- ============================================================== -->
<style>
  #rateCalculatorModal {
    z-index: 1060 !important;
  }
  .modal-backdrop {
    z-index: 1040 !important;
  }
  /* ODA Suggestions Dropdown */
  .oda-suggestions-menu {
    position: absolute;
    top: 100%;
    left: 4px;
    right: 4px;
    z-index: 1075;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    max-height: 250px;
    overflow-y: auto;
    margin-top: 2px;
    display: none;
  }
  .oda-sugg-header {
    padding: 6px 10px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    font-size: 10px;
    font-weight: 700;
    color: #475569;
    text-transform: uppercase;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .oda-sugg-item {
    padding: 8px 10px;
    border-bottom: 1px solid #f1f5f9;
    cursor: pointer;
    transition: background 0.15s ease-in-out;
  }
  .oda-sugg-item:last-child {
    border-bottom: none;
  }
  .oda-sugg-item:hover, .oda-sugg-item.active {
    background-color: #eff6ff !important;
  }
</style>
<div class="modal fade" id="rateCalculatorModal" tabindex="-1" role="dialog" aria-labelledby="rateCalcModalTitle" data-keyboard="false">
  <div class="modal-dialog modal-lg" role="document" style="width: 95%; max-width: 1080px;">
    <div class="modal-content" style="border-radius: 10px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.25); border: none;">
      
      <!-- Modal Header -->
      <div class="modal-header" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: #fff; padding: 18px 25px; border-bottom: none;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.85; font-size: 26px; text-shadow: none;">
          <span aria-hidden="true">&times;</span>
        </button>
        <div style="display: flex; align-items: center; gap: 12px;">
          <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 22px; color: #ffeb3b;">
            <i class="fa fa-calculator"></i>
          </div>
          <div>
            <h4 class="modal-title" id="rateCalcModalTitle" style="font-weight: 700; font-size: 18px; margin: 0; color: #fff;">
              International Shipping Rate Calculator
            </h4>
            <p style="margin: 3px 0 0 0; font-size: 12px; color: rgba(255,255,255,0.85);">
              Live door-to-door carrier comparison, volumetric weight calculator &amp; ODA surcharge detection.
            </p>
          </div>
        </div>
      </div>

      <!-- Modal Body -->
      <div class="modal-body" style="padding: 25px; background-color: #f8fafc;">
        <div class="row">
          
          <!-- LEFT COLUMN: SHIPMENT SPECIFICATIONS -->
          <div class="col-md-5 col-sm-12">
            <div class="panel panel-default" style="border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.03); margin-bottom: 0;">
              <div class="panel-heading" style="background: #ffffff; border-bottom: 1px solid #e2e8f0; font-weight: 700; font-size: 13px; color: #334155;">
                <i class="fa fa-sliders text-primary"></i> 1. Shipment Parameters
              </div>
              <div class="panel-body" style="padding: 20px;">
                <form id="calcRateForm" onsubmit="event.preventDefault(); runRateCalculation();">
                  
                  <!-- Destination Country -->
                  <div class="form-group">
                    <label style="font-weight: 600; font-size: 12px; color: #475569; text-transform: uppercase;">
                      Destination Country <span class="text-danger">*</span>
                    </label>
                    <select id="calc_dest_country" class="form-control select2" style="width: 100%;" required>
                      <option value="">-- Select Destination Country --</option>
                      <?php if (!empty($countries)): ?>
                        <?php foreach ($countries as $c): ?>
                          <option value="<?php echo $c->id; ?>"
                                  data-restricted="<?php echo htmlspecialchars($c->restricted_items ?? ''); ?>"
                                  data-customs="<?php echo !empty($c->customs_required) ? 1 : 0; ?>">
                            <?php echo htmlspecialchars($c->country_name); ?> (<?php echo $c->country_code; ?>)
                          </option>
                        <?php endforeach; ?>
                      <?php endif; ?>
                    </select>
                  </div>

                  <!-- Shipment Type -->
                  <div class="form-group">
                    <label style="font-weight: 600; font-size: 12px; color: #475569; text-transform: uppercase;">
                      Shipment Nature <span class="text-danger">*</span>
                    </label>
                    <select id="calc_shipment_type" class="form-control input-sm" required>
                      <option value="Documents (Paper / Files)">Documents (Paper / Files)</option>
                      <option value="Non-Documents (Commercial Goods / Parcels)">Non-Documents (Commercial Goods / Parcels)</option>
                      <option value="Non Documents ( Non Commercial Goods )" selected>Non Documents ( Non Commercial Goods )</option>
                    </select>
                  </div>

                  <!-- Weight Section -->
                  <div class="well well-sm" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 12px; margin-bottom: 15px;">
                    <label style="font-weight: 600; font-size: 12px; color: #1e293b; margin-bottom: 6px; display: block;">
                      <i class="fa fa-balance-scale text-primary"></i> Dead Weight &amp; Dimensions
                    </label>
                    
                    <div class="form-group" style="margin-bottom: 10px;">
                      <label style="font-size: 11px; color: #64748b; font-weight: 600;">Actual / Scale Weight (KG) <span class="text-danger">*</span></label>
                      <div class="input-group">
                        <input type="number" step="0.05" min="0.05" id="calc_actual_weight" class="form-control input-sm" placeholder="e.g. 0.500" value="0.500" required oninput="updateChargeableWeightLive()">
                        <span class="input-group-addon" style="font-weight: 600; font-size: 11px; background: #f1f5f9;">KG</span>
                      </div>
                      
                      <!-- Quick presets -->
                      <div style="display: flex; gap: 5px; margin-top: 5px; flex-wrap: wrap;">
                        <button type="button" class="btn btn-xs btn-default" onclick="setWeightPreset(0.5)">0.5 kg</button>
                        <button type="button" class="btn btn-xs btn-default" onclick="setWeightPreset(1.0)">1.0 kg</button>
                        <button type="button" class="btn btn-xs btn-default" onclick="setWeightPreset(2.0)">2.0 kg</button>
                        <button type="button" class="btn btn-xs btn-default" onclick="setWeightPreset(5.0)">5.0 kg</button>
                        <button type="button" class="btn btn-xs btn-default" onclick="setWeightPreset(10.0)">10.0 kg</button>
                      </div>
                    </div>

                    <!-- Volumetric toggle -->
                    <div style="border-top: 1px dashed #e2e8f0; padding-top: 10px; margin-top: 10px;">
                      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <span style="font-size: 11px; font-weight: 600; color: #475569;">
                          <i class="fa fa-arrows-alt text-muted"></i> Package Box Dimensions (cm)
                        </span>
                        <small class="text-muted" style="font-size: 10px;">Formula: (L×W×H)/5000</small>
                      </div>
                      <div class="row" style="margin: 0 -4px;">
                        <div class="col-xs-4" style="padding: 0 4px;">
                          <input type="number" step="0.1" min="0" id="calc_length" class="form-control input-sm text-center" placeholder="L (cm)" oninput="updateChargeableWeightLive()">
                        </div>
                        <div class="col-xs-4" style="padding: 0 4px;">
                          <input type="number" step="0.1" min="0" id="calc_width" class="form-control input-sm text-center" placeholder="W (cm)" oninput="updateChargeableWeightLive()">
                        </div>
                        <div class="col-xs-4" style="padding: 0 4px;">
                          <input type="number" step="0.1" min="0" id="calc_height" class="form-control input-sm text-center" placeholder="H (cm)" oninput="updateChargeableWeightLive()">
                        </div>
                      </div>
                    </div>

                    <!-- Chargeable Weight Live Badge -->
                    <div id="live_chargeable_box" style="margin-top: 10px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 5px; padding: 6px 10px; display: flex; justify-content: space-between; align-items: center;">
                      <span style="font-size: 11px; font-weight: 600; color: #1e40af;">Chargeable Weight:</span>
                      <span id="live_chargeable_display" style="font-size: 13px; font-weight: 700; color: #1d4ed8;">0.500 KG</span>
                    </div>
                    <!-- Live Box Allowance Warning & Multi-Box Individual Weight Entry -->
                    <div id="live_box_allowance_alert" style="display: none; margin-top: 6px; background: #fef2f2; border: 1px solid #fca5a5; border-left: 4px solid #dc2626; border-radius: 4px; padding: 8px 10px; font-size: 11px; color: #991b1b;">
                      <div style="font-weight: 700; margin-bottom: 2px;"><i class="fa fa-cubes"></i> Multiple Box Shipment</div>
                      <span id="live_box_allowance_text"></span>
                    </div>
                    <div id="calc_multi_box_section" style="display: none; margin-top: 8px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 5px; padding: 8px 10px;">
                      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                        <span style="font-size:11px; font-weight:700; color:#92400e;">Individual Box Weights (kg)</span>
                        <button type="button" id="btnAddCalcBox" class="btn btn-xs btn-warning" style="font-weight:600;"><i class="fa fa-plus"></i> Add Box</button>
                      </div>
                      <div id="calc_box_weights_list"></div>
                      <div style="font-size:10.5px; color:#78350f; margin-top:4px; display:flex; justify-content:space-between;">
                        <span>Max/Box: <strong id="calc_box_limit_lbl">-</strong> kg</span>
                        <span>Boxes Total: <strong id="calc_boxes_sum_lbl">0.000</strong> kg</span>
                      </div>
                    </div>
                  </div>

                  <!-- Optional Filters: Partner, Service Type & Transit Mode -->
                  <div class="row">
                    <div class="col-sm-12 form-group" style="margin-bottom: 8px;">
                      <label style="font-weight: 600; font-size: 11px; color: #475569; text-transform: uppercase;">Courier Partner</label>
                      <select id="calc_partner" class="form-control input-sm">
                        <option value="0">All Carriers (Compare)</option>
                        <?php if (!empty($courier_partners)): ?>
                          <?php foreach ($courier_partners as $p): ?>
                            <option value="<?php echo $p->id; ?>"
                                    data-shrt_code="<?php echo !empty($p->shrt_code) ? 1 : 0; ?>"
                                    data-zone="<?php echo !empty($p->zone) ? 1 : 0; ?>"
                                    data-postal_code="<?php echo !empty($p->postal_code) ? 1 : 0; ?>"
                                    data-state="<?php echo !empty($p->state) ? 1 : 0; ?>"
                                    data-city="<?php echo !empty($p->city) ? 1 : 0; ?>">
                              <?php echo htmlspecialchars($p->partner_name); ?>
                            </option>
                          <?php endforeach; ?>
                        <?php endif; ?>
                      </select>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-sm-6 col-xs-6 form-group">
                      <label style="font-weight: 600; font-size: 11px; color: #475569; text-transform: uppercase;">Service Type</label>
                      <select id="calc_service" class="form-control input-sm">
                        <option value="All">All Services</option>
                        <?php if (!empty($service_types)): ?>
                          <?php foreach ($service_types as $st): ?>
                            <option value="<?php echo htmlspecialchars($st->service_name); ?>"><?php echo htmlspecialchars($st->service_name); ?></option>
                          <?php endforeach; ?>
                        <?php endif; ?>
                      </select>
                    </div>

                    <div class="col-sm-6 col-xs-6 form-group">
                      <label style="font-weight: 600; font-size: 11px; color: #475569; text-transform: uppercase;">Transit Mode</label>
                      <select id="calc_transit_mode" class="form-control input-sm">
                        <option value="All">All Modes</option>
                        <option value="courier" selected>Courier</option>
                        <option value="commercial">Commercial</option>
                      </select>
                    </div>
                  </div>

                  <!-- Partner-Specific Rate Fields (shrt_code, zone, postal_code, state, city) -->
                  <div id="calc_partner_rate_fields" class="form-group" style="display: none; margin-bottom: 12px;">
                    <label style="font-weight: 600; font-size: 11px; color: #475569; text-transform: uppercase;">
                      Partner Rate Filters <span class="text-muted" style="font-weight: normal; text-transform: none;">(Based on Partner Rate Fields)</span>
                    </label>
                    <div class="row" style="margin: 0 -4px;">
                      <div class="col-xs-4 calc-pf-wrap" id="wrap_calc_shrt_code" style="padding: 0 4px; display: none; margin-bottom: 6px;">
                        <input type="text" id="calc_shrt_code" list="dl_calc_shrt_code" class="form-control input-sm" placeholder="Short Code" autocomplete="off">
                        <datalist id="dl_calc_shrt_code"></datalist>
                      </div>
                      <div class="col-xs-4 calc-pf-wrap" id="wrap_calc_zone" style="padding: 0 4px; display: none; margin-bottom: 6px;">
                        <input type="text" id="calc_zone" list="dl_calc_zone" class="form-control input-sm" placeholder="Zone" autocomplete="off">
                        <datalist id="dl_calc_zone"></datalist>
                      </div>
                      <div class="col-xs-4 calc-pf-wrap" id="wrap_calc_postal_code" style="padding: 0 4px; display: none; margin-bottom: 6px;">
                        <input type="text" id="calc_rate_postal_code" list="dl_calc_postal_code" class="form-control input-sm" placeholder="Postal Code" autocomplete="off">
                        <datalist id="dl_calc_postal_code"></datalist>
                      </div>
                      <div class="col-xs-6 calc-pf-wrap" id="wrap_calc_state" style="padding: 0 4px; display: none; margin-bottom: 6px;">
                        <input type="text" id="calc_state" list="dl_calc_state" class="form-control input-sm" placeholder="State" autocomplete="off">
                        <datalist id="dl_calc_state"></datalist>
                      </div>
                      <div class="col-xs-6 calc-pf-wrap" id="wrap_calc_city" style="padding: 0 4px; display: none; margin-bottom: 6px; position: relative;">
                        <input type="text" id="calc_rate_city" list="dl_calc_city" class="form-control input-sm" placeholder="City" autocomplete="off">
                        <datalist id="dl_calc_city"></datalist>
                        <div id="rate_city_suggestions_box" class="oda-suggestions-menu"></div>
                      </div>
                    </div>
                  </div>

                  <!-- Receiver Location for ODA Check -->
                  <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-weight: 600; font-size: 11px; color: #475569; text-transform: uppercase;">
                      Destination Postal Code / City <span class="text-muted" style="font-weight: normal; text-transform: none;">(For ODA detection)</span>
                    </label>
                    <div class="row" style="margin: 0 -4px;">
                      <!-- ZIP / Postal Code with Live Suggestions -->
                      <div class="col-xs-6" style="padding: 0 4px; position: relative;">
                        <div class="input-group input-group-sm" style="width: 100%;">
                          <span class="input-group-addon" style="background: #f1f5f9; color: #64748b; font-size: 11px; padding: 4px 8px;" title="Postal Code"><i class="fa fa-map-pin"></i></span>
                          <input type="text" id="calc_pincode" class="form-control input-sm" placeholder="ZIP / Postal Code" style="text-transform: uppercase;" autocomplete="off">
                          <span id="pincode_spinner" class="input-group-addon" style="background: #fff; display: none; padding: 4px 8px;"><i class="fa fa-spinner fa-spin text-primary"></i></span>
                        </div>
                        <div id="pincode_suggestions_box" class="oda-suggestions-menu"></div>
                      </div>

                      <!-- City / Area Name with Live Suggestions -->
                      <div class="col-xs-6" style="padding: 0 4px; position: relative;">
                        <div class="input-group input-group-sm" style="width: 100%;">
                          <span class="input-group-addon" style="background: #f1f5f9; color: #64748b; font-size: 11px; padding: 4px 8px;" title="City Name"><i class="fa fa-building-o"></i></span>
                          <input type="text" id="calc_city" class="form-control input-sm" placeholder="City / Area Name" autocomplete="off">
                          <span id="city_spinner" class="input-group-addon" style="background: #fff; display: none; padding: 4px 8px;"><i class="fa fa-spinner fa-spin text-primary"></i></span>
                        </div>
                        <div id="city_suggestions_box" class="oda-suggestions-menu"></div>
                      </div>
                    </div>

                    <!-- Live ODA match preview indicator -->
                    <div id="calc_oda_preview" style="display: none; margin-top: 6px; font-size: 11px; border-radius: 4px; padding: 6px 10px; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;">
                      <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span><i class="fa fa-exclamation-triangle text-warning"></i> <strong>ODA Surcharge Rule Matched:</strong> <span id="calc_oda_preview_text"></span></span>
                        <a href="javascript:void(0);" onclick="$('#calc_oda_preview').hide();" style="color: #92400e; text-decoration: none; font-size: 14px; line-height: 1;">&times;</a>
                      </div>
                    </div>
                  </div>

                  <!-- Submit button -->
                  <button type="submit" id="btnRunCalc" class="btn btn-primary btn-block" style="font-weight: 700; padding: 10px; border-radius: 6px; box-shadow: 0 4px 12px rgba(60, 141, 188, 0.3);">
                    <i class="fa fa-calculator"></i> Calculate Rates &amp; Compare Carriers
                  </button>
                  <button type="button" class="btn btn-default btn-block btn-xs" onclick="resetCalculatorForm()" style="margin-top: 6px;">
                    <i class="fa fa-refresh"></i> Reset Calculator
                  </button>
                </form>
              </div>
            </div>
          </div>

          <!-- RIGHT COLUMN: RESULTS & CARRIER COMPARISON -->
          <div class="col-md-7 col-sm-12">
            <div class="panel panel-default" style="border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.03); min-height: 480px; display: flex; flex-direction: column;">
              
              <div class="panel-heading" style="background: #ffffff; border-bottom: 1px solid #e2e8f0; font-weight: 700; font-size: 13px; color: #334155; display: flex; justify-content: space-between; align-items: center;">
                <span><i class="fa fa-tags text-success"></i> 2. Available Shipping Rates &amp; Comparison</span>
                <span id="calc_badge_count" class="label label-primary" style="display: none; font-size: 11px;">0 Options Found</span>
              </div>

              <div class="panel-body" style="padding: 20px; flex: 1;">
                
                <!-- Initial State -->
                <div id="calc_state_initial" class="text-center" style="padding: 60px 20px;">
                  <div style="width: 70px; height: 70px; border-radius: 50%; background: #e0f2fe; color: #0284c7; display: inline-flex; align-items: center; justify-content: center; font-size: 32px; margin-bottom: 15px;">
                    <i class="fa fa-plane"></i>
                  </div>
                  <h4 style="font-weight: 700; color: #1e293b; margin-bottom: 8px;">Ready to Calculate</h4>
                  <p style="color: #64748b; font-size: 13px; max-width: 360px; margin: 0 auto; line-height: 1.5;">
                    Select your destination country and dead weight on the left panel, then click <strong>Calculate Rates</strong> to compare live prices, delivery estimates, and verify ODA surcharges.
                  </p>
                </div>

                <!-- Loading State -->
                <div id="calc_state_loading" class="text-center" style="display: none; padding: 70px 20px;">
                  <i class="fa fa-spinner fa-spin fa-3x text-primary" style="margin-bottom: 15px;"></i>
                  <h4 style="font-weight: 600; color: #334155;">Querying International Carrier Tariffs...</h4>
                  <p class="text-muted" style="font-size: 12px;">Evaluating weight slabs, fuel surcharges, and remote area databases...</p>
                </div>

                <!-- Results State -->
                <div id="calc_state_results" style="display: none;">
                  
                  <!-- Summary Pill Box -->
                  <div style="background: #f1f5f9; border-radius: 6px; padding: 10px 15px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                    <div>
                      <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 600;">Destination:</span>
                      <strong id="res_summary_country" style="font-size: 13px; color: #0f172a; margin-left: 4px;">-</strong>
                    </div>
                    <div>
                      <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 600;">Chargeable Weight:</span>
                      <span id="res_summary_weight" class="label label-info" style="font-size: 12px; margin-left: 4px;">-</span>
                    </div>
                    <div>
                      <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 600;">Shipment:</span>
                      <span id="res_summary_type" class="label label-default" style="font-size: 11px; margin-left: 4px;">-</span>
                    </div>
                    <div>
                      <button type="button" id="btnShowCountryAdvisory" class="btn btn-warning btn-xs" style="display: none; font-weight: 600;" onclick="openLastAdvisoryPopup();">
                        <i class="fa fa-exclamation-triangle"></i> Restrictions &amp; Info
                      </button>
                    </div>
                  </div>

                  <!-- ODA Alert Box (if detected) -->
                  <div id="res_oda_banner" class="alert alert-warning" style="display: none; border-radius: 6px; border-left: 4px solid #f59e0b; padding: 10px 14px; margin-bottom: 15px;">
                    <div style="display: flex; align-items: flex-start; gap: 10px;">
                      <i class="fa fa-map-marker text-warning" style="font-size: 18px; margin-top: 2px;"></i>
                      <div>
                        <strong style="color: #92400e; font-size: 13px;">Out of Delivery Area (ODA) Surcharge Detected</strong>
                        <p id="res_oda_details" style="font-size: 12px; color: #78350f; margin: 2px 0 0 0;"></p>
                      </div>
                    </div>
                  </div>

                  <!-- Cards List Container -->
                  <div id="calc_quotes_container" style="display: flex; flex-direction: column; gap: 12px; max-height: 420px; overflow-y: auto; padding-right: 4px;">
                    <!-- Rendered dynamically via JavaScript -->
                  </div>

                </div>

                <!-- Empty / Error State -->
                <div id="calc_state_empty" class="text-center" style="display: none; padding: 50px 20px;">
                  <div style="width: 60px; height: 60px; border-radius: 50%; background: #fee2e2; color: #ef4444; display: inline-flex; align-items: center; justify-content: center; font-size: 26px; margin-bottom: 12px;">
                    <i class="fa fa-exclamation-circle"></i>
                  </div>
                  <h4 style="font-weight: 700; color: #1e293b;">No Tariffs Configured</h4>
                  <p id="calc_empty_msg" style="color: #64748b; font-size: 13px; max-width: 380px; margin: 0 auto 15px auto;"></p>
                  <a href="<?php echo site_url('rates-v2'); ?>" class="btn btn-sm btn-default" style="border-radius: 4px;">
                    <i class="fa fa-plus-circle text-primary"></i> Add Tariff in Rate Matrix
                  </a>
                </div>

              </div>

              <!-- Footer with Note -->
              <div class="panel-footer" style="background: #ffffff; border-top: 1px solid #e2e8f0; font-size: 11px; color: #64748b; padding: 10px 18px; display: flex; justify-content: space-between; align-items: center;">
                <span><i class="fa fa-info-circle text-blue"></i> Rates calculated directly from tariff table (shipping_rates_v2) plus ODA charge if applicable. Customs duties/taxes payable by consignee at destination.</span>
                <button type="button" class="btn btn-default btn-xs" data-dismiss="modal">Close</button>
              </div>

            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- ============================================================== -->
<!-- NESTED POPUP MODAL: COUNTRY RESTRICTIONS & PARTNER ADVISORY -->
<!-- ============================================================== -->
<div class="modal fade" id="rateAdvisoryModal" tabindex="-1" role="dialog" style="z-index: 1085 !important;">
  <div class="modal-dialog modal-md" role="document" style="margin-top: 70px;">
    <div class="modal-content" style="border-radius: 8px; overflow: hidden; box-shadow: 0 12px 35px rgba(0,0,0,0.35);">
      <div class="modal-header" style="background: linear-gradient(135deg, #b45309 0%, #d97706 100%); color: #fff; padding: 14px 20px;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.9;">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" style="font-weight: 700; font-size: 16px;">
          <i class="fa fa-exclamation-triangle"></i> Shipping Advisory: <span id="adv_modal_title"></span>
        </h4>
      </div>
      <div class="modal-body" style="padding: 18px 20px; background: #fffbeb;">
        <div id="adv_box_allowance_box" style="display: none; background: #fef2f2; border: 1px solid #f87171; border-left: 4px solid #dc2626; border-radius: 5px; padding: 10px 12px; margin-bottom: 12px; color: #991b1b; font-size: 12px;">
          <strong style="display: block; margin-bottom: 3px;"><i class="fa fa-cubes"></i> Multi-Box Packing Alert (Weight Exceeds Box Limit)</strong>
          <span id="adv_box_allowance_msg"></span>
        </div>
        <div id="adv_customs_row" style="margin-bottom: 12px;"></div>
        <div id="adv_restricted_box" style="margin-bottom: 12px;">
          <strong style="font-size: 12px; color: #991b1b; text-transform: uppercase; display: block; margin-bottom: 5px;">
            <i class="fa fa-ban"></i> Prohibited &amp; Restricted Items
          </strong>
          <div id="adv_restricted_content" style="background: #fff; border: 1px solid #fecaca; border-radius: 5px; padding: 8px 10px;"></div>
        </div>
        <div id="adv_allowed_box" style="display: none; margin-bottom: 12px;">
          <strong style="font-size: 12px; color: #166534; text-transform: uppercase; display: block; margin-bottom: 5px;">
            <i class="fa fa-check-circle"></i> Allowed Items
          </strong>
          <div id="adv_allowed_content" style="background: #fff; border: 1px solid #bbf7d0; border-radius: 5px; padding: 8px 10px;"></div>
        </div>
        <div id="adv_partner_details" style="display: none; background: #fff; border: 1px solid #fde68a; border-radius: 5px; padding: 12px 14px; font-size: 12px; color: #334155;">
          <style>
            #adv_partner_details .adv-rich-content { margin-top: 4px; padding-left: 4px; line-height: 1.5; }
            #adv_partner_details .adv-rich-content ul,
            #adv_partner_details .adv-rich-content ol { padding-left: 20px; margin: 4px 0; }
            #adv_partner_details .adv-rich-content ul { list-style-type: disc; }
            #adv_partner_details .adv-rich-content ol { list-style-type: decimal; }
            #adv_partner_details .adv-rich-content li { margin-bottom: 3px; }
            #adv_partner_details .adv-rich-content p { margin: 0 0 4px 0; }
            #adv_partner_details .adv-rich-content p:last-child { margin-bottom: 0; }
          </style>
          <div id="adv_max_wt_row" style="margin-bottom: 6px; display: none;"><strong><i class="fa fa-balance-scale text-primary"></i> Max Weight Per Box:</strong> <span id="adv_max_wt_val"></span></div>
          <div id="adv_tat_row" style="margin-bottom: 8px; display: none;"><strong><i class="fa fa-clock-o text-info"></i> TAT:</strong> <span id="adv_tat_val"></span></div>
          <div id="adv_extra_row" style="margin-bottom: 8px; display: none; border-top: 1px solid #f1f5f9; padding-top: 8px;">
            <strong style="display: block;"><i class="fa fa-plus-circle text-warning"></i> Extra Charges:</strong>
            <div id="adv_extra_val" class="adv-rich-content"></div>
          </div>
          <div id="adv_notes_row" style="margin-bottom: 0; display: none; border-top: 1px solid #f1f5f9; padding-top: 8px;">
            <strong style="display: block;"><i class="fa fa-sticky-note-o text-muted"></i> Notes:</strong>
            <div id="adv_notes_val" class="adv-rich-content"></div>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="background: #fff; padding: 10px 18px;">
        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
        <a href="#" id="adv_proceed_book_btn" class="btn btn-success btn-sm" style="display: none; font-weight: 600;"><i class="fa fa-arrow-right"></i> Acknowledge &amp; Proceed to Book</a>
      </div>
    </div>
  </div>
</div>

<!-- ============================================================== -->
<!-- RATE CALCULATOR JAVASCRIPT ENGINE -->
<!-- ============================================================== -->
<script>
(function() {
  var csrfTokenName = '<?php echo $this->security->get_csrf_token_name(); ?>';
  var currentCsrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';

  // Dedicated safe modal launcher function
  window.openRateCalculatorModal = function(e) {
    if (e && e.preventDefault) e.preventDefault();
    var $modal = $('#rateCalculatorModal');
    if ($modal.parent().not('body').length) {
      $modal.appendTo('body');
    }
    $modal.modal({ keyboard: false, show: true });
    return false;
  };

  // Live Chargeable Weight computation
  window.updateChargeableWeightLive = function() {
    var actual = parseFloat($('#calc_actual_weight').val()) || 0;
    var l = parseFloat($('#calc_length').val()) || 0;
    var w = parseFloat($('#calc_width').val()) || 0;
    var h = parseFloat($('#calc_height').val()) || 0;

    var vol = 0;
    if (l > 0 && w > 0 && h > 0) {
      vol = (l * w * h) / 5000;
    }

    var chargeable = Math.max(actual, vol);
    if (chargeable <= 0) chargeable = 0.500;

    var text = chargeable.toFixed(3) + ' KG';
    if (vol > actual && actual > 0) {
      text += ' (Volumetric)';
      $('#live_chargeable_box').css({'background': '#fef3c7', 'border-color': '#fde68a'});
      $('#live_chargeable_display').css('color', '#b45309').text(text);
    } else {
      $('#live_chargeable_box').css({'background': '#eff6ff', 'border-color': '#bfdbfe'});
      $('#live_chargeable_display').css('color', '#1d4ed8').text(text);
    }
    checkLiveBoxAllowance(chargeable);
  };

  var boxAllowanceTimer = null;
  var currentBoxLimitKg = 0;

  function updateCalcBoxesSummary() {
    var sum = 0;
    $('#calc_box_weights_list .calc-box-wt-input').each(function() {
      var v = parseFloat($(this).val()) || 0;
      sum += v;
      if (currentBoxLimitKg > 0 && v > currentBoxLimitKg) {
        $(this).css('border-color', '#dc2626');
      } else {
        $(this).css('border-color', '');
      }
    });
    $('#calc_boxes_sum_lbl').text(sum.toFixed(3));
  }

  function addCalcBoxRow(val) {
    var idx = $('#calc_box_weights_list .calc-box-row').length + 1;
    var rowHtml = '<div class="calc-box-row" style="display:flex; align-items:center; gap:6px; margin-bottom:5px;">' +
      '<span style="font-size:11px; width:48px; font-weight:600; color:#78350f;">Box ' + idx + '</span>' +
      '<input type="number" step="0.001" min="0.001" class="form-control input-sm calc-box-wt-input" value="' + (val !== undefined ? val : '') + '" placeholder="kg" style="flex:1;">' +
      '<button type="button" class="btn btn-xs btn-danger btn-remove-calc-box" title="Remove Box"><i class="fa fa-times"></i></button>' +
      '</div>';
    $('#calc_box_weights_list').append(rowHtml);
    updateCalcBoxesSummary();
  }

  function reindexCalcBoxRows() {
    $('#calc_box_weights_list .calc-box-row').each(function(i) {
      $(this).find('span:first').text('Box ' + (i + 1));
    });
    updateCalcBoxesSummary();
  }

  function showMultiBoxUI(limitKg, alertMessage, suggestedBoxes) {
    var prevLimit = currentBoxLimitKg;
    currentBoxLimitKg = parseFloat(limitKg) || 0;
    $('#live_box_allowance_text').text(alertMessage || '');
    $('#live_box_allowance_alert').slideDown();
    $('#calc_box_limit_lbl').text(currentBoxLimitKg);
    $('#calc_multi_box_section').slideDown();

    if ($('#calc_box_weights_list .calc-box-row').length === 0 || Math.abs(prevLimit - currentBoxLimitKg) > 0.0001) {
      $('#calc_box_weights_list').empty();
      if (Array.isArray(suggestedBoxes) && suggestedBoxes.length > 0) {
        suggestedBoxes.forEach(function(bv) { addCalcBoxRow(bv); });
      } else {
        addCalcBoxRow(currentBoxLimitKg > 0 ? currentBoxLimitKg : '');
        addCalcBoxRow('');
      }
    }
  }

  function checkLiveBoxAllowance(chargeableWeight) {
    var countryId = $('#calc_dest_country').val();
    var partnerId = $('#calc_partner').val();
    if (!countryId || !partnerId || partnerId === '0') {
      currentBoxLimitKg = 0;
      $('#live_box_allowance_alert').hide();
      $('#calc_multi_box_section').hide();
      $('#calc_box_weights_list').empty();
      return;
    }
    if (boxAllowanceTimer) clearTimeout(boxAllowanceTimer);
    boxAllowanceTimer = setTimeout(function() {
      $.getJSON('<?php echo site_url("dashboard/box-allowance"); ?>', {
        country_id: countryId,
        partner_id: partnerId,
        service_type: $('#calc_service').val() || '',
        state: $('#calc_state').val() || '',
        weight: chargeableWeight || parseFloat($('#calc_actual_weight').val()) || 0.5
      }, function(res) {
        if (res && res.status === 'success' && res.box_allowance && res.box_allowance.exceeded) {
          showMultiBoxUI(res.box_allowance.limit_kg, res.box_allowance.alert_message, res.box_allowance.suggested_boxes);
        } else {
          currentBoxLimitKg = 0;
          $('#live_box_allowance_alert').hide();
          $('#calc_multi_box_section').hide();
          $('#calc_box_weights_list').empty();
        }
      });
    }, 250);
  }

  $(document).on('click', '#btnAddCalcBox', function() { addCalcBoxRow(''); });
  $(document).on('click', '.btn-remove-calc-box', function() {
    $(this).closest('.calc-box-row').remove();
    reindexCalcBoxRows();
  });
  $(document).on('input change', '.calc-box-wt-input', updateCalcBoxesSummary);

  window.setWeightPreset = function(val) {
    $('#calc_actual_weight').val(val);
    window.updateChargeableWeightLive();
  };

  window.resetCalculatorForm = function() {
    $('#calcRateForm')[0].reset();
    if ($.fn.select2) {
      $('#calc_dest_country').val('').trigger('change');
    }
    $('#calc_actual_weight').val('0.500');
    window.updateChargeableWeightLive();
    updatePartnerRateFieldsVisibility();
    $('#calc_state_initial').show();
    $('#calc_state_loading').hide();
    $('#live_box_allowance_alert').hide();
    $('#calc_multi_box_section').hide();
    $('#calc_box_weights_list').empty();
    currentBoxLimitKg = 0;
    $('#calc_state_results').hide();
    $('#calc_state_empty').hide();
    $('#calc_badge_count').hide();
    $('#calc_oda_preview').hide();
    $('.oda-suggestions-menu').hide();
  };

  // ==============================================================
  // ODA LIVE AUTOCOMPLETE SUGGESTION ENGINE
  // ==============================================================
  var odaAjaxTimer = null;

  function fetchOdaSuggestions(type, query, targetBoxId, spinnerId) {
    var countryId = $('#calc_dest_country').val();
    var $box = $('#' + targetBoxId);
    var $spinner = $('#' + spinnerId);

    if (!countryId) {
      $box.html(
        '<div style="padding: 10px 12px; font-size: 11px; color: #92400e; background: #fffbeb; text-align: center; border-radius: 4px;">' +
          '<i class="fa fa-exclamation-triangle text-warning"></i> <strong>Please select Destination Country first</strong> to view ODA surcharge locations.' +
        '</div>'
      ).show();
      return;
    }

    $spinner.show();
    if (odaAjaxTimer) clearTimeout(odaAjaxTimer);

    odaAjaxTimer = setTimeout(function() {
      $.ajax({
        url: '<?php echo site_url("dashboard/oda-suggestions"); ?>',
        type: 'GET',
        data: {
          country_id: countryId,
          q: query,
          type: type,
          transit_mode: $('#calc_transit_mode').val() || ''
        },
        dataType: 'json',
        success: function(res) {
          $spinner.hide();
          if (res && res.status === 'success' && res.items && res.items.length > 0) {
            renderOdaSuggestions(res.items, type, $box, query);
          } else {
            var msg = query 
              ? 'No ODA records found matching "<strong>' + escapeHtml(query) + '</strong>" for this country.<br><span class="text-success"><i class="fa fa-check-circle"></i> Likely standard delivery (no ODA surcharge).</span>'
              : 'No ODA records configured for this country.<br><span class="text-success"><i class="fa fa-check-circle"></i> Standard delivery rates apply.</span>';
            $box.html(
              '<div style="padding: 10px 12px; font-size: 11px; color: #64748b; text-align: center; line-height: 1.5;">' +
                msg +
              '</div>'
            ).show();
          }
        },
        error: function() {
          $spinner.hide();
          $box.hide();
        }
      });
    }, 200);
  }

  function renderOdaSuggestions(items, type, $box, query) {
    var html = '<div class="oda-sugg-header">' +
      '<span><i class="fa fa-map-pin text-warning"></i> ODA Surcharge Records</span>' +
      '<span class="badge" style="background: #e2e8f0; color: #475569; font-size: 10px;">' + items.length + ' rules</span>' +
    '</div>';

    $.each(items, function(idx, item) {
      var isZipType = (type === 'zip');
      var primary = isZipType ? (item.display_zip || item.postal_code) : (item.city_name || item.display_zip);
      var secondary = isZipType 
        ? [item.city_name, item.state_name].filter(Boolean).join(', ')
        : [item.state_name, (item.display_zip ? 'ZIP: ' + item.display_zip : '')].filter(Boolean).join(' • ');

      var tmBadge = item.transit_mode 
        ? '<span class="label label-info" style="font-size: 9px; margin-right: 4px; padding: 2px 5px; text-transform: capitalize; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;">' + escapeHtml(item.transit_mode) + '</span>'
        : '';

      html += '<div class="oda-sugg-item" ' +
        'data-zip="' + escapeHtml(item.postal_code || item.display_zip || '') + '" ' +
        'data-city="' + escapeHtml(item.city_name || '') + '" ' +
        'data-state="' + escapeHtml(item.state_name || '') + '" ' +
        'data-partner="' + escapeHtml(item.partner_name || '') + '" ' +
        'data-service="' + escapeHtml(item.service_type || '') + '" ' +
        'data-transit-mode="' + escapeHtml(item.transit_mode || '') + '" ' +
        'data-rate="' + escapeHtml(item.rate_summary || '') + '">' +
        '<div style="display: flex; justify-content: space-between; align-items: center;">' +
          '<span style="font-weight: 700; color: #0f172a; font-size: 12px;"><i class="fa ' + (isZipType ? 'fa-map-pin' : 'fa-building-o') + ' text-primary" style="font-size: 10px; margin-right: 4px;"></i>' + escapeHtml(primary) + '</span>' +
          '<span class="label label-warning" style="font-size: 9px; padding: 2px 5px; font-weight: 700;"><i class="fa fa-exclamation-triangle"></i> ODA</span>' +
        '</div>' +
        '<div style="font-size: 11px; color: #64748b; margin-top: 2px; display: flex; justify-content: space-between; align-items: center; gap: 6px;">' +
          '<span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">' + (secondary ? escapeHtml(secondary) : '<span class="text-muted">ODA area</span>') + '</span>' +
          '<span>' + tmBadge + '<span class="label label-default" style="font-size: 9px; flex-shrink: 0; background: #e2e8f0; color: #334155;">' + escapeHtml(item.partner_name) + '</span></span>' +
        '</div>' +
        '<div style="font-size: 10px; color: #b45309; margin-top: 2px; font-weight: 600;">' +
          '<i class="fa fa-tag"></i> ' + escapeHtml(item.rate_summary) +
        '</div>' +
      '</div>';
    });

    $box.html(html).show();
  }

  function escapeHtml(str) {
    if (!str) return '';
    return $('<div>').text(str).html();
  }

  // Run AJAX rate calculation
  window.runRateCalculation = function() {
    var destId = $('#calc_dest_country').val();
    if (!destId) {
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'warning',
          title: 'Destination Required',
          text: 'Please select a destination country to calculate international rates.'
        });
      } else {
        alert('Please select a destination country.');
      }
      return;
    }

    var actualWeight = parseFloat($('#calc_actual_weight').val()) || 0.5;
    var l = parseFloat($('#calc_length').val()) || 0;
    var w = parseFloat($('#calc_width').val()) || 0;
    var h = parseFloat($('#calc_height').val()) || 0;
    var shipmentType = $('#calc_shipment_type').val() || 'Documents (Paper / Files)';
    var partnerId = $('#calc_partner').val() || 0;
    var serviceType = $('#calc_service').val() || 'All';
    var transitMode = $('#calc_transit_mode').val() || 'All';
    var pincode = $('#calc_rate_postal_code').val() || $('#calc_pincode').val() || '';
    var city = $('#calc_rate_city').val() || $('#calc_city').val() || '';
    var shrtCode = $('#calc_shrt_code').val() || '';
    var zone = $('#calc_zone').val() || '';
    var state = $('#calc_state').val() || '';

    var boxWeights = [];
    if ($('#calc_multi_box_section').is(':visible')) {
      var hasOverLimit = false;
      $('#calc_box_weights_list .calc-box-wt-input').each(function() {
        var bv = parseFloat($(this).val());
        if (!isNaN(bv) && bv > 0) {
          if (currentBoxLimitKg > 0 && bv > currentBoxLimitKg) {
            hasOverLimit = true;
          }
          boxWeights.push(bv);
        }
      });
      if (hasOverLimit) {
        alert('Each individual box weight must not exceed ' + currentBoxLimitKg + ' kg.');
        return;
      }
      if (boxWeights.length === 0) {
        alert('Please enter individual box weights (each <= ' + currentBoxLimitKg + ' kg).');
        return;
      }
    }

    $('#calc_state_initial').hide();
    $('#calc_state_empty').hide();
    $('#live_box_allowance_alert').hide();
    $('#calc_multi_box_section').hide();
    $('#calc_box_weights_list').empty();
    currentBoxLimitKg = 0;
    $('#calc_state_results').hide();
    $('#calc_state_loading').show();
    $('#btnRunCalc').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Calculating...');

    var postData = {
      destination_country_id: destId,
      shipment_type: shipmentType,
      actual_weight: actualWeight,
      length: l,
      width: w,
      height: h,
      courier_partner_id: partnerId,
      service_type: serviceType,
      transit_mode: transitMode,
      pincode: pincode,
      city: city,
      shrt_code: shrtCode,
      zone: zone,
      state: state,
      box_weights: boxWeights
    };
    postData[csrfTokenName] = currentCsrfHash;

    $.ajax({
      url: '<?php echo site_url("dashboard/calculate-rate"); ?>',
      type: 'POST',
      data: postData,
      dataType: 'json',
      success: function(res) {
        if (res && res.csrf_hash) {
          currentCsrfHash = res.csrf_hash;
        }
        $('#btnRunCalc').prop('disabled', false).html('<i class="fa fa-calculator"></i> Calculate Rates &amp; Compare Carriers');
        $('#calc_state_loading').hide();

        if (res && res.status === 'success' && res.quotes && res.quotes.length > 0) {
          renderCalculatorResults(res, destId);
        } else {
          var msg = (res && res.message) ? res.message : 'No matching carrier rates found for ' + (res.destination_country || 'selected destination') + ' with chargeable weight of ' + (res.chargeable_weight || actualWeight) + ' kg.';
          $('#calc_empty_msg').text(msg);
          $('#calc_state_empty').show();
          $('#calc_badge_count').hide();
        }
      },
      error: function(xhr, status, error) {
        $('#btnRunCalc').prop('disabled', false).html('<i class="fa fa-calculator"></i> Calculate Rates &amp; Compare Carriers');
        $('#calc_state_loading').hide();
        $('#calc_empty_msg').text('Server communication error retrieving shipping rates. Please retry.');
        $('#calc_state_empty').show();
        $('#calc_badge_count').hide();
      }
    });
  };

  // Render cards
  function renderCalculatorResults(data, destId) {
    $('#res_summary_country').text(data.destination_country + ' (' + (data.country_code || '') + ')');
    var weightText = parseFloat(data.chargeable_weight).toFixed(3) + ' KG';
    if (data.is_volumetric_applied) {
      weightText += ' (Volumetric Applied)';
    }
    $('#res_summary_weight').text(weightText);
    var selectedShipType = $('#calc_shipment_type').val() || '';
    var shipLabel = 'Non-Doc (Commercial)';
    if (selectedShipType.indexOf('Non Commercial') !== -1) {
      shipLabel = 'Non-Doc (Non-Commercial)';
    } else if (selectedShipType.indexOf('Non') === -1) {
      shipLabel = 'Documents';
    }
    $('#res_summary_type').text(shipLabel);

    window._lastCalcResult = data;
    var hasGlobalAdvisory = !!(data.restricted_items || data.allowed_items || data.customs_required || data.selected_advisory || (data.selected_box_allowance && data.selected_box_allowance.exceeded));
    $('#btnShowCountryAdvisory').toggle(hasGlobalAdvisory);

    // ODA Banner & Deliverability
    var hasOda = false;
    var odaNote = '';
    var hasNonDeliverable = false;
    $.each(data.quotes, function(i, q) {
      if (q.is_non_deliverable) {
        hasNonDeliverable = true;
      }
      if (q.is_oda && q.oda_amount > 0) {
        hasOda = true;
        odaNote = q.oda_note || 'Location matched Out of Delivery Area surcharge rule.';
      }
    });

    if (hasNonDeliverable) {
      $('#res_oda_details').html('<span class="label label-danger" style="margin-right: 5px;"><i class="fa fa-ban"></i> Non-Deliverable Location</span> Carrier has flagged this destination as non-deliverable.' + (odaNote ? ' (' + odaNote + ')' : ''));
      $('#res_oda_banner').slideDown();
    } else if (hasOda) {
      $('#res_oda_details').text(odaNote);
      $('#res_oda_banner').slideDown();
    } else {
      $('#res_oda_banner').hide();
    }

    // Render cards
    var container = $('#calc_quotes_container').empty();
    $('#calc_badge_count').text(data.quotes.length + ' Carriers Available').show();

    $.each(data.quotes, function(idx, q) {
      var isCheapest = q.is_cheapest;
      var cardBorder = isCheapest ? 'border: 2px solid #10b981; background: #ffffff;' : 'border: 1px solid #e2e8f0; background: #ffffff;';
      var partnerColor = '#3b82f6';
      if (q.partner_name.indexOf('DHL') !== -1) partnerColor = '#d97706';
      else if (q.partner_name.indexOf('FedEx') !== -1) partnerColor = '#7c3aed';
      else if (q.partner_name.indexOf('Aramex') !== -1) partnerColor = '#dc2626';
      else if (q.partner_name.indexOf('UPS') !== -1) partnerColor = '#78350f';

      var serviceBadgeClass = (q.service_type.toLowerCase() === 'express') ? 'label-warning' : 'label-primary';

      var metaTags = [];
      if (q.shrt_code) metaTags.push('<span class="label label-default" style="font-size: 9px; margin-right: 3px;">Code: ' + escapeHtml(q.shrt_code) + '</span>');
      if (q.zone) metaTags.push('<span class="label label-default" style="font-size: 9px; margin-right: 3px;">Zone: ' + escapeHtml(q.zone) + '</span>');
      if (q.postal_code) metaTags.push('<span class="label label-default" style="font-size: 9px; margin-right: 3px;">PIN: ' + escapeHtml(q.postal_code) + '</span>');
      if (q.state) metaTags.push('<span class="label label-default" style="font-size: 9px; margin-right: 3px;">State: ' + escapeHtml(q.state) + '</span>');
      if (q.city) metaTags.push('<span class="label label-default" style="font-size: 9px; margin-right: 3px;">City: ' + escapeHtml(q.city) + '</span>');
      var metaHtml = metaTags.length ? '<div style="margin-top: 4px;">' + metaTags.join('') + '</div>' : '';

      // Book URL with parameters prefilled
      var bookUrl = '<?php echo site_url("shipments/book"); ?>' + 
                    '?dest=' + destId + 
                    '&partner=' + q.partner_id + 
                    '&service=' + encodeURIComponent(q.service_type) + 
                    '&weight=' + data.chargeable_weight;

      var quoteAdvData = {
        country: data.destination_country,
        partner: q.partner_name,
        restricted_items: q.restricted_items || data.restricted_items || '',
        allowed_items: q.allowed_items || data.allowed_items || '',
        customs_required: data.customs_required || 0,
        advisory: q.advisory || null,
        box_allowance: q.box_allowance || null,
        transit_estimate: q.transit_estimate || ''
      };
      var isBoxExceeded = !!(q.box_allowance && q.box_allowance.exceeded);
      var boxBadgeHtml = isBoxExceeded
        ? '<div style="margin-top: 4px;"><span class="label label-danger" style="font-size: 10px;"><i class="fa fa-cubes"></i> ' + q.box_allowance.total_boxes + ' Boxes Needed (Max ' + q.box_allowance.limit_kg + ' kg/box: ' + escapeHtml(q.box_allowance.split_summary) + ')</span></div>'
        : '';

      var boxBreakdownHtml = '';
      if (q.box_breakdown && Array.isArray(q.box_breakdown.boxes)) {
        boxBreakdownHtml += '<div style="margin-top:4px; padding:4px 6px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:4px; font-size:10px;">';
        q.box_breakdown.boxes.forEach(function(bx) {
          boxBreakdownHtml += '<div>Box ' + bx.box_no + ' (' + bx.weight_kg + ' kg): <strong>₹' + parseFloat(bx.rate).toFixed(2) + '</strong></div>';
        });
        if (parseFloat(q.additional_awb_charges || 0) > 0) {
          boxBreakdownHtml += '<div style="color:#b45309; border-top:1px dashed #cbd5e1; margin-top:2px; padding-top:2px;">Addl. AWB (' + q.box_breakdown.additional_boxes + ' × ₹' + parseFloat(q.box_breakdown.per_box_awb_charge).toFixed(2) + ' incl. GST): <strong>+₹' + parseFloat(q.additional_awb_charges).toFixed(2) + '</strong></div>';
        }
        boxBreakdownHtml += '</div>';
      } else if (q.requires_box_weights && q.box_allowance) {
        boxBreakdownHtml += '<div style="margin-top:4px; padding:5px 7px; background:#fef2f2; border:1px solid #fecaca; border-radius:4px; font-size:10px; color:#991b1b;">' +
          '<strong><i class="fa fa-cubes"></i> Multiple Box Shipment:</strong> ' + escapeHtml(q.box_allowance.alert_message) +
          ' <button type="button" class="btn btn-xs btn-danger btn-enter-box-weights" data-partner="' + q.partner_id + '" data-service="' + escapeHtml(q.service_type) + '" data-limit="' + q.box_allowance.limit_kg + '" data-msg="' + escapeHtml(q.box_allowance.alert_message) + '" style="margin-top:3px; display:block;">Enter Individual Box Weights</button>' +
          '</div>';
      }

      var cardHtml = 
        '<div class="box box-solid" style="margin-bottom: 0; border-radius: 8px; ' + cardBorder + ' box-shadow: 0 2px 6px rgba(0,0,0,0.04); transition: transform 0.2s;" onmouseover="this.style.transform=\'translateY(-2px)\'" onmouseout="this.style.transform=\'translateY(0)\'">' +
          '<div class="box-body" style="padding: 14px 18px;">' +
            '<div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">' +
              
              // Column 1: Partner & Service
              '<div class="col-sm-4 col-xs-12">' +
                '<div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">' +
                  '<span class="label" style="background: ' + partnerColor + '; font-size: 12px; padding: 4px 8px; font-weight: 700; border-radius: 4px;">' +
                    '<i class="fa fa-truck"></i> ' + q.partner_name +
                  '</span>' +
                  (isCheapest ? '<span class="label label-success" style="font-size: 10px; padding: 3px 6px; border-radius: 3px;"><i class="fa fa-star"></i> BEST VALUE</span>' : '') +
                  (q.is_non_deliverable ? '<span class="label label-danger" style="font-size: 10px; padding: 3px 6px; border-radius: 3px;"><i class="fa fa-ban"></i> Non-Deliverable</span>' : '') +
                '</div>' +
                '<div style="font-size: 12px; color: #475569; font-weight: 600;">' +
                  '<span class="label ' + serviceBadgeClass + '" style="font-size: 10px; margin-right: 4px;">' + q.service_type + '</span>' +
                  '<span style="color: #64748b; font-size: 11px;"><i class="fa fa-clock-o"></i> ' + q.transit_estimate + '</span>' +
                '</div>' +
                metaHtml +
                boxBadgeHtml +
              '</div>' +

              // Column 2: Cost Breakup Breakdown (Shipping charge & ODA charge only)
              '<div class="col-sm-5 col-xs-12" style="font-size: 11px; color: #475569; line-height: 1.6;">' +
                '<div>Shipping Charge: <strong style="color: #0f172a;">₹' + parseFloat(q.base_rate).toFixed(2) + '</strong>' + 
                  (q.is_extrapolated ? ' <small class="text-muted" style="font-size: 9px;">(Slab ext.)</small>' : '') + 
                '</div>' +
                boxBreakdownHtml +
                (q.is_non_deliverable ? '<div class="text-danger" style="margin-top: 2px;"><strong><i class="fa fa-ban"></i> Non-Deliverable Location</strong></div>' : '') +
                (q.is_oda ? '<div class="text-warning" style="margin-top: 2px;"><strong><i class="fa fa-exclamation-triangle"></i> ODA Charge: +₹' + parseFloat(q.oda_amount).toFixed(2) + '</strong>' + (q.oda_note ? '<br><small style="font-size: 10px; color: #b45309;">' + q.oda_note + '</small>' : '') + '</div>' : (!q.is_non_deliverable ? '<div style="color: #10b981; margin-top: 2px;"><small><i class="fa fa-check-circle"></i> Standard Delivery (No ODA)</small></div>' : '')) +
              '</div>' +

              // Column 3: Total Cost & Book Button
              '<div class="col-sm-3 col-xs-12 text-right">' +
                '<div style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600;">Estimated Cost</div>' +
                '<div style="font-size: 20px; font-weight: 800; color: #0f172a; margin-bottom: 6px;">₹' + parseFloat(q.total_charges).toFixed(2) + '</div>' +
                '<a href="' + bookUrl + '" class="btn btn-success btn-sm btn-block btn-book-quote" data-exceeded="' + (isBoxExceeded ? '1' : '0') + '" data-adv="' + escapeHtml(JSON.stringify(quoteAdvData)) + '" style="font-weight: 600; border-radius: 4px; padding: 5px 10px;">' +
                  '<i class="fa fa-arrow-right"></i> Book Now' +
                '</a>' +
              '</div>' +

            '</div>' +
          '</div>' +
        '</div>';

      container.append(cardHtml);
    });

    $('#calc_state_results').slideDown();

    // Auto-show pop-up when a specific partner is selected and advisory/restrictions exist
    var selectedPartnerId = $('#calc_partner').val();
    if (selectedPartnerId && selectedPartnerId !== '0' && hasGlobalAdvisory) {
      showRateAdvisoryPopup({
        country: data.destination_country,
        partner: $('#calc_partner option:selected').text().trim(),
        restricted_items: data.restricted_items || '',
        allowed_items: data.allowed_items || '',
        customs_required: data.customs_required || 0,
        advisory: data.selected_advisory || (data.quotes[0] ? data.quotes[0].advisory : null),
        box_allowance: data.selected_box_allowance || (data.quotes[0] ? data.quotes[0].box_allowance : null),
        transit_estimate: (data.quotes[0] ? data.quotes[0].transit_estimate : '')
      });
    }
  }

  window.openLastAdvisoryPopup = function() {
    var d = window._lastCalcResult;
    if (!d) return;
    var pId = $('#calc_partner').val();
    showRateAdvisoryPopup({
      country: d.destination_country,
      partner: (pId && pId !== '0') ? $('#calc_partner option:selected').text().trim() : 'All Carriers',
      restricted_items: d.restricted_items || '',
      allowed_items: d.allowed_items || '',
      customs_required: d.customs_required || 0,
      advisory: d.selected_advisory || null,
      box_allowance: d.selected_box_allowance || null,
      transit_estimate: ''
    });
  };

  window.showRateAdvisoryPopup = function(info, bookUrl) {
    var title = info.country + (info.partner ? ' — ' + info.partner : '');
    $('#adv_modal_title').text(title);

    if (info.box_allowance && info.box_allowance.exceeded) {
      $('#adv_box_allowance_msg').text(info.box_allowance.alert_message);
      $('#adv_box_allowance_box').show();
    } else {
      $('#adv_box_allowance_box').hide();
    }

    if (bookUrl) {
      $('#adv_proceed_book_btn').attr('href', bookUrl).show();
    } else {
      $('#adv_proceed_book_btn').hide();
    }

    if (info.customs_required == 1) {
      $('#adv_customs_row').html('<span class="label label-warning" style="font-size: 11px; padding: 4px 8px;"><i class="fa fa-shield"></i> Customs Invoice Required: YES</span>');
    } else {
      $('#adv_customs_row').html('<span class="label label-default" style="font-size: 11px; padding: 4px 8px;">Customs Invoice Required: No</span>');
    }

    if (info.restricted_items && info.restricted_items.trim() !== '') {
      var items = info.restricted_items.split(',');
      var badges = '';
      $.each(items, function(i, it) {
        var t = it.trim();
        if (t) {
          badges += '<span class="label label-danger" style="display: inline-block; margin: 2px 4px 2px 0; font-size: 11px; padding: 4px 6px;"><i class="fa fa-ban"></i> ' + escapeHtml(t) + '</span>';
        }
      });
      $('#adv_restricted_content').html(badges);
    } else {
      $('#adv_restricted_content').html('<span class="text-success" style="font-size: 12px;"><i class="fa fa-check-circle"></i> No specific restricted items cataloged for this country.</span>');
    }

    if (info.allowed_items && info.allowed_items.trim() !== '') {
      var allowedArr = info.allowed_items.split(',');
      var aBadges = '';
      $.each(allowedArr, function(i, it) {
        var t = it.trim();
        if (t) {
          aBadges += '<span class="label label-success" style="display: inline-block; margin: 2px 4px 2px 0; font-size: 11px; padding: 4px 6px;"><i class="fa fa-check"></i> ' + escapeHtml(t) + '</span>';
        }
      });
      $('#adv_allowed_content').html(aBadges);
      $('#adv_allowed_box').show();
    } else {
      $('#adv_allowed_box').hide();
    }

    var adv = info.advisory || {};
    var maxWt = adv.max_weight_per_box || '';
    var tat = adv.tat || info.transit_estimate || '';
    var extra = adv.extra_charges || '';
    var notes = adv.notes || '';

    $('#adv_max_wt_row').toggle(!!maxWt);
    $('#adv_max_wt_val').text(maxWt);
    $('#adv_tat_row').toggle(!!tat);
    $('#adv_tat_val').text(tat);
    $('#adv_extra_row').toggle(!!extra);
    $('#adv_extra_val').html(extra);
    $('#adv_notes_row').toggle(!!notes);
    $('#adv_notes_val').html(notes);

    if (maxWt || tat || extra || notes) {
      $('#adv_partner_details').show();
    } else {
      $('#adv_partner_details').hide();
    }

    var $advModal = $('#rateAdvisoryModal');
    if ($advModal.parent().not('body').length) {
      $advModal.appendTo('body');
    }
    $advModal.modal('show');
  };

  $(document).on('click', '.btn-quote-advisory', function() {
    var raw = $(this).attr('data-adv');
    if (!raw) return;
    try {
      showRateAdvisoryPopup(JSON.parse(raw));
    } catch (e) {}
  });

  $(document).on('click', '.btn-book-quote', function(e) {
    if ($(this).attr('data-exceeded') === '1') {
      e.preventDefault();
      var href = $(this).attr('href');
      var raw = $(this).attr('data-adv');
      try {
        showRateAdvisoryPopup(JSON.parse(raw), href);
      } catch (err) {
        window.location.href = href;
      }
    }
  });

  function populateRateDatalist(dlId, items) {
    var $dl = $('#' + dlId);
    $dl.empty();
    if (Array.isArray(items)) {
      items.forEach(function(val) {
        $('<option>').attr('value', val).appendTo($dl);
      });
    }
  }

  var rateCityOptionsCache = [];
  var ratePostalCascadeTimer = null;

  function renderRateCityPopup(filterText) {
    var $box = $('#rate_city_suggestions_box');
    if (!rateCityOptionsCache.length || !$('#wrap_calc_city').is(':visible')) {
      $box.hide();
      return;
    }
    var q = $.trim(filterText || '').toLowerCase();
    var matched = q ? rateCityOptionsCache.filter(function(c) {
      return c.toLowerCase().indexOf(q) !== -1;
    }) : rateCityOptionsCache;

    if (!matched.length) {
      $box.hide();
      return;
    }

    var postal = $.trim($('#calc_rate_postal_code').val() || '');
    var header = postal
      ? 'Cities for ' + escapeHtml(postal) + ' (' + matched.length + ')'
      : 'Available Cities (' + matched.length + ')';

    var html = '<div style="padding:5px 10px; font-size:10px; font-weight:700; text-transform:uppercase; color:#64748b; background:#f8fafc; border-bottom:1px solid #e2e8f0;">' + header + '</div>';
    matched.slice(0, 150).forEach(function(cityName) {
      html += '<div class="oda-suggestion-item rate-city-item" data-city="' + escapeHtml(cityName) + '" style="padding:6px 10px; cursor:pointer; font-size:12px; border-bottom:1px solid #f1f5f9;">' +
              '<i class="fa fa-building-o text-primary" style="margin-right:6px;"></i>' + escapeHtml(cityName) +
              '</div>';
    });
    $box.html(html).show();
  }

  function applyPartnerRateFlagsUI(flags, options, autoShowCityPopup) {
    flags   = flags || {};
    options = options || {};

    var showShrt   = !!flags.shrt_code;
    var showZone   = !!flags.zone;
    var showPostal = !!flags.postal_code;
    var showState  = !!flags.state;
    var showCity   = !!flags.city;

    $('#wrap_calc_shrt_code').toggle(showShrt);
    if (!showShrt) $('#calc_shrt_code').val('');
    populateRateDatalist('dl_calc_shrt_code', options.shrt_code);

    $('#wrap_calc_zone').toggle(showZone);
    if (!showZone) $('#calc_zone').val('');
    populateRateDatalist('dl_calc_zone', options.zone);

    $('#wrap_calc_postal_code').toggle(showPostal);
    if (!showPostal) $('#calc_rate_postal_code').val('');
    populateRateDatalist('dl_calc_postal_code', options.postal_code);

    $('#wrap_calc_state').toggle(showState);
    if (!showState) $('#calc_state').val('');
    populateRateDatalist('dl_calc_state', options.state);

    $('#wrap_calc_city').toggle(showCity);
    if (!showCity) {
      $('#calc_rate_city').val('');
      rateCityOptionsCache = [];
      $('#rate_city_suggestions_box').hide();
    } else {
      rateCityOptionsCache = Array.isArray(options.city) ? options.city : [];
    }
    populateRateDatalist('dl_calc_city', rateCityOptionsCache);

    if (showShrt || showZone || showPostal || showState || showCity) {
      $('#calc_partner_rate_fields').show();
    } else {
      $('#calc_partner_rate_fields').hide();
    }

    if (autoShowCityPopup && showCity && rateCityOptionsCache.length > 0) {
      renderRateCityPopup($('#calc_rate_city').val());
    }
  }

  function updatePartnerRateFieldsVisibility(autoShowCityPopup) {
    var countryId   = $('#calc_dest_country').val() || '';
    var partnerId   = $('#calc_partner').val() || '';
    var serviceType = $('#calc_service').val() || '';

    if (partnerId && partnerId !== '0' && countryId) {
      $.getJSON('<?php echo site_url('dashboard/rate-field-flags'); ?>', {
        country_id: countryId,
        partner_id: partnerId,
        service_type: serviceType,
        postal_code: $('#calc_rate_postal_code').val() || '',
        state: $('#calc_state').val() || '',
        zone: $('#calc_zone').val() || '',
        shrt_code: $('#calc_shrt_code').val() || ''
      }, function(res) {
        if (res && res.status === 'success' && res.flags) {
          applyPartnerRateFlagsUI({
            shrt_code:   res.flags.shrt_code == 1,
            zone:        res.flags.zone == 1,
            postal_code: res.flags.postal_code == 1,
            state:       res.flags.state == 1,
            city:        res.flags.city == 1
          }, res.options || {}, !!autoShowCityPopup);
        }
      });
      return;
    }

    var flags = { shrt_code: false, zone: false, postal_code: false, state: false, city: false };
    if (!partnerId || partnerId === '0') {
      $('#calc_partner option').each(function() {
        if ($(this).val() && $(this).val() !== '0') {
          if ($(this).attr('data-shrt_code') == '1') flags.shrt_code = true;
          if ($(this).attr('data-zone') == '1') flags.zone = true;
          if ($(this).attr('data-postal_code') == '1') flags.postal_code = true;
          if ($(this).attr('data-state') == '1') flags.state = true;
          if ($(this).attr('data-city') == '1') flags.city = true;
        }
      });
    } else {
      var $opt = $('#calc_partner option:selected');
      flags.shrt_code   = ($opt.attr('data-shrt_code') == '1');
      flags.zone        = ($opt.attr('data-zone') == '1');
      flags.postal_code = ($opt.attr('data-postal_code') == '1');
      flags.state       = ($opt.attr('data-state') == '1');
      flags.city        = ($opt.attr('data-city') == '1');
    }
    applyPartnerRateFlagsUI(flags, {}, false);
  }

  // Bind Select2 to modal when modal opens
  $(document).ready(function() {
    updatePartnerRateFieldsVisibility(false);
    $('#calc_partner, #calc_dest_country, #calc_service').on('change', function() {
      updatePartnerRateFieldsVisibility(false);
      checkLiveBoxAllowance();
    });

    $(document).on('click', '.btn-enter-box-weights', function() {
      var pid = $(this).attr('data-partner');
      var srv = $(this).attr('data-service');
      var lim = parseFloat($(this).attr('data-limit')) || 0;
      var msg = $(this).attr('data-msg') || '';
      if (pid) $('#calc_partner').val(pid).trigger('change');
      if (srv) $('#calc_service').val(srv);
      var cw = parseFloat($('#calc_actual_weight').val()) || 0;
      var suggested = [];
      if (lim > 0 && cw > lim) {
        var rem = cw;
        while (rem > 0.0001) {
          var part = rem > lim ? lim : Math.round(rem * 1000) / 1000;
          suggested.push(part);
          rem = Math.round((rem - part) * 1000) / 1000;
        }
      }
      showMultiBoxUI(lim, msg, suggested);
    });

    // Cascade Postal Code / State / Zone -> City popup
    $('#calc_rate_postal_code, #calc_state, #calc_zone, #calc_shrt_code').on('input change', function() {
      var isPostal = (this.id === 'calc_rate_postal_code');
      if (isPostal) {
        $('#calc_rate_city').val('');
      }
      clearTimeout(ratePostalCascadeTimer);
      ratePostalCascadeTimer = setTimeout(function() {
        var hasPostal = $.trim($('#calc_rate_postal_code').val() || '') !== '';
        updatePartnerRateFieldsVisibility(isPostal && hasPostal);
      }, 250);
    });

    $('#calc_rate_city').on('focus input', function() {
      renderRateCityPopup($(this).val());
    });

    $(document).on('click', '.rate-city-item', function() {
      var chosen = $(this).attr('data-city') || '';
      $('#calc_rate_city').val(chosen);
      $('#rate_city_suggestions_box').hide();
    });
    $('#calc_dest_country, #calc_service, #calc_state').on('change input', function() {
      checkLiveBoxAllowance();
    });

    $('#rateCalculatorModal').on('shown.bs.modal', function () {
      updatePartnerRateFieldsVisibility();
      if ($.fn.select2) {
        $('#calc_dest_country').select2({
          dropdownParent: $('#rateCalculatorModal'),
          width: '100%'
        });
      }
      window.updateChargeableWeightLive();
    });

    // Delegated click listener for any rate calculator launcher buttons
    $(document).on('click', '#btnOpenRateCalcModal, #navRateCalcBtn, .btn-trigger-rate-calc', function(e) {
      e.preventDefault();
      window.openRateCalculatorModal(e);
    });

    // ==============================================================
    // LIVE SUGGESTION LISTENERS FOR ZIP & CITY INPUTS
    // ==============================================================

    // ZIP input live typing and focus
    $('#calc_pincode').on('input focus', function() {
      var q = $(this).val().trim();
      fetchOdaSuggestions('zip', q, 'pincode_suggestions_box', 'pincode_spinner');
    });

    // City input live typing and focus
    $('#calc_city').on('input focus', function() {
      var q = $(this).val().trim();
      fetchOdaSuggestions('city', q, 'city_suggestions_box', 'city_spinner');
    });

    // Handle suggestion item click (populates inputs and sets preview badge)
    $(document).on('click', '.oda-sugg-item', function(e) {
      e.preventDefault();
      var zip = $(this).attr('data-zip');
      var city = $(this).attr('data-city');
      var partner = $(this).attr('data-partner');
      var rate = $(this).attr('data-rate');
      var tm = $(this).attr('data-transit-mode');

      if (zip) $('#calc_pincode').val(zip);
      if (city) $('#calc_city').val(city);
      if (tm && $('#calc_transit_mode').val() === 'All') {
        var tmVal = tm.toLowerCase();
        if ($('#calc_transit_mode option[value="' + tmVal + '"]').length) {
          $('#calc_transit_mode').val(tmVal);
        }
      }

      var hintText = (zip ? 'ZIP ' + zip + ' ' : '') + (city ? '(' + city + ') ' : '') + (tm ? '• Mode: ' + tm + ' ' : '') + '• Carrier: ' + partner + ' • ' + rate;
      $('#calc_oda_preview_text').text(hintText);
      $('#calc_oda_preview').slideDown();

      $('.oda-suggestions-menu').hide();
    });

    // Re-fetch suggestions when transit mode changes if input is present
    $('#calc_transit_mode').on('change', function() {
      var pinVal = $('#calc_pincode').val().trim();
      var cityVal = $('#calc_city').val().trim();
      if (pinVal) {
        fetchOdaSuggestions('zip', pinVal, 'pincode_suggestions_box', 'pincode_spinner');
      } else if (cityVal) {
        fetchOdaSuggestions('city', cityVal, 'city_suggestions_box', 'city_spinner');
      }
    });

    // Keyboard navigation (Arrow Down, Arrow Up, Enter, Escape)
    $('#calc_pincode, #calc_city').on('keydown', function(e) {
      var isZip = (this.id === 'calc_pincode');
      var $box = isZip ? $('#pincode_suggestions_box') : $('#city_suggestions_box');
      if (!$box.is(':visible')) return;

      var $items = $box.find('.oda-sugg-item');
      if (!$items.length) return;

      var $active = $items.filter('.active');
      var idx = $items.index($active);

      if (e.keyCode === 40) { // Arrow Down
        e.preventDefault();
        if (idx < $items.length - 1) {
          $items.removeClass('active');
          $items.eq(idx + 1).addClass('active')[0].scrollIntoView({ block: 'nearest' });
        } else {
          $items.removeClass('active');
          $items.eq(0).addClass('active')[0].scrollIntoView({ block: 'nearest' });
        }
      } else if (e.keyCode === 38) { // Arrow Up
        e.preventDefault();
        if (idx > 0) {
          $items.removeClass('active');
          $items.eq(idx - 1).addClass('active')[0].scrollIntoView({ block: 'nearest' });
        } else {
          $items.removeClass('active');
          $items.eq($items.length - 1).addClass('active')[0].scrollIntoView({ block: 'nearest' });
        }
      } else if (e.keyCode === 13) { // Enter key
        if ($active.length) {
          e.preventDefault();
          $active.trigger('click');
        }
      } else if (e.keyCode === 27) { // Escape key
        $box.hide();
      }
    });

    // Clear inputs and ODA preview when Destination Country changes
    $('#calc_dest_country').on('change', function() {
      $('#calc_pincode').val('');
      $('#calc_city').val('');
      $('#calc_oda_preview').hide();
      $('.oda-suggestions-menu').hide();
    });

    // Close suggestion menus when clicking outside
    $(document).on('click', function(e) {
      if (!$(e.target).closest('#calc_pincode, #calc_city, #calc_rate_city, #calc_rate_postal_code, .oda-suggestions-menu').length) {
        $('.oda-suggestions-menu').hide();
      }
    });
  });
})();
</script>
