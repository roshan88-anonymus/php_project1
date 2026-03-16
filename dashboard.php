<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$pageTitle = 'Dashboard';
$userId    = currentUserId();

$workouts  = getUserWorkouts($conn, $userId);
$todayCal  = getTodayCalories($conn, $userId);
$nutrition = getTodayNutrition($conn, $userId);
$goals     = getUserGoals($conn, $userId);
$chartData = getLast7DaysCalories($conn, $userId);
$user      = getUserProfile($conn, $userId);
$weekly    = getWeeklySummary($conn, $userId);
$streak    = calculateStreak($conn, $userId);
$quote     = getMotivationalQuote();
$waterCups = getTodayWater($conn, $userId);
$bmi       = calculateBMI($user['weight'] ?? 0, $user['height'] ?? 0);

$chartLabels = [];
$chartValues = [];
foreach (array_reverse($chartData) as $row) {
    $chartLabels[] = date('D', strtotime($row['workout_date']));
    $chartValues[] = (int)$row['total_cal'];
}

include __DIR__ . '/includes/header.php';
?>

<div class="container">

  <!-- QUOTE -->
  <div class="glass-card quote-card" style="margin-top:24px;">
    <div class="quote-text">"<?= $quote['quote'] ?>"</div>
    <div class="quote-author">— <?= $quote['author'] ?></div>
  </div>

  <!-- STREAK + BMI ROW -->
  <div style="display:flex;gap:16px;flex-wrap:wrap;margin-bottom:24px;">
    <div class="streak-badge">
      🔥 <?= $streak ?> Din Ka Streak
    </div>
    <?php if ($bmi): ?>
    <div class="streak-badge" style="border-color:var(--neon-purple);color:var(--neon-purple);">
      ⚡ BMI: <?= $bmi['bmi'] ?> — <?= $bmi['status'] ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- WEEKLY SUMMARY -->
  <div class="glass-card weekly-summary" style="margin-bottom:24px;">
    <div class="summary-item">
      <div class="summary-val"><?= $weekly['total_workouts'] ?></div>
      <div class="summary-label">Is Hafte Workouts</div>
    </div>
    <div class="summary-item">
      <div class="summary-val"><?= number_format($weekly['total_calories']) ?></div>
      <div class="summary-label">Is Hafte Calories</div>
    </div>
    <div class="summary-item">
      <div class="summary-val"><?= round($weekly['total_duration'] / 60, 1) ?> hrs</div>
      <div class="summary-label">Is Hafte Duration</div>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats-grid">
    <div class="glass-card stat-card">
      <i class="fas fa-fire fa-2x" style="color:var(--neon-magenta);margin-bottom:8px;"></i>
      <div class="stat-value"><?= $todayCal ?></div>
      <p class="stat-label">Aaj Ki Calories</p>
    </div>
    <div class="glass-card stat-card">
      <i class="fas fa-dumbbell fa-2x" style="color:var(--neon-cyan);margin-bottom:8px;"></i>
      <div class="stat-value"><?= count($workouts) ?></div>
      <p class="stat-label">Total Workouts</p>
    </div>
    <div class="glass-card stat-card">
      <i class="fas fa-bullseye fa-2x" style="color:var(--neon-purple);margin-bottom:8px;"></i>
      <div class="stat-value"><?= count($goals) ?></div>
      <p class="stat-label">Active Goals</p>
    </div>
    <div class="glass-card stat-card">
      <i class="fas fa-tint fa-2x" style="color:#3bc0ff;margin-bottom:8px;"></i>
      <div class="stat-value"><?= $waterCups ?><span style="font-size:1.4rem;">/8</span></div>
      <p class="stat-label">Water Cups</p>
    </div>
  </div>

  <!-- WATER TRACKER -->
  <div class="glass-card" style="padding:24px;margin-bottom:24px;">
    <h3 style="font-family:var(--font-title);color:var(--neon-cyan);margin-bottom:14px;"><i class="fas fa-tint"></i> Water Tracker — Aaj</h3>
    <div class="water-tracker" id="waterTracker">
      <?php for ($i = 1; $i <= 8; $i++): ?>
      <div class="water-cup <?= $i <= $waterCups ? 'filled' : '' ?>"
           onclick="updateWater(<?= $i ?>)"
           title="<?= $i ?> cup<?= $i > 1 ? 's' : '' ?>">
        <i class="fas fa-tint" style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);color:<?= $i <= $waterCups ? 'white' : 'rgba(0,247,255,0.3)' ?>;font-size:1.2rem;"></i>
      </div>
      <?php endfor; ?>
    </div>
    <p style="color:var(--text-secondary);font-size:0.9rem;margin-top:8px;">Cup pe click karo update karne ke liye</p>
  </div>

  <!-- CHARTS -->
  <div class="chart-grid">
    <div class="glass-card chart-box"><canvas id="calChart"></canvas></div>
    <div class="glass-card chart-box"><canvas id="macroChart"></canvas></div>
  </div>

  <!-- RECENT WORKOUTS -->
  <div class="action-row">
    <h2 class="page-title" style="margin:0;"><i class="fas fa-dumbbell"></i> Recent Workouts</h2>
    <a href="workouts.php" class="btn btn-sm">Saare &rarr;</a>
  </div>
  <div class="glass-card" style="padding:22px;overflow-x:auto;margin-bottom:40px;">
    <table class="data-table">
      <thead><tr><th>Type</th><th>Duration</th><th>Calories</th><th>Date</th><th>Status</th></tr></thead>
      <tbody>
        <?php if (empty($workouts)): ?>
          <tr><td colspan="5" style="text-align:center;padding:22px;color:var(--text-secondary);">
            Koi workout nahi. <a href="workouts.php" style="color:var(--neon-cyan);">Add karein!</a>
          </td></tr>
        <?php else: ?>
          <?php foreach (array_slice($workouts, 0, 5) as $w): ?>
          <tr>
            <td><i class="fas fa-dumbbell" style="color:var(--neon-cyan);"></i> <?= htmlspecialchars($w['type']) ?></td>
            <td><?= $w['duration'] ?> min</td>
            <td><?= $w['calories'] ?></td>
            <td style="color:var(--text-secondary);"><?= $w['workout_date'] ?></td>
            <td><span class="badge <?= $w['status']==='done' ? 'badge-green' : ($w['status']==='pending' ? 'badge-pink' : '') ?>"><?= $w['status'] ?></span></td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- GOALS -->
  <?php if (!empty($goals)): ?>
  <h2 class="page-title"><i class="fas fa-bullseye"></i> Goals</h2>
  <div class="glass-card" style="padding:28px;margin-bottom:40px;">
    <?php foreach (array_slice($goals, 0, 3) as $g): ?>
    <div class="progress-wrap">
      <div class="progress-label">
        <span><?= htmlspecialchars($g['title']) ?></span>
        <span style="color:var(--neon-cyan);"><?= $g['current_val'] ?>/<?= $g['target'] ?> <?= htmlspecialchars($g['unit']) ?></span>
      </div>
      <div class="progress-bg"><div class="progress-fill" style="width:<?= min((int)$g['percent'],100) ?>%;"></div></div>
      <p class="progress-pct"><?= $g['percent'] ?>% complete</p>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

