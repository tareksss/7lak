<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/page_start.php';
if (is_logged_in()) {
    header('Location: ' . asset_url('dashboard.php'));
    exit;
}
$config = require __DIR__ . '/config/config.php';
$base = rtrim($config['base_url'], '/') . '/';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — 7LAK</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config = { darkMode: 'class' };</script>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600&family=Cormorant+Garamond:wght@600&display=swap" rel="stylesheet" />
  <script>window.__API_BASE__ = <?= json_encode($base, JSON_THROW_ON_ERROR) ?>;</script>
</head>
<body class="min-h-screen bg-[#0a0a0a] font-[Montserrat] text-cream-100">
  <div class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-16">
    <a href="index.php" class="text-center font-serif text-3xl font-semibold tracking-[0.2em] text-[#d4af37]" style="font-family:'Cormorant Garamond',serif">7LAK</a>
    <p class="mt-2 text-center text-sm text-white/60">Member access</p>
    <form id="f" class="mt-10 space-y-5">
      <div>
        <label class="text-xs uppercase tracking-wider text-[#d4af37]/80">Email</label>
        <input type="email" name="email" required class="mt-1 w-full rounded border border-white/10 bg-white/5 px-4 py-3 text-white outline-none ring-[#d4af37]/30 focus:ring-2" />
      </div>
      <div>
        <label class="text-xs uppercase tracking-wider text-[#d4af37]/80">Password</label>
        <input type="password" name="password" required class="mt-1 w-full rounded border border-white/10 bg-white/5 px-4 py-3 text-white outline-none ring-[#d4af37]/30 focus:ring-2" />
      </div>
      <p id="msg" class="text-sm text-red-400"></p>
      <button type="submit" class="w-full rounded bg-[#d4af37] py-3 text-sm font-bold uppercase tracking-widest text-black transition hover:bg-[#c9a227]">Login</button>
    </form>
    <p class="mt-8 text-center text-sm text-white/50">
      <a href="register.php" class="text-[#d4af37] hover:underline">Create account</a>
      ·
      <a href="index.php" class="hover:underline">Home</a>
    </p>
  </div>
  <script src="<?= e($base) ?>assets/js/api.js"></script>
  <script>
    document.getElementById('f').addEventListener('submit', async function (e) {
      e.preventDefault();
      const msg = document.getElementById('msg');
      msg.textContent = '';
      const fd = new FormData(e.target);
      try {
        await api.postJson('api/auth.php', {
          action: 'login',
          email: fd.get('email'),
          password: fd.get('password'),
        });
        window.location.href = 'dashboard.php';
      } catch (err) {
        msg.textContent = err.message || 'Error';
      }
    });
  </script>
</body>
</html>
