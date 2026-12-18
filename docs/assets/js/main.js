(() => {
  const root = document.documentElement;
  const reducedMotion = Boolean(window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches);
  const hasGsap = Boolean(window.gsap && window.ScrollTrigger);
  const hasLenis = Boolean(window.Lenis);
  const hasMotion = Boolean(window.Motion && typeof window.Motion.animate === "function");

  const header = document.querySelector("[data-header]");
  const toggle = document.querySelector("[data-nav-toggle]");
  const nav = document.querySelector("[data-nav]");

  let lenis = null;
  let menuOpen = false;
  let menuAnimation = null;
  let menuSequence = 0;

  const clearMenuStyles = () => {
    if (!nav) {
      return;
    }
    nav.style.opacity = "";
    nav.style.transform = "";
  };

  const setMenu = (open, options = {}) => {
    if (!header || !toggle || !nav) {
      return;
    }

    const allowAnimation = !reducedMotion && !options.immediate && hasMotion;
    menuSequence += 1;
    const sequence = menuSequence;

    if (menuAnimation && typeof menuAnimation.stop === "function") {
      menuAnimation.stop();
      menuAnimation = null;
    }

    if (open) {
      menuOpen = true;
      header.classList.add("is-open");
      toggle.setAttribute("aria-expanded", "true");
      toggle.setAttribute("aria-label", "Tutup menu navigasi");
      if (lenis) {
        lenis.stop();
      }
      if (allowAnimation) {
        menuAnimation = window.Motion.animate(
          nav,
          { opacity: [0, 1], y: [-10, 0] },
          { duration: 0.26, ease: [0.22, 1, 0.36, 1] }
        );
      }
      window.dispatchEvent(new CustomEvent("kav:menu", { detail: { open: true } }));
      return;
    }

    menuOpen = false;
    toggle.setAttribute("aria-expanded", "false");
    toggle.setAttribute("aria-label", "Buka menu navigasi");
    if (lenis) {
      lenis.start();
    }

    const finish = () => {
      if (sequence !== menuSequence) {
        return;
      }
      header.classList.remove("is-open");
      clearMenuStyles();
      menuAnimation = null;
      window.dispatchEvent(new CustomEvent("kav:menu", { detail: { open: false } }));
    };

    if (allowAnimation && header.classList.contains("is-open")) {
      menuAnimation = window.Motion.animate(
        nav,
        { opacity: [1, 0], y: [0, -8] },
        { duration: 0.16, ease: [0.4, 0, 1, 1] }
      );
      window.setTimeout(finish, 170);
    } else {
      finish();
    }
  };

  const initMenu = () => {
    if (!header || !toggle || !nav) {
      return;
    }

    toggle.addEventListener("click", () => {
      setMenu(!header.classList.contains("is-open"));
    });

    nav.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        setMenu(false);
      });
    });

    document.addEventListener("click", (event) => {
      if (!header.classList.contains("is-open") || header.contains(event.target)) {
        return;
      }
      setMenu(false);
    });

    document.addEventListener("keydown", (event) => {
      if (event.key !== "Escape" || !header.classList.contains("is-open")) {
        return;
      }
      setMenu(false);
      toggle.focus();
    });

    const desktopQuery = window.matchMedia("(min-width: 900px)");
    const handleDesktop = (event) => {
      if (event.matches) {
        setMenu(false, { immediate: true });
      }
    };

    if (typeof desktopQuery.addEventListener === "function") {
      desktopQuery.addEventListener("change", handleDesktop);
    } else if (typeof desktopQuery.addListener === "function") {
      desktopQuery.addListener(handleDesktop);
    }
  };

  const initHeaderScroll = () => {
    if (!header) {
      return;
    }
    const updateHeader = () => {
      header.classList.toggle("is-scrolled", window.scrollY > 8);
    };
    updateHeader();
    window.addEventListener("scroll", updateHeader, { passive: true });
  };

  const initFormCounters = () => {
    document.querySelectorAll("[data-counter-for]").forEach((counter) => {
      const fieldId = counter.dataset.counterFor;
      const field = fieldId ? document.getElementById(fieldId) : null;
      if (!field) {
        return;
      }
      const max = parseInt(field.getAttribute("maxlength") || "0", 10);
      const update = () => {
        const length = Array.from(field.value).length;
        counter.textContent = max > 0 ? length + " / " + max : String(length);
      };
      field.addEventListener("input", update);
      update();
    });
  };

  const initContactForm = () => {
    const form = document.getElementById("contact-form");
    if (!form) {
      return;
    }

    const number = (form.dataset.whatsappNumber || "").replace(/\D+/g, "");
    const alert = document.getElementById("form-errors");
    const alertList = alert ? alert.querySelector("ul") : null;
    const fields = {
      full_name: form.querySelector("#full_name"),
      business_name: form.querySelector("#business_name"),
      website_type: form.querySelector("#website_type"),
      budget_estimate: form.querySelector("#budget_estimate"),
      needs: form.querySelector("#needs"),
      additional_info: form.querySelector("#additional_info"),
    };

    if (!number || Object.values(fields).some((field) => !field)) {
      return;
    }

    const charLength = (value) => Array.from(value).length;
    const normalizeSingle = (value) =>
      value
        .replace(/[\u0000-\u001F\u007F]+/g, " ")
        .replace(/\s+/g, " ")
        .trim();
    const normalizeMultiline = (value) =>
      value
        .replace(/\r\n?/g, "\n")
        .replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F\u007F]+/g, "")
        .replace(/[ \t]+\n/g, "\n")
        .replace(/\n{3,}/g, "\n\n")
        .trim();

    const websiteTypeValues = Array.from(fields.website_type.options)
      .map((option) => option.value)
      .filter((value) => value !== "");

    const clearFieldError = (name) => {
      const field = fields[name];
      const error = document.getElementById(name + "-error");
      const wrapper = field.closest(".field");
      if (wrapper) {
        wrapper.classList.remove("field--error");
      }
      field.removeAttribute("aria-invalid");
      if (error) {
        error.textContent = "";
        error.hidden = true;
      }
    };

    const showFieldError = (name, message) => {
      const field = fields[name];
      const error = document.getElementById(name + "-error");
      const wrapper = field.closest(".field");
      if (wrapper) {
        wrapper.classList.add("field--error");
      }
      field.setAttribute("aria-invalid", "true");
      if (error) {
        error.textContent = message;
        error.hidden = false;
      }
    };

    const validate = () => {
      const data = {
        full_name: normalizeSingle(fields.full_name.value),
        business_name: normalizeSingle(fields.business_name.value),
        website_type: fields.website_type.value,
        budget_estimate: normalizeSingle(fields.budget_estimate.value),
        needs: normalizeMultiline(fields.needs.value),
        additional_info: normalizeMultiline(fields.additional_info.value),
      };
      const errors = {};

      if (data.full_name === "") {
        errors.full_name = "Nama lengkap perlu diisi.";
      } else if (charLength(data.full_name) < 2) {
        errors.full_name = "Nama terlalu pendek.";
      } else if (charLength(data.full_name) > 70) {
        errors.full_name = "Nama maksimal 70 karakter.";
      }

      if (data.business_name === "") {
        errors.business_name = "Nama bisnis perlu diisi.";
      } else if (charLength(data.business_name) < 2) {
        errors.business_name = "Nama bisnis terlalu pendek.";
      } else if (charLength(data.business_name) > 90) {
        errors.business_name = "Nama bisnis maksimal 90 karakter.";
      }

      if (!websiteTypeValues.includes(data.website_type)) {
        errors.website_type = "Pilih jenis website yang Anda butuhkan.";
      }

      if (data.needs === "") {
        errors.needs = "Gambaran kebutuhan perlu diisi.";
      } else if (charLength(data.needs) < 10) {
        errors.needs = "Tambahkan sedikit detail agar KAV bisa memahami kebutuhan Anda (minimal 10 karakter).";
      } else if (charLength(data.needs) > 600) {
        errors.needs = "Gambaran kebutuhan maksimal 600 karakter.";
      }

      if (charLength(data.budget_estimate) > 100) {
        errors.budget_estimate = "Estimasi anggaran maksimal 100 karakter.";
      }

      if (charLength(data.additional_info) > 400) {
        errors.additional_info = "Informasi tambahan maksimal 400 karakter.";
      }

      return { data, errors };
    };

    Object.keys(fields).forEach((name) => {
      fields[name].addEventListener("input", () => clearFieldError(name));
      fields[name].addEventListener("change", () => clearFieldError(name));
    });

    form.addEventListener("submit", (event) => {
      event.preventDefault();
      Object.keys(fields).forEach(clearFieldError);
      if (alert) {
        alert.hidden = true;
      }
      if (alertList) {
        alertList.textContent = "";
      }

      const { data, errors } = validate();
      const errorNames = Object.keys(errors);

      if (errorNames.length) {
        errorNames.forEach((name) => showFieldError(name, errors[name]));
        if (alert && alertList) {
          errorNames.forEach((name) => {
            const item = document.createElement("li");
            const link = document.createElement("a");
            link.href = "#" + name;
            link.textContent = errors[name];
            item.appendChild(link);
            alertList.appendChild(item);
          });
          alert.hidden = false;
          alert.scrollIntoView({ block: "center", behavior: reducedMotion ? "auto" : "smooth" });
        }
        fields[errorNames[0]].focus({ preventScroll: true });
        return;
      }

      const selectedOption = fields.website_type.options[fields.website_type.selectedIndex];
      const websiteTypeLabel = selectedOption ? selectedOption.textContent.trim() : "";
      const budget = data.budget_estimate !== "" ? data.budget_estimate : "Belum ditentukan";
      const additional = data.additional_info !== "" ? data.additional_info : "-";
      const lines = [
        "Halo KAV Studio, saya ingin konsultasi.",
        "",
        "Nama: " + data.full_name,
        "Nama bisnis: " + data.business_name,
        "Jenis website: " + websiteTypeLabel,
        "Gambaran kebutuhan: " + data.needs,
        "Estimasi anggaran: " + budget,
        "Informasi tambahan: " + additional,
      ];

      window.location.href = "https://wa.me/" + number + "?text=" + encodeURIComponent(lines.join("\n"));
    });
  };

  const initMotionInteractions = () => {
    if (!hasMotion || reducedMotion) {
      return;
    }

    const easeOut = [0.22, 1, 0.36, 1];
    const magneticButtons = Array.from(
      document.querySelectorAll(".hero__actions .btn, .cta-band .btn, .contact-card .btn, .form-actions .btn, .error-page__actions .btn")
    );
    const magneticSet = new Set(magneticButtons);

    magneticButtons.forEach((button) => {
      let bounds = null;
      let pressed = false;

      const springBack = () => {
        window.Motion.animate(
          button,
          { x: 0, y: 0, scale: 1 },
          { type: "spring", stiffness: 330, damping: 23 }
        );
      };

      button.addEventListener("pointerenter", (event) => {
        if (event.pointerType !== "mouse") {
          return;
        }
        bounds = button.getBoundingClientRect();
      });

      button.addEventListener("pointermove", (event) => {
        if (event.pointerType !== "mouse" || !bounds || button.disabled) {
          return;
        }
        const px = (event.clientX - bounds.left) / bounds.width - 0.5;
        const py = (event.clientY - bounds.top) / bounds.height - 0.5;
        window.Motion.animate(
          button,
          { x: px * 10, y: py * 7 + (pressed ? 1.5 : 0), scale: pressed ? 0.965 : 1 },
          { duration: 0.28, ease: easeOut }
        );
      });

      button.addEventListener("pointerdown", () => {
        pressed = true;
      });

      button.addEventListener("pointerup", () => {
        if (!pressed) {
          return;
        }
        pressed = false;
        springBack();
      });

      button.addEventListener("pointercancel", () => {
        pressed = false;
        springBack();
      });

      button.addEventListener("pointerleave", () => {
        pressed = false;
        bounds = null;
        springBack();
      });
    });

    document.querySelectorAll(".btn").forEach((button) => {
      if (magneticSet.has(button)) {
        return;
      }
      const release = () => {
        window.Motion.animate(button, { scale: 1 }, { type: "spring", stiffness: 420, damping: 24 });
      };
      button.addEventListener("pointerdown", () => {
        if (button.disabled) {
          return;
        }
        window.Motion.animate(button, { scale: 0.97 }, { duration: 0.12, ease: "easeOut" });
      });
      button.addEventListener("pointerup", release);
      button.addEventListener("pointercancel", release);
      button.addEventListener("pointerleave", release);
    });

    document.querySelectorAll(".form-alert").forEach((alert) => {
      window.Motion.animate(
        alert,
        { opacity: [0, 1], y: [-8, 0] },
        { duration: 0.32, ease: easeOut }
      );
    });
  };

  const initCarousel = () => {
    const carousel = document.querySelector("[data-carousel]");
    if (!carousel) {
      return;
    }

    const viewport = carousel.querySelector("[data-carousel-viewport]");
    const track = carousel.querySelector("[data-carousel-track]");
    const slides = Array.from(carousel.querySelectorAll("[data-carousel-slide]"));
    const dots = Array.from(carousel.querySelectorAll("[data-carousel-dot]"));
    const prevBtn = carousel.querySelector("[data-carousel-prev]");
    const nextBtn = carousel.querySelector("[data-carousel-next]");
    const toggleBtn = carousel.querySelector("[data-carousel-toggle]");
    const currentEl = carousel.querySelector("[data-carousel-current]");

    if (!viewport || !track || slides.length === 0) {
      return;
    }

    const gsap = window.gsap;
    const total = slides.length;
    const autoplayDelay = 6500;
    let current = 0;
    let timer = 0;
    let inView = true;
    let hovering = false;
    let focused = false;
    let pointerFocus = false;
    let userPaused = reducedMotion;
    let menuPaused = false;
    let dragStartX = null;
    let dragStartY = null;
    let dragPointerId = null;

    const canAutoplay = () =>
      !reducedMotion && !userPaused && inView && !hovering && !focused && !menuPaused && !document.hidden;

    const stopTimer = () => {
      if (timer) {
        window.clearTimeout(timer);
        timer = 0;
      }
    };

    const restartTimer = () => {
      stopTimer();
      if (!canAutoplay()) {
        return;
      }
      timer = window.setTimeout(() => {
        goTo(current + 1);
      }, autoplayDelay);
    };

    const animateSlide = (slide) => {
      if (reducedMotion || !gsap) {
        return;
      }
      const info = Array.from(slide.querySelectorAll(".showcase__info > *"));
      const mock = slide.querySelector(".site-mock");
      if (info.length) {
        gsap.fromTo(
          info,
          { opacity: 0, y: 16 },
          { opacity: 1, y: 0, duration: 0.5, stagger: 0.06, ease: "power3.out", clearProps: "transform,opacity" }
        );
      }
      if (mock) {
        gsap.fromTo(
          mock,
          { y: 18, scale: 0.985 },
          { y: 0, scale: 1, duration: 0.7, ease: "power3.out", clearProps: "transform" }
        );
      }
    };

    const goTo = (index, options = {}) => {
      const nextIndex = ((index % total) + total) % total;
      const changed = nextIndex !== current;
      current = nextIndex;

      if (gsap) {
        if (reducedMotion || options.instant) {
          gsap.set(track, { xPercent: -100 * current });
        } else {
          gsap.to(track, { xPercent: -100 * current, duration: 0.72, ease: "power3.inOut", overwrite: true });
        }
      } else {
        track.style.transform = "translate3d(" + -100 * current + "%, 0, 0)";
      }

      slides.forEach((slide, i) => {
        const active = i === current;
        slide.classList.toggle("is-active", active);
        if (active) {
          slide.removeAttribute("aria-hidden");
          slide.removeAttribute("inert");
        } else {
          slide.setAttribute("aria-hidden", "true");
          slide.setAttribute("inert", "");
        }
      });

      dots.forEach((dot, i) => {
        const active = i === current;
        dot.classList.toggle("is-active", active);
        if (active) {
          dot.setAttribute("aria-current", "true");
        } else {
          dot.removeAttribute("aria-current");
        }
      });

      if (currentEl) {
        currentEl.textContent = String(current + 1).padStart(2, "0");
      }
      if (changed && !options.instant) {
        animateSlide(slides[current]);
      }
      if (options.restart !== false) {
        restartTimer();
      }
    };

    const step = (delta) => {
      goTo(current + delta);
    };

    if (prevBtn) {
      prevBtn.addEventListener("click", () => step(-1));
    }
    if (nextBtn) {
      nextBtn.addEventListener("click", () => step(1));
    }
    dots.forEach((dot, index) => {
      dot.addEventListener("click", () => goTo(index));
    });

    if (toggleBtn) {
      if (reducedMotion) {
        toggleBtn.hidden = true;
      } else {
        toggleBtn.addEventListener("click", () => {
          userPaused = !userPaused;
          toggleBtn.classList.toggle("is-paused", userPaused);
          toggleBtn.setAttribute("aria-pressed", userPaused ? "true" : "false");
          toggleBtn.setAttribute("aria-label", userPaused ? "Putar rotasi otomatis" : "Jeda rotasi otomatis");
          if (userPaused) {
            stopTimer();
          } else {
            restartTimer();
          }
        });
      }
    }

    carousel.addEventListener("keydown", (event) => {
      if (event.defaultPrevented) {
        return;
      }
      if (event.key === "ArrowLeft") {
        event.preventDefault();
        step(-1);
      } else if (event.key === "ArrowRight") {
        event.preventDefault();
        step(1);
      }
    });

    carousel.addEventListener("pointerenter", (event) => {
      if (event.pointerType === "mouse") {
        hovering = true;
        stopTimer();
      }
    });

    carousel.addEventListener("pointerleave", (event) => {
      if (event.pointerType === "mouse") {
        hovering = false;
        restartTimer();
      }
    });

    carousel.addEventListener("pointerdown", () => {
      pointerFocus = true;
    }, true);

    carousel.addEventListener("keydown", () => {
      pointerFocus = false;
    }, true);

    carousel.addEventListener("focusin", () => {
      focused = !pointerFocus;
      if (focused) {
        stopTimer();
      } else {
        restartTimer();
      }
    });

    carousel.addEventListener("focusout", (event) => {
      if (!carousel.contains(event.relatedTarget)) {
        focused = false;
        restartTimer();
      }
    });

    viewport.addEventListener("pointerdown", (event) => {
      if (event.pointerType === "mouse" && event.button !== 0) {
        return;
      }
      if (event.target.closest("button, a")) {
        return;
      }
      dragStartX = event.clientX;
      dragStartY = event.clientY;
      dragPointerId = event.pointerId;
    });

    viewport.addEventListener("pointerup", (event) => {
      if (dragStartX === null || event.pointerId !== dragPointerId) {
        return;
      }
      const dx = event.clientX - dragStartX;
      const dy = event.clientY - dragStartY;
      dragStartX = null;
      dragStartY = null;
      dragPointerId = null;
      if (Math.abs(dx) >= 40 && Math.abs(dx) > Math.abs(dy) * 1.2) {
        step(dx < 0 ? 1 : -1);
      }
    });

    viewport.addEventListener("pointercancel", () => {
      dragStartX = null;
      dragStartY = null;
      dragPointerId = null;
    });

    window.addEventListener("kav:menu", (event) => {
      menuPaused = Boolean(event.detail && event.detail.open);
      if (menuPaused) {
        stopTimer();
      } else {
        restartTimer();
      }
    });

    document.addEventListener("visibilitychange", () => {
      if (document.hidden) {
        stopTimer();
      } else {
        restartTimer();
      }
    });

    if ("IntersectionObserver" in window) {
      const observer = new IntersectionObserver(
        (entries) => {
          const entry = entries[0];
          inView = Boolean(entry && entry.isIntersecting);
          if (inView) {
            restartTimer();
          } else {
            stopTimer();
          }
        },
        { threshold: 0.25 }
      );
      observer.observe(carousel);
    }

    goTo(0, { instant: true, restart: false });
    restartTimer();
  };

  const initParallax = () => {
    if (!hasGsap || reducedMotion) {
      return;
    }

    const gsap = window.gsap;
    const items = gsap.utils.toArray("[data-parallax]");
    if (!items.length) {
      return;
    }

    const getAmplitude = () => (window.innerWidth < 700 ? 18 : Math.min(42, window.innerWidth * 0.032));

    items.forEach((element) => {
      const parsed = parseFloat(element.dataset.parallax || "1");
      const amount = Number.isFinite(parsed) ? parsed : 1;
      const scopeSelector = (element.dataset.parallaxScope || "").trim();
      let scope = null;

      if (scopeSelector) {
        try {
          scope = document.querySelector(scopeSelector);
        } catch (error) {
          scope = null;
        }
      }
      if (!scope) {
        scope = element.parentElement;
      }
      if (!scope) {
        return;
      }

      gsap.fromTo(
        element,
        { y: () => getAmplitude() * amount },
        {
          y: () => -getAmplitude() * amount,
          ease: "none",
          scrollTrigger: {
            trigger: scope,
            start: "top bottom",
            end: "bottom top",
            scrub: 0.6,
            invalidateOnRefresh: true,
          },
        }
      );
    });
  };

  const setupGsap = () => {
    if (!hasGsap) {
      root.classList.add("motion-fallback");
      window.__kavAnimationsReady = true;
      return;
    }

    const gsap = window.gsap;
    const ScrollTrigger = window.ScrollTrigger;
    gsap.registerPlugin(ScrollTrigger);

    if (!reducedMotion && hasLenis) {
      lenis = new window.Lenis({
        duration: 1.05,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
        wheelMultiplier: 0.95,
        touchMultiplier: 1.2,
        autoRaf: false,
      });

      lenis.on("scroll", () => {
        ScrollTrigger.update();
      });

      gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
      });
      gsap.ticker.lagSmoothing(0);

      document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener("click", (event) => {
          const href = link.getAttribute("href");
          if (!href || href === "#" || link.classList.contains("skip-link")) {
            return;
          }
          if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
            return;
          }
          const target = document.getElementById(href.slice(1));
          if (!target) {
            return;
          }
          event.preventDefault();
          if (menuOpen) {
            setMenu(false);
          }
          const headerOffset = header ? header.offsetHeight + 16 : 16;
          if (href === "#top") {
            lenis.scrollTo(0, { duration: 1.15 });
          } else {
            lenis.scrollTo(target, { offset: -headerOffset, duration: 1.15 });
          }
          if (window.history && typeof window.history.pushState === "function") {
            window.history.pushState(null, "", href);
          }
        });
      });
    }

    const progressBar = document.querySelector("[data-scroll-progress]");
    if (progressBar) {
      const setProgress = gsap.quickSetter(progressBar, "scaleX");
      ScrollTrigger.create({
        start: 0,
        end: "max",
        onUpdate: (self) => setProgress(self.progress),
        onRefresh: (self) => setProgress(self.progress),
      });
    }

    if (reducedMotion) {
      root.classList.add("anim-ready");
      root.classList.remove("motion-fallback");
      window.__kavAnimationsReady = true;
      return;
    }

    const desktopQuery = window.matchMedia("(min-width: 900px)");

    if (document.body.classList.contains("page-home")) {
      const titleLines = gsap.utils.toArray(".hero__title-inner");
      const lead = document.querySelector(".hero__lead");
      const actions = document.querySelector(".hero__actions");
      const note = document.querySelector(".hero__note");
      const panel = document.querySelector(".hero-art__panel");
      const windowEl = document.querySelector(".hero-art__window");
      const noteEl = document.querySelector(".hero-art__note");
      const photoEl = document.querySelector(".hero-art__photo");

      if (titleLines.length) {
        gsap.set(titleLines, { yPercent: 112 });
      }
      if (photoEl) {
        gsap.set(photoEl, { opacity: 0, y: 18, scale: 0.9 });
      }
      if (lead) {
        gsap.set(lead, { opacity: 0, y: 26 });
      }
      if (actions) {
        gsap.set(actions, { opacity: 0, y: 22 });
      }
      if (note) {
        gsap.set(note, { opacity: 0, y: 18 });
      }
      if (panel) {
        gsap.set(panel, { opacity: 0, y: 34, scale: 0.96 });
      }
      if (windowEl) {
        gsap.set(windowEl, { opacity: 0, y: 28, rotation: -4 });
      }
      if (noteEl) {
        gsap.set(noteEl, { opacity: 0, y: 18, scale: 0.9, rotation: 0 });
      }

      const intro = gsap.timeline({ defaults: { ease: "power3.out" }, delay: 0.08 });

      if (titleLines.length) {
        intro.to(titleLines, { yPercent: 0, duration: 1.05, stagger: 0.1, ease: "expo.out", clearProps: "transform" }, 0.02);
      }
      if (panel) {
        intro.to(panel, { opacity: 1, y: 0, scale: 1, duration: 0.95, clearProps: "transform" }, 0.2);
      }
      if (lead) {
        intro.to(lead, { opacity: 1, y: 0, duration: 0.7, clearProps: "transform" }, 0.28);
      }
      if (actions) {
        intro.to(actions, { opacity: 1, y: 0, duration: 0.65, clearProps: "transform" }, 0.38);
      }
      if (note) {
        intro.to(note, { opacity: 1, y: 0, duration: 0.6, clearProps: "transform" }, 0.48);
      }
      if (photoEl) {
        intro.to(
          photoEl,
          { opacity: 1, y: 0, scale: 1, duration: 0.75, ease: "back.out(1.6)", clearProps: "transform,opacity" },
          0.46
        );
      }
      if (windowEl) {
        intro.to(
          windowEl,
          {
            opacity: 1,
            y: 0,
            rotation: () => (desktopQuery.matches ? -1.4 : -1.1),
            duration: 0.9,
          },
          0.34
        );
      }
      if (noteEl) {
        intro.to(
          noteEl,
          { opacity: 1, y: 0, scale: 1, rotation: 1.8, duration: 0.65, ease: "back.out(1.7)" },
          0.62
        );
      }

      if (windowEl) {
        gsap.to(windowEl, { y: -7, duration: 4.2, ease: "sine.inOut", yoyo: true, repeat: -1, delay: 1.5 });
      }
      if (noteEl) {
        gsap.to(noteEl, { y: -5, duration: 3.3, ease: "sine.inOut", yoyo: true, repeat: -1, delay: 1.9 });
      }
    } else {
      let targets = [];
      if (document.querySelector(".pricing-hero")) {
        targets = gsap.utils.toArray(".pricing-hero > *");
      } else if (document.querySelector(".error-page")) {
        targets = gsap.utils.toArray(".error-page__inner > *");
      } else {
        targets = gsap.utils.toArray(".page-hero > .container > *");
      }
      if (targets.length) {
        gsap.from(targets, {
          opacity: 0,
          y: 22,
          duration: 0.85,
          ease: "power3.out",
          stagger: 0.09,
          delay: 0.08,
          clearProps: "transform",
        });
      }
    }

    const groupedBlocks = Array.from(
      document.querySelectorAll(".service-list, .why-list, .value-grid, .factor-grid, .service-block, .contact-aside, .form-panel")
    );
    const groupedSet = new Set(groupedBlocks);
    const revealItems = [];

    groupedBlocks.forEach((block) => {
      const children = Array.from(block.children).filter((child) => !child.classList.contains("form-alert"));
      if (children.length) {
        revealItems.push({ type: "group", block, children });
      }
    });

    document.querySelectorAll("[data-reveal]").forEach((element) => {
      if (groupedSet.has(element)) {
        return;
      }
      revealItems.push({ type: "single", element });
    });

    revealItems.forEach((item) => {
      const elements = item.type === "group" ? item.children : [item.element];
      if (!elements.length) {
        return;
      }
      gsap.from(elements, {
        opacity: 0,
        y: 26,
        duration: 0.8,
        ease: "power3.out",
        stagger: 0.08,
        clearProps: "transform",
        scrollTrigger: {
          trigger: item.type === "group" ? item.block : item.element,
          start: "top 86%",
          once: true,
        },
      });
    });

    document.querySelectorAll(".cta-band__orb").forEach((orb) => {
      gsap.to(orb, {
        y: -30,
        ease: "none",
        scrollTrigger: {
          trigger: orb.parentElement,
          start: "top bottom",
          end: "bottom top",
          scrub: 0.6,
        },
      });
    });

    const heroArt = document.querySelector(".hero-art");
    if (heroArt) {
      gsap.to(heroArt, {
        y: () => (desktopQuery.matches ? -40 : -16),
        ease: "none",
        scrollTrigger: {
          trigger: ".hero",
          start: "top top",
          end: "bottom top",
          scrub: 0.5,
        },
      });
    }

    const refresh = () => ScrollTrigger.refresh();
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(refresh).catch(() => {});
    }
    window.addEventListener("load", refresh, { once: true });
    window.setTimeout(refresh, 600);

    root.classList.add("anim-ready");
    root.classList.remove("motion-fallback");
    window.__kavAnimationsReady = true;
  };

  initMenu();
  initHeaderScroll();
  initFormCounters();
  initContactForm();

  try {
    setupGsap();
  } catch (error) {
    root.classList.add("anim-ready", "motion-fallback");
    window.__kavAnimationsReady = true;
    console.warn("KAV Studio: animasi GSAP dilewati.", error);
  }

  if (!hasGsap && !reducedMotion) {
    root.classList.add("motion-fallback");
  }

  try {
    initCarousel();
  } catch (error) {
    console.warn("KAV Studio: carousel dilewati.", error);
  }

  try {
    initParallax();
  } catch (error) {
    console.warn("KAV Studio: parallax dilewati.", error);
  }

  try {
    initMotionInteractions();
  } catch (error) {
    console.warn("KAV Studio: interaksi Motion dilewati.", error);
  }
})();
