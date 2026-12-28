<div class="row">
  <div class="col-md-12">
    <div class="box box-primary">
      <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-sliders"></i> Partner-Specific Rate Fields</h3>
        <div class="box-tools pull-right">
          <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#addRateFieldModal">
            <i class="fa fa-plus-circle"></i> Add Rate Field Rule
          </button>
        </div>
      </div>

      <!-- Filter Bar -->
      <div class="box-body" style="background-color: #fcfcfc; border-bottom: 1px solid #f0f0f0; padding: 14px;">
        <?php echo form_open('partner-rate-fields', array('class' => 'row', 'method' => 'post')); ?>
          <div class="col-md-3 col-sm-6 form-group">
            <label style="font-size: 12px; font-weight: 600;">Destination Country <span class="text-danger">*</span></label>
            <select name="dest_country" class="form-control input-sm select2" style="width: 100%;" required>
              <option value="">-- Select Destination Country --</option>
              <?php foreach ($countries as $c): ?>
                <option value="<?php echo $c->id; ?>" <?php echo (!empty($filters['destination_country_id']) && $filters['destination_country_id'] == $c->id) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($c->country_name); ?> (<?php echo htmlspecialchars($c->country_code); ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3 col-sm-6 form-group">
            <label style="font-size: 12px; font-weight: 600;">Courier Partner <span class="text-danger">*</span></label>
            <select name="partner" class="form-control input-sm select2" style="width: 100%;" required>
              <option value="">-- Select Courier Partner --</option>
              <?php foreach ($courier_partners as $p): ?>
                <option value="<?php echo $p->id; ?>" <?php echo (!empty($filters['courier_partner_id']) && $filters['courier_partner_id'] == $p->id) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($p->partner_name); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-2 col-sm-6 form-group">
            <label style="font-size: 12px; font-weight: 600;">Service Type</label>
            <select name="service_type" class="form-control input-sm">
              <option value="">All Service Types</option>
              <?php foreach ($service_types as $st): ?>
                <option value="<?php echo htmlspecialchars($st->service_name); ?>" <?php echo (!empty($filters['service_type']) && $filters['service_type'] == $st->service_name) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($st->service_name); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-2 col-sm-6 form-group">
            <label style="font-size: 12px; font-weight: 600;">Status</label>
            <select name="status" class="form-control input-sm">
              <option value="">All</option>
              <option value="Active" <?php echo (!empty($filters['status']) && $filters['status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
              <option value="Inactive" <?php echo (!empty($filters['status']) && $filters['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
            </select>
          </div>
          <div class="col-md-2 col-sm-12 form-group" style="padding-top: 23px;">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Filter</button>
            <a href="<?php echo site_url('partner-rate-fields'); ?>" class="btn btn-default btn-sm">Reset</a>
          </div>
        <?php echo form_close(); ?>
      </div>

      <!-- Table -->
      <div class="box-body table-responsive">
        <table id="partnerRateFieldsTable" class="table table-bordered table-striped table-hover">
          <thead>
            <tr>
              <th style="width: 45px;">#</th>
              <th>Destination Country</th>
              <th>Courier Partner</th>
              <th>Service Type</th>
              <th>Rate Fields (Comma-Separated)</th>
              <th style="width: 90px; text-align: center;">Status</th>
              <th style="width: 130px; text-align: center;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($rules)): $sno = 1; foreach ($rules as $r): ?>
              <tr>
                <td><?php echo $sno++; ?></td>
                <td>
                  <strong><?php echo htmlspecialchars($r->country_name); ?></strong>
                  <?php if (!empty($r->country_code)): ?>
                    <span class="label label-default"><?php echo htmlspecialchars($r->country_code); ?></span>
                  <?php endif; ?>
                </td>
                <td><span class="badge bg-purple"><?php echo htmlspecialchars($r->partner_name); ?></span></td>
                <td>
                  <?php if (!empty($r->service_type)): ?>
                    <?php foreach (explode(',', $r->service_type) as $st_item): ?>
                      <span class="label label-info" style="margin-right: 3px;"><?php echo htmlspecialchars(trim($st_item)); ?></span>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <span class="label label-default">All Services</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if (!empty($r->rate_fields)): ?>
                    <?php foreach (explode(',', $r->rate_fields) as $rf): ?>
                      <span class="label label-primary" style="margin-right: 3px;"><?php echo htmlspecialchars(trim($rf)); ?></span>
                    <?php endforeach; ?>
                    <br><small class="text-muted"><code><?php echo htmlspecialchars($r->rate_fields); ?></code></small>
                  <?php else: ?>
                    <span class="text-muted">None</span>
                  <?php endif; ?>
                </td>
                <td style="text-align: center;">
                  <a href="<?php echo site_url('partner-rate-fields/toggle-status/' . $r->id); ?>" title="Click to toggle status">
                    <?php if ($r->status === 'Active'): ?>
                      <span class="label label-success"><i class="fa fa-check"></i> Active</span>
                    <?php else: ?>
                      <span class="label label-danger"><i class="fa fa-times"></i> Inactive</span>
                    <?php endif; ?>
                  </a>
                </td>
                <td style="text-align: center; white-space: nowrap;">
                  <button type="button" class="btn btn-primary btn-xs btn-edit-prf" data-id="<?php echo $r->id; ?>">
                    <i class="fa fa-pencil"></i> Edit
                  </button>
                  <a href="<?php echo site_url('partner-rate-fields/delete/' . $r->id); ?>" class="btn btn-danger btn-xs" onclick="return confirm('Delete this rate field rule?');">
                    <i class="fa fa-trash"></i> Delete
                  </a>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addRateFieldModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <?php echo form_open('partner-rate-fields/add'); ?>
      <div class="modal-content">
        <div class="modal-header bg-green">
          <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
          <h4 class="modal-title"><i class="fa fa-plus-circle"></i> Add Partner-Specific Rate Fields</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>1. Destination Country <span class="text-danger">*</span></label>
            <select name="destination_country_id" class="form-control select2" style="width: 100%;" required>
              <option value="">Select Destination Country</option>
              <?php foreach ($countries as $c): ?>
                <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars($c->country_name); ?> (<?php echo htmlspecialchars($c->country_code); ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>2. Courier Partner <span class="text-danger">*</span></label>
            <select name="courier_partner_id" class="form-control select2" style="width: 100%;" required>
              <option value="">Select Courier Partner</option>
              <?php foreach ($courier_partners as $p): ?>
                <option value="<?php echo $p->id; ?>"><?php echo htmlspecialchars($p->partner_name); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>3. Service Type <small class="text-muted">(Multiple selection; leave empty for All Services)</small></label>
            <select name="service_type[]" class="form-control select2" multiple="multiple" data-placeholder="All Services (leave blank for all)" style="width: 100%;">
              <?php foreach ($service_types as $st): ?>
                <option value="<?php echo htmlspecialchars($st->service_name); ?>"><?php echo htmlspecialchars($st->service_name); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label style="display:block;">4. Rate Fields <small class="text-muted">(Stored as comma-separated values)</small></label>
            <label class="checkbox-inline"><input type="checkbox" name="rate_fields[]" value="shrt_code"> shrt_code</label>
            <label class="checkbox-inline"><input type="checkbox" name="rate_fields[]" value="zone"> zone</label>
            <label class="checkbox-inline"><input type="checkbox" name="rate_fields[]" value="postal_code"> postal_code</label>
            <label class="checkbox-inline"><input type="checkbox" name="rate_fields[]" value="state"> state</label>
            <label class="checkbox-inline"><input type="checkbox" name="rate_fields[]" value="city"> city</label>
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Save Rule</button>
        </div>
      </div>
    <?php echo form_close(); ?>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editRateFieldModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <?php echo form_open('partner-rate-fields/edit', array('id' => 'editRateFieldForm')); ?>
      <input type="hidden" name="id" id="edit_prf_id">
      <div class="modal-content">
        <div class="modal-header bg-primary">
          <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
          <h4 class="modal-title"><i class="fa fa-pencil"></i> Edit Partner-Specific Rate Fields</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>1. Destination Country <span class="text-danger">*</span></label>
            <select name="destination_country_id" id="edit_prf_country" class="form-control select2" style="width: 100%;" required>
              <option value="">Select Destination Country</option>
              <?php foreach ($countries as $c): ?>
                <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars($c->country_name); ?> (<?php echo htmlspecialchars($c->country_code); ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>2. Courier Partner <span class="text-danger">*</span></label>
            <select name="courier_partner_id" id="edit_prf_partner" class="form-control select2" style="width: 100%;" required>
              <option value="">Select Courier Partner</option>
              <?php foreach ($courier_partners as $p): ?>
                <option value="<?php echo $p->id; ?>"><?php echo htmlspecialchars($p->partner_name); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>3. Service Type <small class="text-muted">(Multiple selection; leave empty for All Services)</small></label>
            <select name="service_type[]" id="edit_prf_service" class="form-control select2" multiple="multiple" data-placeholder="All Services (leave blank for all)" style="width: 100%;">
              <?php foreach ($service_types as $st): ?>
                <option value="<?php echo htmlspecialchars($st->service_name); ?>"><?php echo htmlspecialchars($st->service_name); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label style="display:block;">4. Rate Fields <small class="text-muted">(Stored as comma-separated values)</small></label>
            <label class="checkbox-inline"><input type="checkbox" class="edit-prf-cb" name="rate_fields[]" value="shrt_code"> shrt_code</label>
            <label class="checkbox-inline"><input type="checkbox" class="edit-prf-cb" name="rate_fields[]" value="zone"> zone</label>
            <label class="checkbox-inline"><input type="checkbox" class="edit-prf-cb" name="rate_fields[]" value="postal_code"> postal_code</label>
            <label class="checkbox-inline"><input type="checkbox" class="edit-prf-cb" name="rate_fields[]" value="state"> state</label>
            <label class="checkbox-inline"><input type="checkbox" class="edit-prf-cb" name="rate_fields[]" value="city"> city</label>
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="status" id="edit_prf_status" class="form-control">
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update Rule</button>
        </div>
      </div>
    <?php echo form_close(); ?>
  </div>
</div>

<script>
$(function () {
  if ($.fn.modal && $.fn.modal.Constructor) {
    $.fn.modal.Constructor.prototype.enforceFocus = function() {};
  }
  if ($.fn.select2) {
    $('.select2').each(function () {
      var $modal = $(this).closest('.modal');
      var opts = { dropdownAutoWidth: true };
      if ($modal.length) {
        opts.dropdownParent = $modal;
      }
      $(this).select2(opts);
    });
  }
  if ($.fn.DataTable) {
    $('#partnerRateFieldsTable').DataTable({
      pageLength: 25,
      language: {
        emptyTable: '<?php echo (empty($filters['destination_country_id']) || empty($filters['courier_partner_id'])) ? "Please select both a Destination Country and Courier Partner to load rules." : "No rate field rules found for the selected country and partner."; ?>'
      }
    });
  }

  $('#partnerRateFieldsTable').on('click', '.btn-edit-prf', function () {
    var id = $(this).data('id');
    $.getJSON('<?php echo site_url('partner-rate-fields/get/'); ?>' + id, function (res) {
      if (!res || res.status !== 'success') {
        alert('Unable to load rule details.');
        return;
      }
      var d = res.data;
      $('#editRateFieldForm').attr('action', '<?php echo site_url('partner-rate-fields/edit/'); ?>' + d.id);
      $('#edit_prf_id').val(d.id);
      $('#edit_prf_country').val(d.destination_country_id).trigger('change');
      $('#edit_prf_partner').val(d.courier_partner_id).trigger('change');
      var serviceArr = [];
      if (d.service_type) {
        d.service_type.split(',').forEach(function (item) {
          var sv = $.trim(item);
          if (sv) serviceArr.push(sv);
        });
      }
      $('#edit_prf_service').val(serviceArr).trigger('change');
      $('#edit_prf_status').val(d.status || 'Active');

      $('.edit-prf-cb').prop('checked', false);
      if (d.rate_fields) {
        d.rate_fields.split(',').forEach(function (item) {
          var v = $.trim(item);
          if (v) $('.edit-prf-cb[value="' + v + '"]').prop('checked', true);
        });
      }
      $('#editRateFieldModal').modal('show');
    });
  });
});
</script>
