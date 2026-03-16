<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$timeLeft = isset($_SESSION['last_activity']) ? (1800 - (time() - $_SESSION['last_activity'])) : 1800;
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NeoFitness | <?= $pageTitle ?? 'Dashboard' ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
  <link rel="stylesheet" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>assets/style.css">
</head>
<body id="mainBody">

<!-- SESSION TIMEOUT WARNING -->
<div class="session-warning" id="sessionWarning">
  <i class="fas fa-clock"></i> Session <span id="sessionCountdown">5:00</span> mein expire hoga!
  <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>index.php" style="color:white;margin-left:10px;text-decoration:underline;">Login karein</a>
</div>

<nav class="navbar">
  <div class="nav-container">
    <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>dashboard.php" class="logo">
      <i class="fas fa-microchip"></i> NEON<span style="color:var(--neon-magenta)">FIT</span>
    </a>
    <div class="nav-links" id="navLinks">
      <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>dashboard.php"  class="nav-link <?= ($pageTitle=='Dashboard') ?'active':'' ?>">Dashboard</a>
      <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>workouts.php"   class="nav-link <?= ($pageTitle=='Workouts')  ?'active':'' ?>">Workouts</a>
      <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>nutrition.php"  class="nav-link <?= ($pageTitle=='Nutrition') ?'active':'' ?>">Nutrition</a>
      <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>goals.php"      class="nav-link <?= ($pageTitle=='Goals')     ?'active':'' ?>">Goals</a>
      <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>progress.php"   class="nav-link <?= ($pageTitle=='Progress')  ?'active':'' ?>">Progress</a>
      <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>bmi.php"        class="nav-link <?= ($pageTitle=='BMI')        ?'active':'' ?>">BMI</a>
      <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>timer.php"      class="nav-link <?= ($pageTitle=='Timer')      ?'active':'' ?>">Timer</a>
      <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>profile.php"    class="nav-link <?= ($pageTitle=='Profile')    ?'active':'' ?>">Profile</a>
    </div>
    <div class="auth-buttons">
      <button class="theme-toggle" id="themeToggle" title="Toggle Theme"><i class="fas fa-moon" id="themeIcon"></i></button>
      <span style="color:var(--neon-cyan);font-family:var(--font-title);font-size:0.85rem;">
        <i class="fas fa-user-astronaut"></i> <?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>
      </span>
      <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>logout.php" class="auth-btn">LOG OUT</a>
    </div>
    <div class="hamburger" id="hamburger"><i class="fas fa-bars"></i></div>
  </div>
</nav>
<main>

<script>
// Theme toggle
const body = document.getElementById('mainBody');
const themeIcon = document.getElementById('themeIcon');
const savedTheme = localStorage.getItem('neofit_theme') || 'dark';
if (savedTheme === 'light') { body.classList.add('light-mode'); themeIcon.className = 'fas fa-sun'; }

document.getElementById('themeToggle')?.addEventListener('click', function() {
  body.classList.toggle('light-mode');
  const isLight = body.classList.contains('light-mode');
  themeIcon.className = isLight ? 'fas fa-sun' : 'fas fa-moon';
  localStorage.setItem('neofit_theme', isLight ? 'light' : 'dark');
});

// Mobile nav
document.getElementById('hamburger')?.addEventListener('click', function() {
  document.getElementById('navLinks').classList.toggle('active');
});

// Session timeout warning
let timeLeft = <?= $timeLeft ?>;
const warningDiv = document.getElementById('sessionWarning');
const countdownEl = document.getElementById('sessionCountdown');

function updateCountdown() {
  timeLeft--;
  if (timeLeft <= 300) { // show warning at 5 min
    warningDiv.style.display = 'block';
    const m = Math.floor(timeLeft / 60);
    const s = timeLeft % 60;
    countdownEl.textContent = m + ':' + (s < 10 ? '0' : '') + s;
  }
  if (timeLeft <= 0) { window.location.href = 'index.php?error=Session+timeout+ho+gaya'; }
}
setInterval(updateCountdown, 1000);
</script>
