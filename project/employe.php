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
            if ($action === 'add_employee') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $position = trim((string) ($_POST['position'] ?? ''));
                $salary = (int) ($_POST['salary'] ?? 0);
                $datehir = trim((string) ($_POST['datehir'] ?? ''));

                $stmt = $conn->prepare('CALL AddEmployee(?, ?, ?, ?)');
                $stmt->bind_param('ssis', $id, $position, $salary, $datehir);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'کارمند با موفقیت ثبت شد.';
                $status = 'success';
            } elseif ($action === 'edit_employee') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $position = trim((string) ($_POST['position'] ?? ''));
                $salary = (int) ($_POST['salary'] ?? 0);
                $datehir = trim((string) ($_POST['datehir'] ?? ''));

                $stmt = $conn->prepare('CALL EditEmployee(?, ?, ?, ?)');
                $stmt->bind_param('ssis', $id, $position, $salary, $datehir);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات کارمند با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_employee') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $stmt = $conn->prepare('CALL DeleteEmploye(?)');
                $stmt->bind_param('s', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'کارمند با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$employees = fetch_proc($conn, 'CALL GetEmployees()');
$persons = fetch_proc($conn, 'CALL GetPerson()');
$conn->close();

render_page_start('مدیریت کارمندان', 'employe');
?>
<div class="page-header">
  <div>
    <h1>مدیریت کارمندان</h1>
    <p>تخصیص سمت، حقوق و تاریخ استخدام پرسنل پارکینگ</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>افزودن کارمند جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_employee">
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">انتخاب شخص</label>
        <select class="form-select" name="id" required>
          <option value="">انتخاب کنید...</option>
          <?php foreach ($persons as $p): ?>
            <option value="<?php echo e($p['person_id']); ?>"><?php echo e($p['person_id'] . ' — ' . $p['first_name'] . ' ' . $p['last_name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3"><label class="form-label">سمت</label><input type="text" class="form-control" name="position" required></div>
      <div class="col-md-3"><label class="form-label">حقوق (تومان)</label><input type="number" min="0" class="form-control" name="salary" required></div>
      <div class="col-md-2"><label class="form-label">تاریخ استخدام</label><input type="date" class="form-control" name="datehir" value="<?php echo date('Y-m-d'); ?>" required></div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="fa-solid fa-plus me-1"></i> ثبت کارمند</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست کارمندان (<?php echo count($employees); ?>)</h2>
    <input id="empSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در کارمندان..." oninput="filterTable('empSearch','empTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="empTable">
      <thead>
        <tr>
          <th>کد ملی</th>
          <th>نام و نام خانوادگی</th>
          <th>سمت</th>
          <th>حقوق</th>
          <th>تاریخ استخدام</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($employees) > 0): ?>
        <?php foreach ($employees as $emp): ?>
          <tr>
            <td dir="ltr" class="text-end fw-semibold"><?php echo e($emp['EMP_ID']); ?></td>
            <td class="fw-semibold"><?php echo e($emp['first_name'] . ' ' . $emp['last_name']); ?></td>
            <td><span class="badge text-bg-light border"><?php echo e($emp['position']); ?></span></td>
            <td class="fw-bold"><?php echo number_format((float) $emp['salary']); ?> تومان</td>
            <td><?php echo e($emp['datehir']); ?></td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($emp, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="fa-solid fa-pen"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_employee">
                <input type="hidden" name="id" value="<?php echo e($emp['EMP_ID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این کارمند مطمئن هستید؟')">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-center text-muted py-4">هیچ کارمندی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش کارمند</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_employee">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">نام کارمند</label><input type="text" class="form-control" id="edit-fullname" readonly></div>
    <div class="mb-2"><label class="form-label">سمت</label><input type="text" class="form-control" id="edit-position" name="position" required></div>
    <div class="mb-2"><label class="form-label">حقوق</label><input type="number" min="0" class="form-control" id="edit-salary" name="salary" required></div>
    <div class="mb-3"><label class="form-label">تاریخ استخدام</label><input type="date" class="form-control" id="edit-datehir" name="datehir" required></div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(emp) {
  document.getElementById('edit-id').value = emp.EMP_ID || '';
  document.getElementById('edit-fullname').value = (emp.first_name || '') + ' ' + (emp.last_name || '');
  document.getElementById('edit-position').value = emp.position || '';
  document.getElementById('edit-salary').value = emp.salary ?? 0;
  document.getElementById('edit-datehir').value = emp.datehir || '';
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
