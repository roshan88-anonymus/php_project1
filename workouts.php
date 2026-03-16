<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$pageTitle = 'Workouts';
$userId    = currentUserId();
$workouts  = getUserWorkouts($conn, $userId);
$error     = isset($_GET['error'])   ? htmlspecialchars($_GET['error'])   : '';
$success   = isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '';
include __DIR__ . '/includes/header.php';
?>
<div class="container">
  <?php if ($error):   ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>

  <div class="action-row">
    <h2 class="page-title" style="margin:0;"><i class="fas fa-dumbbell"></i> Workouts</h2>
    <button class="btn" onclick="document.getElementById('addModal').classList.add('active')">
      <i class="fas fa-plus-circle"></i> NEW WORKOUT
    </button>
  </div>

  <div class="glass-card" style="padding:22px;overflow-x:auto;margin-bottom:60px;">
    <table class="data-table">
      <thead><tr><th>Type</th><th>Duration</th><th>Calories</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (empty($workouts)): ?>
          <tr><td colspan="6" style="text-align:center;padding:28px;color:var(--text-secondary);">Koi workout nahi. Upar button se add karein!</td></tr>
        <?php else: foreach ($workouts as $w): ?>
          <tr>
            <td><i class="fas fa-dumbbell" style="color:var(--neon-cyan);"></i> <?= htmlspecialchars($w['type']) ?></td>
            <td><?= $w['duration'] ?> min</td>
            <td><?= $w['calories'] ?></td>
            <td style="color:var(--text-secondary);"><?= $w['workout_date'] ?></td>
            <td><span class="badge <?= $w['status']==='done'?'badge-green':($w['status']==='pending'?'badge-pink':'') ?>"><?= $w['status'] ?></span></td>
            <td>
              <button onclick="confirmDelete(<?= $w['id'] ?>, '<?= htmlspecialchars($w['type']) ?>')"
                      style="background:transparent;border:none;color:var(--neon-magenta);font-size:1.2rem;cursor:pointer;">
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ADD WORKOUT MODAL -->
<div id="addModal" class="modal-overlay">
  <div class="glass-card modal-box">
    <button class="modal-close" onclick="document.getElementById('addModal').classList.remove('active')">&times;</button>
    <p class="modal-title"><i class="fas fa-plus-circle"></i> New Workout</p>
    <form action="actions/add_workout.php" method="POST" id="addWorkoutForm" novalidate>
      <div class="form-group">
        <label>Workout Type *</label>
        <input type="text" name="type" id="wType" placeholder="e.g. Running, HIIT, Yoga">
        <div class="field-error" id="typeErr">Type zaroori hai</div>
      </div>
      <div class="form-group">
        <label>Duration (minutes) *</label>
        <input type="number" name="duration" id="wDur" placeholder="e.g. 30" min="1">
        <div class="field-error" id="durErr">Duration (1+) zaroori hai</div>
      </div>
      <div class="form-group">
        <label>Calories Burned *</label>
        <input type="number" name="calories" id="wCal" placeholder="e.g. 400" min="1">
        <div class="field-error" id="calErr">Calories (1+) zaroori hain</div>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status">
          <option value="done">Done ✅</option>
          <option value="pending">Pending ⏳</option>
          <option value="new">New 🆕</option>
        </select>
      </div>
      <div class="form-group">
        <label>Date</label>
        <input type="date" name="workout_date" value="<?= date('Y-m-d') ?>">
      </div>
      <button type="submit" class="btn" style="width:100%;"><i class="fas fa-save"></i> SAVE WORKOUT</button>
    </form>
  </div>
</div>

<!-- DELETE CONFIRM MODAL -->
<div id="deleteModal" class="modal-overlay">
  <div class="glass-card modal-box confirm-modal">
    <div class="icon"><i class="fas fa-trash-alt"></i></div>
    <h3 style="font-family:var(--font-title);color:var(--text-primary);margin-bottom:10px;">Delete Karein?</h3>
    <p id="deleteMsg">Kya aap yeh workout delete karna chahte hain?</p>
    <div class="confirm-btns">
      <button onclick="document.getElementById('deleteModal').classList.remove('active')"
              class="btn" style="background:rgba(255,255,255,0.1);color:var(--text-primary);box-shadow:none;">
        Cancel
      </button>
      <a id="deleteConfirmBtn" href="#" class="btn btn-danger"><i class="fas fa-trash"></i> DELETE</a>
    </div>
  </div>
</div>

<script>
function confirmDelete(id, type) {
  document.getElementById('deleteMsg').textContent = '"' + type + '" workout delete karein?';
  document.getElementById('deleteConfirmBtn').href = 'actions/delete_workout.php?id=' + id;
  document.getElementById('deleteModal').classList.add('active');
}
// Live form validation
document.getElementById('addWorkoutForm').addEventListener('submit', function(e) {
  let valid = true;
  const type = document.getElementById('wType');
  const dur  = document.getElementById('wDur');
  const cal  = document.getElementById('wCal');
  if (!type.value.trim()) { type.classList.add('input-error'); document.getElementById('typeErr').classList.add('show'); valid = false; } else { type.classList.remove('input-error'); document.getElementById('typeErr').classList.remove('show'); }
  if (!dur.value || dur.value < 1) { dur.classList.add('input-error'); document.getElementById('durErr').classList.add('show'); valid = false; } else { dur.classList.remove('input-error'); document.getElementById('durErr').classList.remove('show'); }
  if (!cal.value || cal.value < 1) { cal.classList.add('input-error'); document.getElementById('calErr').classList.add('show'); valid = false; } else { cal.classList.remove('input-error'); document.getElementById('calErr').classList.remove('show'); }
  if (!valid) e.preventDefault();
});
['wType','wDur','wCal'].forEach(id => {
  document.getElementById(id)?.addEventListener('input', function() {
    this.classList.remove('input-error');
  });
});
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
