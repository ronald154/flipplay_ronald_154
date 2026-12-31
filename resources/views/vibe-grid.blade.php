<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FlipPlay | The Vibe Grid</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Dela+Gothic+One&family=Nunito:wght@400;600;800&display=swap" rel="stylesheet" />

  <script src="JS/tailwind-config.js"></script>
  <link rel="stylesheet" href="CSS/Style.css" />
</head>

<body class="bg-paper font-body text-ink antialiased flex flex-col min-h-screen">

  <!-- ===================== NAVBAR ===================== -->
  <header class="sticky top-0 z-40 border-b-4 border-ink bg-paper/95 backdrop-blur">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
      <a href="index.html#beranda" class="font-display text-2xl tracking-tight">
        Flip<span class="text-pop">Play</span>
      </a>
      <a href="index.html" class="rounded-md border-2 border-ink bg-sun px-4 py-2 text-sm font-extrabold shadow-panel-sm transition hover:-translate-y-0.5">
        ← Kembali ke Beranda
      </a>
    </nav>
  </header>

  <!-- ===================== MAIN CONTENT ===================== -->
  <main class="mx-auto max-w-6xl px-4 py-12 sm:px-6 flex-grow w-full">
    <header class="max-w-2xl">
      <p class="inline-block rounded-md border-2 border-ink bg-sun px-3 py-1 text-sm font-extrabold">Aura-Based Discovery</p>
      <h1 class="mt-3 font-display text-4xl sm:text-5xl">The Vibe Grid</h1>
      <p class="mt-3 text-lg">Temukan anime sesuai suasana hati. Jelajahi koleksi anime dari Kitsu REST API dengan pencarian dan filter Aura.</p>
    </header>

    <!-- SEARCH & AURA FILTER -->
    <section class="mt-10 rounded-lg border-4 border-ink bg-white p-5 shadow-panel" aria-label="Pencarian dan filter anime">
      <label for="search-input" class="block font-extrabold">Unified Search</label>
      <input id="search-input" type="search" placeholder="Cari judul anime..." class="mt-2 w-full rounded-md border-2 border-ink bg-paper px-4 py-3 font-bold outline-none focus:ring-4 focus:ring-aqua" />
      <p class="mb-3 mt-5 font-extrabold">Pilih Aura</p>
      <div class="flex flex-wrap gap-3" role="group" aria-label="Filter Aura">
        <button type="button" data-aura="all" aria-pressed="true" class="rounded-md border-2 border-ink bg-sun px-4 py-2 font-extrabold shadow-panel-sm">✨ Semua</button>
        <button type="button" data-aura="energy" aria-pressed="false" class="rounded-md border-2 border-ink bg-white px-4 py-2 font-extrabold shadow-panel-sm">⚡ High Energy</button>
        <button type="button" data-aura="melancholy" aria-pressed="false" class="rounded-md border-2 border-ink bg-white px-4 py-2 font-extrabold shadow-panel-sm">💗 Melancholy</button>
        <button type="button" data-aura="binge" aria-pressed="false" class="rounded-md border-2 border-ink bg-white px-4 py-2 font-extrabold shadow-panel-sm">🍿 Binge Mode</button>
      </div>
      <p class="mt-4 text-xs font-bold">High Energy: Action/Adventure/Sports • Melancholy: Drama/Romance • Binge Mode: minimal 12 episode dan sudah tamat. Filter diterapkan pada hasil API yang sedang ditampilkan.</p>
    </section>
    <p id="api-source" class="mt-5 text-sm font-bold" role="status"></p>
    <p id="result-count" class="mt-7 font-extrabold" role="status" aria-live="polite"></p>
    <!-- LOADING STATE -->
    <div id="loading-message" class="my-12 text-center hidden">
      <div class="inline-block rounded-lg border-4 border-ink bg-sun p-6 shadow-panel">
        <div class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-ink border-t-transparent"></div>
        <p class="mt-3 font-extrabold text-lg">Sedang mengambil data dari server...</p>
      </div>
    </div>

    <!-- ERROR STATE -->
    <div id="error-message" class="my-12 hidden rounded-lg border-4 border-ink bg-pop p-6 text-white shadow-panel">
      <p id="error-text" class="font-extrabold text-lg">Gagal mengambil data.</p>
      <button id="retry-btn" type="button" class="mt-4 rounded border-2 border-ink bg-sun px-4 py-2 font-extrabold text-ink">Coba Lagi</button>
    </div>

    <p id="empty-message" class="my-8 hidden rounded-lg border-2 border-ink bg-sun p-5 text-center font-extrabold">Tidak ada anime yang cocok. Coba kata kunci atau Aura lain.</p>

    <!-- CONTAINER CARD DATA -->
    <div id="vibe-list" class="mt-10 grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
    </div>
  </main>

  <!-- ===================== FOOTER ===================== -->
  <footer class="border-t-4 border-ink bg-ink text-white mt-auto">
    <p class="px-4 py-4 text-center text-xs text-white/70">
      &copy; 2026 FlipPlay.
    </p>
  </footer>

  <script src="JS/vibe-grid.js" defer></script>
</body>
</html>
