<?php
declare(strict_types=1);

require_once __DIR__ . '/db_connecting.php';
require_once __DIR__ . '/includes/layout.php';

$counts = [
    'persons'   => (int) $conn->query('SELECT COUNT(*) AS c FROM person')->fetch_assoc()['c'],
    'employees' => (int) $conn->query('SELECT COUNT(*) AS c FROM employe')->fetch_assoc()['c'],
    'drivers'   => (int) $conn->query('SELECT COUNT(*) AS c FROM driver')->fetch_assoc()['c'],
    'vehicles'  => (int) $conn->query('SELECT COUNT(*) AS c FROM sub_equ')->fetch_assoc()['c'],
    'uses'      => (int) $conn->query('SELECT COUNT(*) AS c FROM use_equ')->fetch_assoc()['c'],
];

$recentUses = array_slice(fetch_proc($conn, 'CALL GetUse()'), 0, 6);
$conn->close();

render_page_start('داشبورد مدیریت', 'home');
?>
<div class="page-header">
  <div>
    <h1>داشبورد مدیریت پارکینگ و ناوگان</h1>
    <p>نمای کلی اشخاص، کارمندان، رانندگان، خودروها و مأموریت‌های ثبت‌شده در MySQL</p>
  </div>
  <a href="use_equ.php" class="btn btn-primary">
    <i class="fa-solid fa-plus me-1"></i> ثبت تخصیص جدید
  </a>
</div>

<div class="kpi-grid">
  <div class="kpi-card">
    <div class="kpi-icon kpi-blue"><i class="fa-solid fa-car-side"></i></div>
    <div>
      <div class="kpi-label">خودروها و تجهیزات</div>
      <div class="kpi-value"><?php echo number_format($counts['vehicles']); ?></div>
    </div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon kpi-emerald"><i class="fa-solid fa-route"></i></div>
    <div>
      <div class="kpi-label">تخصیص‌های فعال / ثبت‌شده</div>
      <div class="kpi-value"><?php echo number_format($counts['uses']); ?></div>
    </div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon kpi-amber"><i class="fa-solid fa-id-card"></i></div>
    <div>
      <div class="kpi-label">رانندگان</div>
      <div class="kpi-value"><?php echo number_format($counts['drivers']); ?></div>
    </div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon kpi-violet"><i class="fa-solid fa-user-tie"></i></div>
    <div>
      <div class="kpi-label">کارمندان</div>
      <div class="kpi-value"><?php echo number_format($counts['employees']); ?></div>
    </div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon kpi-slate"><i class="fa-solid fa-users"></i></div>
    <div>
      <div class="kpi-label">کل اشخاص ثبت‌شده</div>
      <div class="kpi-value"><?php echo number_format($counts['persons']); ?></div>
    </div>
  </div>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>آخرین تخصیص‌های خودرو به رانندگان</h2>
    <a href="use_equ.php" class="btn btn-sm btn-outline-secondary">مشاهده همه</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>خودرو / مدل</th>
          <th>کد راننده</th>
          <th>مهارت راننده</th>
          <th>شروع استفاده</th>
          <th>پایان استفاده</th>
          <th>توضیحات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($recentUses) > 0): ?>
        <?php foreach ($recentUses as $u): ?>
          <tr>
            <td class="fw-semibold">#<?php echo e($u['use_ID']); ?></td>
            <td class="fw-semibold"><?php echo e($u['type'] . ' — ' . $u['model']); ?></td>
            <td dir="ltr" class="text-end"><?php echo e($u['driverid']); ?></td>
            <td><span class="badge text-bg-primary"><?php echo e($u['level']); ?> (پایه <?php echo e($u['paye']); ?>)</span></td>
            <td><?php echo e($u['dateuseaz']); ?></td>
            <td><?php echo e($u['dateuseta']); ?></td>
            <td class="text-muted"><?php echo e($u['desc']); ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center text-muted py-4">هنوز تخصیصی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php render_page_end(); ?>
