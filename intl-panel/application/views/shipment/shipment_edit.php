<div class="row">
  <div class="col-md-12">
    <div class="box box-primary">
      <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-pencil-square-o"></i> Edit International Shipment Booking - <strong><?php echo !empty($shipment->awb_number) ? htmlspecialchars($shipment->awb_number) : 'DRAFT #' . $shipment->id; ?></strong></h3>
        <div class="pull-right" style="display: flex; align-items: center; gap: 6px;">
          <?php if ($shipment->status === 'Draft'): ?>
            <button type="button" class="btn btn-warning btn-sm" onclick="$('#saveDraftForm').click();" title="Save current progress as Draft from any tab">
              <i class="fa fa-save"></i> Save as Draft
            </button>
          <?php endif; ?>
          <a href="<?php echo site_url('shipments'); ?>" class="btn btn-default btn-sm"><i class="fa fa-list"></i> Back to Shipment List</a>
          <span class="label label-danger" style="font-size: 12px; padding: 5px; display: inline-block;">Office Staff Only</span>
        </div>
      </div>
      
      <?php echo form_open('shipments/edit/' . $shipment->id, array('id' => 'bookingForm')); ?>
        <div class="box-body" style="padding: 20px;">
          
          <!-- Tab Navigation -->
          <ul class="nav nav-tabs nav-justified" id="bookingTabs" style="margin-bottom: 25px;">
            <li class="active"><a href="#tab-sender" data-toggle="tab">Tab 1: Sender Info</a></li>
            <li><a href="#tab-receiver" data-toggle="tab">Tab 2: Receiver Info</a></li>
            <li><a href="#tab-consignment" data-toggle="tab" id="nav-tab-consignment">Tab 3: Consignment</a></li>
            <li><a href="#tab-boxes" data-toggle="tab" id="nav-tab-boxes">Tab 4: Box Details</a></li>
            <li><a href="#tab-contents" data-toggle="tab">Tab 5: Contents</a></li>
            <li><a href="#tab-status" data-toggle="tab">Tab 6: Review & Save</a></li>
          </ul>

          <div class="tab-content">
            <input type="hidden" name="save_mode" id="save_mode" value="<?php echo ($shipment->status === 'Draft') ? 'draft' : 'final'; ?>">
            
            <!-- TAB 1: SENDER INFORMATION -->
            <div class="tab-pane active" id="tab-sender">
              <h4 style="font-weight: 700; margin-bottom: 20px;" class="text-blue"><i class="fa fa-user"></i> Exporter / Sender Details</h4>
              <div class="row">
                <div class="col-md-12 form-group">
                  <label id="customer_id_label">Exporter Customer Account <span class="text-danger">*</span></label>
                  <select name="customer_id" class="form-control" required>
                    <option value="">Select customer login profile</option>
                    <?php foreach($customers as $c): ?>
                      <option value="<?php echo $c->id; ?>" <?php echo ($c->id == $shipment->customer_id) ? 'selected' : ''; ?>><?php echo $c->name; ?> <?php echo $c->company_name ? '('.$c->company_name.')' : ''; ?></option>
                    <?php endforeach; ?>
                  </select>
                  <?php if ($shipment->status === 'Draft'): ?>
                    <div class="checkbox" style="margin-top: 8px;">
                      <label>
                        <input type="checkbox" name="create_customer_account" id="create_customer_account" value="1">
                        <strong>Enter fresh sender &amp; create customer account automatically</strong> (Using sender's details and email as username)
                      </label>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12 form-group">
                  <label>Booked on behalf of <small class="text-muted">(Optional)</small></label>
                  <input type="text" name="booked_on_behalf_of" class="form-control" value="<?php echo htmlspecialchars($shipment->booked_on_behalf_of ?? ''); ?>" placeholder="Enter person / company name booked on behalf of">
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 form-group">
                  <label>Sender Full Name <span class="text-danger">*</span></label>
                  <input type="text" name="sender_name" class="form-control" placeholder="Exporter Name" value="<?php echo htmlspecialchars($shipment->sender_name); ?>" required>
                </div>
                <div class="col-md-6 form-group">
                  <label>Company Name</label>
                  <input type="text" name="sender_company" class="form-control" placeholder="Sender Business Legal Name" value="<?php echo htmlspecialchars($shipment->sender_company); ?>">
                </div>
              </div>
              <div class="row">
                <div class="col-md-4 form-group">
                  <label>Mobile Number <span class="text-danger">*</span></label>
                  <input type="text" name="sender_mobile" class="form-control" placeholder="Primary phone number" value="<?php echo htmlspecialchars($shipment->sender_mobile); ?>" required>
                </div>
                <div class="col-md-4 form-group">
                  <label>WhatsApp Number</label>
                  <input type="text" name="sender_whatsapp" class="form-control" placeholder="WhatsApp number" value="<?php echo htmlspecialchars(isset($shipment->sender_whatsapp) ? $shipment->sender_whatsapp : ''); ?>">
                </div>
                <div class="col-md-4 form-group">
                  <label>Alternate Mobile</label>
                  <input type="text" name="sender_alt_mobile" class="form-control" placeholder="Secondary contact number" value="<?php echo htmlspecialchars($shipment->sender_alt_mobile); ?>">
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 form-group">
                  <label>Email Address <span class="text-danger">*</span></label>
                  <input type="email" name="sender_email" class="form-control" placeholder="sender@example.com" value="<?php echo htmlspecialchars($shipment->sender_email); ?>" required>
                </div>
                <div class="col-md-6 form-group">
                  <label>ZIP / Postal Code <span class="text-danger">*</span></label>
                  <input type="text" name="sender_zip" class="form-control" placeholder="PIN/ZIP code" value="<?php echo htmlspecialchars($shipment->sender_zip); ?>" required>
                </div>
              </div>
              <div class="form-group">
                <label>Street Address <span class="text-danger">*</span></label>
                <textarea name="sender_address" class="form-control" rows="2" placeholder="Full pickup address" required><?php echo htmlspecialchars($shipment->sender_address); ?></textarea>
              </div>
              <div class="row">
                <div class="col-md-4 form-group">
                  <label>City <span class="text-danger">*</span></label>
                  <input type="text" name="sender_city" class="form-control" value="<?php echo htmlspecialchars($shipment->sender_city); ?>" required>
                </div>
                <div class="col-md-4 form-group">
                  <label>State <span class="text-danger">*</span></label>
                  <input type="text" name="sender_state" class="form-control" value="<?php echo htmlspecialchars($shipment->sender_state); ?>" required>
                </div>
                <div class="col-md-4 form-group">
                  <label>Country <span class="text-danger">*</span></label>
                  <select name="sender_country_id" class="form-control" required>
                    <option value="">Select country</option>
                    <?php foreach($countries as $c): ?>
                      <option value="<?php echo $c->id; ?>" <?php echo ($c->id == $shipment->origin_country_id) ? 'selected' : ''; ?>><?php echo $c->country_name; ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              
              <div class="text-right" style="margin-top: 20px;">
                <button type="button" class="btn btn-primary" onclick="switchTab('#tab-receiver')">Next: Receiver Info <i class="fa fa-arrow-right"></i></button>
              </div>
            </div>

            <!-- TAB 2: RECEIVER INFORMATION -->
            <div class="tab-pane" id="tab-receiver">
              <h4 style="font-weight: 700; margin-bottom: 20px;" class="text-blue"><i class="fa fa-user"></i> Consignee / Receiver Details</h4>
              <div class="row">
                <div class="col-md-6 form-group">
                  <label>Receiver Full Name <span class="text-danger">*</span></label>
                  <input type="text" name="receiver_name" class="form-control" placeholder="Consignee Name" value="<?php echo htmlspecialchars($shipment->receiver_name); ?>" required>
                </div>
                <div class="col-md-6 form-group">
                  <label>Company Name</label>
                  <input type="text" name="receiver_company" class="form-control" placeholder="Consignee Business Name" value="<?php echo htmlspecialchars($shipment->receiver_company); ?>">
                </div>
              </div>
              <div class="row">
                <div class="col-md-4 form-group">
                  <label>Mobile Number <span class="text-danger">*</span></label>
                  <input type="text" name="receiver_mobile" class="form-control" placeholder="Consignee phone number" value="<?php echo htmlspecialchars($shipment->receiver_mobile); ?>" required>
                </div>
                <div class="col-md-4 form-group">
                  <label>WhatsApp Number</label>
                  <input type="text" name="receiver_whatsapp" class="form-control" placeholder="WhatsApp number" value="<?php echo htmlspecialchars(isset($shipment->receiver_whatsapp) ? $shipment->receiver_whatsapp : ''); ?>">
                </div>
                <div class="col-md-4 form-group">
                  <label>Alternate Mobile</label>
                  <input type="text" name="receiver_alt_mobile" class="form-control" placeholder="Secondary contact number" value="<?php echo htmlspecialchars($shipment->receiver_alt_mobile); ?>">
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 form-group">
                  <label>Email Address <span class="text-danger">*</span></label>
                  <input type="email" name="receiver_email" class="form-control" placeholder="receiver@example.com" value="<?php echo htmlspecialchars($shipment->receiver_email); ?>" required>
                </div>
                <div class="col-md-6 form-group">
                  <label>ZIP / Postal Code <span class="text-danger">*</span></label>
                  <input type="text" name="receiver_zip" id="receiver_zip" class="form-control" placeholder="Destination zip code" value="<?php echo htmlspecialchars($shipment->receiver_zip); ?>" required>
                </div>
              </div>
              <div class="form-group">
                <label>Street Address <span class="text-danger">*</span></label>
                <textarea name="receiver_address" class="form-control" rows="2" placeholder="Full delivery address" required><?php echo htmlspecialchars($shipment->receiver_address); ?></textarea>
              </div>
              <div class="row">
                <div class="col-md-4 form-group">
                  <label>City <span class="text-danger">*</span></label>
                  <input type="text" name="receiver_city" id="receiver_city" class="form-control" value="<?php echo htmlspecialchars($shipment->receiver_city); ?>" required>
                </div>
                <div class="col-md-4 form-group">
                  <label>State <span class="text-danger">*</span></label>
                  <input type="text" name="receiver_state" id="receiver_state" class="form-control" value="<?php echo htmlspecialchars($shipment->receiver_state); ?>" required>
                </div>
                <div class="col-md-4 form-group">
                  <label>Country <span class="text-danger">*</span></label>
                  <select name="receiver_country_id" id="receiver_country_id" class="form-control" required>
                    <option value="">Select country</option>
                    <?php foreach($countries as $c): ?>
                      <option value="<?php echo $c->id; ?>" <?php echo ($c->id == $shipment->destination_country_id) ? 'selected' : ''; ?>><?php echo $c->country_name; ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <!-- ODA Warning Alert in Tab 2 -->
              <div class="alert alert-warning" id="tab2_oda_alert" style="display:none; border-radius: 6px; margin-top: 15px; border-left: 5px solid #f39c12;">
                <h5 style="margin-top: 0; font-weight: bold;"><i class="fa fa-map-pin"></i> Out of Delivery Area (ODA) Surcharge Detected</h5>
                <p id="tab2_oda_desc" style="margin-bottom: 0; font-size: 13px;"></p>
              </div>

              <div style="margin-top: 20px; display: flex; justify-content: space-between;">
                <button type="button" class="btn btn-default" onclick="switchTab('#tab-sender')"><i class="fa fa-arrow-left"></i> Back</button>
                <button type="button" class="btn btn-primary" onclick="switchTab('#tab-consignment')">Next: Consignment <i class="fa fa-arrow-right"></i></button>
              </div>
            </div>

            <!-- TAB 3: CONSIGNMENT INFORMATION -->
            <div class="tab-pane" id="tab-consignment">
              <h4 style="font-weight: 700; margin-bottom: 20px;" class="text-blue"><i class="fa fa-info-circle"></i> Consignment Specifications</h4>
              
              <!-- Restricted items warning alerts box -->
              <div class="alert alert-warning" id="restricted_warn_box" style="display: none; border-radius: 8px;">
                <h5><i class="fa fa-warning"></i> <strong>Prohibited Commodity Alert for Destination country</strong></h5>
                <p id="restricted_warn_text"></p>
              </div>

              <div class="row">
                <?php if ($shipment->status === 'Draft'): ?>
                  <?php $has_manual_awb = !empty($shipment->awb_number); ?>
                  <div class="col-md-2 form-group">
                    <label>AWB Generation <span class="text-danger">*</span></label>
                    <select name="awb_type" id="awb_type" class="form-control" onchange="toggleAWBType()">
                      <option value="auto" <?php echo !$has_manual_awb ? 'selected' : ''; ?>>Auto Generated</option>
                      <option value="manual" <?php echo $has_manual_awb ? 'selected' : ''; ?>>Manual Entry</option>
                    </select>
                  </div>
                  <div class="col-md-2 form-group">
                    <label>AWB Number <span class="text-danger" id="awb_req_star" style="<?php echo $has_manual_awb ? 'display:inline;' : 'display:none;'; ?>">*</span></label>
                    <input type="text" name="awb_number" id="awb_number" class="form-control"
                           value="<?php echo $has_manual_awb ? htmlspecialchars($shipment->awb_number) : ''; ?>"
                           placeholder="<?php echo $has_manual_awb ? 'Enter AWB Number' : 'Auto Generated...'; ?>"
                           <?php echo $has_manual_awb ? '' : 'readonly'; ?>
                           style="background-color: <?php echo $has_manual_awb ? '#fff' : '#f7f9fa'; ?>; font-weight: bold; color: #000;">
                  </div>
                  <script>
                    function toggleAWBType() {
                      var type = document.getElementById('awb_type').value;
                      var input = document.getElementById('awb_number');
                      var star = document.getElementById('awb_req_star');
                      if (type === 'manual') {
                        input.readOnly = false;
                        input.required = true;
                        input.placeholder = "Enter AWB Number as INT41";
                        input.style.backgroundColor = "#fff";
                        star.style.display = "inline";
                      } else {
                        input.readOnly = true;
                        input.required = false;
                        input.value = "";
                        input.placeholder = "Auto Generated...";
                        input.style.backgroundColor = "#f7f9fa";
                        star.style.display = "none";
                      }
                    }
                  </script>
                <?php else: ?>
                  <div class="col-md-4 form-group">
                    <label>AWB Number</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($shipment->awb_number); ?>" disabled style="background-color: #f7f9fa; font-weight: bold; color: #000;">
                  </div>
                <?php endif; ?>
                <div class="col-md-4 form-group">
                  <label>Booking Date <span class="text-danger">*</span></label>
                  <input type="date" name="booking_date" class="form-control" value="<?php echo $shipment->booking_date; ?>" required>
                </div>
                <div class="col-md-4 form-group">
                  <label>Expected Delivery Date</label>
                  <input type="date" name="expected_delivery_date" class="form-control" value="<?php echo isset($shipment->expected_delivery_date) ? $shipment->expected_delivery_date : ''; ?>">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 form-group">
                  <label>Courier Partner <span class="text-danger">*</span></label>
                  <select name="courier_partner_id" id="courier_partner_id" class="form-control" required>
                    <option value="">Select partner</option>
                    <?php foreach($partners as $p): ?>
                      <option value="<?php echo $p->id; ?>" <?php echo ($p->id == $shipment->courier_partner_id) ? 'selected' : ''; ?>><?php echo $p->partner_name; ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 form-group">
                  <label>Forwarding Number <small class="text-muted">(Optional)</small></label>
                  <input type="text" name="forwarding_number" id="forwarding_number" class="form-control" value="<?php echo htmlspecialchars($shipment->forwarding_number ?? ''); ?>" placeholder="Enter partner forwarding / tracking number">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 form-group">
                  <label>Origin Country <span class="text-danger">*</span></label>
                  <select name="origin_country_id" id="origin_country_id" class="form-control" required>
                    <option value="">Select Origin</option>
                    <?php foreach($countries as $c): ?>
                      <option value="<?php echo $c->id; ?>" <?php echo ($c->id == $shipment->origin_country_id) ? 'selected' : ''; ?>><?php echo $c->country_name; ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-6 form-group">
                  <label>Destination Country <span class="text-danger">*</span></label>
                  <select name="destination_country_id" id="destination_country_id" class="form-control" required>
                    <option value="">Select Destination</option>
                    <?php foreach($countries as $c): ?>
                      <option value="<?php echo $c->id; ?>" <?php echo ($c->id == $shipment->destination_country_id) ? 'selected' : ''; ?> data-restricted="<?php echo htmlspecialchars($c->restricted_items); ?>"><?php echo $c->country_name; ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 form-group">
                  <label>Service Type <span class="text-danger">*</span></label>
                  <select name="service_type" id="service_type" class="form-control" required>
                    <option value="">Select Service</option>
                    <?php foreach($service_types as $st): ?>
                      <option value="<?php echo htmlspecialchars($st->service_name); ?>" <?php echo ($shipment->service_type == $st->service_name) ? 'selected' : ''; ?>><?php echo htmlspecialchars($st->service_name); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-6 form-group">
                  <label>Shipment Type <span class="text-danger">*</span></label>
                  <select name="shipment_type" class="form-control" required>
                    <option value="Non-Documents (Commercial Goods / Parcels)" <?php echo ($shipment->shipment_type == 'Non-Documents (Commercial Goods / Parcels)') ? 'selected' : ''; ?>>Non-Documents (Commercial Goods / Parcels)</option>
                    <option value="Non Documents ( Non Commercial Goods )" <?php echo ($shipment->shipment_type == 'Non Documents ( Non Commercial Goods )') ? 'selected' : ''; ?>>Non Documents ( Non Commercial Goods )</option>
                    <option value="Documents (Paper / Files)" <?php echo ($shipment->shipment_type == 'Documents (Paper / Files)') ? 'selected' : ''; ?>>Documents (Paper / Files)</option>
                  </select>
                </div>
              </div>

              <div style="margin-top: 20px; display: flex; justify-content: space-between;">
                <button type="button" class="btn btn-default" onclick="switchTab('#tab-receiver')"><i class="fa fa-arrow-left"></i> Back</button>
                <button type="button" class="btn btn-primary" onclick="switchTab('#tab-boxes')">Next: Box details <i class="fa fa-arrow-right"></i></button>
              </div>
            </div>

            <!-- TAB 4: BOX DETAILS (DYNAMIC GRID) -->
            <div class="tab-pane" id="tab-boxes">
              <h4 style="font-weight: 700; margin-bottom: 20px;" class="text-blue"><i class="fa fa-cube"></i> Dimension & Weight details</h4>
              <p class="text-muted">Enter dimensions of boxes to calculate volumetric weights. Volumetric weight formula: <code>Length x Width x Height ÷ 5000</code>.</p>
              
              <table class="table table-bordered table-striped" id="boxTable">
                <thead>
                  <tr class="bg-gray">
                    <th>Box No</th>
                    <th>Length (cm)</th>
                    <th>Width (cm)</th>
                    <th>Height (cm)</th>
                    <th>Actual Weight (kg)</th>
                    <th>Volumetric (kg)</th>
                    <th>Box Chargeable (kg)</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if(!empty($boxes)): ?>
                    <?php foreach($boxes as $idx => $box): ?>
                      <tr class="box-row">
                        <td><input type="text" name="box_number[]" class="form-control box-num" value="<?php echo $box->box_number; ?>" readonly style="background-color:#eee;"></td>
                        <td><input type="number" step="0.1" name="length[]" class="form-control box-len" value="<?php echo $box->length; ?>" placeholder="cm" required min="1"></td>
                        <td><input type="number" step="0.1" name="width[]" class="form-control box-width" value="<?php echo $box->width; ?>" placeholder="cm" required min="1"></td>
                        <td><input type="number" step="0.1" name="height[]" class="form-control box-height" value="<?php echo $box->height; ?>" placeholder="cm" required min="1"></td>
                        <td><input type="number" step="0.001" name="actual_weight[]" class="form-control box-actual" value="<?php echo $box->actual_weight; ?>" placeholder="kg" required min="0.01"></td>
                        <td><input type="text" name="volumetric_weight[]" class="form-control box-volumetric" value="<?php echo $box->volumetric_weight; ?>" readonly style="background-color:#eee; font-weight:bold;"></td>
                        <td><input type="text" class="form-control box-chargeable" value="<?php echo ceil(round(max(floatval($box->actual_weight), floatval($box->volumetric_weight)), 3)); ?>" readonly style="background-color:#eafaf1; font-weight:bold; color:#008d4c;"></td>
                        <td><button type="button" class="btn btn-danger btn-sm delete-box-btn" <?php echo ($idx == 0) ? 'disabled' : ''; ?>><i class="fa fa-trash"></i></button></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr class="box-row">
                      <td><input type="text" name="box_number[]" class="form-control box-num" value="1" readonly style="background-color:#eee;"></td>
                      <td><input type="number" step="0.1" name="length[]" class="form-control box-len" placeholder="cm" required min="1"></td>
                      <td><input type="number" step="0.1" name="width[]" class="form-control box-width" placeholder="cm" required min="1"></td>
                      <td><input type="number" step="0.1" name="height[]" class="form-control box-height" placeholder="cm" required min="1"></td>
                      <td><input type="number" step="0.001" name="actual_weight[]" class="form-control box-actual" placeholder="kg" required min="0.01"></td>
                      <td><input type="text" name="volumetric_weight[]" class="form-control box-volumetric" readonly style="background-color:#eee; font-weight:bold;"></td>
                      <td><input type="text" class="form-control box-chargeable" readonly style="background-color:#eafaf1; font-weight:bold; color:#008d4c;"></td>
                      <td><button type="button" class="btn btn-danger btn-sm delete-box-btn" disabled><i class="fa fa-trash"></i></button></td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>

              <button type="button" class="btn btn-success btn-sm" id="addBoxBtn" style="margin-bottom: 25px;"><i class="fa fa-plus"></i> Add Box Row</button>

              <!-- Calculated weight summaries -->
              <div class="row well well-sm" style="margin: 0; background: #fcfcfc;">
                <div class="col-sm-4 text-center">
                  <h5>Total Actual Weight:</h5>
                  <h4 style="font-weight: 700;" id="total_actual_text"><?php echo $shipment->total_weight; ?> kg</h4>
                  <input type="hidden" name="total_weight_val" id="total_weight_val" value="<?php echo $shipment->total_weight; ?>">
                </div>
                <div class="col-sm-4 text-center" style="border-left: 1px solid #ddd; border-right: 1px solid #ddd;">
                  <h5>Total Volumetric Weight:</h5>
                  <h4 style="font-weight: 700;" id="total_volumetric_text"><?php echo $shipment->total_volumetric_weight; ?> kg</h4>
                  <input type="hidden" name="total_volumetric_val" id="total_volumetric_val" value="<?php echo $shipment->total_volumetric_weight; ?>">
                </div>
                <div class="col-sm-4 text-center">
                  <h5 class="text-blue"><strong>Chargeable Weight:</strong></h5>
                  <h3 style="font-weight: 700; margin-top: 5px;" class="text-blue" id="chargeable_weight_text"><?php echo $shipment->chargeable_weight; ?> kg</h3>
                  <input type="hidden" name="chargeable_weight_val" id="chargeable_weight_val" value="<?php echo $shipment->chargeable_weight; ?>">
                </div>
              </div>

              <!-- Rate calculations details -->
              <div class="row" style="margin-top: 25px;">
                <div class="col-md-6 col-md-offset-3">
                  <div class="panel panel-info" style="border-radius: 8px;">
                    <div class="panel-heading" style="font-weight: bold;"><i class="fa fa-calculator"></i> Shipping cost calculator</div>
                    <div class="panel-body text-center" style="padding: 20px;">
                      <button type="button" class="btn btn-info btn-block btn-lg" id="btn-calc-charges" disabled><i class="fa fa-refresh"></i> Look up rates</button>
                      
                      <div id="cost_summary_box" style="display: none; margin-top: 20px; text-align: left;">
                        <table class="table table-condensed">
                          <tr><th>Base Rate:</th><td class="text-right" id="res_base">₹0.00</td></tr>
                           <tr><th>Fuel Surcharge (<span id="res_fuel_p">0</span>%):</th><td class="text-right" id="res_fuel">₹0.00</td></tr>
                          <tr><th>Handling Charges:</th><td class="text-right" id="res_handling">₹0.00</td></tr>
                          <tr><th>Insurance Charges:</th><td class="text-right" id="res_insurance">₹0.00</td></tr>
                          <tr class="info" style="font-size: 16px; font-weight: bold;">
                            <th>Estimated Total:</th><td class="text-right" id="res_total">₹<?php echo number_format($shipment->estimated_charges, 2); ?></td>
                          </tr>
                        </table>
                      </div>
                      
                      <!-- ODA Surcharge Alert Box in Tab 4 -->
                      <div id="tab4_oda_alert_box" class="alert alert-warning text-left" style="display: none; margin-top: 15px; border-radius: 6px; border-left: 5px solid #f39c12;">
                        <h5 style="margin-top: 0; font-weight: bold;"><i class="fa fa-truck"></i> Out of Delivery Area (ODA) Surcharge Detected</h5>
                        <p id="tab4_oda_text" style="font-size: 13px; margin-bottom: 4px;"></p>
                        <div id="tab4_oda_formula_badge" style="font-size: 12px; font-weight: 600; color: #8a6d3b;"></div>
                      </div>

                      <div class="form-group text-left" style="margin-top: 20px;">
                        <label>Billing Charge Breakup</label>
                        <table class="table table-bordered table-condensed" id="chargesTable">
                          <thead>
                            <tr>
                              <th>Charge Type</th>
                              <th>Amount (₹)</th>
                              <th style="width: 50px;"></th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php if(!empty($charges)): ?>
                              <?php foreach($charges as $charge): ?>
                              <tr>
                                <td>
                                  <select name="charge_type_id[]" class="form-control charge-type">
                                    <option value="">Select Charge</option>
                                    <?php foreach($charge_types as $ct): ?>
                                    <option value="<?php echo $ct->id; ?>" <?php echo ($charge->charge_type_id == $ct->id) ? 'selected' : ''; ?>><?php echo $ct->charge_name; ?></option>
                                    <?php endforeach; ?>
                                  </select>
                                </td>
                                <td><input type="number" step="0.01" name="charge_amount[]" class="form-control charge-amount" oninput="calculateTotalCharges()" value="<?php echo $charge->amount; ?>" placeholder="0.00"></td>
                                <td><button type="button" class="btn btn-sm btn-danger btn-remove-charge"><i class="fa fa-times"></i></button></td>
                              </tr>
                              <?php endforeach; ?>
                            <?php else: ?>
                              <tr>
                                <td>
                                  <select name="charge_type_id[]" class="form-control charge-type">
                                    <option value="">Select Charge</option>
                                    <?php foreach($charge_types as $ct): ?>
                                    <option value="<?php echo $ct->id; ?>"><?php echo $ct->charge_name; ?></option>
                                    <?php endforeach; ?>
                                  </select>
                                </td>
                                <td><input type="number" step="0.01" name="charge_amount[]" class="form-control charge-amount" oninput="calculateTotalCharges()" placeholder="0.00"></td>
                                <td><button type="button" class="btn btn-sm btn-danger btn-remove-charge"><i class="fa fa-times"></i></button></td>
                              </tr>
                            <?php endif; ?>
                          </tbody>
                          <tfoot>
                            <tr>
                              <td colspan="3"><button type="button" class="btn btn-sm btn-default" id="btnAddCharge"><i class="fa fa-plus"></i> Add Charge</button></td>
                            </tr>
                          </tfoot>
                        </table>
                      </div>

                      <div class="form-group text-left" style="margin-top: 10px;">
                        <label>Total Billing Charges (inclusive of GST) (₹) <span class="text-danger">*</span></label>
                        <div class="input-group">
                          <span class="input-group-addon" style="font-weight: bold; background: #eee;">₹</span>
                          <input type="number" step="0.01" min="0.01" name="estimated_charges_val" id="estimated_charges_val" class="form-control input-lg" style="font-weight: bold; color: #0073b7;" value="<?php echo $shipment->estimated_charges; ?>" placeholder="0.00" required readonly>
                        </div>
                        <p class="help-block" style="font-size: 11px;">Calculated automatically from breakup charges.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div style="margin-top: 20px; display: flex; justify-content: space-between;">
                <button type="button" class="btn btn-default" onclick="switchTab('#tab-consignment')"><i class="fa fa-arrow-left"></i> Back</button>
                <button type="button" class="btn btn-primary" onclick="switchTab('#tab-contents')">Next: Contents <i class="fa fa-arrow-right"></i></button>
              </div>
            </div>

            <!-- TAB 5: SHIPMENT CONTENTS -->
            <div class="tab-pane" id="tab-contents">
              <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 20px; border-bottom: 1px solid #eef2f5; padding-bottom: 12px;">
                <div>
                  <h4 style="font-weight: 700; margin: 0 0 5px 0;" class="text-blue"><i class="fa fa-list"></i> Consignment contents invoice items</h4>
                  <p class="text-muted" style="margin: 0;">Enter individual items inside the package for customs declaration invoices.</p>
                </div>
                <div style="display: flex; gap: 8px; margin-top: 5px; flex-wrap: wrap;">
                  <a href="<?php echo site_url('shipments/export-items/' . $shipment->id); ?>" class="btn btn-info btn-sm" style="font-weight: 600;" title="Download current consignment items as Excel (.xls)">
                    <i class="fa fa-file-excel-o"></i> Download Items (.xls)
                  </a>
                  <a href="<?php echo site_url('shipments/download-items-template'); ?>" class="btn btn-default btn-sm" style="font-weight: 600; border-color: #27ae60; color: #27ae60;" title="Download sample Excel template format (.xls)">
                    <i class="fa fa-download"></i> Sample Template (.xls)
                  </a>
                  <button type="button" class="btn btn-primary btn-sm" style="font-weight: 600;" data-toggle="modal" data-target="#importItemsModal">
                    <i class="fa fa-file-excel-o"></i> Import from Excel / CSV
                  </button>
                </div>
              </div>

              <!-- Format & Bulk Import Quick Callout -->
              <div class="alert alert-info alert-dismissible" style="background-color: #ebf5fb !important; border: 1px solid #bce8f1 !important; color: #001f3f !important; margin-bottom: 20px; border-radius: 6px;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true" style="color: #001f3f !important; opacity: 0.7;">×</button>
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                  <div style="color: #001f3f !important; font-size: 13px;">
                    <i class="fa fa-info-circle" style="color: #001f3f !important;"></i> <strong style="color: #001f3f !important;">Bulk Upload Option:</strong> <span style="color: #001f3f !important;">You can enter items row-by-row below or use</span> <strong style="color: #001f3f !important;">Import from Excel / CSV</strong> <span style="color: #001f3f !important;">to populate package items automatically.</span>
                  </div>
                  <div>
                    <a href="<?php echo site_url('shipments/download-items-template'); ?>" class="btn btn-xs btn-success" style="font-weight: 600;">
                      <i class="fa fa-download"></i> Get Sample Template (.xls)
                    </a>
                  </div>
                </div>
              </div>

              <div class="table-responsive">
                <table class="table table-bordered table-striped" id="itemTable">
                  <thead>
                    <tr class="bg-gray">
                      <th style="width: 50px; text-align: center;">S.No</th>
                      <th>Description <span class="text-danger">*</span></th>
                      <th>HS Code</th>
                      <th style="width: 100px;">Qty <span class="text-danger">*</span></th>
                      <th style="width: 150px;">Unit Value (₹) <span class="text-danger">*</span></th>
                      <th style="width: 150px;">Total Value (₹)</th>
                      <th>Country of Origin</th>
                      <th style="width: 80px;">Box No</th>
                      <th style="width: 50px;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if(!empty($items)): ?>
                      <?php foreach($items as $idx => $item): ?>
                        <tr class="item-row">
                          <td class="item-sno text-center" style="vertical-align: middle; font-weight: 600;"><?php echo $idx + 1; ?></td>
                          <td><input type="text" name="item_desc[]" class="form-control" value="<?php echo htmlspecialchars($item->item_description); ?>" placeholder="Item description" required></td>
                          <td><input type="text" name="item_hscode[]" class="form-control" value="<?php echo htmlspecialchars($item->hs_code); ?>" placeholder="HS code"></td>
                          <td><input type="number" name="item_qty[]" class="form-control item-qty" value="<?php echo $item->quantity; ?>" required min="1"></td>
                          <td><input type="number" step="0.01" name="item_value[]" class="form-control item-val" value="<?php echo $item->unit_value; ?>" placeholder="0.00" required min="0.01"></td>
                          <td><input type="text" name="item_total[]" class="form-control item-total" value="<?php echo $item->total_value; ?>" readonly style="background-color:#eee; font-weight:bold;"></td>
                          <td>
                            <select name="item_origin[]" class="form-control" required>
                              <option value="">Select country</option>
                              <?php foreach($countries as $c): ?>
                                <option value="<?php echo $c->id; ?>" <?php echo ($c->id == $item->country_of_origin_id) ? 'selected' : ''; ?>><?php echo $c->country_name; ?></option>
                              <?php endforeach; ?>
                            </select>
                          </td>
                          <td><input type="number" name="item_box_no[]" class="form-control" value="<?php echo isset($item->box_no) && $item->box_no ? $item->box_no : 1; ?>" required min="1"></td>
                          <td><button type="button" class="btn btn-danger btn-sm delete-item-btn" <?php echo ($idx == 0 && count($items) == 1) ? 'disabled' : ''; ?>><i class="fa fa-trash"></i></button></td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr class="item-row">
                        <td class="item-sno text-center" style="vertical-align: middle; font-weight: 600;">1</td>
                        <td><input type="text" name="item_desc[]" class="form-control" placeholder="Item description" required></td>
                        <td><input type="text" name="item_hscode[]" class="form-control" placeholder="HS code"></td>
                        <td><input type="number" name="item_qty[]" class="form-control item-qty" value="1" required min="1"></td>
                        <td><input type="number" step="0.01" name="item_value[]" class="form-control item-val" placeholder="0.00" required min="0.01"></td>
                        <td><input type="text" name="item_total[]" class="form-control item-total" readonly style="background-color:#eee; font-weight:bold;"></td>
                        <td>
                          <select name="item_origin[]" class="form-control" required>
                            <option value="">Select country</option>
                            <?php foreach($countries as $c): ?>
                              <option value="<?php echo $c->id; ?>" <?php echo ($c->id == 1) ? 'selected' : ''; ?>><?php echo $c->country_name; ?></option>
                            <?php endforeach; ?>
                          </select>
                        </td>
                        <td><input type="number" name="item_box_no[]" class="form-control" value="1" required min="1"></td>
                        <td><button type="button" class="btn btn-danger btn-sm delete-item-btn" disabled><i class="fa fa-trash"></i></button></td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>

              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 10px;">
                <div style="display: flex; gap: 8px;">
                  <button type="button" class="btn btn-success btn-sm" id="addItemBtn"><i class="fa fa-plus"></i> Add Item Row</button>
                  <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#importItemsModal"><i class="fa fa-file-excel-o"></i> Import Excel / CSV</button>
                  <a href="<?php echo site_url('shipments/download-items-template'); ?>" class="btn btn-default btn-sm"><i class="fa fa-download text-green"></i> Sample Template</a>
                </div>
                <div>
                  <button type="button" class="btn btn-default btn-sm text-danger" id="btnClearItemsBtn" title="Clear all item rows"><i class="fa fa-trash"></i> Clear All Rows</button>
                </div>
              </div>

              <div class="row well well-sm" style="margin: 0; background: #fcfcfc;">
                <div class="col-xs-12 text-right">
                  <h4>Total Declared Customs Value: <strong class="text-blue" id="declared_value_text">₹<?php echo number_format($shipment->total_declared_value, 2); ?></strong></h4>
                  <input type="hidden" name="total_declared_val" id="total_declared_val" value="<?php echo $shipment->total_declared_value; ?>">
                </div>
              </div>

              <div style="margin-top: 20px; display: flex; justify-content: space-between;">
                <button type="button" class="btn btn-default" onclick="switchTab('#tab-boxes')"><i class="fa fa-arrow-left"></i> Back</button>
                <button type="button" class="btn btn-primary" onclick="switchTab('#tab-status')">Next: Review & Save <i class="fa fa-arrow-right"></i></button>
              </div>
            </div>

            <!-- TAB 6: REVIEW & SAVE -->
            <div class="tab-pane" id="tab-status">
              <h4 style="font-weight: 700; margin-bottom: 20px;" class="text-blue"><i class="fa fa-shield"></i> Save Modified Booking</h4>
              <p class="text-muted">Save your edits and update the system records:</p>

              <div class="row">
                <div class="col-md-6 col-md-offset-3">
                  <div class="panel panel-warning" style="border-radius: 8px;">
                    <div class="panel-heading" style="font-weight: bold;"><i class="fa fa-warning"></i> Attention Needed</div>
                    <div class="panel-body">
                      <ul>
                        <li>Recalculated weights and booking rates will update the customer ledger debit statement.</li>
                        <li>Existing invoices and accounts records will be updated automatically with new price quotes.</li>
                        <li>Digital signature and customer KYC records are preserved.</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>

              <div style="margin-top: 30px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                <a href="<?php echo site_url('shipments'); ?>" class="btn btn-default btn-lg"><i class="fa fa-arrow-left"></i> Back to Shipment List</a>
                <div style="display: flex; gap: 10px;">
                  <button type="button" class="btn btn-default btn-lg" onclick="switchTab('#tab-contents')"><i class="fa fa-arrow-left"></i> Back</button>
                  <?php if ($shipment->status === 'Draft'): ?>
                    <button type="button" class="btn btn-warning btn-lg" id="saveDraftForm"><i class="fa fa-save"></i> Save Draft</button>
                    <button type="button" class="btn btn-success btn-lg" id="submitBookingForm"><i class="fa fa-check-circle"></i> Finalize &amp; Generate AWB</button>
                  <?php else: ?>
                    <button type="button" class="btn btn-success btn-lg" id="submitBookingForm"><i class="fa fa-check-circle"></i> Save &amp; Update Booking</button>
                  <?php endif; ?>
                </div>
              </div>
            </div>

          </div>
        </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>

<!-- Modal: Import Consignment Items from Excel / CSV -->
<div class="modal fade" id="importItemsModal" tabindex="-1" role="dialog" aria-labelledby="importItemsModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" style="border-radius: 8px; overflow: hidden; box-shadow: 0 5px 25px rgba(0,0,0,0.2);">
      <div class="modal-header" style="background: linear-gradient(135deg, #3c8dbc, #286090); color: white;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; opacity: 0.9;"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="importItemsModalLabel" style="font-weight: 600;">
          <i class="fa fa-file-excel-o"></i> Import Consignment Items for Customs Declaration
        </h4>
      </div>
      <div class="modal-body" style="padding: 25px;">
        <!-- Format Instructions Alert -->
        <div class="panel panel-default" style="border-radius: 6px; border-color: #d9edf7;">
          <div class="panel-heading" style="background-color: #d9edf7; color: #31708f; font-weight: 600; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
            <span><i class="fa fa-info-circle"></i> Excel / CSV File Format & Columns Specification</span>
            <a href="<?php echo site_url('shipments/download-items-template'); ?>" class="btn btn-xs btn-success" style="font-weight: 600;">
              <i class="fa fa-download"></i> Download Sample Template (.xls)
            </a>
          </div>
          <div class="panel-body" style="font-size: 13px;">
            <p style="margin-bottom: 8px;">Ensure the first row in your spreadsheet contains column headers. You can use the columns listed below:</p>
            <div class="table-responsive">
              <table class="table table-bordered table-condensed text-center" style="background: #fff; margin-bottom: 8px; font-size: 12px;">
                <thead>
                  <tr class="bg-gray">
                    <th class="text-center" style="width: 8%;">S.No</th>
                    <th class="text-center" style="width: 25%;">Item Description <span class="text-danger">*</span></th>
                    <th class="text-center" style="width: 14%;">HS Code</th>
                    <th class="text-center" style="width: 10%;">Quantity <span class="text-danger">*</span></th>
                    <th class="text-center" style="width: 15%;">Unit Value (₹) <span class="text-danger">*</span></th>
                    <th class="text-center" style="width: 16%;">Country of Origin</th>
                    <th class="text-center" style="width: 12%;">Box No</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1</td>
                    <td class="text-left">Cotton Men T-Shirt</td>
                    <td>6109.10</td>
                    <td>2</td>
                    <td>499.00</td>
                    <td>India</td>
                    <td>1</td>
                  </tr>
                  <tr>
                    <td>2</td>
                    <td class="text-left">Leather Wallet</td>
                    <td>4202.31</td>
                    <td>1</td>
                    <td>850.00</td>
                    <td>India</td>
                    <td>1</td>
                  </tr>
                  <tr>
                    <td>3</td>
                    <td class="text-left">Handmade Wooden Artifacts</td>
                    <td>4420.10</td>
                    <td>3</td>
                    <td>1200.00</td>
                    <td>India</td>
                    <td>2</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul style="margin-bottom: 0; padding-left: 20px; color: #555;">
              <li><strong>Description & Unit Value</strong> are required for customs declaration.</li>
              <li><strong>Country of Origin</strong> will automatically match country names or ISO codes (defaults to India if not matched).</li>
              <li><strong>Supported formats:</strong> <code>.xls</code>, <code>.xlsx</code>, and <code>.csv</code>.</li>
            </ul>
          </div>
        </div>

        <form id="importItemsForm" enctype="multipart/form-data">
          <div class="form-group">
            <label for="excel_items_file" style="font-weight: 600;">Choose Spreadsheet File (.xls, .xlsx, .csv) <span class="text-danger">*</span></label>
            <input type="file" id="excel_items_file" name="items_file" class="form-control" accept=".xls,.xlsx,.csv" required style="padding: 6px 12px; height: auto;">
            <p class="help-block" id="selectedFileInfo" style="margin-bottom: 0;"></p>
          </div>

          <div class="form-group" style="background: #fbfbfb; padding: 12px 15px; border-radius: 6px; border: 1px solid #e9e9e9;">
            <label style="font-weight: 600; display: block; margin-bottom: 8px;">Import Mode:</label>
            <label class="radio-inline" style="font-weight: 500; cursor: pointer;">
              <input type="radio" name="import_mode" value="replace" checked> <strong>Replace existing items</strong> in the table
            </label>
            <label class="radio-inline" style="font-weight: 500; cursor: pointer; margin-left: 20px;">
              <input type="radio" name="import_mode" value="append"> <strong>Append</strong> to current items
            </label>
          </div>

          <div id="importLoadingState" style="display: none; margin: 15px 0;" class="text-center">
            <i class="fa fa-spinner fa-spin fa-2x text-blue"></i>
            <p style="margin-top: 8px; font-weight: 600;" class="text-muted">Reading and validating spreadsheet data...</p>
          </div>

          <div id="importAlertBox" style="display: none;"></div>
        </form>
      </div>
      <div class="modal-footer" style="background: #f8f9fa;">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="btnSubmitImportItems">
          <i class="fa fa-upload"></i> Upload & Import Items
        </button>
      </div>
    </div>
  </div>
</div>

<!-- jQuery Wizard and Dynamic Calculators Scripts -->
<script>
  function switchTab(selector) {
    $('#bookingTabs a[href="' + selector + '"]').tab('show');
  }

  $(document).ready(function() {
    
    // Auto-populate sender details on customer selection
    $('select[name="customer_id"]').change(function() {
      var customer_id = $(this).val();
      if (customer_id) {
        $.ajax({
          url: '<?php echo site_url("customer/ajax_get_customer/"); ?>' + customer_id,
          type: 'GET',
          dataType: 'json',
          success: function(response) {
            if (response.status === 'success' && response.data) {
              $('input[name="sender_name"]').val(response.data.name);
              $('input[name="sender_company"]').val(response.data.company_name);
              $('input[name="sender_mobile"]').val(response.data.mobile);
              $('input[name="sender_email"]').val(response.data.email);
              $('input[name="sender_zip"]').val(response.data.zip_code);
              $('input[name="sender_city"]').val(response.data.city);
              $('input[name="sender_state"]').val(response.data.state);
              $('textarea[name="sender_address"]').val(response.data.address);
              if (response.data.country_id) {
                  $('select[name="sender_country_id"]').val(response.data.country_id);
              }
            }
          }
        });
      }
    });
    
    // Alert restricted items warning on selecting destination country
    $('#destination_country_id').change(function() {
      var selected = $(this).find('option:selected');
      var restricted = selected.data('restricted');
      if (restricted) {
        $('#restricted_warn_text').html(restricted);
        $('#restricted_warn_box').slideDown();
      } else {
        $('#restricted_warn_box').slideUp();
      }
    });

    // Run restricted items warning check on load
    $('#destination_country_id').trigger('change');

    // BOX DETAILS DYNAMIC GRID ADD/REMOVE & AUTO-CALCULATORS
    function calculateBoxVolumetric(row) {
      var len = parseFloat(row.find('.box-len').val()) || 0;
      var width = parseFloat(row.find('.box-width').val()) || 0;
      var height = parseFloat(row.find('.box-height').val()) || 0;
      
      var volumetric = (len * width * height) / 5000;
      row.find('.box-volumetric').val(volumetric.toFixed(3));
      return volumetric;
    }

    function sumWeights() {
      var total_actual = 0;
      var total_volumetric = 0;
      var total_chargeable = 0;
      
      $('.box-row').each(function() {
        var row = $(this);
        calculateBoxVolumetric(row);
        
        var act = parseFloat(row.find('.box-actual').val()) || 0;
        var vol = parseFloat(row.find('.box-volumetric').val()) || 0;
        var higher = Math.max(act, vol);
        var box_chargeable = (higher > 0) ? Math.ceil(Math.round(higher * 1000) / 1000) : 0;
        row.find('.box-chargeable').val(box_chargeable);
        
        total_actual += act;
        total_volumetric += vol;
        total_chargeable += box_chargeable;
      });

      $('#total_actual_text').text(total_actual.toFixed(3) + ' kg');
      $('#total_volumetric_text').text(total_volumetric.toFixed(3) + ' kg');
      
      $('#total_weight_val').val(total_actual.toFixed(3));
      $('#total_volumetric_val').val(total_volumetric.toFixed(3));

      // Chargeable weight = sum of each box's rounded-up higher weight
      $('#chargeable_weight_text').text(total_chargeable.toFixed(3) + ' kg');
      $('#chargeable_weight_val').val(total_chargeable.toFixed(3));
    }

    // Bind inputs keyup/change
    $(document).on('keyup change', '.box-len, .box-width, .box-height, .box-actual', function() {
      sumWeights();
    });

    // Add Box Row
    $('#addBoxBtn').click(function() {
      var rowCount = $('.box-row').length + 1;
      var newRow = $('.box-row:first').clone();
      
      newRow.find('input').val('');
      newRow.find('.box-num').val(rowCount);
      newRow.find('.delete-box-btn').prop('disabled', false);
      
      $('#boxTable tbody').append(newRow);
      sumWeights();
    });

    // Remove Box Row
    $(document).on('click', '.delete-box-btn', function() {
      $(this).closest('.box-row').remove();
      
      // Re-number box rows
      var idx = 1;
      $('.box-row').each(function() {
        $(this).find('.box-num').val(idx++);
      });
      
      sumWeights();
    });

    // CONTENTS DYNAMIC GRID ADD/REMOVE & AUTO-CALCULATORS
    function calculateItemValue(row) {
      var qty = parseInt(row.find('.item-qty').val()) || 0;
      var val = parseFloat(row.find('.item-val').val()) || 0;
      var total = qty * val;
      row.find('.item-total').val(total.toFixed(2));
      return total;
    }

    function sumInvoiceValues() {
      var total_declared = 0;
      $('.item-row').each(function() {
        var row = $(this);
        var t = calculateItemValue(row);
        total_declared += t;
      });
      $('#declared_value_text').text('₹' + total_declared.toLocaleString('en-IN', {minimumFractionDigits: 2}));
      $('#total_declared_val').val(total_declared.toFixed(2));
    }

    $(document).on('keyup change', '.item-qty, .item-val', function() {
      sumInvoiceValues();
    });

    function updateItemDeleteButtons() {
      var count = $('.item-row').length;
      if (count <= 1) {
        $('.item-row:first .delete-item-btn').prop('disabled', true);
      } else {
        $('.delete-item-btn').prop('disabled', false);
      }
    }

    function renumberItemRows() {
      $('.item-row').each(function(index) {
        $(this).find('.item-sno').text(index + 1);
      });
    }

    function createItemRow(data, sno) {
      data = data || {};
      var desc = data.description || '';
      var hs = data.hscode || data.hs_code || '';
      var qty = (data.quantity !== undefined && data.quantity !== '') ? data.quantity : 1;
      var unitVal = (data.unit_value !== undefined && data.unit_value !== '') ? parseFloat(data.unit_value).toFixed(2) : '';
      var totalVal = (data.total_value !== undefined && data.total_value !== '') ? parseFloat(data.total_value).toFixed(2) : '';
      var countryId = data.country_id || 1;
      var boxNo = data.box_no || 1;
      var displaySno = sno !== undefined ? sno : ($('.item-row').length + 1);

      var countryOptions = $('.item-row:first select[name="item_origin[]"]').html();
      if (!countryOptions) {
        countryOptions = '<option value="1" selected>India</option>';
      }

      var $tr = $('<tr class="item-row">' +
        '<td class="item-sno text-center" style="vertical-align: middle; font-weight: 600;">' + displaySno + '</td>' +
        '<td><input type="text" name="item_desc[]" class="form-control" placeholder="Item description" required></td>' +
        '<td><input type="text" name="item_hscode[]" class="form-control" placeholder="HS code"></td>' +
        '<td><input type="number" name="item_qty[]" class="form-control item-qty" value="1" required min="1"></td>' +
        '<td><input type="number" step="0.01" name="item_value[]" class="form-control item-val" placeholder="0.00" required min="0.01"></td>' +
        '<td><input type="text" name="item_total[]" class="form-control item-total" readonly style="background-color:#eee; font-weight:bold;"></td>' +
        '<td><select name="item_origin[]" class="form-control" required>' + countryOptions + '</select></td>' +
        '<td><input type="number" name="item_box_no[]" class="form-control" value="1" required min="1"></td>' +
        '<td><button type="button" class="btn btn-danger btn-sm delete-item-btn"><i class="fa fa-trash"></i></button></td>' +
      '</tr>');

      $tr.find('input[name="item_desc[]"]').val(desc);
      $tr.find('input[name="item_hscode[]"]').val(hs);
      $tr.find('.item-qty').val(qty);
      $tr.find('.item-val').val(unitVal);
      $tr.find('.item-total').val(totalVal);
      $tr.find('select[name="item_origin[]"]').val(countryId);
      $tr.find('input[name="item_box_no[]"]').val(boxNo);

      return $tr;
    }

    $('#addItemBtn').click(function() {
      var newRow = $('.item-row:first').clone();
      newRow.find('input').val('');
      newRow.find('.item-qty').val(1);
      newRow.find('input[name="item_box_no[]"]').val(1);
      newRow.find('.delete-item-btn').prop('disabled', false);
      $('#itemTable tbody').append(newRow);
      renumberItemRows();
      updateItemDeleteButtons();
      sumInvoiceValues();
    });

    $(document).on('click', '.delete-item-btn', function() {
      if ($('.item-row').length > 1) {
        $(this).closest('.item-row').remove();
        renumberItemRows();
        updateItemDeleteButtons();
        sumInvoiceValues();
      }
    });

    $('#btnClearItemsBtn').click(function() {
      if (confirm('Are you sure you want to clear all invoice items?')) {
        $('#itemTable tbody').empty();
        var emptyRow = createItemRow({ description: '', hscode: '', quantity: 1, unit_value: '', total_value: '', country_id: 1, box_no: 1 }, 1);
        $('#itemTable tbody').append(emptyRow);
        renumberItemRows();
        updateItemDeleteButtons();
        sumInvoiceValues();
      }
    });

    $('#excel_items_file').change(function() {
      var file = this.files[0];
      if (file) {
        var sizeKb = (file.size / 1024).toFixed(1);
        $('#selectedFileInfo').html('<span class="text-success" style="font-weight:600;"><i class="fa fa-check-circle"></i> Ready: ' + file.name + ' (' + sizeKb + ' KB)</span>');
      } else {
        $('#selectedFileInfo').text('');
      }
      $('#importAlertBox').hide().empty();
    });

    $('#btnSubmitImportItems').click(function() {
      var fileInput = document.getElementById('excel_items_file');
      if (!fileInput.files || fileInput.files.length === 0) {
        $('#importAlertBox').html('<div class="alert alert-warning"><i class="fa fa-warning"></i> Please choose a valid .xls, .xlsx, or .csv file to import.</div>').show();
        return;
      }

      var file = fileInput.files[0];
      var ext = file.name.split('.').pop().toLowerCase();
      if (['xls', 'xlsx', 'csv'].indexOf(ext) === -1) {
        $('#importAlertBox').html('<div class="alert alert-danger"><i class="fa fa-ban"></i> Invalid file type (' + ext + '). Only .xls, .xlsx, and .csv files are supported.</div>').show();
        return;
      }

      var mode = $('input[name="import_mode"]:checked').val() || 'replace';
      var formData = new FormData();
      formData.append('items_file', file);
      formData.append('<?php echo $this->security->get_csrf_token_name(); ?>', '<?php echo $this->security->get_csrf_hash(); ?>');

      $('#btnSubmitImportItems').prop('disabled', true);
      $('#importLoadingState').slideDown();
      $('#importAlertBox').hide().empty();

      $.ajax({
        url: '<?php echo site_url("shipments/import-items-excel"); ?>',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
          $('#btnSubmitImportItems').prop('disabled', false);
          $('#importLoadingState').slideUp();

          if (response.status === 'success' && response.items && response.items.length > 0) {
            if (mode === 'replace') {
              $('#itemTable tbody').empty();
            } else {
              // Append mode: If current single row is blank, remove it
              if ($('.item-row').length === 1) {
                var firstDesc = $('.item-row:first input[name="item_desc[]"]').val().trim();
                var firstVal = $('.item-row:first input[name="item_value[]"]').val();
                if (!firstDesc && (!firstVal || parseFloat(firstVal) === 0)) {
                  $('#itemTable tbody').empty();
                }
              }
            }

            $.each(response.items, function(idx, item) {
              var row = createItemRow(item);
              $('#itemTable tbody').append(row);
            });

            renumberItemRows();
            updateItemDeleteButtons();
            sumInvoiceValues();

            $('#importItemsModal').modal('hide');
            $('#importItemsForm')[0].reset();
            $('#selectedFileInfo').empty();

            if (typeof Swal !== 'undefined') {
              Swal.fire({
                icon: 'success',
                title: 'Items Imported!',
                text: response.message || 'Items successfully loaded into the customs declaration grid.',
                timer: 3500,
                showConfirmButton: false
              });
            } else {
              alert(response.message || 'Items imported successfully.');
            }
          } else {
            var errMsg = response.message || 'Failed to import items from spreadsheet.';
            $('#importAlertBox').html('<div class="alert alert-danger"><i class="fa fa-ban"></i> ' + errMsg + '</div>').show();
          }
        },
        error: function(xhr, status, error) {
          $('#btnSubmitImportItems').prop('disabled', false);
          $('#importLoadingState').slideUp();
          $('#importAlertBox').html('<div class="alert alert-danger"><i class="fa fa-ban"></i> Server communication error. Please check server logs or upload smaller file.</div>').show();
        }
      });
    });

    // LOOK UP ESTIMATED RATES VIA AJAX
    $('#btn-calc-charges').click(function() {
      var origin = $('#origin_country_id').val();
      var dest = $('#destination_country_id').val();
      var service = $('#service_type').val();
      var weight = $('#chargeable_weight_val').val();

      if (!origin || !dest || !service || !weight || parseFloat(weight) <= 0) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: 'warning',
            title: 'Missing Parameters',
            text: 'Please configure routing (Tab 3) and box weight slab totals (Tab 4) before looking up rates.'
          });
        } else {
          alert('Missing Parameters: Please configure routing (Tab 3) and box weight totals (Tab 4) before looking up rates.');
        }
        return;
      }

      $.ajax({
        url: '<?php echo site_url("shipment/get_estimated_charges"); ?>',
        type: 'POST',
        data: {
          origin: origin,
          dest: dest,
          service: service,
          weight: weight,
          '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
        },
        dataType: 'json',
        success: function(response) {
          if (response.status === 'success') {
            var data = response.data;
            $('#res_base').text('₹' + parseFloat(data.base_rate).toFixed(2));
            $('#res_fuel_p').text(data.fuel_percentage);
            $('#res_fuel').text('₹' + parseFloat(data.fuel_surcharge).toFixed(2));
            $('#res_handling').text('₹' + parseFloat(data.handling_charges).toFixed(2));
            $('#res_insurance').text('₹' + parseFloat(data.insurance_charges).toFixed(2));
            $('#res_total').text('₹' + parseFloat(data.total_charges).toFixed(2));
            
            $('#estimated_charges_val').val(data.total_charges.toFixed(2));
            $('#cost_summary_box').slideDown();
            // Trigger ODA check alongside base rate calculation
            if (typeof window.checkOdaRate === 'function') {
              window.checkOdaRate();
            }
          } else {
            if (typeof Swal !== 'undefined') {
              Swal.fire({
                icon: 'error',
                title: 'Pricing Error',
                text: response.message
              });
            } else {
              alert('Pricing Error: ' + response.message);
            }
            $('#cost_summary_box').slideUp();
            // Do not reset the value if the user wants to type it manually
          }
        }
      });
    });

    function toggleCustomerAccountCreation() {
      if ($('#create_customer_account').is(':checked')) {
        $('select[name="customer_id"]').prop('required', false).prop('disabled', true).val('');
        $('#customer_id_label').find('.text-danger').hide();
        $('input[name="sender_email"]').prop('required', true);
      } else {
        $('select[name="customer_id"]').prop('required', true).prop('disabled', false);
        $('#customer_id_label').find('.text-danger').show();
      }
    }
    $('#create_customer_account').change(toggleCustomerAccountCreation);

    $('#saveDraftForm').click(function(e) {
      e.preventDefault();
      var form = document.getElementById('bookingForm');
      $('#save_mode').val('draft');
      $('#awb_number').prop('required', false);
      form.noValidate = true;
      form.submit();
    });

    // Intercept submit button click to handle tab-aware HTML5 validation programmatically
    $('#submitBookingForm').click(function(e) {
      e.preventDefault();
      var form = document.getElementById('bookingForm');
      $('#save_mode').val('final');
      form.noValidate = false;
      
      if (!form.checkValidity()) {
        var invalid = form.querySelector(':invalid');
        if (invalid) {
          var tabPane = $(invalid).closest('.tab-pane');
          if (tabPane.length) {
            var tabId = tabPane.attr('id');
            switchTab('#' + tabId);
            setTimeout(function() {
              invalid.focus();
              if (typeof invalid.reportValidity === 'function') {
                invalid.reportValidity();
              }
            }, 200);
          }
        }
        return false;
      }

      var est = parseFloat($('#estimated_charges_val').val()) || 0;
      if (est <= 0) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: 'warning',
            title: 'Calculate shipping charges',
            text: 'Please run the rates lookup calculator in Tab 4 or type a manual billing amount before submitting.'
          });
        } else {
          alert('Calculate shipping charges: Please run the rates lookup calculator in Tab 4 or type a manual billing amount before submitting.');
        }
        switchTab('#tab-boxes');
        return false;
      }

      form.submit();
    });

    // --- Dynamic Charges Script ---
    $('#btnAddCharge').click(function() {
      var newRow = `<tr>
        <td>
          <select name="charge_type_id[]" class="form-control charge-type">
            <option value="">Select Charge</option>
            <?php foreach($charge_types as $ct): ?>
            <option value="<?php echo $ct->id; ?>"><?php echo $ct->charge_name; ?></option>
            <?php endforeach; ?>
          </select>
        </td>
        <td><input type="number" step="0.01" name="charge_amount[]" class="form-control charge-amount" oninput="calculateTotalCharges()" placeholder="0.00"></td>
        <td><button type="button" class="btn btn-sm btn-danger btn-remove-charge"><i class="fa fa-times"></i></button></td>
      </tr>`;
      $('#chargesTable tbody').append(newRow);
    });

    $(document).on('click', '.btn-remove-charge', function() {
      $(this).closest('tr').remove();
      calculateTotalCharges();
    });

    window.calculateTotalCharges = function() {
      var total = 0;
      $('.charge-amount').each(function() {
        var val = parseFloat($(this).val());
        if (!isNaN(val)) {
          total += val;
        }
      });
      $('#estimated_charges_val').val(total.toFixed(2));
    };

    // --- ODA Surcharge Detection Engine ---
    var odaCheckTimer = null;
    window.checkOdaRate = function() {
      clearTimeout(odaCheckTimer);
      odaCheckTimer = setTimeout(function() {
        var countryId   = $('#destination_country_id').val() || $('#receiver_country_id').val();
        var partnerId   = $('#courier_partner_id').val() || 0;
        var serviceType = $('#service_type').val() || '';
        var zip         = $('#receiver_zip').val() ? $('#receiver_zip').val().trim() : '';
        var city        = $('#receiver_city').val() ? $('#receiver_city').val().trim() : '';
        var weight      = $('#chargeable_weight_val').val() || 0;

        if (!countryId || (!zip && !city)) {
          $('#tab2_oda_alert').slideUp();
          $('#tab4_oda_alert_box').slideUp();
          return;
        }

        $.ajax({
          url: '<?php echo site_url("shipments/check-oda-rate"); ?>',
          type: 'POST',
          data: {
            country_id: countryId,
            partner_id: partnerId,
            service_type: serviceType,
            pincode: zip,
            city: city,
            weight: weight,
            '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
          },
          dataType: 'json',
          success: function(res) {
            if (res && res.is_oda) {
              var odaAmt = parseFloat(res.oda_amount) || 0;
              var desc = res.location_matched + ' (' + res.partner_name + '). Surcharge: ₹' + odaAmt.toFixed(2) + ' (' + res.formula_note + ')';
              
              // Show Tab 2 Banner
              $('#tab2_oda_desc').text(desc);
              $('#tab2_oda_alert').slideDown();

              // Show Tab 4 Banner
              $('#tab4_oda_text').html('<strong>' + res.location_matched + '</strong> (' + res.partner_name + ')');
              $('#tab4_oda_formula_badge').html('<i class="fa fa-calculator"></i> Surcharge: <strong>₹' + odaAmt.toFixed(2) + '</strong> &nbsp;|&nbsp; ' + res.formula_note);
              $('#tab4_oda_alert_box').slideDown();

              // Auto-fill into chargesTable if needed
              var odaTypeId = res.charge_type_id || 1;
              var foundRow = false;

              $('#chargesTable tbody tr').each(function() {
                var sel = $(this).find('.charge-type');
                var selVal = parseInt(sel.val(), 10);
                var selText = sel.find('option:selected').text();

                if (selVal === parseInt(odaTypeId, 10) || selText.indexOf('ODA') !== -1) {
                  $(this).find('.charge-amount').val(odaAmt.toFixed(2));
                  foundRow = true;
                  return false;
                }
              });

              if (!foundRow) {
                var newRow = `<tr>
                  <td>
                    <select name="charge_type_id[]" class="form-control charge-type">
                      <option value="">Select Charge</option>
                      <?php foreach($charge_types as $ct): ?>
                      <option value="<?php echo $ct->id; ?>" ` + (<?php echo $ct->id; ?> == odaTypeId ? 'selected' : '') + `><?php echo $ct->charge_name; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </td>
                  <td><input type="number" step="0.01" name="charge_amount[]" class="form-control charge-amount" value="` + odaAmt.toFixed(2) + `" oninput="calculateTotalCharges()" placeholder="0.00"></td>
                  <td><button type="button" class="btn btn-sm btn-danger btn-remove-charge"><i class="fa fa-times"></i></button></td>
                </tr>`;
                $('#chargesTable tbody').append(newRow);
              }

              calculateTotalCharges();
            } else {
              $('#tab2_oda_alert').slideUp();
              $('#tab4_oda_alert_box').slideUp();
            }
          }
        });
      }, 350);
    };

    // Auto sync Receiver Country with Destination Country
    $('#receiver_country_id').change(function() {
      var val = $(this).val();
      if (val && $('#destination_country_id').val() !== val) {
        $('#destination_country_id').val(val).trigger('change');
      }
      checkOdaRate();
    });

    $('#destination_country_id').change(function() {
      var val = $(this).val();
      if (val && $('#receiver_country_id').val() !== val) {
        $('#receiver_country_id').val(val);
      }
      checkOdaRate();
    });

    $('#receiver_zip, #receiver_city').on('input change blur', function() {
      checkOdaRate();
    });

    $('#courier_partner_id, #service_type').change(function() {
      checkOdaRate();
    });

    $(document).on('change input', '.box-weight, .box-l, .box-w, .box-h', function() {
      checkOdaRate();
    });

    // Initialize/trigger recalculations on load
    sumWeights();
    sumInvoiceValues();
    checkOdaRate();

  });
</script>
