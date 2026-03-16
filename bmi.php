<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$pageTitle = 'BMI';
$userId = currentUserId();
$user   = getUserProfile($conn, $userId);
$bmi    = calculateBMI($user['weight'] ?? 0, $user['height'] ?? 0);
// BMI pointer position (BMI range 15-40 mapped to 0-100%)
$pointerPos = $bmi ? min(max(($bmi['bmi'] - 15) / 25 * 100, 2), 98) : 50;
include __DIR__ . '/includes/header.php';
?>
<div class="container" style="max-width:800px;">
  <h2 class="page-title"><i class="fas fa-weight"></i> BMI Calculator</h2>

  <div class="glass-card" style="padding:36px;margin-bottom:28px;">
    <h3 style="font-family:var(--font-title);color:var(--neon-cyan);margin-bottom:22px;">Apna Weight/Height Enter Karein</h3>
    <form method="POST" action="actions/update_profile.php" style="display:flex;gap:16px;flex-wrap:wrap;align-items:flex-end;">
      <div class="form-group" style="flex:1;min-width:150px;">
        <label>Weight (kg)</label>
        <input type="number" name="weight" value="<?= htmlspecialchars($user['weight'] ?? '') ?>" step="0.1" placeholder="e.g. 70">
      </div>
      <div class="form-group" style="flex:1;min-width:150px;">
        <label>Height (cm)</label>
        <input type="number" name="height" value="<?= htmlspecialchars($user['height'] ?? '') ?>" step="0.1" placeholder="e.g. 175">
      </div>
      <!-- hidden fields to preserve other profile data -->
      <input type="hidden" name="name"  value="<?= htmlspecialchars($user['name']  ?? '') ?>">
      <input type="hidden" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
      <input type="hidden" name="age"   value="<?= htmlspecialchars($user['age']   ?? '') ?>">
      <input type="hidden" name="redirect" value="bmi.php">
      <button type="submit" class="btn" style="margin-bottom:2px;"><i class="fas fa-calculator"></i> CALCULATE</button>
    </form>
  </div>

  <?php if ($bmi): ?>
  <div class="glass-card" style="padding:36px;margin-bottom:28px;">
    <div class="bmi-display">
      <p style="color:var(--text-secondary);font-family:var(--font-title);margin-bottom:8px;">Your BMI</p>
      <div class="bmi-value bmi-<?= strtolower($bmi['status']) ?>"><?= $bmi['bmi'] ?></div>
      <p style="font-size:1.3rem;margin-top:8px;color:var(--text-primary);font-family:var(--font-title);"><?= $bmi['status'] ?></p>
    </div>
    <div class="bmi-bar">
      <div class="bmi-pointer" style="left:<?= $pointerPos ?>%;"></div>
    </div>
    <div style="display:flex;justify-content:space-between;color:var(--text-secondary);font-size:0.82rem;margin-top:4px;">
      <span>Underweight<br>&lt;18.5</span>
      <span style="text-align:center;">Normal<br>18.5–25</span>
      <span style="text-align:center;">Overweight<br>25–30</span>
      <span style="text-align:right;">Obese<br>&gt;30</span>
    </div>
  </div>

  <!-- BMI Info Cards -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:40px;">
    <div class="glass-card stat-card" style="border-color:<?= $bmi['status']==='Normal' ? '#4cff72' : 'rgba(0,255,255,0.25)' ?>;">
      <div style="font-size:1.5rem;margin-bottom:6px;">⚖️</div>
      <div style="font-family:var(--font-title);color:var(--neon-cyan);font-size:1.1rem;"><?= $user['weight'] ?> kg</div>
      <p class="stat-label">Weight</p>
    </div>
    <div class="glass-card stat-card">
      <div style="font-size:1.5rem;margin-bottom:6px;">📏</div>
      <div style="font-family:var(--font-title);color:var(--neon-cyan);font-size:1.1rem;"><?= $user['height'] ?> cm</div>
      <p class="stat-label">Height</p>
    </div>
    <div class="glass-card stat-card">
      <div style="font-size:1.5rem;margin-bottom:6px;">🎯</div>
      <?php
        $idealMin = round(18.5 * pow(($user['height']/100), 2), 1);
        $idealMax = round(24.9 * pow(($user['height']/100), 2), 1);
      ?>
      <div style="font-family:var(--font-title);color:var(--neon-cyan);font-size:0.95rem;"><?= $idealMin ?>–<?= $idealMax ?> kg</div>
      <p class="stat-label">Ideal Weight</p>
    </div>
  </div>
  <?php else: ?>
  <div class="glass-card" style="padding:36px;text-align:center;">
    <i class="fas fa-weight fa-3x" style="color:var(--text-secondary);margin-bottom:16px;"></i>
    <p style="color:var(--text-secondary);">Upar weight aur height enter karein BMI calculate karne ke liye</p>
  </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
