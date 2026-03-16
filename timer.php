<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$pageTitle = 'Timer';
include __DIR__ . '/includes/header.php';
?>
<div class="container" style="max-width:700px;">
  <h2 class="page-title"><i class="fas fa-stopwatch"></i> Workout Timer</h2>

  <div class="glass-card" style="padding:40px;text-align:center;margin-bottom:24px;">
    <div class="timer-ring" id="timerRing">
      <div class="timer-inner">
        <div class="timer-display" id="timerDisplay">00:00</div>
        <div style="color:var(--text-secondary);font-size:0.9rem;" id="timerStatus">Ready</div>
      </div>
    </div>

    <!-- Preset buttons -->
    <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-bottom:18px;">
      <?php foreach ([1=>60, 5=>300, 10=>600, 15=>900, 20=>1200, 30=>1800, 45=>2700] as $min => $sec): ?>
      <button onclick="setTimer(<?= $sec ?>)" class="btn btn-sm" style="min-width:52px;"><?= $min ?>m</button>
      <?php endforeach; ?>
    </div>

    <!-- Custom time -->
    <div style="display:flex;gap:10px;justify-content:center;align-items:center;margin-bottom:20px;flex-wrap:wrap;">
      <input type="number" id="customMin" placeholder="Min" min="0" max="99" style="width:90px;text-align:center;">
      <span style="color:var(--neon-cyan);font-size:1.5rem;">:</span>
      <input type="number" id="customSec" placeholder="Sec" min="0" max="59" style="width:90px;text-align:center;">
      <button onclick="setCustomTimer()" class="btn btn-sm">Set</button>
    </div>

    <div class="timer-controls">
      <button class="btn" id="startBtn" onclick="startTimer()"><i class="fas fa-play"></i> START</button>
      <button class="btn" id="pauseBtn" onclick="pauseTimer()" style="display:none;background:linear-gradient(90deg,#ff8c00,#ff3b9e);"><i class="fas fa-pause"></i> PAUSE</button>
      <button class="btn" onclick="resetTimer()" style="background:linear-gradient(90deg,#3b7aff,#c27aff);"><i class="fas fa-redo"></i> RESET</button>
    </div>
  </div>

  <!-- Lap counter -->
  <div class="glass-card" style="padding:28px;margin-bottom:40px;">
    <h3 style="font-family:var(--font-title);color:var(--neon-cyan);margin-bottom:16px;"><i class="fas fa-flag"></i> Laps</h3>
    <button onclick="recordLap()" class="btn btn-sm" style="margin-bottom:14px;"><i class="fas fa-plus"></i> LAP</button>
    <div id="lapList" style="max-height:200px;overflow-y:auto;"></div>
  </div>
</div>

<script>
let totalSeconds = 0, remaining = 0, interval = null, running = false, lapCount = 0, lapStart = 0;

function setTimer(sec) {
  resetTimer();
  totalSeconds = sec;
  remaining = sec;
  updateDisplay();
}
function setCustomTimer() {
  const m = parseInt(document.getElementById('customMin').value) || 0;
  const s = parseInt(document.getElementById('customSec').value) || 0;
  setTimer(m * 60 + s);
}
function updateDisplay() {
  const m = Math.floor(remaining / 60);
  const s = remaining % 60;
  document.getElementById('timerDisplay').textContent = (m<10?'0':'')+m+':'+(s<10?'0':'')+s;
  // Update ring
  const pct = totalSeconds > 0 ? ((totalSeconds - remaining) / totalSeconds) * 360 : 0;
  document.getElementById('timerRing').style.background =
    `conic-gradient(var(--neon-cyan) ${pct}deg, rgba(0,247,255,0.1) ${pct}deg)`;
}
function startTimer() {
  if (remaining <= 0) return;
  running = true;
  lapStart = lapStart || remaining;
  document.getElementById('startBtn').style.display = 'none';
  document.getElementById('pauseBtn').style.display = 'inline-block';
  document.getElementById('timerStatus').textContent = 'Running...';
  interval = setInterval(() => {
    remaining--;
    updateDisplay();
    if (remaining <= 0) {
      clearInterval(interval);
      running = false;
      document.getElementById('timerStatus').textContent = '✅ Done!';
      document.getElementById('timerDisplay').style.color = '#4cff72';
      document.getElementById('startBtn').style.display = 'inline-block';
      document.getElementById('pauseBtn').style.display = 'none';
      // Beep
      const ctx = new AudioContext();
      const osc = ctx.createOscillator();
      osc.connect(ctx.destination);
      osc.frequency.value = 880;
      osc.start(); osc.stop(ctx.currentTime + 0.5);
    }
  }, 1000);
}
function pauseTimer() {
  clearInterval(interval); running = false;
  document.getElementById('pauseBtn').style.display = 'none';
  document.getElementById('startBtn').style.display = 'inline-block';
  document.getElementById('timerStatus').textContent = 'Paused';
}
function resetTimer() {
  clearInterval(interval); running = false; remaining = totalSeconds; lapCount = 0; lapStart = 0;
  document.getElementById('timerDisplay').style.color = 'var(--neon-cyan)';
  document.getElementById('startBtn').style.display = 'inline-block';
  document.getElementById('pauseBtn').style.display = 'none';
  document.getElementById('timerStatus').textContent = 'Ready';
  document.getElementById('lapList').innerHTML = '';
  updateDisplay();
}
function recordLap() {
  if (!running && remaining === totalSeconds) return;
  lapCount++;
  const elapsed = totalSeconds - remaining;
  const m = Math.floor(elapsed/60), s = elapsed%60;
  const li = document.createElement('div');
  li.style.cssText = 'padding:8px 0;border-bottom:1px solid rgba(0,255,255,0.1);color:var(--text-primary);font-family:var(--font-title);';
  li.innerHTML = `<span style="color:var(--neon-cyan);">Lap ${lapCount}</span> — ${(m<10?'0':'')+m}:${(s<10?'0':'')+s}`;
  document.getElementById('lapList').appendChild(li);
}
setTimer(300); // default 5 min
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