</div>

<script>
// Charts
new Chart(document.getElementById('calChart'), {
  type:'bar',
  data:{
    labels: <?= json_encode($chartLabels ?: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun']) ?>,
    datasets:[{ label:'Calories', data:<?= json_encode($chartValues ?: [0,0,0,0,0,0,0]) ?>, backgroundColor:'#ff3b9e', borderRadius:8 }]
  },
  options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{labels:{color:'#aab9de'}}}, scales:{ x:{ticks:{color:'#aab9de'},grid:{color:'rgba(0,255,255,0.05)'}}, y:{ticks:{color:'#aab9de'},grid:{color:'rgba(0,255,255,0.05)'}} } }
});
new Chart(document.getElementById('macroChart'), {
  type:'doughnut',
  data:{
    labels:['Protein','Carbs','Fat'],
    datasets:[{ data:[<?= $nutrition['protein'] ?>,<?= $nutrition['carbs'] ?>,<?= $nutrition['fat'] ?>], backgroundColor:['#00f7ff','#ff3b9e','#c27aff'], borderWidth:0 }]
  },
  options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{labels:{color:'#aab9de'}}} }
});

// Water tracker
function updateWater(cups) {
  fetch('actions/update_water.php?cups=' + cups)
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        document.querySelectorAll('.water-cup').forEach((cup, i) => {
          if (i < cups) {
            cup.classList.add('filled');
            cup.querySelector('i').style.color = 'white';
          } else {
            cup.classList.remove('filled');
            cup.querySelector('i').style.color = 'rgba(0,247,255,0.3)';
          }
        });
      }
    });
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
