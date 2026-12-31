<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="FlipPlay: tonton anime dan drama, baca manga dan light novel, semua dalam satu aplikasi web." />
  <title>FlipPlay | Tonton dan baca dalam satu tempat</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Dela+Gothic+One&family=Nunito:wght@400;600;800&display=swap" rel="stylesheet" />

  <script src="{{ asset('js/tailwind-config.js') }}"></script>

<link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>

<body class="bg-paper font-body text-ink antialiased">
  <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-sun focus:px-4 focus:py-2 focus:font-bold">
    Lewati ke konten utama
  </a>

  <!-- ===================== NAVBAR ===================== -->
  <header class="sticky top-0 z-40 border-b-4 border-ink bg-paper/95 backdrop-blur">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6" aria-label="Navigasi utama">
      <a href="#beranda" class="font-display text-2xl tracking-tight focus-visible:outline focus-visible:outline-4 focus-visible:outline-pop">
        Flip<span class="text-pop">Play</span>
      </a>

      <!-- Tombol menu (mobile) -->
      <button id="menu-btn" type="button" aria-expanded="false" aria-controls="menu"
        class="rounded-md border-2 border-ink bg-sun px-3 py-2 text-sm font-extrabold md:hidden focus-visible:outline focus-visible:outline-4 focus-visible:outline-pop">
        Menu
      </button>

      <ul id="menu" class="hidden w-full flex-col gap-1 pt-4 text-base font-extrabold md:flex md:w-auto md:flex-row md:items-center md:gap-2 md:pt-0">
        <li><a class="block rounded-md px-3 py-2 hover:bg-sun" href="#beranda">Beranda</a></li>
        <li><a class="block rounded-md px-3 py-2 hover:bg-sun" href="#jelajah">Jelajah</a></li>
        <li><a class="block rounded-md px-3 py-2 hover:bg-sun" href="#keunggulan">Keunggulan</a></li>
        <li><a class="block rounded-md px-3 py-2 hover:bg-sun" href="#kontak">Kontak</a></li>
        <li>
          <li>
          <a class="block rounded-md border-2 border-ink bg-sun px-3 py-2 text-ink shadow-panel-sm transition hover:-translate-y-0.5" href="{{ url('/discover') }}">
            Nonton
          </a>
          </li>
          <a class="mt-2 block rounded-md border-2 border-ink bg-pop px-4 py-2 text-center text-white shadow-panel-sm transition hover:-translate-y-0.5 md:mt-0" href="#kontak">
            Daftar awal
          </a>
        </li>
      </ul>
    </nav>
  </header>

  <main id="konten">

    <!-- ===================== HERO ===================== -->
    <section id="beranda" class="halftone relative overflow-hidden" aria-labelledby="judul-hero">
      <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-16 sm:px-6 md:grid-cols-2 md:py-24">
        <div>
          <p class="inline-block -rotate-1 rounded-md border-2 border-ink bg-sun px-3 py-1 text-sm font-extrabold">
            Segera hadir untuk web
          </p>
          <h1 id="judul-hero" class="mt-5 font-display text-5xl leading-[1.05] sm:text-6xl lg:text-7xl">
            Tonton episodenya.<br />
            Balik halamannya.
          </h1>
          <p class="mt-6 max-w-md text-lg leading-relaxed">
            FlipPlay menyatukan anime, drama, manga, dan light novel dalam satu aplikasi web. Selesai nonton, lanjutkan ceritanya di halaman berikutnya tanpa pindah aplikasi.
          </p>
          <div class="mt-8 flex flex-wrap gap-4">
            <a href="#kontak" class="rounded-md border-2 border-ink bg-pop px-6 py-3 font-extrabold text-white shadow-panel transition hover:-translate-y-1 focus-visible:outline focus-visible:outline-4 focus-visible:outline-ink">
              Daftar akses awal
            </a>
            <a href="#jelajah" class="rounded-md border-2 border-ink bg-white px-6 py-3 font-extrabold shadow-panel transition hover:-translate-y-1 focus-visible:outline focus-visible:outline-4 focus-visible:outline-pop">
              Lihat isi FlipPlay
            </a>
          </div>
        </div>

        <!-- Ilustrasi: panel layar (play) + panel halaman (flip) -->
        <div class="relative mx-auto h-80 w-full max-w-md sm:h-96" role="img" aria-label="Ilustrasi layar video dan halaman buku yang saling bertumpuk">
          <div class="absolute left-0 top-4 h-52 w-4/5 rounded-lg border-4 border-ink bg-ink shadow-panel sm:h-60">
            <div class="flex h-full items-center justify-center bg-gradient-to-br from-pop/80 to-aqua/70">
              <span class="flex h-16 w-16 items-center justify-center rounded-full border-4 border-ink bg-white">
                <svg viewBox="0 0 24 24" class="ml-1 h-7 w-7 fill-ink" aria-hidden="true"><path d="M8 5v14l11-7z" /></svg>
              </span>
            </div>
            <div class="absolute inset-x-4 bottom-3 h-2 rounded-full bg-white/40"><div class="h-2 w-2/3 rounded-full bg-sun"></div></div>
          </div>

          <div class="nudge absolute bottom-0 right-0 h-52 w-3/5 origin-bottom-left rounded-lg border-4 border-ink bg-white p-4 shadow-panel sm:h-60">
            <div class="space-y-2">
              <div class="h-3 w-2/3 rounded bg-ink"></div>
              <div class="h-2 rounded bg-ink/20"></div>
              <div class="h-2 w-11/12 rounded bg-ink/20"></div>
              <div class="h-2 w-4/5 rounded bg-ink/20"></div>
              <div class="h-2 rounded bg-ink/20"></div>
              <div class="h-2 w-3/5 rounded bg-ink/20"></div>
            </div>
            <div class="absolute bottom-0 right-0 h-10 w-10 rounded-tl-lg border-l-4 border-t-4 border-ink bg-sun"></div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== CONTENT SECTION: JELAJAH ===================== -->
    <section id="jelajah" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-24" aria-labelledby="judul-jelajah">
      <header class="max-w-2xl">
        <h2 id="judul-jelajah" class="font-display text-3xl sm:text-4xl">Empat cara menikmati cerita</h2>
        <p class="mt-4 text-lg leading-relaxed">Pilih format yang cocok dengan suasana hatimu hari ini. Semua tersedia dalam satu akun.</p>
      </header>

      <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <article class="flex flex-col rounded-lg border-4 border-ink bg-pop p-6 text-white shadow-panel">
          <h3 class="font-display text-2xl">Anime</h3>
          <p class="mt-3 flex-1 leading-relaxed">Serial dan film dengan subtitle Indonesia, dari aksi sampai komedi harian.</p>
          <p class="mt-5 text-sm font-extrabold">Format: video</p>
        </article>

        <article class="flex flex-col rounded-lg border-4 border-ink bg-aqua p-6 shadow-panel">
          <h3 class="font-display text-2xl">Drama</h3>
          <p class="mt-3 flex-1 leading-relaxed">Drama live-action dari berbagai negara, lengkap dengan daftar episode yang rapi.</p>
          <p class="mt-5 text-sm font-extrabold">Format: video</p>
        </article>

        <article class="flex flex-col rounded-lg border-4 border-ink bg-sun p-6 shadow-panel">
          <h3 class="font-display text-2xl">Manga</h3>
          <p class="mt-3 flex-1 leading-relaxed">Baca bab terbaru dengan tampilan yang pas di layar ponsel maupun laptop.</p>
          <p class="mt-5 text-sm font-extrabold">Format: gambar bergulir</p>
        </article>

        <article class="flex flex-col rounded-lg border-4 border-ink bg-ink p-6 text-white shadow-panel">
          <h3 class="font-display text-2xl">Light Novel</h3>
          <p class="mt-3 flex-1 leading-relaxed">Novel ringan dengan ilustrasi, bisa diatur ukuran huruf dan mode gelapnya.</p>
          <p class="mt-5 text-sm font-extrabold text-sun">Format: teks</p>
        </article>
      </div>
    </section>

    <!-- ===================== KEUNGGULAN ===================== -->
    <section id="keunggulan" class="border-y-4 border-ink bg-white" aria-labelledby="judul-keunggulan">
      <div class="mx-auto grid max-w-6xl gap-10 px-4 py-16 sm:px-6 md:grid-cols-2 md:py-24">
        <header>
          <h2 id="judul-keunggulan" class="font-display text-3xl sm:text-4xl">Satu judul, dua layar</h2>
          <p class="mt-4 max-w-md text-lg leading-relaxed">
            Anime favoritmu punya manga dan novel aslinya. Di FlipPlay, ketiganya bisa dibuka dari halaman yang sama.
          </p>
        </header>

        <dl class="space-y-6">
          <div class="rounded-lg border-4 border-ink bg-paper p-5 shadow-panel-sm">
            <dt class="font-extrabold">Lanjut dari mana saja</dt>
            <dd class="mt-1 leading-relaxed">Berhenti di episode 8? Pindah ke bab yang sesuai tanpa mencari manual.</dd>
          </div>
          <div class="rounded-lg border-4 border-ink bg-paper p-5 shadow-panel-sm">
            <dt class="font-extrabold">Ringan di semua perangkat</dt>
            <dd class="mt-1 leading-relaxed">Berjalan di browser, jadi tidak perlu mengunduh aplikasi tambahan.</dd>
          </div>
          <div class="rounded-lg border-4 border-ink bg-paper p-5 shadow-panel-sm">
            <dt class="font-extrabold">Daftar bacaan dan tontonan pribadi</dt>
            <dd class="mt-1 leading-relaxed">Simpan judul yang ingin dilanjutkan nanti dalam satu daftar.</dd>
          </div>
        </dl>
      </div>
    </section>

    <!-- ===================== CONTACT FORM ===================== -->
    <section id="kontak" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-24" aria-labelledby="judul-kontak">
      <div class="grid gap-10 md:grid-cols-5">
        <header class="md:col-span-2">
          <h2 id="judul-kontak" class="font-display text-3xl sm:text-4xl">Hubungi tim FlipPlay</h2>
          <p class="mt-4 text-lg leading-relaxed">
            Punya saran judul, pertanyaan, atau ingin dapat kabar saat FlipPlay rilis? Tulis pesanmu di sini.
          </p>
        </header>

        <form id="form-kontak" action="#" method="post" class="space-y-5 rounded-lg border-4 border-ink bg-white p-6 shadow-panel md:col-span-3" novalidate>
          <div>
            <label for="nama" class="block font-extrabold">Nama</label>
            <input id="nama" name="nama" type="text" required autocomplete="name" placeholder="Nama lengkapmu"
              class="mt-2 w-full rounded-md border-2 border-ink bg-paper px-4 py-3 focus:outline focus:outline-4 focus:outline-pop" />
          </div>

          <div>
            <label for="email" class="block font-extrabold">Email</label>
            <input id="email" name="email" type="email" required autocomplete="email" placeholder="nama@email.com"
              class="mt-2 w-full rounded-md border-2 border-ink bg-paper px-4 py-3 focus:outline focus:outline-4 focus:outline-pop" />
          </div>

          <div>
            <label for="minat" class="block font-extrabold">Kamu paling suka</label>
            <select id="minat" name="minat"
              class="mt-2 w-full rounded-md border-2 border-ink bg-paper px-4 py-3 focus:outline focus:outline-4 focus:outline-pop">
              <option>Anime</option>
              <option>Drama</option>
              <option>Manga</option>
              <option>Light Novel</option>
            </select>
          </div>

          <div>
            <label for="pesan" class="block font-extrabold">Pesan</label>
            <textarea id="pesan" name="pesan" rows="4" required placeholder="Tulis pesanmu"
              class="mt-2 w-full rounded-md border-2 border-ink bg-paper px-4 py-3 focus:outline focus:outline-4 focus:outline-pop"></textarea>
          </div>

          <button type="submit"
            class="w-full rounded-md border-2 border-ink bg-pop px-6 py-3 font-extrabold text-white shadow-panel-sm transition hover:-translate-y-0.5 focus-visible:outline focus-visible:outline-4 focus-visible:outline-ink sm:w-auto">
            Kirim pesan
          </button>

          <p id="status-form" class="hidden rounded-md bg-aqua px-4 py-3 font-extrabold" role="status">
            Pesan terkirim. Terima kasih sudah menghubungi FlipPlay.
          </p>
        </form>
      </div>
    </section>
  </main>

  <!-- ===================== FOOTER ===================== -->
  <footer class="border-t-4 border-ink bg-ink text-white">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-3">
      <div>
        <p class="font-display text-2xl">Flip<span class="text-pop">Play</span></p>
        <p class="mt-2 max-w-xs text-sm leading-relaxed text-white/80">Platform hiburan digital untuk menonton dan membaca dalam satu aplikasi web.</p>
      </div>

      <nav aria-label="Navigasi footer">
        <h2 class="font-extrabold text-sun">Halaman</h2>
        <ul class="mt-3 space-y-2 text-sm">
          <li><a class="hover:underline" href="#beranda">Beranda</a></li>
          <li><a class="hover:underline" href="#jelajah">Jelajah</a></li>
          <li><a class="hover:underline" href="#keunggulan">Keunggulan</a></li>
          <li><a class="hover:underline" href="#kontak">Kontak</a></li>
        </ul>
      </nav>

      <address class="not-italic">
        <h2 class="font-extrabold text-sun">Kontak</h2>
        <p class="mt-3 text-sm leading-relaxed text-white/80">
          halo@flipplay.example<br />
          Senin sampai Jumat, 09.00 sampai 17.00 WIB
        </p>
      </address>
    </div>
    <p class="border-t border-white/20 px-4 py-4 text-center text-xs text-white/70">
      &copy; 2026 FlipPlay.
    </p>
  </footer>

  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
