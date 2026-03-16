<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

// ============================================================
// REMEMBER ME CHECK — user_tokens table se token verify karo
// SQL: SELECT user_id FROM user_tokens WHERE remember_token=? AND token_expiry > NOW()
// ============================================================
if (!isLoggedIn() && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $stmt  = mysqli_prepare($conn,
        "SELECT u.id, u.name 
         FROM user_tokens t
         JOIN users u ON u.id = t.user_id
         WHERE t.remember_token = ? AND t.token_expiry > NOW()
         LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, 's', $token);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($user) {
        $_SESSION['user_id']       = $user['id'];
        $_SESSION['user_name']     = $user['name'];
        $_SESSION['last_activity'] = time();
        header('Location: dashboard.php'); exit;
    }
}

redirectIfLoggedIn();
$error   = isset($_GET['error'])   ? htmlspecialchars($_GET['error'])   : '';
$success = isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '';
$tab     = isset($_GET['tab'])     ? $_GET['tab'] : 'login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NeoFitness | Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="auth-page-wrap">
  <div class="auth-box glass-card">
    <span class="auth-logo"><i class="fas fa-microchip"></i> NEON<span style="color:#ff3b9e">FIT</span></span>

    <?php if ($error):   ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>

    <div class="auth-tabs">
      <button class="auth-tab <?= $tab==='login'?'active':'' ?>"  id="tabLogin">Login</button>
      <button class="auth-tab <?= $tab==='signup'?'active':'' ?>" id="tabSignup">Sign Up</button>
    </div>

    <!-- LOGIN -->
    <form class="auth-form <?= $tab==='login'?'active':'' ?>" id="formLogin" action="actions/login.php" method="POST" novalidate>
      <div class="form-group">
        <label>Email</label>
        <div class="input-wrap"><input type="email" name="email" id="lEmail" placeholder="aapka@email.com"><i class="fas fa-envelope"></i></div>
        <div class="field-error" id="lEmailErr">Valid email darj karein</div>
      </div>
      <div class="form-group">
        <label>Password</label>
        <div class="input-wrap"><input type="password" name="password" id="lPass" placeholder="Password"><i class="fas fa-lock"></i></div>
        <div class="field-error" id="lPassErr">Password zaroori hai</div>
      </div>
      <label class="checkbox-wrap">
        <input type="checkbox" name="remember" value="1"> Remember Me (30 din)
      </label>
      <button type="submit" class="btn" style="width:100%;"><i class="fas fa-sign-in-alt"></i> ENTER GRID</button>
    </form>

    <!-- SIGNUP -->
    <form class="auth-form <?= $tab==='signup'?'active':'' ?>" id="formSignup" action="actions/signup.php" method="POST" novalidate>
      <div class="form-group">
        <label>Full Name</label>
        <div class="input-wrap"><input type="text" name="name" id="sName" placeholder="Aapka naam"><i class="fas fa-user"></i></div>
        <div class="field-error" id="sNameErr">Naam zaroori hai</div>
      </div>
      <div class="form-group">
        <label>Email</label>
        <div class="input-wrap"><input type="email" name="email" id="sEmail" placeholder="aapka@email.com"><i class="fas fa-envelope"></i></div>
        <div class="field-error" id="sEmailErr">Valid email darj karein</div>
      </div>
      <div class="form-group">
        <label>Password</label>
        <div class="input-wrap"><input type="password" name="password" id="sPass" placeholder="Min 6 characters"><i class="fas fa-lock"></i></div>
        <div class="field-error" id="sPassErr">Password 6+ characters ka hona chahiye</div>
      </div>
      <div class="form-group">
        <label>Confirm Password</label>
        <div class="input-wrap"><input type="password" name="confirm" id="sConf" placeholder="Dobara darj karein"><i class="fas fa-lock"></i></div>
        <div class="field-error" id="sConfErr">Passwords match nahi karte</div>
      </div>
      <button type="submit" class="btn" style="width:100%;"><i class="fas fa-user-plus"></i> JOIN FUTURE</button>
    </form>
  </div>
</div>
<script>
document.getElementById('tabLogin').addEventListener('click', function() {
  this.classList.add('active'); document.getElementById('tabSignup').classList.remove('active');
  document.getElementById('formLogin').classList.add('active'); document.getElementById('formSignup').classList.remove('active');
});
document.getElementById('tabSignup').addEventListener('click', function() {
  this.classList.add('active'); document.getElementById('tabLogin').classList.remove('active');
  document.getElementById('formSignup').classList.add('active'); document.getElementById('formLogin').classList.remove('active');
});
// Login validation
document.getElementById('formLogin').addEventListener('submit', function(e) {
  let v = true;
  const em = document.getElementById('lEmail'), ps = document.getElementById('lPass');
  if (!em.value || !/\S+@\S+\.\S+/.test(em.value)) { em.classList.add('input-error'); document.getElementById('lEmailErr').classList.add('show'); v=false; } else { em.classList.remove('input-error'); document.getElementById('lEmailErr').classList.remove('show'); }
  if (!ps.value) { ps.classList.add('input-error'); document.getElementById('lPassErr').classList.add('show'); v=false; } else { ps.classList.remove('input-error'); document.getElementById('lPassErr').classList.remove('show'); }
  if (!v) e.preventDefault();
});
// Signup validation
document.getElementById('formSignup').addEventListener('submit', function(e) {
  let v = true;
  const nm=document.getElementById('sName'), em=document.getElementById('sEmail'), ps=document.getElementById('sPass'), cf=document.getElementById('sConf');
  if (!nm.value.trim()) { nm.classList.add('input-error'); document.getElementById('sNameErr').classList.add('show'); v=false; } else { nm.classList.remove('input-error'); document.getElementById('sNameErr').classList.remove('show'); }
  if (!em.value || !/\S+@\S+\.\S+/.test(em.value)) { em.classList.add('input-error'); document.getElementById('sEmailErr').classList.add('show'); v=false; } else { em.classList.remove('input-error'); document.getElementById('sEmailErr').classList.remove('show'); }
  if (!ps.value || ps.value.length < 6) { ps.classList.add('input-error'); document.getElementById('sPassErr').classList.add('show'); v=false; } else { ps.classList.remove('input-error'); document.getElementById('sPassErr').classList.remove('show'); }
  if (cf.value !== ps.value) { cf.classList.add('input-error'); document.getElementById('sConfErr').classList.add('show'); v=false; } else { cf.classList.remove('input-error'); document.getElementById('sConfErr').classList.remove('show'); }
  if (!v) e.preventDefault();
});
</script>
</body>
</html>
