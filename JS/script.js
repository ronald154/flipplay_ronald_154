document.addEventListener("DOMContentLoaded", () => {
  // NAVBAR TOGGLE (MOBILE MENU)
  const btn = document.getElementById("menu-btn");
  const menu = document.getElementById("menu");

  if (btn && menu) {
    btn.addEventListener("click", () => {
      const open = menu.classList.toggle("hidden") === false;
      btn.setAttribute("aria-expanded", String(open));
    });

    menu.querySelectorAll("a").forEach((a) =>
      a.addEventListener("click", () => {
        if (window.innerWidth < 768) {
          menu.classList.add("hidden");
          btn.setAttribute("aria-expanded", "false");
        }
      })
    );
  }

  // VALIDASI FORM CONTACT & STATUS MESSAGE
  
  const form = document.getElementById("form-kontak");
  const statusForm = document.getElementById("status-form");

  if (form && statusForm) {
    form.addEventListener("submit", (e) => {
      e.preventDefault(); 

      const nama = document.getElementById("nama")?.value.trim();
      const email = document.getElementById("email")?.value.trim();
      const pesan = document.getElementById("pesan")?.value.trim();

      statusForm.className = "rounded-md px-4 py-3 font-extrabold text-sm border-2 border-ink shadow-panel-sm";

            if (!nama || !email || !pesan) {
        statusForm.textContent = "⚠️ Semua kolom (Nama, Email, dan Pesan) wajib diisi!";
        statusForm.classList.add("bg-pop", "text-white");
        statusForm.classList.remove("hidden");
        return;
      }

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailPattern.test(email)) {
        statusForm.textContent = "⚠️ Format email tidak valid! Contoh: nama@email.com";
        statusForm.classList.add("bg-pop", "text-white");
        statusForm.classList.remove("hidden");
        return;
      }

      statusForm.textContent = "✅ Pesan terkirim. Terima kasih sudah menghubungi FlipPlay!";
      statusForm.classList.add("bg-aqua", "text-ink");
      statusForm.classList.remove("hidden");

      form.reset();
    });
  }
});