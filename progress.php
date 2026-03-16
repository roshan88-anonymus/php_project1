<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

requireLogin();

$pageTitle = 'Progress';
$userId    = currentUserId();

// Overall totals
$stmt = mysqli_prepare($conn, "SELECT COUNT(*) as total, COALESCE(SUM(calories),0) as total_cal, COALESCE(SUM(duration),0) as total_dur FROM workouts WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
$overall = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Last 30 days
$stmt30 = mysqli_prepare($conn, "SELECT workout_date, SUM(calories) as cal, SUM(duration) as dur, COUNT(*) as sessions FROM workouts WHERE user_id=? GROUP BY workout_date ORDER BY workout_date ASC LIMIT 30");
mysqli_stmt_bind_param($stmt30, 'i', $userId);
mysqli_stmt_execute($stmt30);
$last30 = mysqli_fetch_all(mysqli_stmt_get_result($stmt30), MYSQLI_ASSOC);

// Type distribution
$stmtT = mysqli_prepare($conn, "SELECT type, COUNT(*) as cnt FROM workouts WHERE user_id=? GROUP BY type ORDER BY cnt DESC LIMIT 8");
mysqli_stmt_bind_param($stmtT, 'i', $userId);
mysqli_stmt_execute($stmtT);
$types = mysqli_fetch_all(mysqli_stmt_get_result($stmtT), MYSQLI_ASSOC);

include __DIR__ . '/includes/header.php';
?>

<div class="container">

  <h2 class="page-title"><i class="fas fa-chart-line"></i> Progress Analytics</h2>

  <div class="stats-grid" style="margin-bottom:40px;">
    <div class="glass-card stat-card">
      <i class="fas fa-dumbbell fa-2x" style="color:var(--neon-cyan);margin-bottom:10px;"></i>
      <div class="stat-value"><?= $overall['total'] ?></div>
      <p class="stat-label">Total Workouts</p>
    </div>
    <div class="glass-card stat-card">
      <i class="fas fa-fire fa-2x" style="color:var(--neon-magenta);margin-bottom:10px;"></i>
      <div class="stat-value"><?= number_format($overall['total_cal']) ?></div>
      <p class="stat-label">Total Calories</p>
    </div>
    <div class="glass-card stat-card">
      <i class="fas fa-clock fa-2x" style="color:var(--neon-purple);margin-bottom:10px;"></i>
      <div class="stat-value"><?= round($overall['total_dur']/60, 1) ?></div>
      <p class="stat-label">Total Hours</p>
    </div>
    <div class="glass-card stat-card">
      <i class="fas fa-calculator fa-2x" style="color:#3bc0ff;margin-bottom:10px;"></i>
      <div class="stat-value"><?= $overall['total'] > 0 ? round($overall['total_cal'] / $overall['total']) : 0 ?></div>
      <p class="stat-label">Avg Cal / Workout</p>
    </div>
  </div>

  <div class="chart-grid" style="margin-bottom:30px;">
    <div class="glass-card chart-box">
      <canvas id="calTrend"></canvas>
    </div>
    <div class="glass-card chart-box">
      <canvas id="typeChart"></canvas>
    </div>
  </div>

  <?php if (!empty($last30)): ?>
  <div class="glass-card chart-box" style="height:260px;margin-bottom:60px;">
    <canvas id="durChart"></canvas>
  </div>
  <?php endif; ?>

</div>

<script>
<?php if (!empty($last30)):
  $labels = json_encode(array_column($last30, 'workout_date'));
  $calArr = json_encode(array_column($last30, 'cal'));
  $durArr = json_encode(array_column($last30, 'dur'));
?>
new Chart(document.getElementById('calTrend'), {
  type: 'line',
  data: {
    labels: <?= $labels ?>,
    datasets: [{ label: 'Calories', data: <?= $calArr ?>, borderColor: '#ff3b9e', backgroundColor: 'rgba(255,59,158,0.1)', tension: 0.3, fill: true }]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { labels: { color: '#aab9de' } } },
    scales: {
      x: { ticks: { color: '#aab9de', maxTicksLimit: 10 }, grid: { color: 'rgba(0,255,255,0.05)' } },
      y: { ticks: { color: '#aab9de' }, grid: { color: 'rgba(0,255,255,0.05)' } }
    }
  }
});
new Chart(document.getElementById('durChart'), {
  type: 'bar',
  data: {
    labels: <?= $labels ?>,
    datasets: [{ label: 'Duration (min)', data: <?= $durArr ?>, backgroundColor: 'rgba(0,247,255,0.5)', borderRadius: 6 }]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { labels: { color: '#aab9de' } } },
    scales: {
      x: { ticks: { color: '#aab9de', maxTicksLimit: 10 }, grid: { color: 'rgba(0,255,255,0.05)' } },
      y: { ticks: { color: '#aab9de' }, grid: { color: 'rgba(0,255,255,0.05)' } }
    }
  }
});
<?php endif; ?>
<?php if (!empty($types)): ?>
new Chart(document.getElementById('typeChart'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode(array_column($types, 'type')) ?>,
    datasets: [{ data: <?= json_encode(array_column($types, 'cnt')) ?>, backgroundColor: ['#00f7ff','#ff3b9e','#c27aff','#3bc0ff','#ff8c42','#4cff72','#ffd700','#ff6b6b'], borderWidth: 0 }]
  },
  options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { labels: { color: '#aab9de', font: { size: 12 } } } } }
});
<?php endif; ?>
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
