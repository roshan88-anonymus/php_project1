<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$pageTitle = 'Nutrition';
$userId    = currentUserId();
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $protein    = (float)($_POST['protein']    ?? 0);
    $carbs      = (float)($_POST['carbs']      ?? 0);
    $fat        = (float)($_POST['fat']        ?? 0);
    $water_cups = (int)($_POST['water_cups']   ?? 0);

    // SQL: insert or update today's nutrition
    $stmt = mysqli_prepare($conn,
        "INSERT INTO nutrition (user_id, protein, carbs, fat, water_cups, log_date)
         VALUES (?, ?, ?, ?, ?, CURDATE())
         ON DUPLICATE KEY UPDATE
           protein=VALUES(protein), carbs=VALUES(carbs),
           fat=VALUES(fat), water_cups=VALUES(water_cups)"
    );
    mysqli_stmt_bind_param($stmt, 'idddi', $userId, $protein, $carbs, $fat, $water_cups);
    $success = mysqli_stmt_execute($stmt) ? 'Log save ho gaya!' : 'Error hua, dobara try karein.';
}

$nutrition = getTodayNutrition($conn, $userId);

// Last 7 days
$stmt7 = mysqli_prepare($conn, "SELECT log_date, protein, carbs, fat FROM nutrition WHERE user_id=? ORDER BY log_date DESC LIMIT 7");
mysqli_stmt_bind_param($stmt7, 'i', $userId);
mysqli_stmt_execute($stmt7);
$week = array_reverse(mysqli_fetch_all(mysqli_stmt_get_result($stmt7), MYSQLI_ASSOC));

include __DIR__ . '/includes/header.php';
?>

<div class="container">

  <?php if ($error):   ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>

  <h2 class="page-title"><i class="fas fa-apple-alt"></i> Nutrition Tracker</h2>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:40px;">
    <div class="glass-card" style="padding:32px;">
      <h3 style="font-family:var(--font-title);color:var(--neon-cyan);margin-bottom:22px;"><i class="fas fa-utensils"></i> Aaj Ka Log</h3>
      <form method="POST">
        <div class="form-group"><label>Protein (g)</label><input type="number" name="protein" value="<?= $nutrition['protein'] ?>" min="0" step="0.1"></div>
        <div class="form-group"><label>Carbs (g)</label><input type="number" name="carbs" value="<?= $nutrition['carbs'] ?>" min="0" step="0.1"></div>
        <div class="form-group"><label>Fat (g)</label><input type="number" name="fat" value="<?= $nutrition['fat'] ?>" min="0" step="0.1"></div>
        <div class="form-group"><label>Water (cups)</label><input type="number" name="water_cups" value="<?= $nutrition['water_cups'] ?>" min="0" max="20"></div>
        <button type="submit" class="btn" style="width:100%;"><i class="fas fa-save"></i> SAVE LOG</button>
      </form>
    </div>
    <div class="glass-card chart-box" style="display:flex;align-items:center;justify-content:center;">
      <canvas id="macroDonut"></canvas>
    </div>
  </div>

  <?php if (!empty($week)): ?>
  <div class="glass-card chart-box" style="height:300px;margin-bottom:60px;">
    <canvas id="weekChart"></canvas>
  </div>
  <?php endif; ?>

</div>

<script>
new Chart(document.getElementById('macroDonut'), {
  type: 'doughnut',
  data: {
    labels: ['Protein (<?= $nutrition['protein'] ?>g)', 'Carbs (<?= $nutrition['carbs'] ?>g)', 'Fat (<?= $nutrition['fat'] ?>g)'],
    datasets: [{ data: [<?= $nutrition['protein'] ?>, <?= $nutrition['carbs'] ?>, <?= $nutrition['fat'] ?>], backgroundColor: ['#00f7ff','#ff3b9e','#c27aff'], borderWidth: 0 }]
  },
  options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { labels: { color: '#aab9de' } } } }
});
<?php if (!empty($week)): ?>
new Chart(document.getElementById('weekChart'), {
  type: 'line',
  data: {
    labels: <?= json_encode(array_column($week, 'log_date')) ?>,
    datasets: [
      { label: 'Protein', data: <?= json_encode(array_column($week, 'protein')) ?>, borderColor: '#00f7ff', tension: 0.3, fill: false },
      { label: 'Carbs',   data: <?= json_encode(array_column($week, 'carbs'))   ?>, borderColor: '#ff3b9e', tension: 0.3, fill: false },
      { label: 'Fat',     data: <?= json_encode(array_column($week, 'fat'))     ?>, borderColor: '#c27aff', tension: 0.3, fill: false }
    ]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { labels: { color: '#aab9de' } } },
    scales: {
      x: { ticks: { color: '#aab9de' }, grid: { color: 'rgba(0,255,255,0.05)' } },
      y: { ticks: { color: '#aab9de' }, grid: { color: 'rgba(0,255,255,0.05)' } }
    }
  }
});
<?php endif; ?>
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
