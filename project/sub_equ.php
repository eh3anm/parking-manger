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
            if ($action === 'add_sub') {
                $datesub = trim((string) ($_POST['datesub'] ?? ''));
                $type = trim((string) ($_POST['type'] ?? ''));
                $model = trim((string) ($_POST['model'] ?? ''));
                $empid = trim((string) ($_POST['empid'] ?? ''));
                $des = trim((string) ($_POST['des'] ?? ''));

                $stmt = $conn->prepare('CALL AddSub(?, ?, ?, ?, ?)');
                $stmt->bind_param('sssss', $datesub, $type, $model, $empid, $des);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'خودرو / تجهیز با موفقیت ثبت شد.';
                $status = 'success';
            } elseif ($action === 'edit_sub') {
                $id = (int) ($_POST['id'] ?? 0);
                $datesub = trim((string) ($_POST['datesub'] ?? ''));
                $type = trim((string) ($_POST['type'] ?? ''));
                $model = trim((string) ($_POST['model'] ?? ''));
                $empid = trim((string) ($_POST['empid'] ?? ''));
                $des = trim((string) ($_POST['des'] ?? ''));

                $stmt = $conn->prepare('CALL EditSub(?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('isssss', $id, $datesub, $type, $model, $empid, $des);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'مشخصات خودرو / تجهیز با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_sub') {
                $id = (int) ($_POST['id'] ?? 0);
                $stmt = $conn->prepare('CALL DeleteSub(?)');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'خودرو / تجهیز با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$employees = fetch_proc($conn, 'CALL GetEmploye()');
$vehicles = fetch_proc($conn, 'CALL GetSub()');
$conn->close();

render_page_start('ثبت خودرو و تجهیزات', 'sub_equ');
?>
<div class="page-header">
  <div>
    <h1>مدیریت خودروها و تجهیزات</h1>
    <p>ثبت ناوگان پارکینگ، نوع وسیله، مدل، کارمند ثبت‌کننده و وضعیت فنی</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>افزودن خودرو / تجهیز جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_sub">
    <div class="row g-3">
      <div class="col-md-2"><label class="form-label">تاریخ ثبت</label><input type="date" class="form-control" name="datesub" value="<?php echo date('Y-m-d'); ?>" required></div>
      <div class="col-md-2"><label class="form-label">نوع وسیله</label><input type="text" class="form-control" name="type" placeholder="سواری / وانت / کامیون" required></div>
      <div class="col-md-2"><label class="form-label">مدل</label><input type="text" class="form-control" name="model" placeholder="مثلاً دنا پلاس" required></div>
      <div class="col-md-3">
        <label class="form-label">کارمند ثبت‌کننده</label>
        <select class="form-select" name="empid" required>
          <option value="">انتخاب کنید...</option>
          <?php foreach ($employees as $emp): ?>
            <option value="<?php echo e($emp['EMP_ID']); ?>"><?php echo e($emp['EMP_ID'] . ' — ' . $emp['position']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3"><label class="form-label">توضیحات فنی</label><input type="text" class="form-control" name="des" required></div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="fa-solid fa-plus me-1"></i> ثبت خودرو</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست خودروها و تجهیزات (<?php echo count($vehicles); ?>)</h2>
    <input id="subSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در ناوگان..." oninput="filterTable('subSearch','subTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="subTable">
      <thead>
        <tr>
          <th>#</th>
          <th>تاریخ ثبت</th>
          <th>نوع</th>
          <th>مدل</th>
          <th>کد کارمند</th>
          <th>سمت ثبت‌کننده</th>
          <th>توضیحات</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($vehicles) > 0): ?>
        <?php foreach ($vehicles as $v): ?>
          <tr>
            <td class="fw-semibold">#<?php echo e($v['sub_ID']); ?></td>
            <td><?php echo e($v['datesub']); ?></td>
            <td><span class="badge text-bg-light border"><?php echo e($v['type']); ?></span></td>
            <td class="fw-semibold"><?php echo e($v['model']); ?></td>
            <td dir="ltr" class="text-end"><?php echo e($v['empid']); ?></td>
            <td><?php echo e($v['position']); ?></td>
            <td class="text-muted"><?php echo e($v['des']); ?></td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($v, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="fa-solid fa-pen"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_sub">
                <input type="hidden" name="id" value="<?php echo e($v['sub_ID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این خودرو مطمئن هستید؟')">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="8" class="text-center text-muted py-4">هیچ خودرویی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش خودرو / تجهیز</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_sub">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">تاریخ ثبت</label><input type="date" class="form-control" id="edit-datesub" name="datesub" required></div>
    <div class="mb-2"><label class="form-label">نوع</label><input type="text" class="form-control" id="edit-type" name="type" required></div>
    <div class="mb-2"><label class="form-label">مدل</label><input type="text" class="form-control" id="edit-model" name="model" required></div>
    <div class="mb-2">
      <label class="form-label">کارمند ثبت‌کننده</label>
      <select class="form-select" id="edit-empid" name="empid" required>
        <?php foreach ($employees as $emp): ?>
          <option value="<?php echo e($emp['EMP_ID']); ?>"><?php echo e($emp['EMP_ID'] . ' — ' . $emp['position']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3"><label class="form-label">توضیحات</label><input type="text" class="form-control" id="edit-des" name="des" required></div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(v) {
  document.getElementById('edit-id').value = v.sub_ID ?? '';
  document.getElementById('edit-datesub').value = v.datesub || '';
  document.getElementById('edit-type').value = v.type || '';
  document.getElementById('edit-model').value = v.model || '';
  document.getElementById('edit-empid').value = v.empid || '';
  document.getElementById('edit-des').value = v.des || '';
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
