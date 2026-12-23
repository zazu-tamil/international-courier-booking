<div class="box box-primary">
  <div class="box-header with-border">
    <h3 class="box-title"><i class="fa fa-history"></i> System Audit Logs</h3>
    <div class="box-tools pull-right">
      <a href="<?php echo site_url('dashboard/super-admin'); ?>" class="btn btn-default btn-sm">
        <i class="fa fa-arrow-left"></i> Back to Command Center
      </a>
    </div>
  </div>
  <div class="box-body">
    <form method="POST" action="<?php echo site_url('reports/audit-logs'); ?>" class="row" style="margin-bottom: 18px;">
      <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
      <div class="col-md-2 col-sm-6">
        <label>From Date</label>
        <input type="date" name="from_date" class="form-control input-sm" value="<?php echo htmlspecialchars($from_date); ?>">
      </div>
      <div class="col-md-2 col-sm-6">
        <label>To Date</label>
        <input type="date" name="to_date" class="form-control input-sm" value="<?php echo htmlspecialchars($to_date); ?>">
      </div>
      <div class="col-md-3 col-sm-6">
        <label>User</label>
        <select name="user_id" class="form-control input-sm">
          <option value="">All Users</option>
          <?php if (!empty($users_list)): foreach ($users_list as $u): ?>
            <option value="<?php echo (int)$u->id; ?>" <?php echo ($user_id == $u->id) ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($u->username); ?>
            </option>
          <?php endforeach; endif; ?>
        </select>
      </div>
      <div class="col-md-3 col-sm-6">
        <label>Action / Details / IP</label>
        <input type="text" name="keyword" class="form-control input-sm" placeholder="Search keyword..." value="<?php echo htmlspecialchars($keyword); ?>">
      </div>
      <div class="col-md-2 col-sm-12" style="padding-top: 23px;">
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Filter</button>
        <a href="<?php echo site_url('reports/audit-logs'); ?>" class="btn btn-default btn-sm">Reset</a>
      </div>
    </form>

    <div class="table-responsive">
      <table id="auditLogsTable" class="table table-bordered table-striped table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th>Date &amp; Time</th>
            <th>User (Role)</th>
            <th>Action</th>
            <th>Details</th>
            <th>IP Address</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($logs)): foreach ($logs as $row): ?>
            <tr>
              <td><?php echo (int)$row->id; ?></td>
              <td style="white-space:nowrap;"><?php echo date('d M Y, h:i A', strtotime($row->created_at)); ?></td>
              <td>
                <strong><?php echo htmlspecialchars($row->username ?: 'System'); ?></strong>
                <?php if (!empty($row->role_name)): ?>
                  <br><small class="label label-default"><?php echo htmlspecialchars($row->role_name); ?></small>
                <?php endif; ?>
              </td>
              <td><span class="label label-info"><?php echo htmlspecialchars($row->action); ?></span></td>
              <td style="max-width:420px; word-break:break-word;"><?php echo htmlspecialchars($row->details ?: '-'); ?></td>
              <td><code><?php echo htmlspecialchars($row->ip_address ?: '-'); ?></code></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
$(function () {
  if ($.fn.DataTable) {
    $('#auditLogsTable').DataTable({
      order: [[0, 'desc']],
      pageLength: 25
    });
  }
});
</script>
