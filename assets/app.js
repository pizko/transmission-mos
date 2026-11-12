(() => {
  const header = document.querySelector('[data-header]');
  const toggle = document.querySelector('[data-menu-toggle]');
  const menu = document.querySelector('[data-menu]');
  const mqDesktop = window.matchMedia('(min-width: 900px)');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const saveData = !!(navigator.connection && navigator.connection.saveData);

  const closeMenu = () => {
    if (!toggle || !menu) return;
    toggle.setAttribute('aria-expanded', 'false');
    menu.classList.remove('is-open');
    document.body.classList.remove('menu-open');
  };

  const openMenu = () => {
    if (!toggle || !menu) return;
    toggle.setAttribute('aria-expanded', 'true');
    menu.classList.add('is-open');
    document.body.classList.add('menu-open');
  };

  toggle?.addEventListener('click', () => {
    const open = toggle.getAttribute('aria-expanded') !== 'true';
    if (open) openMenu();
    else closeMenu();
  });

  menu?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', closeMenu);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeMenu();
  });

  const onViewportChange = () => {
    if (mqDesktop.matches) closeMenu();
  };
  mqDesktop.addEventListener?.('change', onViewportChange);
  mqDesktop.addListener?.(onViewportChange);

  /* ---------- Hero video ---------- */
  const video = document.querySelector('[data-hero-video]');
  const videoToggle = document.querySelector('[data-video-toggle]');
  const videoLabel = document.querySelector('[data-video-toggle-label]');
  let userPaused = false;
  let usingFull = false;

  const setVideoUi = (playing) => {
    if (!videoToggle || !videoLabel) return;
    videoToggle.setAttribute('aria-pressed', playing ? 'true' : 'false');
    videoLabel.textContent = playing ? 'Пауза' : 'Воспроизвести';
  };

  const tryPlay = async () => {
    if (!video) return false;
    try {
      await video.play();
      setVideoUi(true);
      return true;
    } catch (_err) {
      setVideoUi(false);
      return false;
    }
  };

  const pauseVideo = ({ fromUser = false } = {}) => {
    if (!video) return;
    video.pause();
    if (fromUser) userPaused = true;
    setVideoUi(false);
  };

  const loadFullIfNeeded = () => new Promise((resolve) => {
    if (!video || usingFull) {
      resolve();
      return;
    }
    const fullSrc = video.getAttribute('data-full-src');
    if (!fullSrc) {
      resolve();
      return;
    }
    usingFull = true;
    video.loop = false;
    const source = video.querySelector('source');
    if (source) source.src = fullSrc;
    video.src = fullSrc;
    video.load();
    const onReady = () => {
      video.removeEventListener('loadeddata', onReady);
      resolve();
    };
    video.addEventListener('loadeddata', onReady);
  });

  const canAutoplay = () => !reduceMotion.matches && !saveData;

  if (video) {
    video.setAttribute('playsinline', '');
    video.muted = true;
    video.defaultMuted = true;

    if (canAutoplay()) {
      tryPlay();
    } else {
      setVideoUi(false);
    }

    videoToggle?.addEventListener('click', async () => {
      if (!video.paused) {
        pauseVideo({ fromUser: true });
        return;
      }
      userPaused = false;
      await loadFullIfNeeded();
      await tryPlay();
    });

    document.addEventListener('visibilitychange', () => {
      if (document.hidden) pauseVideo();
    });

    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) {
            pauseVideo();
            return;
          }
          if (!userPaused && canAutoplay() && !usingFull) tryPlay();
        });
      }, { threshold: 0.35 });
      io.observe(video);
    }
  }

  /* ---------- Gallery lightbox ---------- */
  const items = Array.isArray(window.__GALLERY__) ? window.__GALLERY__ : [];
  const lightbox = document.querySelector('[data-lightbox]');
  const lightboxDialog = lightbox?.querySelector('.lightbox__dialog');
  const lightboxImage = lightbox?.querySelector('[data-lightbox-image]');
  const lightboxCounter = lightbox?.querySelector('[data-lightbox-counter]');
  const openButtons = Array.from(document.querySelectorAll('[data-gallery-open]'));
  let currentIndex = 0;
  let lastFocus = null;
  let focusables = [];

  const loadFull = (index) => {
    const item = items[index];
    if (!item || !lightboxImage) return;
    const probe = new Image();
    probe.onload = () => {
      lightboxImage.src = item.full;
      lightboxImage.alt = item.alt || '';
    };
    probe.onerror = () => {
      lightboxImage.src = item.fullJpg || item.full;
      lightboxImage.alt = item.alt || '';
    };
    probe.src = item.full;
    if (lightboxCounter) lightboxCounter.textContent = `${index + 1} / ${items.length}`;
  };

  const getFocusables = () => {
    if (!lightbox) return [];
    return Array.from(
      lightbox.querySelectorAll('button:not([disabled]), [href], input, select, textarea, [tabindex]:not([tabindex="-1"])')
    ).filter((el) => !el.hasAttribute('disabled') && el.offsetParent !== null || el === lightboxDialog);
  };

  const openLightbox = (index) => {
    if (!lightbox || !items.length) return;
    currentIndex = ((index % items.length) + items.length) % items.length;
    lastFocus = document.activeElement;
    lightbox.hidden = false;
    document.body.classList.add('lightbox-open');
    loadFull(currentIndex);
    focusables = getFocusables();
    lightboxDialog?.focus();
  };

  const closeLightbox = () => {
    if (!lightbox) return;
    lightbox.hidden = true;
    document.body.classList.remove('lightbox-open');
    if (lightboxImage) {
      lightboxImage.removeAttribute('src');
      lightboxImage.alt = '';
    }
    lastFocus?.focus?.();
  };

  const stepLightbox = (delta) => {
    if (!items.length) return;
    currentIndex = (currentIndex + delta + items.length) % items.length;
    loadFull(currentIndex);
  };

  openButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const index = Number(btn.getAttribute('data-index') || '0');
      openLightbox(index);
    });
  });

  lightbox?.querySelectorAll('[data-lightbox-close]').forEach((el) => {
    el.addEventListener('click', closeLightbox);
  });
  lightbox?.querySelector('[data-lightbox-prev]')?.addEventListener('click', () => stepLightbox(-1));
  lightbox?.querySelector('[data-lightbox-next]')?.addEventListener('click', () => stepLightbox(1));

  document.addEventListener('keydown', (event) => {
    if (lightbox?.hidden) return;
    if (event.key === 'Escape') {
      event.preventDefault();
      closeLightbox();
    } else if (event.key === 'ArrowLeft') {
      event.preventDefault();
      stepLightbox(-1);
    } else if (event.key === 'ArrowRight') {
      event.preventDefault();
      stepLightbox(1);
    } else if (event.key === 'Tab') {
      focusables = getFocusables();
      if (!focusables.length) return;
      const first = focusables[0];
      const last = focusables[focusables.length - 1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    }
  });

  /* ---------- Contact form ---------- */
  const form = document.querySelector('[data-contact-form]');
  const status = document.querySelector('[data-form-status]');
  const submitBtn = document.querySelector('[data-form-submit]');

  const setStatus = (message, type) => {
    if (!status) return;
    status.textContent = message;
    status.classList.remove('is-error', 'is-ok');
    if (type) status.classList.add(type);
  };

  form?.addEventListener('submit', async (event) => {
    event.preventDefault();
    const phoneInput = form.elements.phone;
    const phone = (phoneInput?.value || '').trim();
    phoneInput?.classList.toggle('is-invalid', !phone);
    if (!phone) {
      setStatus('Укажите телефон.', 'is-error');
      phoneInput?.focus();
      return;
    }

    const payload = {
      page: location.pathname + location.hash,
      title: document.title,
      fields: {
        name: (form.elements.name?.value || '').trim(),
        phone,
        message: (form.elements.message?.value || '').trim(),
      },
    };

    if (submitBtn) submitBtn.disabled = true;
    setStatus('Отправляем…', null);

    try {
      const response = await fetch(form.getAttribute('action') || 'send.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      });
      const data = await response.json().catch(() => ({}));
      if (!response.ok || !data.ok) {
        throw new Error(data.error || 'send_failed');
      }
      form.reset();
      setStatus('Заявка отправлена. Мы свяжемся с вами.', 'is-ok');
    } catch (_error) {
      setStatus('Не удалось отправить. Позвоните: +7 (495) 128-50-55', 'is-error');
    } finally {
      if (submitBtn) submitBtn.disabled = false;
    }
  });
})();
