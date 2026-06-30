<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/page_start.php';

$settings = [];
try {
    $settings = load_public_settings(db());
} catch (Throwable $e) {
    // Fallback if DB not configured
}

$seoTitle = $settings['seo_title'] ?? '7LAK — Luxury Barbershop';
$seoDesc = $settings['seo_description'] ?? 'Premium haircuts, beard styling, and skin care.';
$seoKeywords = $settings['seo_keywords'] ?? 'barbershop, luxury, haircut, beard';
$siteName = $settings['site_name'] ?? '7LAK';
$csrf = csrf_token();
$config = require __DIR__ . '/config/config.php';
$base = rtrim($config['base_url'], '/') . '/';
?>
<!DOCTYPE html>
<html lang="en" dir="ltr" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= e($seoDesc) ?>" />
  <meta name="keywords" content="<?= e($seoKeywords) ?>" />
  <meta name="theme-color" content="#0a0a0a" />
  <title><?= e($seoTitle) ?></title>
  <script>
    (function () {
      try {
        var th = localStorage.getItem('theme');
        var dark = th === 'dark' || (th !== 'light' && window.matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.classList.toggle('dark', dark);
      } catch (e) {}
    })();
    (function () {
      try {
        if (localStorage.getItem('lang') === 'ar') {
          document.documentElement.setAttribute('lang', 'ar');
          document.documentElement.setAttribute('dir', 'rtl');
        }
      } catch (e) {}
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            gold: { 400: '#d4af37', 500: '#c9a227', 600: '#a68b1a' },
            cream: { 50: '#faf8f5', 100: '#f3efe8', 200: '#e8e0d4' },
            ink: { 950: '#0a0a0a', 900: '#121212' }
          },
          fontFamily: {
            display: ['Cormorant Garamond', 'serif'],
            sans: ['Montserrat', 'Cairo', 'sans-serif']
          }
        }
      }
    };
  </script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link rel="stylesheet" href="<?= e($base) ?>assets/css/app.css" />
  <script>window.__API_BASE__ = <?= json_encode($base, JSON_THROW_ON_ERROR) ?>;</script>
  <script>window.__CSRF__ = <?= json_encode($csrf, JSON_THROW_ON_ERROR) ?>;</script>
