<div class="row">
  <div class="col-xs-12">
    <!-- Country + Courier Partner Restricted & Allowed Items -->
    <div class="box box-primary">
      <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-shield text-primary"></i> Country &amp; Courier Partner Rules (Restricted &amp; Allowed Items)</h3>
        <button class="btn btn-success btn-sm pull-right" data-toggle="modal" data-target="#addPartnerRuleModal">
          <i class="fa fa-plus"></i> Add Country + Partner Rule
        </button>
      </div>
      <div class="box-body table-responsive">
        <p class="text-muted">Configure carrier-specific <strong>Restricted Items</strong> and <strong>Allowed Items</strong> for each destination country. These override or supplement the country-level directory below in the Rate Calculator.</p>
        <table id="partnerRulesTable" class="table table-bordered table-striped dataTable">
          <thead>
            <tr>
              <th style="width: 45px;">#</th>
              <th>Country</th>
              <th>Courier Partner</th>
              <th>Restricted Items</th>
              <th>Allowed Items</th>
              <th style="width: 90px;">Status</th>
              <th style="width: 110px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($partner_rules)): ?>
              <?php $psno = 1; foreach ($partner_rules as $pr): ?>
                <tr>
                  <td><?php echo $psno++; ?></td>
                  <td><strong><?php echo htmlspecialchars($pr->country_name); ?></strong> <span class="label label-default"><?php echo htmlspecialchars($pr->iso_code); ?></span></td>
                  <td>
                    <?php if (intval($pr->courier_partner_id) === 0): ?>
                      <span class="label label-default">All Partners</span>
                    <?php else: ?>
                      <span class="label label-info"><?php echo htmlspecialchars($pr->partner_name); ?></span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if (empty($pr->restricted_items)): ?>
                      <span class="text-muted">-</span>
                    <?php else: ?>
                      <?php foreach (explode(',', $pr->restricted_items) as $rit): if (trim($rit) === '') continue; ?>
                        <span class="label label-danger" style="display: inline-block; margin: 2px; font-size: 11px;"><i class="fa fa-ban"></i> <?php echo htmlspecialchars(trim($rit)); ?></span>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if (empty($pr->allowed_items)): ?>
                      <span class="text-muted">-</span>
                    <?php else: ?>
                      <?php foreach (explode(',', $pr->allowed_items) as $ait): if (trim($ait) === '') continue; ?>
                        <span class="label label-success" style="display: inline-block; margin: 2px; font-size: 11px;"><i class="fa fa-check"></i> <?php echo htmlspecialchars(trim($ait)); ?></span>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </td>
                  <td>
                    <span class="label <?php echo ($pr->status === 'Active') ? 'label-success' : 'label-danger'; ?>"><?php echo $pr->status; ?></span>
                  </td>
                  <td style="white-space: nowrap;">
                    <button type="button" class="btn btn-primary btn-xs btn-edit-partner-rule" data-id="<?php echo $pr->id; ?>">
                      <i class="fa fa-pencil"></i> Edit
                    </button>
                    <a href="<?php echo site_url('restricted-items/partner/delete/' . $pr->id); ?>" class="btn btn-danger btn-xs" onclick="return confirm('Delete this Country + Partner rule?');">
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

