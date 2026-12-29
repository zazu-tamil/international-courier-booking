<link rel="stylesheet" href="<?php echo base_url('asset/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css'); ?>">
<style>
  iframe.wysihtml5-sandbox {
    min-height: 120px !important;
    max-height: 500px;
    resize: vertical !important;
    overflow: auto !important;
  }
</style>
<div class="row">
  <div class="col-xs-12">
    <div class="box box-primary">
      <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-info-circle text-primary"></i> Country &amp; Courier Partner Advisories (Max Weight, Extra Charges, TAT)</h3>
        <button class="btn btn-success btn-sm pull-right" data-toggle="modal" data-target="#addAdvisoryModal">
          <i class="fa fa-plus"></i> Add Advisory
        </button>
      </div>
      <div class="box-body table-responsive">
        <p class="text-muted">Configure Max Weight per Box, Extra Charges, TAT, and Notes per Destination Country and Courier Partner. These are shown together with the Country-Specific Prohibited &amp; Restricted Items Directory in the Rate Calculator pop-up.</p>

        <table id="advisoriesTable" class="table table-bordered table-striped dataTable">
          <thead>
            <tr>
              <th style="width: 45px;">#</th>
              <th>Country</th>
              <th>Courier Partner</th>
              <th>Service / State</th>
              <th>Max Weight / Box</th>
              <th>Extra Charges</th>
              <th>TAT</th>
              <th>Customs</th>
              <th>Status</th>
              <th style="width: 120px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($advisories)): ?>
              <?php $sno = 1; foreach ($advisories as $a): ?>
                <tr>
                  <td><?php echo $sno++; ?></td>
                  <td><strong><?php echo htmlspecialchars($a->country_name); ?></strong> (<?php echo htmlspecialchars($a->country_code); ?>)</td>
                  <td>
                    <?php if (intval($a->courier_partner_id) === 0): ?>
                      <span class="label label-default">All Partners</span>
                    <?php else: ?>
                      <span class="label label-info"><?php echo htmlspecialchars($a->partner_name); ?></span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php
                      $scope_parts = array();
                      if (!empty($a->service_type)) $scope_parts[] = '<span class="label label-primary">' . htmlspecialchars($a->service_type) . '</span>';
                      if (!empty($a->state)) $scope_parts[] = '<span class="label label-default">' . htmlspecialchars($a->state) . '</span>';
                      echo !empty($scope_parts) ? implode(' ', $scope_parts) : '<span class="text-muted">All</span>';
                    ?>
                  </td>
                  <td>
                    <?php echo !empty($a->max_weight_per_box) ? htmlspecialchars($a->max_weight_per_box) : (!empty($a->max_box_weight_kg) ? number_format($a->max_box_weight_kg, 2) . ' kg/box' : '<span class="text-muted">-</span>'); ?>
                    <?php if (!empty($a->additional_box_awb_charge) && floatval($a->additional_box_awb_charge) > 0): ?>
                      <br><small class="label label-warning" title="Additional AWB charge per extra box incl. GST">+₹<?php echo number_format($a->additional_box_awb_charge, 0); ?>/addl box</small>
                    <?php endif; ?>
                  </td>
                  <td style="max-width: 220px;"><?php echo !empty($a->extra_charges) ? strip_tags($a->extra_charges, '<p><br><b><strong><i><em><u><ul><ol><li><a><span>') : '<span class="text-muted">-</span>'; ?></td>
                  <td><?php echo !empty($a->tat) ? htmlspecialchars($a->tat) : '<span class="text-muted">-</span>'; ?></td>
                  <td>
                    <?php if (!empty($a->customs_required)): ?>
                      <span class="label label-warning">Required</span>
                    <?php else: ?>
                      <span class="text-muted">No</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <a href="<?php echo site_url('partner-advisories/toggle-status/' . $a->id); ?>" title="Click to toggle">
                      <span class="label <?php echo ($a->status === 'Active') ? 'label-success' : 'label-danger'; ?>">
                        <?php echo $a->status; ?>
                      </span>
                    </a>
                  </td>
                  <td style="white-space: nowrap;">
                    <button type="button" class="btn btn-primary btn-xs btn-edit-advisory" data-id="<?php echo $a->id; ?>">
                      <i class="fa fa-pencil"></i> Edit
                    </button>
                    <a href="<?php echo site_url('partner-advisories/delete/' . $a->id); ?>" class="btn btn-danger btn-xs" onclick="return confirm('Delete this advisory?');">
                      <i class="fa fa-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Add Advisory Modal -->