</head>
<body class="bg-cream-50 text-ink-900 dark:bg-ink-950 dark:text-cream-100 font-sans antialiased transition-colors duration-500">
  <div id="grain" class="pointer-events-none fixed inset-0 z-0 opacity-[0.035] dark:opacity-[0.06]"></div>

  <!-- Nav -->
  <header class="fixed top-0 left-0 right-0 z-50 border-b border-gold-500/20 bg-cream-50/90 backdrop-blur-md dark:bg-ink-950/90">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 md:px-8">
      <a href="#hero" class="font-display text-2xl font-semibold tracking-[0.25em] text-ink-900 dark:text-white">7LAK</a>
      <nav class="hidden items-center gap-8 md:flex" id="nav-links">
        <a href="#hero" class="nav-link text-sm font-medium uppercase tracking-widest text-ink-700 hover:text-gold-500 dark:text-cream-200" data-i18n="nav_home">Home</a>
        <a href="#services" class="nav-link text-sm font-medium uppercase tracking-widest text-ink-700 hover:text-gold-500 dark:text-cream-200" data-i18n="nav_services">Services</a>
        <a href="#team" class="nav-link text-sm font-medium uppercase tracking-widest text-ink-700 hover:text-gold-500 dark:text-cream-200" data-i18n="nav_team">Team</a>
        <a href="#book" class="nav-link text-sm font-medium uppercase tracking-widest text-ink-700 hover:text-gold-500 dark:text-cream-200" data-i18n="nav_book">Book</a>
        <a href="#gallery" class="nav-link text-sm font-medium uppercase tracking-widest text-ink-700 hover:text-gold-500 dark:text-cream-200" data-i18n="nav_gallery">Gallery</a>
        <a href="#reviews" class="nav-link text-sm font-medium uppercase tracking-widest text-ink-700 hover:text-gold-500 dark:text-cream-200" data-i18n="nav_reviews">Reviews</a>
        <a href="#contact" class="nav-link text-sm font-medium uppercase tracking-widest text-ink-700 hover:text-gold-500 dark:text-cream-200" data-i18n="nav_contact">Contact</a>
      </nav>
      <div class="flex items-center gap-2 md:gap-3">
        <button type="button" id="btn-lang" class="rounded-full border border-gold-500/40 px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-gold-600 transition hover:bg-gold-500/10 dark:text-gold-400">AR</button>
        <button type="button" id="btn-theme" class="rounded-full border border-gold-500/40 p-2 text-gold-600 transition hover:bg-gold-500/10 dark:text-gold-400" aria-label="Toggle theme">
          <span class="inline dark:hidden">☀</span>
          <span class="hidden dark:inline">☾</span>
        </button>
        <a href="login.php" id="link-login" class="hidden rounded-full bg-gold-500 px-4 py-2 text-xs font-bold uppercase tracking-wider text-ink-950 transition hover:bg-gold-400 sm:inline" data-i18n="nav_login">Login</a>
        <a href="dashboard.php" id="link-dash" class="hidden rounded-full border border-gold-500 px-4 py-2 text-xs font-bold uppercase tracking-wider text-gold-600 dark:text-gold-400 sm:inline" data-i18n="nav_dashboard">Dashboard</a>
        <button type="button" id="btn-menu" class="md:hidden rounded-lg border border-gold-500/40 p-2 text-gold-600">☰</button>
      </div>
    </div>
    <div id="mobile-nav" class="hidden border-t border-gold-500/20 bg-cream-50 px-4 py-4 dark:bg-ink-950 md:hidden">
      <div class="flex flex-col gap-3">
        <a href="#services" class="text-sm font-medium" data-i18n="nav_services">Services</a>
        <a href="#team" class="text-sm font-medium" data-i18n="nav_team">Team</a>
        <a href="#book" class="text-sm font-medium" data-i18n="nav_book">Book</a>
        <a href="login.php" class="text-sm font-medium" data-i18n="nav_login">Login</a>
      </div>
    </div>
  </header>

  <main class="relative z-10">
    <!-- Hero -->
    <section id="hero" class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
      <div class="absolute inset-0 bg-gradient-to-br from-cream-100 via-cream-50 to-cream-200 dark:from-ink-950 dark:via-ink-900 dark:to-black"></div>
      <div class="absolute inset-0 opacity-[0.08] dark:opacity-[0.12]" style="background-image:url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23000000\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
      <div class="relative z-10 mx-auto max-w-5xl px-6 text-center">
        <p class="hero-anim mb-4 text-xs font-bold uppercase tracking-[0.4em] text-gold-600 dark:text-gold-400" data-i18n="hero_badge">Est. Excellence</p>
        <h1 class="hero-anim font-display text-5xl font-semibold leading-tight text-ink-900 dark:text-white md:text-7xl"><?= e($siteName) ?></h1>
        <p id="hero-sub" class="hero-anim mt-6 max-w-2xl mx-auto text-lg text-ink-600 dark:text-cream-300/90"></p>
        <div class="hero-anim mt-10 flex flex-wrap items-center justify-center gap-4">
          <a href="#book" class="rounded-sm bg-gold-500 px-8 py-4 text-sm font-bold uppercase tracking-widest text-ink-950 shadow-lg shadow-gold-500/25 transition hover:bg-gold-400" data-i18n="hero_cta">Book appointment</a>
          <a href="#services" class="rounded-sm border border-gold-500/50 px-8 py-4 text-sm font-bold uppercase tracking-widest text-gold-700 transition hover:bg-gold-500/10 dark:text-gold-400" data-i18n="hero_secondary">View services</a>
        </div>
      </div>
    </section>

    <!-- Services -->
    <section id="services" class="border-t border-gold-500/10 py-24">
      <div class="mx-auto max-w-7xl px-6">
        <div class="mb-14 text-center">
          <h2 class="font-display text-4xl text-ink-900 dark:text-white md:text-5xl" data-i18n="services_title">Services</h2>
          <p class="mt-3 text-ink-600 dark:text-cream-400" data-i18n="services_sub">Precision cuts & rituals</p>
        </div>
        <div id="services-grid" class="grid gap-8 md:grid-cols-3"></div>
      </div>
    </section>

    <!-- Team -->
    <section id="team" class="border-t border-gold-500/10 bg-cream-100/80 py-24 dark:bg-ink-900/50">
      <div class="mx-auto max-w-7xl px-6">
        <div class="mb-14 text-center">
          <h2 class="font-display text-4xl text-ink-900 dark:text-white md:text-5xl" data-i18n="team_title">The team</h2>
          <p class="mt-3 text-ink-600 dark:text-cream-400" data-i18n="team_sub">Master barbers</p>
        </div>
        <div id="team-grid" class="grid gap-10 md:grid-cols-3"></div>
      </div>
    </section>

    <!-- Booking -->
    <section id="book" class="border-t border-gold-500/10 py-24">
      <div class="mx-auto max-w-3xl px-6">
        <div class="mb-10 text-center">
          <h2 class="font-display text-4xl text-ink-900 dark:text-white md:text-5xl" data-i18n="book_title">Reserve your chair</h2>
          <p class="mt-3 text-ink-600 dark:text-cream-400" data-i18n="book_sub">Smart scheduling</p>
        </div>
        <div id="book-login-msg" class="mb-6 hidden rounded-lg border border-gold-500/30 bg-gold-500/5 p-4 text-center text-sm text-gold-800 dark:text-gold-300">
          <a href="login.php" class="font-semibold underline" data-i18n="book_login_hint">Sign in to book</a>
        </div>
        <form id="booking-form" class="space-y-6 rounded-2xl border border-gold-500/20 bg-white/60 p-8 shadow-xl backdrop-blur dark:bg-ink-900/60">
          <div>
            <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-ink-500 dark:text-cream-500" data-i18n="book_service">Service</label>
            <select id="bf-service" class="w-full rounded-lg border border-gold-500/20 bg-cream-50 px-4 py-3 text-ink-900 dark:bg-ink-950 dark:text-cream-100" required></select>
          </div>
          <div>
            <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-ink-500 dark:text-cream-500" data-i18n="book_barber">Barber</label>
            <select id="bf-barber" class="w-full rounded-lg border border-gold-500/20 bg-cream-50 px-4 py-3 text-ink-900 dark:bg-ink-950 dark:text-cream-100" required></select>
          </div>
          <div>
            <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-ink-500 dark:text-cream-500" data-i18n="book_date">Date</label>
            <input type="date" id="bf-date" class="w-full rounded-lg border border-gold-500/20 bg-cream-50 px-4 py-3 text-ink-900 dark:bg-ink-950 dark:text-cream-100" required />
          </div>
          <div>
            <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-ink-500 dark:text-cream-500" data-i18n="book_time">Time</label>
            <select id="bf-time" class="w-full rounded-lg border border-gold-500/20 bg-cream-50 px-4 py-3 text-ink-900 dark:bg-ink-950 dark:text-cream-100" required></select>
            <p id="bf-slots-hint" class="mt-2 text-sm text-ink-500 dark:text-cream-500"></p>
          </div>
          <div>
            <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-ink-500 dark:text-cream-500" data-i18n="book_notes">Notes</label>
            <textarea id="bf-notes" rows="3" class="w-full rounded-lg border border-gold-500/20 bg-cream-50 px-4 py-3 text-ink-900 dark:bg-ink-950 dark:text-cream-100"></textarea>
          </div>
          <button type="submit" class="w-full rounded-sm bg-gold-500 py-4 text-sm font-bold uppercase tracking-widest text-ink-950 transition hover:bg-gold-400" data-i18n="book_submit">Confirm booking</button>
          <p id="bf-msg" class="text-center text-sm"></p>
        </form>
      </div>
    </section>

    <!-- Gallery -->
    <section id="gallery" class="border-t border-gold-500/10 bg-cream-100/50 py-24 dark:bg-ink-900/30">
      <div class="mx-auto max-w-7xl px-6">
        <div class="mb-10 text-center">
          <h2 class="font-display text-4xl text-ink-900 dark:text-white md:text-5xl" data-i18n="gallery_title">Gallery</h2>
          <p class="mt-3 text-ink-600 dark:text-cream-400" data-i18n="gallery_sub">Recent work</p>
        </div>
        <div class="swiper gallery-swiper rounded-xl overflow-hidden border border-gold-500/20">
          <div class="swiper-wrapper" id="gallery-sw"></div>
          <div class="swiper-button-prev !text-gold-500"></div>
          <div class="swiper-button-next !text-gold-500"></div>
          <div class="swiper-pagination !bottom-4"></div>
        </div>
      </div>
    </section>

    <!-- Reviews -->
    <section id="reviews" class="border-t border-gold-500/10 py-24">
      <div class="mx-auto max-w-7xl px-6">
        <div class="mb-10 text-center">
          <h2 class="font-display text-4xl text-ink-900 dark:text-white md:text-5xl" data-i18n="reviews_title">Testimonials</h2>
          <p class="mt-3 text-ink-600 dark:text-cream-400" data-i18n="reviews_sub">What clients say</p>
        </div>
        <div class="swiper reviews-swiper pb-12">
          <div class="swiper-wrapper" id="reviews-sw"></div>
        </div>
        <form id="review-form" class="mx-auto mt-8 max-w-xl space-y-4 rounded-xl border border-gold-500/20 bg-white/50 p-6 dark:bg-ink-900/50">
          <input type="hidden" id="rv-barber" value="" />
          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label class="block text-xs font-bold uppercase text-ink-500">Rating</label>
              <select id="rv-rating" class="mt-1 w-full rounded border border-gold-500/20 bg-cream-50 px-3 py-2 dark:bg-ink-950">
                <option value="5">5</option>
                <option value="4">4</option>
                <option value="3">3</option>
                <option value="2">2</option>
                <option value="1">1</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold uppercase text-ink-500">Name</label>
              <input type="text" id="rv-name" class="mt-1 w-full rounded border border-gold-500/20 bg-cream-50 px-3 py-2 dark:bg-ink-950" />
            </div>
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-ink-500">Comment</label>
            <textarea id="rv-comment" rows="3" class="mt-1 w-full rounded border border-gold-500/20 bg-cream-50 px-3 py-2 dark:bg-ink-950" required></textarea>
          </div>
          <button type="submit" class="rounded-sm bg-gold-500 px-6 py-3 text-xs font-bold uppercase tracking-wider text-ink-950" data-i18n="review_submit">Submit review</button>
          <p id="rv-msg" class="text-sm"></p>
        </form>
      </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="border-t border-gold-500/10 bg-cream-100/80 py-24 dark:bg-ink-900/40">
      <div class="mx-auto grid max-w-7xl gap-10 px-6 md:grid-cols-2">
        <div>
          <h2 class="font-display text-4xl text-ink-900 dark:text-white" data-i18n="contact_title">Visit us</h2>
          <p id="contact-address" class="mt-4 text-lg text-ink-700 dark:text-cream-300"></p>
          <a id="whatsapp-link" href="#" target="_blank" rel="noopener" class="mt-6 inline-block rounded-sm border border-gold-500 px-6 py-3 text-sm font-bold uppercase tracking-wider text-gold-700 dark:text-gold-400">WhatsApp</a>
        </div>
        <div class="h-72 overflow-hidden rounded-xl border border-gold-500/20 shadow-lg md:h-auto md:min-h-[280px]">
          <iframe id="map-iframe" class="h-full w-full" loading="lazy" title="Map"></iframe>
        </div>
      </div>
    </section>
  </main>

  <footer class="border-t border-gold-500/20 py-10 text-center text-sm text-ink-500 dark:text-cream-500">
    <p>&copy; <span id="y"></span> <?= e($siteName) ?> — <span data-i18n="footer_rights">All rights reserved.</span></p>
  </footer>

  <a id="wa-float" href="#" target="_blank" rel="noopener" class="fixed bottom-6 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-2xl text-white shadow-lg transition hover:scale-105" style="<?= isset($_GET['rtl']) ? '' : '' ?>left: auto; right: 1.5rem;" aria-label="WhatsApp">&#x2709;</a>

  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="<?= e($base) ?>assets/js/i18n.js"></script>
  <script src="<?= e($base) ?>assets/js/api.js"></script>
  <script src="<?= e($base) ?>assets/js/app.js"></script>
</body>
</html>