<div class="row">
  <div class="col-xs-12">
    <div class="box box-warning">
      <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-warning text-yellow"></i> Country-Specific Prohibited &amp; Restricted Items Directory</h3>
      </div>
      <div class="box-body table-responsive">
        <p class="text-muted">Below is a checklist of prohibited international cargo commodities grouped by destination countries. Entering any of these items during shipment booking will trigger instant alerts to shipping staff and exporters.</p>
        
        <table class="table table-bordered table-striped dataTable">
          <thead>
            <tr>
              <th style="width: 200px;">Country</th>
              <th style="width: 100px;">ISO Code</th>
              <th>Prohibited &amp; Restricted Items</th>
              <th style="width: 150px;">Customs Invoice Required</th>
              <th style="width: 150px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($countries as $c): ?>
              <tr>
                <td><strong><?php echo $c->country_name; ?></strong></td>
                <td><span class="label label-default"><?php echo $c->iso_code; ?></span></td>
                <td>
                  <?php if(empty($c->restricted_items)): ?>
                    <span class="text-success"><i class="fa fa-check-circle"></i> No specific restrictions cataloged.</span>
                  <?php else: ?>
                    <?php 
                      $items = explode(',', $c->restricted_items);
                      foreach($items as $it):
                        if (trim($it) === '') continue;
                    ?>
                      <span class="label label-danger" style="display: inline-block; margin: 3px; font-size: 11px; padding: 4px 6px;">
                        <i class="fa fa-ban"></i> <?php echo htmlspecialchars(trim($it)); ?>
                        <a href="<?php echo site_url('restricted-items/delete/' . $c->id . '/' . urlencode(trim($it))); ?>" 
                           style="color: #fff; margin-left: 5px; font-weight: bold; opacity: 0.8; text-decoration: none;"
                           onclick="return confirm('Remove \'<?php echo htmlspecialchars(trim($it)); ?>\' from restricted list?');"
                           title="Remove item">&times;</a>
                      </span>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if($c->customs_required == 1): ?>
                    <span class="label label-warning"><i class="fa fa-shield"></i> Yes</span>
                  <?php else: ?>
                    <span class="text-muted">No</span>
                  <?php endif; ?>
                </td>
                <td>
                  <button class="btn btn-success btn-xs add-restricted-btn" 
                          data-id="<?php echo $c->id; ?>" 
                          data-country="<?php echo htmlspecialchars($c->country_name); ?>"
                          data-toggle="modal" data-target="#addRestrictedModal">
                    <i class="fa fa-plus"></i> Add Item
                  </button>
                  <button class="btn btn-warning btn-xs edit-restricted-btn" 
                          data-id="<?php echo $c->id; ?>" 
                          data-country="<?php echo htmlspecialchars($c->country_name); ?>" 
                          data-items="<?php echo htmlspecialchars($c->restricted_items); ?>"
                          data-toggle="modal" data-target="#editRestrictedModal">
                    <i class="fa fa-pencil"></i> Edit List
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Add Restricted Item Modal -->
<div class="modal fade" id="addRestrictedModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <?php echo form_open('restricted-items/add'); ?>
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">×</button>
          <h4 class="modal-title">Add Restricted Item for <span id="add_country_label" class="text-blue" style="font-weight: 600;"></span></h4>
        </div>
        <div class="modal-body">
          <input type="hidden" name="country_id" id="add_country_id">
          <div class="form-group">
            <label>Restricted Item Name <span class="text-danger">*</span></label>
            <input type="text" name="item" class="form-control" placeholder="e.g. Lithium Batteries" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-success">Add Item</button>
        </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>

<!-- Edit Restricted Items Modal -->
<div class="modal fade" id="editRestrictedModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="editRestrictedForm" action="" method="POST">
        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
        
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">×</button>
          <h4 class="modal-title">Edit Restricted List for <span id="edit_country_label" class="text-blue" style="font-weight: 600;"></span></h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Restricted Items (Comma-Separated) <span class="text-danger">*</span></label>
            <textarea name="restricted_items" id="edit_restricted_list" class="form-control" rows="4" placeholder="e.g. Liquids, Matches, Batteries"></textarea>
            <small class="text-muted">Separate items with commas. Example: Liquids, Tobacco, Weapons</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Update List</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  $(document).ready(function() {
    if ($.fn.select2) {
      $('.select2').select2({ dropdownAutoWidth: true });
    }

    // Edit Country + Partner Rule
    $('#partnerRulesTable').on('click', '.btn-edit-partner-rule', function() {
      var id = $(this).data('id');
      $.getJSON('<?php echo site_url("restricted-items/partner/get/"); ?>' + id, function(res) {
        if (res && res.status === 'success' && res.data) {
          var d = res.data;
          $('#edit_pr_id').val(d.id);
          $('#edit_pr_country').val(d.country_id).trigger('change');
          $('#edit_pr_partner').val(d.courier_partner_id);
          $('#edit_pr_restricted').val(d.restricted_items || '');
          $('#edit_pr_allowed').val(d.allowed_items || '');
          $('#edit_pr_status').val(d.status);
          $('#editPartnerRuleForm').attr('action', '<?php echo site_url("restricted-items/partner/edit/"); ?>' + d.id);
          $('#editPartnerRuleModal').modal('show');
        } else {
          alert('Could not load rule.');
        }
      });
    });

    // Add Item Click
    $('.add-restricted-btn').click(function() {
      var id = $(this).data('id');
      var country = $(this).data('country');
      $('#add_country_id').val(id);
      $('#add_country_label').text(country);
    });

    // Edit List Click
    $('.edit-restricted-btn').click(function() {
      var id = $(this).data('id');
      var country = $(this).data('country');
      var items = $(this).data('items');
      
      $('#editRestrictedForm').attr('action', '<?php echo site_url("restricted-items/edit/"); ?>' + id);
      $('#edit_country_label').text(country);
      $('#edit_restricted_list').val(items);
    });
  });
