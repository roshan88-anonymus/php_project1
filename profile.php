<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$pageTitle = 'Profile';
$userId    = currentUserId();
$user      = getUserProfile($conn, $userId);
$bmi       = calculateBMI($user['weight'] ?? 0, $user['height'] ?? 0);
$error     = isset($_GET['error'])   ? htmlspecialchars($_GET['error'])   : '';
$success   = isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '';
include __DIR__ . '/includes/header.php';
?>
<div class="container" style="max-width:850px;">
  <?php if ($error):   ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>
  <h2 class="page-title"><i class="fas fa-user-astronaut"></i> My Profile</h2>
  <div class="glass-card" style="padding:38px;margin-bottom:28px;">
    <!-- Photo -->
    <div style="text-align:center;margin-bottom:28px;">
      <?php if (!empty($user['photo']) && file_exists(__DIR__ . '/uploads/photos/' . $user['photo'])): ?>
        <img src="uploads/photos/<?= htmlspecialchars($user['photo']) ?>" class="photo-preview">
      <?php else: ?>
        <div style="width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,#00f7ff,#ff3b9e);display:inline-flex;align-items:center;justify-content:center;font-size:2.5rem;color:#0b0c15;border:3px solid var(--neon-cyan);box-shadow:0 0 25px cyan;">
          <i class="fas fa-user-astronaut"></i>
        </div>
      <?php endif; ?>
      <br>
      <label class="photo-upload-label" style="margin-top:10px;display:inline-block;">
        <span class="btn btn-sm" style="margin-top:10px;cursor:pointer;"><i class="fas fa-camera"></i> Photo Change Karein</span>
        <input type="file" id="photoInput" accept="image/*" onchange="uploadPhoto(this)">
      </label>
      <p style="color:var(--text-secondary);font-size:0.82rem;margin-top:6px;">Member since <?= date('M Y', strtotime($user['created_at'] ?? 'now')) ?></p>
    </div>
    <form action="actions/update_profile.php" method="POST" id="profileForm" novalidate>
      <div class="form-grid-2">
        <div class="form-group">
          <label>Full Name *</label>
          <input type="text" name="name" id="pName" value="<?= htmlspecialchars($user['name'] ?? '') ?>">
          <div class="field-error" id="pNameErr">Naam zaroori hai</div>
        </div>
        <div class="form-group">
          <label>Email *</label>
          <input type="email" name="email" id="pEmail" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
          <div class="field-error" id="pEmailErr">Valid email darj karein</div>
        </div>
        <div class="form-group">
          <label>Age</label>
          <input type="number" name="age" value="<?= htmlspecialchars($user['age'] ?? '') ?>" min="10" max="120">
        </div>
        <div class="form-group">
          <label>Weight (kg)</label>
          <input type="number" name="weight" value="<?= htmlspecialchars($user['weight'] ?? '') ?>" step="0.1">
        </div>
        <div class="form-group">
          <label>Height (cm)</label>
          <input type="number" name="height" value="<?= htmlspecialchars($user['height'] ?? '') ?>" step="0.1">
        </div>
        <?php if ($bmi): ?>
        <div class="form-group" style="display:flex;align-items:center;">
          <div style="background:rgba(0,247,255,0.08);border:1px solid var(--glass-border);border-radius:16px;padding:16px;width:100%;text-align:center;">
            <div style="font-family:var(--font-title);font-size:0.85rem;color:var(--text-secondary);">BMI</div>
            <div style="font-family:var(--font-title);font-size:2rem;color:var(--neon-cyan);"><?= $bmi['bmi'] ?></div>
            <div style="font-size:0.9rem;color:var(--text-secondary);"><?= $bmi['status'] ?></div>
          </div>
        </div>
        <?php endif; ?>
      </div>
      <div style="border-top:1px solid rgba(0,255,255,0.15);padding-top:20px;margin-top:10px;">
        <p style="color:var(--text-secondary);margin-bottom:14px;"><i class="fas fa-lock" style="color:var(--neon-cyan);"></i> Password change (khali choren agar nahi badalna)</p>
        <div class="form-group" style="max-width:360px;">
          <label>New Password</label>
          <input type="password" name="new_password" id="pPass" placeholder="Min 6 characters">
          <div class="field-error" id="pPassErr">Password 6+ characters ka hona chahiye</div>
        </div>
      </div>
      <div style="display:flex;gap:14px;align-items:center;margin-top:12px;flex-wrap:wrap;">
        <button type="submit" class="btn"><i class="fas fa-save"></i> UPDATE PROFILE</button>
        <a href="logout.php" style="color:var(--neon-magenta);font-family:var(--font-title);text-decoration:none;font-size:0.9rem;"><i class="fas fa-sign-out-alt"></i> LOGOUT</a>
      </div>
    </form>
  </div>
</div>

<script>
document.getElementById('profileForm').addEventListener('submit', function(e) {
  let v = true;
  const nm=document.getElementById('pName'), em=document.getElementById('pEmail'), ps=document.getElementById('pPass');
  if (!nm.value.trim()) { nm.classList.add('input-error'); document.getElementById('pNameErr').classList.add('show'); v=false; } else { nm.classList.remove('input-error'); document.getElementById('pNameErr').classList.remove('show'); }
  if (!em.value || !/\S+@\S+\.\S+/.test(em.value)) { em.classList.add('input-error'); document.getElementById('pEmailErr').classList.add('show'); v=false; } else { em.classList.remove('input-error'); document.getElementById('pEmailErr').classList.remove('show'); }
  if (ps.value && ps.value.length < 6) { ps.classList.add('input-error'); document.getElementById('pPassErr').classList.add('show'); v=false; } else { ps.classList.remove('input-error'); document.getElementById('pPassErr').classList.remove('show'); }
  if (!v) e.preventDefault();
});

function uploadPhoto(input) {
  if (!input.files || !input.files[0]) return;
  const form = new FormData();
  form.append('photo', input.files[0]);
  fetch('actions/upload_photo.php', { method:'POST', body:form })
    .then(r => r.json())
    .then(d => { if (d.success) location.reload(); else alert('Upload failed: ' + d.message); });
}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
