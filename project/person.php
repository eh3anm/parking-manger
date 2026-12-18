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
            if ($action === 'add_person') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $first = trim((string) ($_POST['first_name'] ?? ''));
                $last = trim((string) ($_POST['last_name'] ?? ''));
                $father = trim((string) ($_POST['name_father'] ?? ''));
                $gender = trim((string) ($_POST['gender'] ?? ''));
                $phone = trim((string) ($_POST['phone'] ?? ''));
                $email = trim((string) ($_POST['email'] ?? ''));

                $stmt = $conn->prepare('CALL AddPerson(?, ?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('sssssss', $id, $first, $last, $father, $gender, $phone, $email);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'شخص جدید با موفقیت ثبت شد.';
                $status = 'success';
            } elseif ($action === 'edit_person') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $first = trim((string) ($_POST['first_name'] ?? ''));
                $last = trim((string) ($_POST['last_name'] ?? ''));
                $father = trim((string) ($_POST['name_father'] ?? ''));
                $gender = trim((string) ($_POST['gender'] ?? ''));
                $phone = trim((string) ($_POST['phone'] ?? ''));
                $email = trim((string) ($_POST['email'] ?? ''));

                $stmt = $conn->prepare('CALL EditPerson(?, ?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('sssssss', $id, $first, $last, $father, $gender, $phone, $email);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات شخص با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_person') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $stmt = $conn->prepare('CALL DeletePerson(?)');
                $stmt->bind_param('s', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'شخص با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$persons = fetch_proc($conn, 'CALL GetPerson()');
$conn->close();

render_page_start('مدیریت اشخاص', 'person');
?>
<div class="page-header">
  <div>
    <h1>مدیریت اشخاص</h1>
    <p>ثبت مشخصات هویتی پایه برای کارمندان و رانندگان</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>افزودن شخص جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_person">
    <div class="row g-3">
      <div class="col-md-3"><label class="form-label">کد ملی</label><input type="text" class="form-control" name="id" maxlength="10" required></div>
      <div class="col-md-3"><label class="form-label">نام</label><input type="text" class="form-control" name="first_name" required></div>
      <div class="col-md-3"><label class="form-label">نام خانوادگی</label><input type="text" class="form-control" name="last_name" required></div>
      <div class="col-md-3"><label class="form-label">نام پدر</label><input type="text" class="form-control" name="name_father" required></div>
      <div class="col-md-3">
        <label class="form-label">جنسیت</label>
        <select class="form-select" name="gender" required>
          <option value="مرد">مرد</option>
          <option value="زن">زن</option>
        </select>
      </div>
      <div class="col-md-4"><label class="form-label">شماره تماس</label><input type="text" class="form-control" name="phone" maxlength="11" placeholder="09123456789" required></div>
      <div class="col-md-5"><label class="form-label">ایمیل</label><input type="email" class="form-control" name="email" required></div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="fa-solid fa-plus me-1"></i> ثبت شخص</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست اشخاص (<?php echo count($persons); ?>)</h2>
    <input id="personSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در اشخاص..." oninput="filterTable('personSearch','personTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="personTable">
      <thead>
        <tr>
          <th>کد ملی</th>
          <th>نام</th>
          <th>نام خانوادگی</th>
          <th>نام پدر</th>
          <th>جنسیت</th>
          <th>شماره تماس</th>
          <th>ایمیل</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($persons) > 0): ?>
        <?php foreach ($persons as $p): ?>
          <tr>
            <td dir="ltr" class="text-end fw-semibold"><?php echo e($p['person_id']); ?></td>
            <td><?php echo e($p['first_name']); ?></td>
            <td><?php echo e($p['last_name']); ?></td>
            <td><?php echo e($p['name_father']); ?></td>
            <td><span class="badge text-bg-light border"><?php echo e($p['gender']); ?></span></td>
            <td dir="ltr" class="text-end"><?php echo e($p['phone']); ?></td>
            <td dir="ltr" class="text-end text-muted"><?php echo e($p['email']); ?></td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($p, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="fa-solid fa-pen"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_person">
                <input type="hidden" name="id" value="<?php echo e($p['person_id']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این شخص مطمئن هستید؟')">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="8" class="text-center text-muted py-4">هیچ شخصی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش اطلاعات شخص</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_person">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">نام</label><input type="text" class="form-control" id="edit-first_name" name="first_name" required></div>
    <div class="mb-2"><label class="form-label">نام خانوادگی</label><input type="text" class="form-control" id="edit-last_name" name="last_name" required></div>
    <div class="mb-2"><label class="form-label">نام پدر</label><input type="text" class="form-control" id="edit-name_father" name="name_father" required></div>
    <div class="mb-2">
      <label class="form-label">جنسیت</label>
      <select class="form-select" id="edit-gender" name="gender" required>
        <option value="مرد">مرد</option>
        <option value="زن">زن</option>
      </select>
    </div>
    <div class="mb-2"><label class="form-label">تلفن</label><input type="text" class="form-control" id="edit-phone" name="phone" required></div>
    <div class="mb-3"><label class="form-label">ایمیل</label><input type="email" class="form-control" id="edit-email" name="email" required></div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(p) {
  document.getElementById('edit-id').value = p.person_id || '';
  document.getElementById('edit-first_name').value = p.first_name || '';
  document.getElementById('edit-last_name').value = p.last_name || '';
  document.getElementById('edit-name_father').value = p.name_father || '';
  document.getElementById('edit-gender').value = p.gender || 'مرد';
  document.getElementById('edit-phone').value = p.phone || '';
  document.getElementById('edit-email').value = p.email || '';
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
