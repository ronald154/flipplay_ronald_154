document.addEventListener('DOMContentLoaded', () => {
  const grid = document.querySelector('#vibe-list');
  const loading = document.querySelector('#loading-message');
  const errorBox = document.querySelector('#error-message');
  const errorText = document.querySelector('#error-text');
  const search = document.querySelector('#search-input');
  const count = document.querySelector('#result-count');
  const source = document.querySelector('#api-source');
  const empty = document.querySelector('#empty-message');
  const retry = document.querySelector('#retry-btn');
  const buttons = document.querySelectorAll('[data-aura]');

  const API = 'https://kitsu.io/api/edge/anime';
  let animeData = [];
  let activeAura = 'all';
  let searchTimer;
  let requestVersion = 0;
  let controller;

  const escapeHTML = value => String(value ?? '').replace(/[&<>"']/g, char =>
    ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));


  function normalize(item) {
    const a = item.attributes || {};
    const genres = (a.categories?.data || item.relationships?.categories?.data || [])
      .map(ref => ({ name: categoryNames.get(ref.id) || '' })).filter(g => g.name);
    return {
      title: a.canonicalTitle || a.titles?.en || a.titles?.en_jp || 'Tanpa judul',
      image: a.posterImage?.large || a.posterImage?.medium || a.posterImage?.small || '',
      url: `https://kitsu.app/anime/${encodeURIComponent(item.id)}`,
      score: a.averageRating ? (Number(a.averageRating) / 10).toFixed(1) : 'N/A',
      type: a.subtype || 'Anime',
      episodes: a.episodeCount,
      status: a.status,
      genres
    };
  }
  let categoryNames = new Map();

  function matchesAura(anime, aura) {
    const genres = anime.genres.map(g => g.name.toLowerCase());
    if (aura === 'energy') return genres.some(g => ['action', 'adventure', 'sports'].includes(g));
    if (aura === 'melancholy') return genres.some(g => ['drama', 'romance'].includes(g));
    if (aura === 'binge') return Number(anime.episodes) >= 12 && anime.status === 'finished';
    return true;
  }

  function render() {
    const filtered = animeData.filter(anime => matchesAura(anime, activeAura));
    count.textContent = `${filtered.length} dari ${animeData.length} judul ditemukan`;
    empty.classList.toggle('hidden', filtered.length !== 0 || animeData.length === 0);
    grid.innerHTML = filtered.map(anime => {
      const title = escapeHTML(anime.title);
      const genres = anime.genres.slice(0, 2).map(g => escapeHTML(g.name)).join(' • ') || 'Genre belum tersedia';
      return `<article class="flex flex-col overflow-hidden rounded-lg border-4 border-ink bg-white shadow-panel transition hover:-translate-y-1">
        <div class="relative h-64 border-b-4 border-ink bg-paper">
          <img src="${escapeHTML(anime.image)}" alt="Poster ${title}" loading="lazy" class="h-full w-full object-cover">
          <span class="absolute right-2 top-2 rounded border-2 border-ink bg-sun px-2 py-1 text-xs font-extrabold">★ ${escapeHTML(anime.score)}</span>
        </div>
        <div class="flex flex-1 flex-col p-4">
          <p class="text-xs font-extrabold uppercase text-pop">${escapeHTML(anime.type)} • ${anime.episodes ?? '?'} Episode</p>
          <h3 class="mt-2 font-display text-lg">${title}</h3>
          <p class="mt-2 text-sm font-bold">${genres}</p>
          <a href="${escapeHTML(anime.url)}" target="_blank" rel="noopener noreferrer" class="mt-auto block rounded border-2 border-ink bg-aqua px-3 py-2 pt-3 text-center text-sm font-extrabold hover:bg-sun">Lihat Detail ↗</a>
        </div>
      </article>`;
    }).join('');
  }

  async function loadAnime() {
    const version = ++requestVersion;
    if (controller) controller.abort();
    controller = new AbortController();
    const currentController = controller;
    const query = search.value.trim();
    const url = query
      ? `${API}?filter%5Btext%5D=${encodeURIComponent(query)}&page%5Blimit%5D=10&include=categories`
      : `${API}?page%5Blimit%5D=10&include=categories`;
    loading.classList.remove('hidden');
    errorBox.classList.add('hidden');
    empty.classList.add('hidden');
    grid.innerHTML = '';
    count.textContent = '';
    source.textContent = 'Sumber: Kitsu REST API (GET)';
    const timeout = setTimeout(() => currentController.abort(), 15000);
    try {
      const response = await fetch(url, {
        method: 'GET',
        headers: { Accept: 'application/vnd.api+json' },
        signal: currentController.signal
      });
      if (!response.ok) throw new Error(`HTTP ${response.status}`);
      const result = await response.json();
      if (!Array.isArray(result.data)) throw new Error('Format data Kitsu tidak sesuai.');
      if (version !== requestVersion) return;
      categoryNames = new Map((result.included || [])
        .filter(item => item.type === 'categories')
        .map(item => [item.id, item.attributes?.title || '']));
      animeData = result.data.map(normalize);
      render();
    } catch (error) {
      if (version !== requestVersion) return;
      animeData = [];
      errorText.textContent = `Gagal mengambil data dari Kitsu: ${error.message}. Coba lagi atau periksa tab Network (F12).`;
      errorBox.classList.remove('hidden');
    } finally {
      clearTimeout(timeout);
      if (version === requestVersion) loading.classList.add('hidden');
    }
  }

  search.addEventListener('input', () => {
    clearTimeout(searchTimer);
    ++requestVersion;
    if (controller) controller.abort();
    searchTimer = setTimeout(loadAnime, 650);
  });
  buttons.forEach(button => button.addEventListener('click', () => {
    activeAura = button.dataset.aura;
    buttons.forEach(b => {
      const selected = b === button;
      b.classList.toggle('bg-sun', selected);
      b.classList.toggle('bg-white', !selected);
      b.setAttribute('aria-pressed', String(selected));
    });
    render();
  }));
  retry.addEventListener('click', loadAnime);
  loadAnime();
});
