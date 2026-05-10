/* ============================================================
   MANUELLA TSOUMOU — Portfolio — script.js
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {

  /* ── Custom cursor ───────────────────────────────────── */
  const dot  = document.getElementById('cursor-dot');
  const ring = document.getElementById('cursor-ring');
  let mouseX = 0, mouseY = 0, ringX = 0, ringY = 0;

  document.addEventListener('mousemove', e => {
    mouseX = e.clientX; mouseY = e.clientY;
    dot.style.left = mouseX + 'px';
    dot.style.top  = mouseY + 'px';
  });
  document.addEventListener('mousedown', () => ring.classList.add('clicking'));
  document.addEventListener('mouseup',   () => ring.classList.remove('clicking'));

  function lerpRing() {
    ringX += (mouseX - ringX) * 0.12;
    ringY += (mouseY - ringY) * 0.12;
    ring.style.left = ringX + 'px';
    ring.style.top  = ringY + 'px';
    requestAnimationFrame(lerpRing);
  }
  lerpRing();

  document.querySelectorAll('a, button, .proj-card, .parcours-card, .bts-card, .cert-card, label').forEach(el => {
    el.addEventListener('mouseenter', () => ring.classList.add('hovered'));
    el.addEventListener('mouseleave', () => ring.classList.remove('hovered'));
  });

  /* ── Scroll progress bar ─────────────────────────────── */
  const progressBar = document.getElementById('progress-bar');
  const backTop     = document.getElementById('back-top');
  const navbar      = document.getElementById('navbar');

  window.addEventListener('scroll', () => {
    const scrolled = window.scrollY;
    const total    = document.body.scrollHeight - window.innerHeight;
    progressBar.style.width = (total > 0 ? (scrolled / total) * 100 : 0) + '%';
    backTop.classList.toggle('visible', scrolled > 500);
    navbar.classList.toggle('scrolled', scrolled > 60);
  }, { passive: true });

  backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* ── Active nav link on scroll ───────────────────────── */
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.nav-links a[href^="#"]');

  const navObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const id = entry.target.getAttribute('id');
        navLinks.forEach(link => {
          link.classList.toggle('active', link.getAttribute('href') === '#' + id);
        });
      }
    });
  }, { rootMargin: '-40% 0px -55% 0px' });

  sections.forEach(s => navObserver.observe(s));

  /* ── Mobile burger ───────────────────────────────────── */
  const burger  = document.getElementById('burger');
  const navList = document.getElementById('nav-list');

  burger.addEventListener('click', () => {
    const open = navList.classList.toggle('open');
    burger.textContent = open ? '✕' : '☰';
    burger.setAttribute('aria-expanded', open);
  });
  navList.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', () => {
      navList.classList.remove('open');
      burger.textContent = '☰';
    });
  });

  /* ── Scroll reveal ───────────────────────────────────── */
  const revealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

  /* ── Hero typing effect ──────────────────────────────── */
  const typeEl = document.getElementById('hero-typed');
  if (typeEl) {
    const phrases = [
      'Développeuse Web',
      'BTS SIO SLAM',
      'Efrei Paris',
      "Passionnée d'informatique",
      'Future développeuse senior',
    ];
    let phraseIdx = 0, charIdx = 0, isDeleting = false;

    function type() {
      const current = phrases[phraseIdx];
      if (!isDeleting) {
        typeEl.textContent = current.slice(0, charIdx + 1);
        charIdx++;
        if (charIdx === current.length) {
          setTimeout(() => { isDeleting = true; type(); }, 2200);
          return;
        }
      } else {
        typeEl.textContent = current.slice(0, charIdx - 1);
        charIdx--;
        if (charIdx === 0) {
          isDeleting = false;
          phraseIdx  = (phraseIdx + 1) % phrases.length;
        }
      }
      setTimeout(type, isDeleting ? 35 : 65);
    }
    setTimeout(type, 1400);
  }

  /* ── Modals projets ──────────────────────────────────── */
  function openModal(id) {
    const backdrop = document.getElementById('modal-' + id);
    if (!backdrop) return;
    backdrop.classList.add('open');
    document.body.style.overflow = 'hidden';
    const first = backdrop.querySelector('button, a');
    if (first) first.focus();
  }
  function closeModal(id) {
    const backdrop = document.getElementById('modal-' + id);
    if (!backdrop) return;
    backdrop.classList.remove('open');
    document.body.style.overflow = '';
  }
  window.openModal  = openModal;
  window.closeModal = closeModal;

  document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
    backdrop.addEventListener('click', e => {
      if (e.target === backdrop) closeModal(backdrop.id.replace('modal-', ''));
    });
  });
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal-backdrop.open').forEach(b => closeModal(b.id.replace('modal-', '')));
    }
  });

  /* ── Modal certification ─────────────────────────────── */
  window.openCertModal  = () => { document.getElementById('modal-cert').classList.add('open');    document.body.style.overflow = 'hidden'; };
  window.closeCertModal = () => { document.getElementById('modal-cert').classList.remove('open'); document.body.style.overflow = ''; };

  /* ── Glow on cards ───────────────────────────────────── */
  document.querySelectorAll('.proj-card, .parcours-card').forEach(card => {
    card.addEventListener('mousemove', e => {
      const rect = card.getBoundingClientRect();
      card.style.setProperty('--mouse-x', ((e.clientX - rect.left) / rect.width  * 100).toFixed(1) + '%');
      card.style.setProperty('--mouse-y', ((e.clientY - rect.top)  / rect.height * 100).toFixed(1) + '%');
    });
  });

  /* ── Hero particles ──────────────────────────────────── */
  const particlesContainer = document.getElementById('hero-particles');
  if (particlesContainer) {
    for (let i = 0; i < 14; i++) {
      const p = document.createElement('span');
      const size = 2 + Math.random() * 3;
      Object.assign(p.style, {
        position:       'absolute',
        width:          size + 'px',
        height:         size + 'px',
        borderRadius:   '50%',
        background:     'rgba(26,26,255,' + (0.12 + Math.random() * 0.18) + ')',
        left:           Math.random() * 100 + '%',
        bottom:         Math.random() * 40 + '%',
        animation:      `particle-drift ${4 + Math.random() * 4}s ease-in infinite`,
        animationDelay: Math.random() * 5 + 's',
        pointerEvents:  'none',
      });
      particlesContainer.appendChild(p);
    }
  }

  /* ── Form feedback ───────────────────────────────────── */
  const formSubmit = document.querySelector('.form-submit');
  if (formSubmit) {
    formSubmit.addEventListener('click', e => {
      e.preventDefault();
      const orig = formSubmit.textContent;
      formSubmit.textContent = 'Message envoyé ✓';
      formSubmit.style.background = '#059669';
      setTimeout(() => { formSubmit.textContent = orig; formSubmit.style.background = ''; }, 3000);
    });
  }

  /* ── Veille DDoS — Recherche et filtres ─────────────── */
  (function () {
    const searchInput = document.getElementById('vt-search');
    const grid        = document.getElementById('vt-articles-grid');
    const vide        = document.getElementById('vt-vide');
    const filtres     = document.querySelectorAll('.vt-filtre');
    const counter     = document.getElementById('vt-count');

    if (!searchInput || !grid) return;

    let filtreActif  = 'tous';
    let motRecherche = '';

    function filtrer() {
      const cards = grid.querySelectorAll('.vt-article-card');
      let nbVisible = 0;
      cards.forEach(card => {
        const source      = card.dataset.source || '';
        const titre       = card.dataset.titre  || '';
        const resume      = (card.querySelector('.vt-card-resume')?.textContent || '').toLowerCase();
        const q           = motRecherche.toLowerCase().trim();
        const sourceOk    = filtreActif === 'tous' || source === filtreActif;
        const rechercheOk = !q || titre.includes(q) || resume.includes(q) || source.toLowerCase().includes(q);
        if (sourceOk && rechercheOk) { card.style.display = ''; nbVisible++; }
        else                         { card.style.display = 'none'; }
      });
      if (vide)    vide.style.display  = nbVisible === 0 ? 'flex' : 'none';
      if (counter) counter.textContent = nbVisible;
    }

    let debounce = null;
    searchInput.addEventListener('input', () => {
      motRecherche = searchInput.value;
      clearTimeout(debounce);
      debounce = setTimeout(filtrer, 200);
    });

    filtres.forEach(btn => {
      btn.addEventListener('click', () => {
        filtres.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        filtreActif = btn.dataset.filtre;
        filtrer();
      });
    });
  })();

});