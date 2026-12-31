document.addEventListener("DOMContentLoaded", () => {
  const animeListContainer = document.querySelector("#anime-list");
  const loadingMessage = document.querySelector("#loading-message");
  const errorMessage = document.querySelector("#error-message");
  const errorText = document.querySelector("#error-text");

  const renderAnimeCards = (animeList) => {
    animeListContainer.innerHTML = animeList
      .map((anime) => {
        const title = anime.title;
        const imageUrl = anime.images?.jpg?.image_url || "https://via.placeholder.com/300";
        const score = anime.score || "N/A";
        const episodes = anime.episodes || "?";
        const type = anime.type || "Anime";

        return `
          <article class="flex flex-col rounded-lg border-4 border-ink bg-white shadow-panel overflow-hidden transition hover:-translate-y-1">
            <div class="relative h-64 border-b-4 border-ink">
              <img src="${imageUrl}" alt="${title}" class="h-full w-full object-cover" />
              <span class="absolute top-2 right-2 rounded border-2 border-ink bg-sun px-2 py-0.5 text-xs font-extrabold">
                ⭐ ${score}
              </span>
            </div>
            <div class="flex flex-1 flex-col p-4">
              <span class="text-xs font-extrabold uppercase text-pop">${type} • ${episodes} Ep</span>
              <h3 class="mt-1 font-display text-xl line-clamp-2">${title}</h3>
              <div class="mt-auto pt-4">
                <a href="${anime.url}" target="_blank" rel="noopener noreferrer" 
                   class="inline-block w-full rounded border-2 border-ink bg-paper px-3 py-1.5 text-center text-sm font-extrabold hover:bg-sun transition">
                  Lihat Detail ↗
                </a>
              </div>
            </div>
          </article>
        `;
      })
      .join("");
  };

  const fetchAnimeData = async () => {
    try {
    
      loadingMessage.classList.remove("hidden");
      errorMessage.classList.add("hidden");
      animeListContainer.innerHTML = "";

      const response = await fetch("https://api.jikan.moe/v4/top/anime?limit=8");

      if (!response.ok) {
        throw new Error(`Gagal memuat data dari server (HTTP Status: ${response.status})`);
      }

      const result = await response.json();

      renderAnimeCards(result.data);

    } catch (error) {
      errorText.textContent = `❌ Terjadi Kesalahan: ${error.message}`;
      errorMessage.classList.remove("hidden");
    } finally {
      loadingMessage.classList.add("hidden");
    }
  };

  fetchAnimeData();
});