<?php
// goals.php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$pageTitle = 'Goals';
$userId    = currentUserId();
$goals     = getUserGoals($conn, $userId);
$error     = isset($_GET['error'])   ? htmlspecialchars($_GET['error'])   : '';
$success   = isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '';

include __DIR__ . '/includes/header.php';
?>

<div class="container">

  <?php if ($error):   ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>

  <div class="action-row">
    <h2 class="page-title" style="margin:0;"><i class="fas fa-bullseye"></i> Weekly Goals</h2>
    <button class="btn" onclick="document.getElementById('addGoalModal').classList.add('active')">
      <i class="fas fa-plus-circle"></i> NEW GOAL
    </button>
  </div>

  <div class="glass-card" style="padding:32px;margin-bottom:60px;">
    <?php if (empty($goals)): ?>
      <p style="text-align:center;padding:30px;color:var(--text-secondary);">
        Koi goal nahi. Upar button se add karein!
      </p>
    <?php else: ?>
      <?php foreach ($goals as $g): ?>
      <div class="progress-wrap" style="padding-bottom:22px;border-bottom:1px solid rgba(0,255,255,0.08);margin-bottom:22px;">
        <div class="progress-label">
          <span style="font-family:var(--font-title);font-size:1rem;"><?= htmlspecialchars($g['title']) ?></span>
          <div style="display:flex;gap:10px;align-items:center;">
            <span style="color:var(--neon-cyan);"><?= $g['current_val'] ?> / <?= $g['target'] ?> <?= htmlspecialchars($g['unit']) ?></span>
            <!-- Update button -->
            <button onclick="openUpdate(<?= $g['id'] ?>, <?= $g['current_val'] ?>)"
                    style="background:transparent;border:1px solid var(--neon-cyan);color:var(--neon-cyan);padding:4px 12px;border-radius:20px;cursor:pointer;font-size:0.82rem;font-family:var(--font-title);">
              Update
            </button>
            <!-- Delete -->
            <form method="POST" action="actions/add_goal.php" style="display:inline;" onsubmit="return confirm('Goal delete karein?')">
              <input type="hidden" name="action"  value="delete">
              <input type="hidden" name="goal_id" value="<?= $g['id'] ?>">
              <button type="submit" style="background:transparent;border:none;color:var(--neon-magenta);font-size:1.1rem;cursor:pointer;">
                <i class="fas fa-trash"></i>
              </button>
            </form>
          </div>
        </div>
        <div class="progress-bg">
          <div class="progress-fill" style="width:<?= min((int)$g['percent'],100) ?>%;"></div>
        </div>
        <p class="progress-pct"><?= $g['percent'] ?>% complete</p>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- ADD GOAL MODAL -->
<div id="addGoalModal" class="modal-overlay">
  <div class="glass-card modal-box">
    <button class="modal-close" onclick="document.getElementById('addGoalModal').classList.remove('active')">&times;</button>
    <p class="modal-title"><i class="fas fa-bullseye"></i> New Goal</p>
    <form action="actions/add_goal.php" method="POST">
      <input type="hidden" name="action" value="add">
      <div class="form-group">
        <label>Goal Title</label>
        <input type="text" name="title" placeholder="e.g. Run 25km" required>
      </div>
      <div class="form-group">
        <label>Target Value</label>
        <input type="number" name="target" placeholder="e.g. 25" step="0.01" required>
      </div>
      <div class="form-group">
        <label>Current Progress (optional)</label>
        <input type="number" name="current_val" value="0" step="0.01">
      </div>
      <div class="form-group">
        <label>Unit (e.g. km, reps, cups)</label>
        <input type="text" name="unit" placeholder="km">
      </div>
      <button type="submit" class="btn" style="width:100%;"><i class="fas fa-save"></i> SAVE GOAL</button>
    </form>
  </div>
</div>

<!-- UPDATE PROGRESS MODAL -->
<div id="updateModal" class="modal-overlay">
  <div class="glass-card modal-box">
    <button class="modal-close" onclick="document.getElementById('updateModal').classList.remove('active')">&times;</button>
    <p class="modal-title"><i class="fas fa-edit"></i> Update Progress</p>
    <form action="actions/add_goal.php" method="POST">
      <input type="hidden" name="action"  value="update">
      <input type="hidden" name="goal_id" id="updateGoalId">
      <div class="form-group">
        <label>Current Progress</label>
        <input type="number" name="current_val" id="updateCurrentVal" step="0.01">
      </div>
      <button type="submit" class="btn" style="width:100%;">UPDATE</button>
    </form>
  </div>
</div>

<script>
function openUpdate(id, val) {
  document.getElementById('updateGoalId').value    = id;
  document.getElementById('updateCurrentVal').value = val;
  document.getElementById('updateModal').classList.add('active');
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