<div class="modal fade" id="addAdvisoryModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <?php echo form_open('partner-advisories/add'); ?>
        <div class="modal-header bg-green">
          <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
          <h4 class="modal-title"><i class="fa fa-plus-circle"></i> Add Country &amp; Partner Advisory</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Destination Country <span class="text-danger">*</span></label>
            <select name="destination_country_id" class="form-control select2" style="width: 100%;" required>
              <option value="">Select Country</option>
              <?php foreach ($countries as $c): ?>
                <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars($c->country_name); ?> (<?php echo $c->country_code; ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Courier Partner</label>
            <select name="courier_partner_id" class="form-control">
              <option value="0">All Partners (Country Default)</option>
              <?php foreach ($courier_partners as $p): ?>
                <option value="<?php echo $p->id; ?>"><?php echo htmlspecialchars($p->partner_name); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <link rel="stylesheet" href="<?php echo base_url('asset/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css'); ?>">
<style>
  iframe.wysihtml5-sandbox {
    min-height: 120px !important;
    max-height: 500px;
    resize: vertical !important;
    overflow: auto !important;
  }
</style>
<div class="row">
            <div class="col-md-6 form-group">
              <label>Service Type <small class="text-muted">(Optional)</small></label>
              <select name="service_type" class="form-control">
                <option value="">All Services</option>
                <?php if (!empty($service_types)): ?>
                  <?php foreach ($service_types as $st): ?>
                    <option value="<?php echo htmlspecialchars($st->service_name); ?>"><?php echo htmlspecialchars($st->service_name); ?></option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>
            <div class="col-md-6 form-group">
              <label>State <small class="text-muted">(Optional)</small></label>
              <input type="text" name="state" class="form-control" placeholder="e.g. CT or Connecticut">
            </div>
          </div>
          <link rel="stylesheet" href="<?php echo base_url('asset/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css'); ?>">
<style>
  iframe.wysihtml5-sandbox {
    min-height: 120px !important;
    max-height: 500px;
    resize: vertical !important;
    overflow: auto !important;
  }
</style>
<div class="row">
            <div class="col-md-3 form-group">
              <label>Max Weight / Box (kg)</label>
              <input type="number" step="0.001" min="0" name="max_box_weight_kg" class="form-control" placeholder="e.g. 25">
            </div>
            <div class="col-md-3 form-group">
              <label>Addl. Box AWB Fee (₹ incl. GST)</label>
              <input type="number" step="0.01" min="0" name="additional_box_awb_charge" class="form-control" value="0" placeholder="e.g. 50">
            </div>
            <div class="col-md-3 form-group">
              <label>Display Label <small class="text-muted">(Optional)</small></label>
              <input type="text" name="max_weight_per_box" class="form-control" placeholder="e.g. 25 kg / box">
            </div>
            <div class="col-md-3 form-group">
              <label>TAT (Turnaround Time)</label>
              <input type="text" name="tat" class="form-control" placeholder="e.g. 3 - 5 Business Days">
            </div>
          </div>
          <div class="form-group">
            <label>Extra Charges</label>
            <textarea name="extra_charges" id="add_adv_extra" class="form-control wysihtml5-editor" rows="3" placeholder="e.g. Lithium battery fee ₹500, Remote area surcharge"></textarea>
          </div>
          <div class="form-group">
            <label>Additional Notes</label>
            <textarea name="notes" id="add_adv_notes" class="form-control wysihtml5-editor" rows="3" placeholder="Any customs or packaging notes"></textarea>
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
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-success">Save Advisory</button>
        </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>

<!-- Edit Advisory Modal -->
<div class="modal fade" id="editAdvisoryModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <?php echo form_open('partner-advisories/edit', array('id' => 'editAdvisoryForm')); ?>
        <input type="hidden" name="id" id="edit_adv_id">
        <div class="modal-header bg-primary">
          <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
          <h4 class="modal-title"><i class="fa fa-pencil"></i> Edit Country &amp; Partner Advisory</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Destination Country <span class="text-danger">*</span></label>
            <select name="destination_country_id" id="edit_adv_country" class="form-control select2" style="width: 100%;" required>
              <option value="">Select Country</option>
              <?php foreach ($countries as $c): ?>
                <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars($c->country_name); ?> (<?php echo $c->country_code; ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Courier Partner</label>
            <select name="courier_partner_id" id="edit_adv_partner" class="form-control">
              <option value="0">All Partners (Country Default)</option>
              <?php foreach ($courier_partners as $p): ?>
                <option value="<?php echo $p->id; ?>"><?php echo htmlspecialchars($p->partner_name); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <link rel="stylesheet" href="<?php echo base_url('asset/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css'); ?>">
<style>
  iframe.wysihtml5-sandbox {
    min-height: 120px !important;
    max-height: 500px;
    resize: vertical !important;
    overflow: auto !important;
  }
</style>
<div class="row">
            <div class="col-md-6 form-group">
              <label>Service Type <small class="text-muted">(Optional)</small></label>
              <select name="service_type" id="edit_adv_service" class="form-control">
                <option value="">All Services</option>
                <?php if (!empty($service_types)): ?>
                  <?php foreach ($service_types as $st): ?>
                    <option value="<?php echo htmlspecialchars($st->service_name); ?>"><?php echo htmlspecialchars($st->service_name); ?></option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>
            <div class="col-md-6 form-group">
              <label>State <small class="text-muted">(Optional)</small></label>
              <input type="text" name="state" id="edit_adv_state" class="form-control">
            </div>
          </div>
          <link rel="stylesheet" href="<?php echo base_url('asset/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css'); ?>">
<style>
  iframe.wysihtml5-sandbox {
    min-height: 120px !important;
    max-height: 500px;
    resize: vertical !important;
    overflow: auto !important;
  }
</style>
<div class="row">
            <div class="col-md-3 form-group">
              <label>Max Weight / Box (kg)</label>
              <input type="number" step="0.001" min="0" name="max_box_weight_kg" id="edit_adv_max_kg" class="form-control">
            </div>
            <div class="col-md-3 form-group">
              <label>Addl. Box AWB Fee (₹ incl. GST)</label>
              <input type="number" step="0.01" min="0" name="additional_box_awb_charge" id="edit_adv_addl_charge" class="form-control" value="0">
            </div>
            <div class="col-md-3 form-group">
              <label>Display Label <small class="text-muted">(Optional)</small></label>
              <input type="text" name="max_weight_per_box" id="edit_adv_max_wt" class="form-control">
            </div>
            <div class="col-md-3 form-group">
              <label>TAT (Turnaround Time)</label>
              <input type="text" name="tat" id="edit_adv_tat" class="form-control">
            </div>
          </div>
          <div class="form-group">
            <label>Extra Charges</label>
            <textarea name="extra_charges" id="edit_adv_extra" class="form-control wysihtml5-editor" rows="3"></textarea>
          </div>
          <div class="form-group">
            <label>Additional Notes</label>
            <textarea name="notes" id="edit_adv_notes" class="form-control wysihtml5-editor" rows="3"></textarea>
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="status" id="edit_adv_status" class="form-control">
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Update Advisory</button>
        </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  if ($.fn.modal && $.fn.modal.Constructor) {
    $.fn.modal.Constructor.prototype.enforceFocus = function() {};
  }
  if ($.fn.select2) {
    $('.select2').each(function() {
      var $modal = $(this).closest('.modal');
      var opts = { dropdownAutoWidth: true };
      if ($modal.length) {
        opts.dropdownParent = $modal;
      }
      $(this).select2(opts);
    });
  }
  var wysiOpts = {
    toolbar: {
      'font-styles': true,
      'emphasis': true,
      'lists': true,
      'html': false,
      'link': true,
      'image': false,
      'color': false,
      'blockquote': false
    }
  };
  function ensureWysi($el, val) {
    var v = val || '';
    $el.val(v);
    var w = $el.data('wysihtml5');
    if (!w) {
      if ($.fn.wysihtml5) {
        $el.wysihtml5(wysiOpts);
      }
    } else if (w.editor && typeof w.editor.setValue === 'function') {
      w.editor.setValue(v, true);
    }
  }
  $('#addAdvisoryModal').on('shown.bs.modal', function() {
    ensureWysi($('#add_adv_extra'), '');
    ensureWysi($('#add_adv_notes'), '');
  });
  var pendingEditExtra = '';
  var pendingEditNotes = '';
  $('#editAdvisoryModal').on('shown.bs.modal', function() {
    ensureWysi($('#edit_adv_extra'), pendingEditExtra);
    ensureWysi($('#edit_adv_notes'), pendingEditNotes);
  });
  $('#advisoriesTable').on('click', '.btn-edit-advisory', function() {
    var id = $(this).data('id');
    $.getJSON('<?php echo site_url("partner-advisories/get/"); ?>' + id, function(res) {
      if (res && res.status === 'success' && res.data) {
        var d = res.data;
        $('#edit_adv_id').val(d.id);
        $('#edit_adv_country').val(d.destination_country_id).trigger('change');
        $('#edit_adv_partner').val(d.courier_partner_id);
        $('#edit_adv_service').val(d.service_type || '');
        $('#edit_adv_state').val(d.state || '');
        $('#edit_adv_max_kg').val(d.max_box_weight_kg || '');
        $('#edit_adv_addl_charge').val(d.additional_box_awb_charge || 0);
        $('#edit_adv_max_wt').val(d.max_weight_per_box || '');
        $('#edit_adv_tat').val(d.tat || '');
        pendingEditExtra = d.extra_charges || '';
        pendingEditNotes = d.notes || '';
        $('#edit_adv_extra').val(pendingEditExtra);
        $('#edit_adv_notes').val(pendingEditNotes);
        $('#edit_adv_status').val(d.status);
        $('#editAdvisoryForm').attr('action', '<?php echo site_url("partner-advisories/edit/"); ?>' + d.id);
        $('#editAdvisoryModal').modal('show');
      } else {
        alert('Could not load advisory.');
      }
    });
  });
});
</script>
