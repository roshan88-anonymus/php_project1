<?php // includes/footer.php ?>
</main>
<footer>
  <div><span class="logo-text">NEONFIT</span> <span style="color:#aab9de;">© <?= date('Y') ?></span></div>
  <div>
    <i class="fab fa-instagram social-icon"></i>
    <i class="fab fa-x-twitter social-icon"></i>
    <i class="fab fa-github social-icon"></i>
  </div>
</footer>
<script>
  document.getElementById('hamburger')?.addEventListener('click', function() {
    document.getElementById('navLinks').classList.toggle('active');
  });
</script>
</body>
</html>
