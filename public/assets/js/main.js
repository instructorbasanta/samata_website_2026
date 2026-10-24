/* ============================================================
   SAMATA SCHOOL — Public site behaviour (no data, no HTML injection;
   all content now comes from Blade).
   ============================================================ */
document.addEventListener("DOMContentLoaded", () => {

  /* ---------- Mobile navigation ---------- */
  const hamburger = document.getElementById("hamburgerBtn");
  const mainNav   = document.getElementById("mainNav");
  if (hamburger && mainNav) {
    hamburger.addEventListener("click", () => {
      const open = mainNav.classList.toggle("open");
      hamburger.setAttribute("aria-expanded", open);
    });
  }
  document.querySelectorAll(".main-nav .dropdown > a").forEach(a => {
    a.addEventListener("click", e => {
      if (window.matchMedia("(max-width: 960px)").matches) {
        e.preventDefault();
        a.parentElement.classList.toggle("open");
      }
    });
  });

  /* ---------- Animated counters ---------- */
  document.querySelectorAll("[data-counter]").forEach(el => {
    const target = parseInt(el.dataset.counter, 10) || 0;
    const suffix = el.dataset.suffix || "";
    const step = Math.max(1, Math.ceil(target / 60));
    let current = 0;
    const tick = () => {
      current += step;
      if (current >= target) { el.textContent = target + suffix; return; }
      el.textContent = current + suffix;
      requestAnimationFrame(tick);
    };
    tick();
  });

  /* ---------- Tabs (any container with [data-tabs]) ---------- */
  document.querySelectorAll("[data-tabs]").forEach(scope => {
    const activate = btn => {
      scope.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active"));
      scope.querySelectorAll(".tab-panel").forEach(p => p.classList.remove("active"));
      btn.classList.add("active");
      const panel = document.getElementById(btn.dataset.tab);
      if (panel) panel.classList.add("active");
    };
    scope.querySelectorAll(".tab-btn").forEach(btn => btn.addEventListener("click", () => activate(btn)));

    // Deep links such as /about#academic-team or /gallery#videos
    const hash = location.hash.replace("#", "");
    if (hash) {
      const target = scope.querySelector(`.tab-btn[data-tab="${hash}"]`);
      if (target) activate(target);
    }
  });
  // Dropdown links on the same page (e.g. already on /about)
  window.addEventListener("hashchange", () => {
    const hash = location.hash.replace("#", "");
    const btn = document.querySelector(`.tab-btn[data-tab="${hash}"]`);
    if (btn) btn.click();
  });

  /* ---------- Photo filter + lightbox ---------- */
  const photoGrid = document.getElementById("photoGrid");
  if (photoGrid) {
    const tiles = [...photoGrid.querySelectorAll(".photo-tile")];
    let visible = tiles, index = 0;

    document.querySelectorAll("#photoFilterBar .filter-btn").forEach(btn => {
      btn.addEventListener("click", () => {
        document.querySelectorAll("#photoFilterBar .filter-btn").forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        const cat = btn.dataset.cat;
        tiles.forEach(t => { t.style.display = (cat === "all" || t.dataset.cat === cat) ? "" : "none"; });
        visible = tiles.filter(t => t.style.display !== "none");
      });
    });

    const overlay = document.getElementById("lightboxOverlay");
    const show = () => {
      const t = visible[index];
      if (!t) return;
      document.getElementById("lightboxImg").src = t.dataset.full;
      document.getElementById("lightboxImg").alt = t.dataset.caption;
      document.getElementById("lightboxCategory").textContent = t.dataset.category;
      document.getElementById("lightboxCaption").textContent = t.dataset.caption;
    };
    const open = tile => { index = Math.max(0, visible.indexOf(tile)); show(); overlay.classList.add("open"); };
    const nav  = d => { if (!visible.length) return; index = (index + d + visible.length) % visible.length; show(); };

    tiles.forEach(t => {
      t.addEventListener("click", () => open(t));
      t.addEventListener("keydown", e => { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); open(t); } });
    });
    document.getElementById("lightboxPrev").addEventListener("click", () => nav(-1));
    document.getElementById("lightboxNext").addEventListener("click", () => nav(1));
    document.addEventListener("keydown", e => {
      if (!overlay.classList.contains("open")) return;
      if (e.key === "ArrowLeft") nav(-1);
      if (e.key === "ArrowRight") nav(1);
    });
  }

  /* ---------- YouTube modal ---------- */
  const videoOverlay = document.getElementById("videoOverlay");
  if (videoOverlay) {
    document.querySelectorAll("[data-vid]").forEach(el => {
      el.addEventListener("click", () => {
        document.getElementById("videoFrame").src =
          `https://www.youtube.com/embed/${encodeURIComponent(el.dataset.vid)}?autoplay=1`;
        document.getElementById("videoTitle").textContent = el.dataset.title || "";
        videoOverlay.classList.add("open");
      });
    });
  }

  /* ---------- Close modals (button, backdrop, Esc) ---------- */
  const closeModal = overlay => {
    overlay.classList.remove("open");
    const frame = overlay.querySelector("#videoFrame");
    if (frame) frame.src = "";
  };
  document.querySelectorAll(".modal-overlay").forEach(overlay => {
    overlay.addEventListener("click", e => {
      if (e.target === overlay || e.target.closest("[data-close]")) closeModal(overlay);
    });
  });
  document.addEventListener("keydown", e => {
    if (e.key === "Escape") document.querySelectorAll(".modal-overlay.open").forEach(closeModal);
  });

  /* ---------- Contact form: instant client-side feedback ----------
     The server re-validates everything, so this is only a convenience. */
  const form = document.getElementById("contactForm");
  if (form) {
    const rules = {
      name:    v => v.trim().length >= 2 || "Please enter your full name.",
      email:   v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) || "Please enter a valid email address.",
      phone:   v => /^[0-9+\-\s]{7,15}$/.test(v) || "Please enter a valid phone number.",
      subject: v => v.trim().length >= 3 || "Please enter a subject.",
      message: v => v.trim().length >= 10 || "Message should be at least 10 characters long."
    };
    form.addEventListener("submit", e => {
      let ok = true;
      Object.keys(rules).forEach(name => {
        const input = form.elements[name];
        const field = input.closest(".field");
        const res = rules[name](input.value);
        field.classList.toggle("invalid", res !== true);
        field.querySelector(".error").textContent = res === true ? "" : res;
        if (res !== true) ok = false;
      });
      if (!ok) e.preventDefault();
    });
    Object.keys(rules).forEach(name => {
      form.elements[name].addEventListener("input", () => form.elements[name].closest(".field").classList.remove("invalid"));
    });
  }
});
