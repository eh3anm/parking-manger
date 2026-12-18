<?php
declare(strict_types=1);

require_once __DIR__ . '/db_connecting.php';
require_once __DIR__ . '/includes/layout.php';

$message = '';
$status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verify_csrf()) {
        $message = 'توکن امنیتی فرم نامعتبر است.';
        $status = 'error';
    } else {
        $action = (string) $_POST['action'];
        try {
            if ($action === 'add_use') {
                $from = trim((string) ($_POST['dateuseaz'] ?? ''));
                $to = trim((string) ($_POST['dateuseta'] ?? ''));
                $driverId = trim((string) ($_POST['driverid'] ?? ''));
                $subId = (int) ($_POST['subid'] ?? 0);
                $desc = trim((string) ($_POST['desc'] ?? ''));

                $stmt = $conn->prepare('CALL AddUse(?, ?, ?, ?, ?)');
                $stmt->bind_param('sssis', $from, $to, $driverId, $subId, $desc);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'تخصیص خودرو با موفقیت ثبت شد.';
                $status = 'success';
            } elseif ($action === 'edit_use') {
                $id = (int) ($_POST['id'] ?? 0);
                $from = trim((string) ($_POST['dateuseaz'] ?? ''));
                $to = trim((string) ($_POST['dateuseta'] ?? ''));
                $driverId = trim((string) ($_POST['driverid'] ?? ''));
                $subId = (int) ($_POST['subid'] ?? 0);
                $desc = trim((string) ($_POST['desc'] ?? ''));

                $stmt = $conn->prepare('CALL EditUse(?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('isssis', $id, $from, $to, $driverId, $subId, $desc);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات تخصیص با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_use') {
                $id = (int) ($_POST['id'] ?? 0);
                $stmt = $conn->prepare('CALL DeleteUse(?)');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'تخصیص با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$vehicles = fetch_proc($conn, 'CALL GetSub_use()');
$drivers = fetch_proc($conn, 'CALL GetDriver_use()');
$uses = fetch_proc($conn, 'CALL GetUse()');
$conn->close();

render_page_start('تخصیص و استفاده از خودرو', 'use_equ');
?>
<div class="page-header">
  <div>
    <h1>تخصیص خودرو و ثبت مأموریت</h1>
    <p>تحویل خودروهای پارکینگ به رانندگان در بازه زمانی مشخص</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>ثبت تخصیص جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_use">
    <div class="row g-3">
      <div class="col-md-2"><label class="form-label">از تاریخ</label><input type="date" class="form-control" name="dateuseaz" value="<?php echo date('Y-m-d'); ?>" required></div>
      <div class="col-md-2"><label class="form-label">تا تاریخ</label><input type="date" class="form-control" name="dateuseta" value="<?php echo date('Y-m-d', strtotime('+3 days')); ?>" required></div>
      <div class="col-md-3">
        <label class="form-label">راننده</label>
        <select class="form-select" name="driverid" required>
          <option value="">انتخاب راننده...</option>
          <?php foreach ($drivers as $d): ?>
            <option value="<?php echo e($d['dr_ID']); ?>"><?php echo e($d['dr_ID'] . ' — ' . $d['level'] . ' (پایه ' . $d['paye'] . ')'); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">خودرو / تجهیز</label>
        <select class="form-select" name="subid" required>
          <option value="">انتخاب خودرو...</option>
          <?php foreach ($vehicles as $v): ?>
            <option value="<?php echo e($v['sub_ID']); ?>"><?php echo e('#' . $v['sub_ID'] . ' — ' . $v['type'] . ' ' . $v['model']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2"><label class="form-label">توضیحات</label><input type="text" class="form-control" name="desc" required></div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="fa-solid fa-plus me-1"></i> ثبت تخصیص</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست تخصیص‌ها (<?php echo count($uses); ?>)</h2>
    <input id="useSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در تخصیص‌ها..." oninput="filterTable('useSearch','useTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="useTable">
      <thead>
        <tr>
          <th>#</th>
          <th>خودرو</th>
          <th>کد راننده</th>
          <th>مهارت</th>
          <th>از تاریخ</th>
          <th>تا تاریخ</th>
          <th>توضیحات</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($uses) > 0): ?>
        <?php foreach ($uses as $u): ?>
          <tr>
            <td class="fw-semibold">#<?php echo e($u['use_ID']); ?></td>
            <td class="fw-semibold"><?php echo e($u['type'] . ' — ' . $u['model']); ?></td>
            <td dir="ltr" class="text-end"><?php echo e($u['driverid']); ?></td>
            <td><span class="badge text-bg-primary"><?php echo e($u['level']); ?> (پایه <?php echo e($u['paye']); ?>)</span></td>
            <td><?php echo e($u['dateuseaz']); ?></td>
            <td><?php echo e($u['dateuseta']); ?></td>
            <td class="text-muted"><?php echo e($u['desc']); ?></td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($u, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="fa-solid fa-pen"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_use">
                <input type="hidden" name="id" value="<?php echo e($u['use_ID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این تخصیص مطمئن هستید؟')">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="8" class="text-center text-muted py-4">هیچ تخصیصی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش تخصیص</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_use">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">از تاریخ</label><input type="date" class="form-control" id="edit-dateuseaz" name="dateuseaz" required></div>
    <div class="mb-2"><label class="form-label">تا تاریخ</label><input type="date" class="form-control" id="edit-dateuseta" name="dateuseta" required></div>
    <div class="mb-2">
      <label class="form-label">راننده</label>
      <select class="form-select" id="edit-driverid" name="driverid" required>
        <?php foreach ($drivers as $d): ?>
          <option value="<?php echo e($d['dr_ID']); ?>"><?php echo e($d['dr_ID'] . ' — ' . $d['level']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-2">
      <label class="form-label">خودرو</label>
      <select class="form-select" id="edit-subid" name="subid" required>
        <?php foreach ($vehicles as $v): ?>
          <option value="<?php echo e($v['sub_ID']); ?>"><?php echo e('#' . $v['sub_ID'] . ' — ' . $v['type'] . ' ' . $v['model']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3"><label class="form-label">توضیحات</label><input type="text" class="form-control" id="edit-desc" name="desc" required></div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(u) {
  document.getElementById('edit-id').value = u.use_ID ?? '';
  document.getElementById('edit-dateuseaz').value = u.dateuseaz || '';
  document.getElementById('edit-dateuseta').value = u.dateuseta || '';
  document.getElementById('edit-driverid').value = u.driverid || '';
  document.getElementById('edit-subid').value = u.subid ?? '';
  document.getElementById('edit-desc').value = u.desc || '';
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
