document.addEventListener("DOMContentLoaded", () => {
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const header = $(".site-header");
  const nav = $(".nav-links");
  const menu = $("[data-menu]");
  let panel = $("[data-mobile-panel]");

  const setOpen = (target, open) => {
    target.classList.toggle("open", open);
    target.setAttribute("aria-hidden", String(!open));
  };

  const bindMenu = (button, target, bar) => {
    if (!button || !target) return;
    button.addEventListener("click", () => {
      const open = !target.classList.contains("open");
      target.classList.toggle("open", open);
      button.setAttribute("aria-expanded", String(open));
      button.textContent = open ? "×" : "☰";
      bar?.classList.remove("nav-hidden");
    });
  };

  if (menu && header && nav && !panel) {
    panel = document.createElement("nav");
    panel.className = "mobile-panel container";
    panel.dataset.mobilePanel = "";
    panel.setAttribute("aria-label", "Menu mobile");
    panel.innerHTML = nav.innerHTML;
    header.appendChild(panel);
  }

  const currentPage = window.location.pathname.split("/").pop() || "index.html";
  $$(".nav-links a, .mobile-panel a").forEach((link) => {
    if (link.getAttribute("href")?.split("/").pop() === currentPage) {
      link.classList.add("active");
      link.setAttribute("aria-current", "page");
    }
  });

  bindMenu(menu, panel, header);

  const adminTopbar = $(".admin-topbar");
  const adminSidebar = $(".admin-sidebar");
  let adminMenu = $(".admin-menu");

  if (adminTopbar && adminSidebar && !adminMenu) {
    adminMenu = document.createElement("button");
    adminMenu.className = "admin-menu";
    adminMenu.type = "button";
    adminMenu.textContent = "☰";
    adminMenu.setAttribute("aria-label", "Buka sidebar");
    adminTopbar.prepend(adminMenu);
  }

  bindMenu(adminMenu, adminSidebar, adminTopbar);

  const bars = [header, adminTopbar].filter(Boolean);
  if (bars.length) {
    let lastScrollY = window.scrollY;
    let ticking = false;
    const showBars = (show) => bars.forEach((bar) => bar.classList.toggle("nav-hidden", !show));
    const pinned = () =>
      panel?.classList.contains("open") ||
      adminSidebar?.classList.contains("open") ||
      document.activeElement?.closest?.(".site-header, .admin-topbar");

    const updateBars = () => {
      const currentY = Math.max(window.scrollY, 0);
      const delta = currentY - lastScrollY;
      if (currentY <= 90 || pinned()) showBars(true);
      else if (Math.abs(delta) >= 6) showBars(delta < 0);
      lastScrollY = currentY;
      ticking = false;
    };

    window.addEventListener(
      "scroll",
      () => {
        if (!ticking) window.requestAnimationFrame(updateBars);
        ticking = true;
      },
      { passive: true }
    );
    bars.forEach((bar) => ["focusin", "pointerenter"].forEach((event) => bar.addEventListener(event, () => showBars(true))));
  }

  const top = $("[data-scroll-top]");
  if (top) {
    window.addEventListener("scroll", () => top.classList.toggle("show", window.scrollY > 500));
    top.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));
  }

  // Live preview untuk input file dengan atribut data-preview.
  $$('input[type="file"][data-preview]').forEach((input) => {
    const image = $(input.dataset.preview);
    const placeholder = input.dataset.placeholder ? $(input.dataset.placeholder) : null;
    const maxFileSize = Number(input.dataset.maxSize || 2 * 1024 * 1024);

    if (!image) return;

    const resetPreview = () => {
      if (image.dataset.hasExisting === "true" && image.dataset.existingSrc) {
        image.src = image.dataset.existingSrc;
        image.classList.remove("hidden");
        placeholder?.classList.add("hidden");
      } else {
        image.src = "";
        image.classList.add("hidden");
        placeholder?.classList.remove("hidden");
      }
    };

    input.addEventListener("change", () => {
      const file = input.files?.[0];

      if (!file) {
        resetPreview();
        return;
      }

      if (!file.type.startsWith("image/")) {
        window.alert("Format file tidak didukung. Silakan pilih gambar.");
        input.value = "";
        resetPreview();
        return;
      }

      if (file.size > maxFileSize) {
        const maxSizeInMb = maxFileSize / (1024 * 1024);
        window.alert(`Ukuran foto terlalu besar. Maksimal ukuran adalah ${maxSizeInMb} MB.`);
        input.value = "";
        resetPreview();
        return;
      }

      const reader = new FileReader();
      reader.onload = (event) => {
        image.src = event.target.result;
        image.classList.remove("hidden");
        placeholder?.classList.add("hidden");
      };
      reader.readAsDataURL(file);
    });
  });

  $$("[data-carousel]").forEach((carousel) => {
    const slides = $$("[data-carousel-slide]", carousel);
    const dots = $$("[data-carousel-dot]", carousel);
    const prev = $("[data-carousel-prev]", carousel);
    const next = $("[data-carousel-next]", carousel);
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    let active = slides.findIndex((slide) => slide.classList.contains("active"));
    let timer;

    if (!slides.length) return;
    if (active < 0) active = 0;

    const show = (index) => {
      active = (index + slides.length) % slides.length;
      slides.forEach((slide, slideIndex) => {
        const selected = slideIndex === active;
        slide.classList.toggle("active", selected);
        slide.setAttribute("aria-hidden", String(!selected));
      });
      dots.forEach((dot, dotIndex) => {
        const selected = dotIndex === active;
        dot.classList.toggle("active", selected);
        dot.setAttribute("aria-current", String(selected));
      });
    };

    const stop = () => {
      if (timer) window.clearInterval(timer);
    };

    const start = () => {
      if (reducedMotion || slides.length < 2) return;
      stop();
      timer = window.setInterval(() => show(active + 1), 5200);
    };

    prev?.addEventListener("click", () => {
      show(active - 1);
      start();
    });
    next?.addEventListener("click", () => {
      show(active + 1);
      start();
    });
    dots.forEach((dot, index) =>
      dot.addEventListener("click", () => {
        show(index);
        start();
      })
    );
    carousel.addEventListener("pointerenter", stop);
    carousel.addEventListener("pointerleave", start);
    carousel.addEventListener("focusin", stop);
    carousel.addEventListener("focusout", start);

    show(active);
    start();
  });

  if (window.AOS) {
    document.body.classList.add("aos-enabled");
    AOS.init({
      duration: 650,
      easing: "ease-out-cubic",
      once: true,
      offset: 80,
      disable: () => window.matchMedia("(prefers-reduced-motion: reduce)").matches,
    });
  }

  document.addEventListener("click", (event) => {
    const source = event.target.closest ? event.target : event.target.parentElement;
    const openBtn = source?.closest("[data-modal-open]");
    const closeBtn = source?.closest("[data-modal-close]");
    const toastBtn = source?.closest("[data-demo-toast]");
    const image = source?.closest("[data-gallery-image]");

    if (openBtn) {
      const modal = $(openBtn.dataset.modalOpen);
      if (modal) setOpen(modal, true);
    }

    if (closeBtn) {
      const modal = closeBtn.closest(".modal");
      if (modal) setOpen(modal, false);
    }

    if (toastBtn) {
      const toast = $("[data-toast]");
      if (toast) {
        toast.classList.add("show");
        setTimeout(() => toast.classList.remove("show"), 2600);
      }
    }

    if (image) {
      const modal = $("#lightbox");
      const target = $("#lightbox-image");
      const titleTarget = $("#lightbox-title");
      const categoryTarget = $("#lightbox-category");
      const dateTarget = $("#lightbox-date");
      const captionTarget = $("#lightbox-caption");
      if (modal && target) {
        target.src = image.src;
        target.alt = image.alt;
        if (titleTarget) titleTarget.textContent = image.dataset.title || image.alt || "";
        if (categoryTarget) {
          if (image.dataset.category) {
            categoryTarget.textContent = image.dataset.category;
            categoryTarget.style.display = "inline-block";
          } else {
            categoryTarget.style.display = "none";
          }
        }
        if (dateTarget) dateTarget.textContent = image.dataset.date || "";
        if (captionTarget) captionTarget.textContent = image.dataset.caption || "";
        setOpen(modal, true);
      }
    }
  });
});
