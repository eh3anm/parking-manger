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
    'assigned_vehicles' => (int) $conn->query('SELECT COUNT(DISTINCT subid) AS c FROM use_equ')->fetch_assoc()['c'],
];

$gradeCounts = ['1' => 0, '2' => 0, '3' => 0];
$gradeRes = $conn->query('SELECT paye, COUNT(*) AS c FROM driver GROUP BY paye');
if ($gradeRes) {
    while ($r = $gradeRes->fetch_assoc()) {
        $g = (string) $r['paye'];
        if (isset($gradeCounts[$g])) {
            $gradeCounts[$g] = (int) $r['c'];
        }
    }
}

$utilPct = $counts['vehicles'] > 0
    ? (int) round(($counts['assigned_vehicles'] / $counts['vehicles']) * 100)
    : 0;

$recentUses = array_slice(fetch_proc($conn, 'CALL GetUse()'), 0, 6);
$conn->close();

render_page_start('مرکز فرمان ناوگان و پارکینگ', 'home');
?>
<div class="page-header">
  <div>
    <h1>مرکز فرمان ناوگان و پارکینگ</h1>
    <p>پایش زنده وضعیت بهره‌برداری خودروها، سطح گواهینامه رانندگان و مأموریت‌های ثبت‌شده</p>
  </div>
  <div class="d-flex gap-2">
    <a href="sub_equ.php" class="btn btn-outline-secondary rounded-3 fw-semibold">
      <i class="fa-solid fa-car-side me-1"></i> ثبت خودرو
    </a>
    <a href="use_equ.php" class="btn btn-primary">
      <i class="fa-solid fa-plus me-1"></i> تخصیص مأموریت جدید
    </a>
  </div>
</div>

<div class="kpi-grid">
  <div class="kpi-card">
    <div class="kpi-icon kpi-amber"><i class="fa-solid fa-car-side"></i></div>
    <div>
      <div class="kpi-label">خودروها و تجهیزات</div>
      <div class="kpi-value"><?php echo number_format($counts['vehicles']); ?></div>
    </div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon kpi-emerald"><i class="fa-solid fa-route"></i></div>
    <div>
      <div class="kpi-label">تخصیص‌های ثبت‌شده</div>
      <div class="kpi-value"><?php echo number_format($counts['uses']); ?></div>
    </div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon kpi-blue"><i class="fa-solid fa-id-card"></i></div>
    <div>
      <div class="kpi-label">رانندگان مجاز</div>
      <div class="kpi-value"><?php echo number_format($counts['drivers']); ?></div>
    </div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon kpi-slate"><i class="fa-solid fa-users-gear"></i></div>
    <div>
      <div class="kpi-label">کارمندان / کل اشخاص</div>
      <div class="kpi-value"><?php echo number_format($counts['employees']); ?> / <?php echo number_format($counts['persons']); ?></div>
    </div>
  </div>
</div>

<div class="telemetry-grid">
  <div class="card-panel mb-0">
    <div class="card-panel-header mb-2">
      <h2>نرخ بهره‌برداری ناوگان پارکینگ</h2>
      <span class="badge text-bg-warning text-dark px-3 py-2 fw-bold"><?php echo $utilPct; ?>٪ فعال</span>
    </div>
    <p class="text-muted small mb-0">
      از مجموع <strong><?php echo $counts['vehicles']; ?></strong> خودرو/تجهیز ثبت‌شده، تعداد <strong><?php echo $counts['assigned_vehicles']; ?></strong> دستگاه دارای مأموریت تخصیص‌یافته است.
    </p>
    <div class="util-bar">
      <div class="util-fill" style="width: <?php echo $utilPct; ?>%;"></div>
    </div>
    <div class="d-flex justify-content-between small text-muted fw-semibold">
      <span>آماده تحویل: <?php echo max(0, $counts['vehicles'] - $counts['assigned_vehicles']); ?></span>
      <span>در حال استفاده: <?php echo $counts['assigned_vehicles']; ?></span>
    </div>
  </div>

  <div class="card-panel mb-0">
    <div class="card-panel-header mb-3">
      <h2>تفکیک پایه گواهینامه رانندگان</h2>
      <a href="driver.php" class="btn btn-sm btn-outline-secondary rounded-3">مدیریت رانندگان</a>
    </div>
    <div class="grade-grid">
      <div class="grade-box"><strong><?php echo $gradeCounts['1']; ?></strong><span>پایه ۱</span></div>
      <div class="grade-box"><strong><?php echo $gradeCounts['2']; ?></strong><span>پایه ۲</span></div>
      <div class="grade-box"><strong><?php echo $gradeCounts['3']; ?></strong><span>پایه ۳</span></div>
    </div>
  </div>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>جدول آخرین تخصیص‌ها و مأموریت‌ها</h2>
    <a href="use_equ.php" class="btn btn-sm btn-outline-secondary rounded-3">مشاهده کامل</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>خودرو / مدل</th>
          <th>کد راننده</th>
          <th>مهارت و پایه</th>
          <th>بازه مأموریت</th>
          <th>توضیحات فنی / مأموریت</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($recentUses) > 0): ?>
        <?php foreach ($recentUses as $u): ?>
          <tr>
            <td class="fw-bold">#<?php echo e($u['use_ID']); ?></td>
            <td class="fw-semibold"><?php echo e($u['type'] . ' — ' . $u['model']); ?></td>
            <td dir="ltr" class="text-end fw-semibold"><?php echo e($u['driverid']); ?></td>
            <td><span class="badge text-bg-dark px-3 py-2"><?php echo e($u['level']); ?> &bull; پایه <?php echo e($u['paye']); ?></span></td>
            <td>
              <span class="date-chip"><?php echo e($u['dateuseaz']); ?> <i class="fa-solid fa-arrow-left text-muted"></i> <?php echo e($u['dateuseta']); ?></span>
            </td>
            <td class="text-muted"><?php echo e($u['desc']); ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-center text-muted py-4">هنوز تخصیصی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php render_page_end(); ?>