</script>

<!-- Add Country + Partner Rule Modal -->
<div class="modal fade" id="addPartnerRuleModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <?php echo form_open('restricted-items/partner/add'); ?>
        <div class="modal-header bg-green">
          <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
          <h4 class="modal-title"><i class="fa fa-plus-circle"></i> Add Country &amp; Partner Restricted / Allowed Rule</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Country <span class="text-danger">*</span></label>
            <select name="country_id" class="form-control select2" style="width: 100%;" required>
              <option value="">Select Country</option>
              <?php foreach ($countries as $c): ?>
                <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars($c->country_name); ?> (<?php echo $c->iso_code; ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Courier Partner</label>
            <select name="courier_partner_id" class="form-control">
              <option value="0">All Partners (Country Default)</option>
              <?php if (!empty($courier_partners)): ?>
                <?php foreach ($courier_partners as $p): ?>
                  <option value="<?php echo $p->id; ?>"><?php echo htmlspecialchars($p->partner_name); ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Restricted Items (Comma-Separated)</label>
            <textarea name="restricted_items" class="form-control" rows="3" placeholder="e.g. Liquids, Lithium Batteries, Matches"></textarea>
          </div>
          <div class="form-group">
            <label>Allowed Items (Comma-Separated)</label>
            <textarea name="allowed_items" class="form-control" rows="3" placeholder="e.g. Documents, Dry Food, Garments, Medicines with Prescription"></textarea>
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
          <button type="submit" class="btn btn-success">Save Rule</button>
        </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>

<!-- Edit Country + Partner Rule Modal -->
<div class="modal fade" id="editPartnerRuleModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <?php echo form_open('restricted-items/partner/edit', array('id' => 'editPartnerRuleForm')); ?>
        <input type="hidden" name="id" id="edit_pr_id">
        <div class="modal-header bg-primary">
          <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
          <h4 class="modal-title"><i class="fa fa-pencil"></i> Edit Country &amp; Partner Restricted / Allowed Rule</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Country <span class="text-danger">*</span></label>
            <select name="country_id" id="edit_pr_country" class="form-control select2" style="width: 100%;" required>
              <option value="">Select Country</option>
              <?php foreach ($countries as $c): ?>
                <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars($c->country_name); ?> (<?php echo $c->iso_code; ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Courier Partner</label>
            <select name="courier_partner_id" id="edit_pr_partner" class="form-control">
              <option value="0">All Partners (Country Default)</option>
              <?php if (!empty($courier_partners)): ?>
                <?php foreach ($courier_partners as $p): ?>
                  <option value="<?php echo $p->id; ?>"><?php echo htmlspecialchars($p->partner_name); ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Restricted Items (Comma-Separated)</label>
            <textarea name="restricted_items" id="edit_pr_restricted" class="form-control" rows="3"></textarea>
          </div>
          <div class="form-group">
            <label>Allowed Items (Comma-Separated)</label>
            <textarea name="allowed_items" id="edit_pr_allowed" class="form-control" rows="3"></textarea>
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="status" id="edit_pr_status" class="form-control">
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Update Rule</button>
        </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>
