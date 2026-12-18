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
            if ($action === 'add_driver') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $level = trim((string) ($_POST['level'] ?? ''));
                $idlic = (int) ($_POST['idlic'] ?? 0);
                $paye = trim((string) ($_POST['paye'] ?? ''));
                $address = trim((string) ($_POST['address'] ?? ''));

                $stmt = $conn->prepare('CALL AddDriver(?, ?, ?, ?, ?)');
                $stmt->bind_param('ssiss', $id, $level, $idlic, $paye, $address);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'راننده با موفقیت ثبت شد.';
                $status = 'success';
            } elseif ($action === 'edit_driver') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $level = trim((string) ($_POST['level'] ?? ''));
                $idlic = (int) ($_POST['idlic'] ?? 0);
                $paye = trim((string) ($_POST['paye'] ?? ''));
                $address = trim((string) ($_POST['address'] ?? ''));

                $stmt = $conn->prepare('CALL EditDriver(?, ?, ?, ?, ?)');
                $stmt->bind_param('ssiss', $id, $level, $idlic, $paye, $address);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات راننده با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_driver') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $stmt = $conn->prepare('CALL DeleteDriver(?)');
                $stmt->bind_param('s', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'راننده با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$drivers = fetch_proc($conn, 'CALL GetDricers()');
$persons = fetch_proc($conn, 'CALL GetPerson()');
$conn->close();

render_page_start('مدیریت رانندگان', 'driver');
?>
<div class="page-header">
  <div>
    <h1>مدیریت رانندگان</h1>
    <p>ثبت سطح مهارت، شماره گواهینامه، پایه و شهر محل سکونت رانندگان</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>افزودن راننده جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_driver">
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
      <div class="col-md-2">
        <label class="form-label">سطح مهارت</label>
        <select class="form-select" name="level" required>
          <option value="حرفه‌ای">حرفه‌ای</option>
          <option value="ماهر">ماهر</option>
          <option value="نیمه ماهر">نیمه ماهر</option>
        </select>
      </div>
      <div class="col-md-2"><label class="form-label">شماره گواهینامه</label><input type="number" class="form-control" name="idlic" required></div>
      <div class="col-md-2">
        <label class="form-label">پایه گواهینامه</label>
        <select class="form-select" name="paye" required>
          <option value="1">پایه ۱</option>
          <option value="2">پایه ۲</option>
          <option value="3">پایه ۳</option>
        </select>
      </div>
      <div class="col-md-2"><label class="form-label">آدرس / شهر</label><input type="text" class="form-control" name="address" required></div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="fa-solid fa-plus me-1"></i> ثبت راننده</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست رانندگان (<?php echo count($drivers); ?>)</h2>
    <input id="drvSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در رانندگان..." oninput="filterTable('drvSearch','drvTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="drvTable">
      <thead>
        <tr>
          <th>کد ملی</th>
          <th>نام و نام خانوادگی</th>
          <th>مهارت</th>
          <th>شماره گواهینامه</th>
          <th>پایه</th>
          <th>آدرس</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($drivers) > 0): ?>
        <?php foreach ($drivers as $d): ?>
          <tr>
            <td dir="ltr" class="text-end fw-semibold"><?php echo e($d['dr_ID']); ?></td>
            <td class="fw-semibold"><?php echo e($d['first_name'] . ' ' . $d['last_name']); ?></td>
            <td><span class="badge text-bg-primary"><?php echo e($d['level']); ?></span></td>
            <td dir="ltr" class="text-end"><?php echo e($d['idlic']); ?></td>
            <td><span class="badge text-bg-light border">پایه <?php echo e($d['paye']); ?></span></td>
            <td><?php echo e($d['address']); ?></td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($d, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="fa-solid fa-pen"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_driver">
                <input type="hidden" name="id" value="<?php echo e($d['dr_ID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این راننده مطمئن هستید؟')">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center text-muted py-4">هیچ راننده‌ای ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش راننده</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_driver">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">نام راننده</label><input type="text" class="form-control" id="edit-fullname" readonly></div>
    <div class="mb-2"><label class="form-label">سطح مهارت</label><input type="text" class="form-control" id="edit-level" name="level" required></div>
    <div class="mb-2"><label class="form-label">شماره گواهینامه</label><input type="number" class="form-control" id="edit-idlic" name="idlic" required></div>
    <div class="mb-2"><label class="form-label">پایه</label><input type="number" class="form-control" id="edit-paye" name="paye" required></div>
    <div class="mb-3"><label class="form-label">آدرس</label><input type="text" class="form-control" id="edit-address" name="address" required></div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(d) {
  document.getElementById('edit-id').value = d.dr_ID || '';
  document.getElementById('edit-fullname').value = (d.first_name || '') + ' ' + (d.last_name || '');
  document.getElementById('edit-level').value = d.level || '';
  document.getElementById('edit-idlic').value = d.idlic ?? '';
  document.getElementById('edit-paye').value = d.paye ?? '';
  document.getElementById('edit-address').value = d.address || '';
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
