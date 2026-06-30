<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/page_start.php';
require_login();
$config = require __DIR__ . '/config/config.php';
$base = rtrim($config['base_url'], '/') . '/';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My bookings — 7LAK</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>window.__API_BASE__ = <?= json_encode($base, JSON_THROW_ON_ERROR) ?>;</script>
</head>
<body class="min-h-screen bg-[#0a0a0a] text-white">
  <header class="border-b border-white/10 px-6 py-4">
    <div class="mx-auto flex max-w-5xl items-center justify-between">
      <a href="index.php" class="text-xl font-semibold tracking-widest text-[#d4af37]">7LAK</a>
      <nav class="flex gap-4 text-sm">
        <?php if (($user['role'] ?? '') === 'admin'): ?>
          <a href="admin/index.php" class="text-[#d4af37]">Admin</a>
        <?php endif; ?>
        <button type="button" id="logout" class="text-white/70 hover:text-white">Logout</button>
      </nav>
    </div>
  </header>
  <main class="mx-auto max-w-5xl px-6 py-10">
    <h1 class="font-serif text-3xl text-[#d4af37]">Welcome, <?= e($user['name']) ?></h1>
    <p class="mt-2 text-white/60">Your appointments</p>
    <div id="list" class="mt-8 space-y-4"></div>
    <p id="empty" class="mt-8 hidden text-white/50">No bookings yet. <a href="index.php#book" class="text-[#d4af37] underline">Book now</a></p>
  </main>
  <script src="<?= e($base) ?>assets/js/api.js"></script>
  <script>
    async function load() {
      const list = document.getElementById('list');
      const empty = document.getElementById('empty');
      try {
        const data = await api.get('api/bookings.php');
        const rows = data.bookings || [];
        if (rows.length === 0) {
          empty.classList.remove('hidden');
          return;
        }
        empty.classList.add('hidden');
        list.innerHTML = rows
          .map(function (b) {
            return (
              '<article class="rounded-xl border border-white/10 bg-white/5 p-5">' +
              '<p class="text-lg font-semibold text-[#d4af37]">' +
              b.booking_date +
              ' · ' +
              String(b.start_time).slice(0, 5) +
              '</p>' +
              '<p class="mt-1 text-white/80">' +
              (b.service_name || '') +
              ' · ' +
              (b.barber_name || '') +
              '</p>' +
              '<p class="mt-2 text-sm text-white/50">Status: ' +
              b.status +
              '</p></article>'
            );
          })
          .join('');
      } catch (e) {
        list.innerHTML = '<p class="text-red-400">' + e.message + '</p>';
      }
    }
    document.getElementById('logout').addEventListener('click', async function () {
      await api.postJson('api/auth.php', { action: 'logout' });
      window.location.href = 'index.php';
    });
    load();
  </script>
</body>
</html>
