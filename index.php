<?php require_once __DIR__ . '/includes/rss_fetcher.php'; ?>
<?php $veille = get_veille_articles(); $tous = array_merge($veille['recents'], $veille['archives']); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manuella Tsoumou — Développeuse SLAM</title>
  <meta name="description" content="Portfolio de Manuella Tsoumou, étudiante en BTS SIO option SLAM à l'Efrei Paris.">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">
</head>
<body>

  <div id="cursor-dot"></div>
  <div id="cursor-ring"></div>
  <div id="progress-bar"></div>
  <button id="back-top" aria-label="Retour en haut">↑</button>

  <!-- NAV -->
  <nav id="navbar">
    <div class="logo">MT<span>.</span></div>
    <ul class="nav-links" id="nav-list" role="list">
      <li><a href="#accueil">Accueil</a></li>
      <li><a href="#presentation">Présentation</a></li>
      <li><a href="#bts">BTS SIO</a></li>
      <li><a href="#competences">Compétences</a></li>
      <li><a href="#projets">Projets</a></li>
      <li><a href="#certifications">Certifications</a></li>
      <li><a href="#epreuve-e6">Epreuve E6</a></li>
      <li><a href="#veille">Veille</a></li>
      <li><a href="#contact" class="nav-cta">Contact</a></li>
    </ul>
    <button class="burger" id="burger" aria-label="Menu" aria-expanded="false">☰</button>
  </nav>

  <!-- HERO -->
  <section id="accueil">
    <div class="hero-bg-line"></div>
    <div class="hero-bg-gradient"></div>
    <div id="hero-particles"></div>
    <div class="hero-inner">
      <div class="hero-text">
        <div class="hero-tag">
          <span class="hero-tag-dot"></span>
          Disponible — Alternance 2026–2027
        </div>
        <h1 class="hero-name">Manuella<br><span class="accent">Tsoumou</span></h1>
        <p class="hero-description"><span id="hero-typed">Développeuse Web</span></p>
        <blockquote class="hero-quote">« Je veux devenir la meilleure »</blockquote>
        <div class="hero-actions">
          <a href="#projets" class="btn btn-primary">Voir mes projets</a>
          <a href="cv/Manuella TSOUMOU -  GESTIONNAIRE DE BASE DE DONNE  - RECHERCHE D'alternance.pdf" class="btn btn-outline">Télécharger le CV</a>
          <a href="cv/Tablea de compétences.pdf" class="btn btn-ghost">Tableau de synthèse</a>
        </div>
        <div class="hero-social">
          <a href="https://github.com/ManuellaTsoumou" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.477 2 2 6.477 2 12c0 4.418 2.865 8.166 6.839 9.489.5.092.682-.217.682-.482 0-.237-.009-.868-.013-1.703-2.782.605-3.369-1.34-3.369-1.34-.454-1.156-1.11-1.464-1.11-1.464-.908-.62.069-.608.069-.608 1.003.07 1.531 1.03 1.531 1.03.892 1.529 2.341 1.087 2.91.831.092-.646.35-1.086.636-1.336-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.269 2.75 1.025A9.578 9.578 0 0 1 12 6.836a9.59 9.59 0 0 1 2.504.337c1.909-1.294 2.747-1.025 2.747-1.025.546 1.377.203 2.394.1 2.647.64.699 1.028 1.592 1.028 2.683 0 3.842-2.339 4.687-4.566 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.578.688.48C19.138 20.163 22 16.418 22 12c0-5.523-4.477-10-10-10z"/></svg>
            GitHub
          </a>
          <span class="social-sep"></span>
          <a href="https://www.linkedin.com/in/manuella-tsoumou" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
            LinkedIn
          </a>
        </div>
      </div>
      <div class="hero-visual">
        <div class="orbit-pill">PHP</div>
        <div class="orbit-pill">Python</div>
        <div class="orbit-pill">JavaScript</div>
        <div class="orbit-pill">SQL</div>
        <div class="orbit-pill">Java</div>
        <div class="photo-orbit-ring r1"></div>
        <div class="photo-orbit-ring r2"></div>
        <div class="photo-pulse"></div>
        <div class="photo-frame" id="photo-frame">
          <img id="photo-img" src="Images/Photo_De_Profil.jfif" alt="Manuella Tsoumou">
        </div>
      </div>
    </div>
  </section>

  <!-- PRÉSENTATION -->
  <section id="presentation">
    <div class="section reveal">
      <div class="section-eyebrow">
        <span class="eyebrow-num">01</span><div class="eyebrow-rule"></div><span class="eyebrow-label">Présentation</span>
      </div>
      <h2 class="section-title">À propos<br><em>de moi</em></h2>
      <p class="pres-intro reveal reveal-delay-1">
        Je m'appelle <strong>Manuella Tsoumou</strong>, étudiante en BTS SIO option SLAM à l'Efrei Paris.
        Passionnée par l'informatique et les nouvelles technologies, je m'intéresse particulièrement
        au développement d'applications et de sites web. Au cours de ma formation, j'ai développé
        des compétences en programmation, en bases de données et en conception de solutions
        informatiques répondant aux besoins des utilisateurs.
      </p>
      <div class="parcours-grid">
        <div class="parcours-card reveal reveal-delay-2">
          <div class="parcours-header">
            <div class="parcours-icon">🎓</div>
            <span class="parcours-label">Parcours académique</span>
          </div>
          <div class="timeline">
            <div class="timeline-item">
              <div class="tl-marker"><div class="tl-dot"></div><div class="tl-line"></div></div>
              <div class="tl-content">
                <div class="tl-title">BTS SIO — option SLAM</div>
                <div class="tl-org">Efrei, Paris Panthéon-Assas</div>
                <ul><li>Développement web.</li><li>Cybersécurité.</li><li>Support informatique.</li></ul>
                <div class="tl-date">2024 – 2026</div>
              </div>
            </div>
            <div class="timeline-item">
              <div class="tl-marker"><div class="tl-dot"></div><div class="tl-line"></div></div>
              <div class="tl-content">
                <div class="tl-title">Bachelor Management et Gestion</div>
                <div class="tl-org">Ascencia Business School</div>
                <ul><li>Gestion d'entreprise.</li><li>Marketing</li><li>Management</li></ul>
                <div class="tl-date">2023 – 2024</div>
              </div>
            </div>
            <div class="timeline-item">
              <div class="tl-marker"><div class="tl-dot"></div><div class="tl-line"></div></div>
              <div class="tl-content">
                <div class="tl-title">Baccalauréat Professionnel</div>
                <div class="tl-org">Dom Helder Camara</div>
                <ul><li>Gestion-administration.</li><li>Comptabilité.</li><li>Administration.</li></ul>
                <div class="tl-date">2022 – 2023</div>
              </div>
            </div>
          </div>
        </div>
        <div class="parcours-card reveal reveal-delay-3">
          <div class="parcours-header">
            <div class="parcours-icon">💼</div>
            <span class="parcours-label">Expérience professionnelle</span>
          </div>
          <div class="timeline">
            <div class="timeline-item">
              <div class="tl-marker"><div class="tl-dot"></div><div class="tl-line"></div></div>
              <div class="tl-content">
                <div class="tl-title">Technicienne Support Management</div>
                <div class="tl-org">Groupe Crit</div>
                <ul><li>Gestion de plus de 50 tickets par semaine.</li><li>Animation des onboarding (20-50 personnes).</li><li>Debugging et amélioration fonctionnelle de l'outil métier.</li></ul>
                <div class="tl-date">2024 – 2026</div>
              </div>
            </div>
            <div class="timeline-item">
              <div class="tl-marker"><div class="tl-dot"></div><div class="tl-line"></div></div>
              <div class="tl-content">
                <div class="tl-title">Vendeuse de devise</div>
                <div class="tl-org">Global Exchange</div>
                <ul><li>Achat et vente de devises.</li><li>Transferts internationaux de fonds via Ria Money.</li><li>Accueil, conseil et résolution de problèmes.</li></ul>
                <div class="tl-date">Juin – Août 2024</div>
              </div>
            </div>
            <div class="timeline-item">
              <div class="tl-marker"><div class="tl-dot"></div><div class="tl-line"></div></div>
              <div class="tl-content">
                <div class="tl-title">Apprentie Comptable</div>
                <div class="tl-org">Exco Cacoges</div>
                <ul><li>Tenue de la comptabilité générale d'une pharmacie.</li><li>Suivi des factures, relances clients et fournisseurs.</li><li>Clôture annuelle avec préparation des états financiers.</li></ul>
                <div class="tl-date">Juil – Août 2023</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- BTS SIO -->
  <div class="section-alt">
    <section id="bts" class="section-inner reveal">
      <div class="section-eyebrow">
        <span class="eyebrow-num">02</span><div class="eyebrow-rule"></div><span class="eyebrow-label">BTS SIO</span>
      </div>
      <h2 class="section-title">La formation<br><em>BTS SIO</em></h2>
      <p class="bts-intro-text reveal reveal-delay-1">
        Le BTS SIO (Services Informatiques aux Organisations) est une formation de niveau Bac+2
        qui prépare aux métiers de l'informatique en entreprise — développement, gestion des
        systèmes informatiques et maintenance des solutions numériques.
      </p>
      <div class="bts-grid">
        <div class="bts-card reveal reveal-delay-2">
          <div class="bts-option-label">Option</div>
          <h3>SISR</h3>
          <p class="bts-acronym">Solutions d'Infrastructure, Systèmes et Réseaux</p>
          <p>Forme des spécialistes capables d'installer, administrer et sécuriser des infrastructures informatiques.<br><br><strong>Débouchés :</strong> Administrateur systèmes &amp; réseaux, technicien support, pilote d'exploitation.</p>
        </div>
        <div class="bts-card is-active reveal reveal-delay-3">
          <div class="bts-card-accent-bar"></div>
          <div class="bts-badge"><span class="badge-star">✦</span> Mon option</div>
          <div class="bts-option-label">Option</div>
          <h3>SLAM</h3>
          <p class="bts-acronym">Solutions Logicielles et Applications Métiers</p>
          <p>Forme des développeurs capables de concevoir, développer et maintenir des applications informatiques.<br><br><strong>Débouchés :</strong> Développeur d'applications, développeur web, analyste-programmeur.</p>
        </div>
      </div>
    </section>
  </div>

  <!-- COMPÉTENCES -->
  <section id="competences">
    <div class="section reveal">
      <div class="section-eyebrow">
        <span class="eyebrow-num">03</span><div class="eyebrow-rule"></div><span class="eyebrow-label">Compétences</span>
      </div>
      <h2 class="section-title">Mes <em>compétences</em><br>techniques</h2>
      <div class="comp-section">
        <div class="comp-bloc reveal reveal-delay-1">
          <div class="comp-bloc-title"><span>⌨️</span> Langages de programmation</div>
          <div class="comp-logos">
            <div class="logo-item"><i class="devicon-html5-plain colored"></i><span>HTML5</span></div>
            <div class="logo-item"><i class="devicon-css3-plain colored"></i><span>CSS3</span></div>
            <div class="logo-item"><i class="devicon-javascript-plain colored"></i><span>JavaScript</span></div>
            <div class="logo-item"><i class="devicon-php-plain colored"></i><span>PHP</span></div>
            <div class="logo-item"><i class="devicon-java-plain colored"></i><span>Java</span></div>
            <div class="logo-item"><i class="devicon-csharp-plain colored"></i><span>C#</span></div>
            <div class="logo-item"><i class="devicon-python-plain colored"></i><span>Python</span></div>
          </div>
        </div>
        <div class="comp-bloc reveal reveal-delay-2">
          <div class="comp-bloc-title"><span>🛠️</span> Outils &amp; Environnements</div>
          <div class="comp-logos">
            <div class="logo-item"><i class="devicon-git-plain colored"></i><span>Git</span></div>
            <div class="logo-item"><i class="devicon-github-original" style="color:var(--ink)"></i><span>GitHub</span></div>
            <div class="logo-item"><i class="devicon-vscode-plain colored"></i><span>VS Code</span></div>
            <div class="logo-item"><i class="devicon-linux-plain" style="color:var(--ink)"></i><span>Linux</span></div>
            <div class="logo-item"><i class="devicon-figma-plain colored"></i><span>Figma</span></div>
            <div class="logo-item"><i class="devicon-xampp-plain colored"></i><span>XAMPP</span></div>
          </div>
        </div>
        <div class="comp-bloc reveal reveal-delay-3">
          <div class="comp-bloc-title"><span>☁️</span> Virtualisation &amp; Cloud</div>
          <div class="comp-logos">
            <div class="logo-item"><i class="devicon-vmware-plain colored"></i><span>VMware</span></div>
            <div class="logo-item"><i class="devicon-azure-plain colored"></i><span>Azure</span></div>
            <div class="logo-item"><i class="devicon-docker-plain colored"></i><span>Docker</span></div>
            <div class="logo-item"><i class="devicon-virtualbox-plain colored"></i><span>VirtualBox</span></div>
          </div>
        </div>
        <div class="comp-bloc reveal reveal-delay-4">
          <div class="comp-bloc-title"><span>🗄️</span> Bases de données</div>
          <div class="comp-logos">
            <div class="logo-item"><i class="devicon-mysql-plain colored"></i><span>MySQL</span></div>
            <div class="logo-item"><i class="devicon-mariadb-plain colored"></i><span>MariaDB</span></div>
            <div class="logo-item"><i class="devicon-php-plain colored"></i><span>PhpMyAdmin</span></div>
            <div class="logo-item"><div class="logo-placeholder">SQL</div><span>PL/SQL</span></div>
            <div class="logo-item"><div class="logo-placeholder">MCD</div><span>MCD / MLD</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- PROJETS -->
  <div class="section-alt">
    <section id="projets" class="section-inner reveal">
      <div class="section-eyebrow">
        <span class="eyebrow-num">04</span><div class="eyebrow-rule"></div><span class="eyebrow-label">Projets</span>
      </div>
      <h2 class="section-title">Réalisations<br><em>&amp; projets</em></h2>
      <div class="proj-grid">
        <article class="proj-card reveal reveal-delay-1" onclick="openModal('proj1')" role="button" tabindex="0">
          <div class="proj-thumb proj-thumb-1">
            <span class="proj-thumb-icon"><img src="Images/HolyShopCongo.png" alt="Holy Shop Congo"></span>
          </div>
          <div class="proj-body">
            <div class="proj-index">Projet 01</div>
            <h3>Holy Shop Congo</h3>
            <p>Site web dédié à l'achat et l'expédition d'articles de la France vers le Congo.</p>
            <div class="tag-list">
              <span class="tag tag-blue">JavaScript</span><span class="tag tag-blue">HTML/CSS</span>
            </div>
            <button class="proj-cta" onclick="event.stopPropagation(); window.open('https://holy-shop-congoo-32fpew9gl-holy-shop-congos-projects.vercel.app/', '_blank')">Voir le projet →</button>
          </div>
        </article>
        <article class="proj-card reveal reveal-delay-2" onclick="openModal('proj2')" role="button" tabindex="0">
          <div class="proj-thumb proj-thumb-2">
            <span class="proj-thumb-icon"><img src="Images/perfectsmell (2).png" alt="Perfect Smell"></span>
          </div>
          <div class="proj-body">
            <div class="proj-index">Projet 02</div>
            <h3>Perfect Smell</h3>
            <p>Site e-commerce complet avec panier dynamique et système de paiement fictif.</p>
            <div class="tag-list">
              <span class="tag tag-purple">HTML</span><span class="tag tag-purple">CSS</span><span class="tag tag-purple">JavaScript</span>
            </div>
            <button class="proj-cta" onclick="event.stopPropagation(); window.open('https://perfectsmell.vercel.app/', '_blank')">Voir le projet →</button>
          </div>
        </article>
        <article class="proj-card reveal reveal-delay-3" onclick="openModal('proj3')" role="button" tabindex="0">
          <div class="proj-thumb proj-thumb-3">
            <span class="proj-thumb-icon"><img src="Images/glowy shop.png" alt="Glowy Shop"></span>
          </div>
          <div class="proj-body">
            <div class="proj-index">Projet 03</div>
            <h3>Glowy Shop — Application mobile</h3>
            <p>Application Android en Java pour la recommandation des produits basée sur un algorithme de recommandation.</p>
            <div class="tag-list">
              <span class="tag tag-green">Java</span><span class="tag tag-green">JSON</span><span class="tag tag-amber">MySQL</span>
            </div>
            <button class="proj-cta" onclick="event.stopPropagation(); window.open('https://glowyshop.alwaysdata.net/', '_blank')">Voir le projet →</button>
          </div>
        </article>
        <article class="proj-card reveal reveal-delay-3" onclick="openModal('proj4')" role="button" tabindex="0">
          <div class="proj-thumb proj-thumb-3">
            <span class="proj-thumb-icon"><img src="Images/Codenova.png" alt="Code Nova"></span>
          </div>
          <div class="proj-body">
            <div class="proj-index">Projet 04</div>
            <h3>Code Nova — Application mobile</h3>
            <p>Application Android en Java pour la recommandation des produits basée sur un algorithme de recommandation.</p>
            <div class="tag-list">
              <span class="tag tag-green">Java</span><span class="tag tag-green">JSON</span><span class="tag tag-amber">MySQL</span>
            </div>
            <button class="proj-cta" onclick="event.stopPropagation(); window.open('https://codenova-indol.vercel.app/', '_blank')">Voir le projet →</button>
          </div>
        </article>
      </div>
    </section>
  </div>

  <!-- CERTIFICATIONS -->
  <section id="certifications">
    <div class="section reveal">
      <div class="section-eyebrow">
        <span class="eyebrow-num">05</span><div class="eyebrow-rule"></div><span class="eyebrow-label">Certifications</span>
      </div>
      <h2 class="section-title">Certifications<br><em>&amp; attestations</em></h2>
      <div class="cert-grid reveal reveal-delay-1">
        <div class="cert-card" onclick="openCertModal()">
          <div class="cert-top">
            <div class="cert-logo-wrap">
              <img src="Images/cisco-badge.png" alt="Badge Cisco" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
              <div class="cert-logo-placeholder">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#378add" stroke-width="1.5"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
              </div>
            </div>
            <div class="cert-meta">
              <div class="cert-issuer">Cisco</div>
              <div class="cert-date">30 mars 2026</div>
            </div>
            <span class="cert-verified">Vérifié ✓</span>
          </div>
          <div class="cert-name">Introduction à la cybersécurité</div>
          <div class="cert-desc">Connaissances introductives en cybersécurité : menaces mondiales, vulnérabilités réseau, détection et défense.</div>
          <div class="tag-list">
            <span class="tag tag-blue">Cybersécurité</span>
            <span class="tag tag-blue">Vulnérabilités réseau</span>
            <span class="tag tag-blue">Détection des menaces</span>
            <span class="tag tag-blue">Confidentialité des données</span>
          </div>
          <div class="cert-hint">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
            Cliquer pour voir le diplôme
          </div>
        </div>
      </div>
      <div class="modal-backdrop" id="modal-cert" role="dialog" aria-modal="true" aria-labelledby="cert-title">
        <div class="modal">
          <div class="modal-header">
            <button class="modal-close" onclick="closeCertModal()" aria-label="Fermer">✕</button>
            <div class="modal-num">Certification</div>
            <h2 id="cert-title">Introduction à la cybersécurité</h2>
            <span class="modal-sub">Cisco · 30 mars 2026</span>
          </div>
          <div class="modal-body">
            <div style="display:flex; justify-content:center; margin-bottom:1.5rem;">
              <img src="Images/Cisco.png" alt="Badge Cisco" style="width:180px; height:180px; object-fit:contain; border-radius:12px; border:1px solid var(--rule);">
            </div>
            <div class="modal-section">
              <div class="modal-section-label">Description</div>
              <p class="modal-desc">Cisco vérifie que le titulaire de ce badge a réussi le cours d'introduction à la cybersécurité. Le titulaire possède des connaissances introductives en cybersécurité, incluant les implications mondiales des menaces cybernétiques, la détection des vulnérabilités et la défense des systèmes.</p>
            </div>
            <div class="modal-section">
              <div class="modal-section-label">Compétences validées</div>
              <div class="tag-list">
                <span class="tag tag-blue">Cybersécurité</span>
                <span class="tag tag-blue">Vulnérabilités réseau</span>
                <span class="tag tag-blue">Détection des menaces</span>
                <span class="tag tag-blue">Confidentialité des données</span>
                <span class="tag tag-blue">Bonnes pratiques sécurité</span>
              </div>
            </div>
            <div class="modal-actions">
              <a href="https://www.credly.com/badges/7abd95ce-3f4f-422c-bb06-b4528468fde3" class="btn btn-primary" target="_blank" rel="noopener">Vérifier sur Credly →</a>
              <button class="btn btn-outline" onclick="closeCertModal()">Fermer</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- EPREUVE E6 -->
  <section id="epreuve-e6">
    <div class="section reveal">
      <div class="section-eyebrow">
        <span class="eyebrow-num">06</span><div class="eyebrow-rule"></div><span class="eyebrow-label">Epreuve E6</span>
      </div>
      <h2 class="section-title">Tableau de synthèse<br><em>&amp; réalisations professionnelles</em></h2>
      <div class="e6-grid">
        <div class="e6-card reveal reveal-delay-1">
          <h3 class="e6-title">Tableau de synthèse</h3>
          <div class="e6-pdf-wrap">
            <embed src="cv/Tablea de compétences.pdf" type="application/pdf" width="100%" height="500px" />
          </div>
          <div class="e6-actions">
            <a href="cv/Tablea de compétences.pdf" target="_blank" class="btn btn-primary">Voir le tableau de synthèse</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- VEILLE TECHNOLOGIQUE — DDoS -->
  <div class="section-alt">
    <section id="veille" class="section-inner reveal">
      <div class="section-eyebrow">
        <span class="eyebrow-num">06</span><div class="eyebrow-rule"></div><span class="eyebrow-label">Veille technologique</span>
      </div>
      <h2 class="section-title">Attaques DDoS<br><em>&amp; protection des infrastructures</em></h2>

      <!-- Introduction -->
      <div class="vt-intro-block reveal reveal-delay-1">
        <div class="vt-intro-badge">
          <span class="vt-badge-dot"></span>
          Veille active — Articles depuis 2025 · BTS SIO SLAM · Manuella Tsoumou
        </div>
        <div class="vt-intro-body">
          <div class="vt-intro-text">
            <h3 class="vt-intro-title">Qu'est-ce qu'une attaque DDoS ?</h3>
            <p>Une attaque <strong>DDoS</strong> (Distributed Denial of Service — déni de service distribué) consiste à saturer délibérément un serveur, un réseau ou une application web en lui envoyant un volume massif de requêtes malveillantes simultanées, provenant de milliers de machines infectées et coordonnées appelées <strong>botnet</strong>. L'objectif est de rendre le service totalement inaccessible aux utilisateurs légitimes.</p>
            <p>Contrairement à une attaque DoS classique, le caractère <em>distribué</em> du DDoS le rend particulièrement difficile à contrer : les requêtes proviennent de milliers d'adresses IP différentes à travers le monde.</p>
            <h3 class="vt-intro-title" style="margin-top:1.5rem">Comment se déroule une attaque ?</h3>
            <p>Les attaquants infectent d'abord des machines vulnérables avec un malware pour constituer un botnet. Lors de l'attaque, toutes ces machines envoient simultanément des requêtes vers la cible :</p>
            <div class="vt-intro-types">
              <div class="vt-intro-type">
                <span class="vt-intro-type-label vt-type-vol">Volumétrique</span>
                <p>Saturation de la bande passante — UDP Flood, ICMP Flood, Amplification DNS (×50 le volume initial)</p>
              </div>
              <div class="vt-intro-type">
                <span class="vt-intro-type-label vt-type-proto">Protocole</span>
                <p>Exploitation des failles des protocoles réseau — SYN Flood, Ping of Death, épuisement des tables de connexion</p>
              </div>
              <div class="vt-intro-type">
                <span class="vt-intro-type-label vt-type-app">Applicatif (L7)</span>
                <p>Attaques ciblant la couche applicative — HTTP Flood, Slowloris, attaques sur les API REST</p>
              </div>
            </div>
          </div>
          <div class="vt-intro-aside">
            <div class="vt-intro-stat-card"><span class="vt-intro-stat-num">+300%</span><span class="vt-intro-stat-label">Hausse des attaques DDoS en 2024</span></div>
            <div class="vt-intro-stat-card"><span class="vt-intro-stat-num">22 min</span><span class="vt-intro-stat-label">Durée moyenne d'une attaque</span></div>
            <div class="vt-intro-stat-card"><span class="vt-intro-stat-num">50 K€+</span><span class="vt-intro-stat-label">Coût moyen par incident</span></div>
            <div class="vt-intro-stat-card"><span class="vt-intro-stat-num">1 Tbps</span><span class="vt-intro-stat-label">Pic d'attaque enregistré (Cloudflare, 2024)</span></div>
          </div>
        </div>
      </div>

      <!-- Recherche + filtres -->
      <div class="vt-toolbar reveal reveal-delay-2">
        <div class="vt-search-wrap">
          <svg class="vt-search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
          <input type="text" id="vt-search" class="vt-search-input" placeholder="Rechercher — DDoS, botnet, Cloudflare, WAF, mitigation…" autocomplete="off">
        </div>
        <div class="vt-filters">
          <button class="vt-filtre active" data-filtre="tous">Tous</button>
          <button class="vt-filtre" data-filtre="ddos">DDoS</button>
          <button class="vt-filtre" data-filtre="defense">Défense</button>
          <button class="vt-filtre" data-filtre="cert">CERT / ANSSI</button>
          <button class="vt-filtre" data-filtre="actu">Actualité</button>
          <button class="vt-filtre" data-filtre="research">Recherche</button>
          <button class="vt-filtre" data-filtre="tools">Outils</button>
        </div>
      </div>

      <!-- Compteur -->
      <div class="vt-counter reveal reveal-delay-2">
        <span id="vt-count"><?= count($tous) ?></span> article<?= count($tous) > 1 ? 's' : '' ?> trouvé<?= count($tous) > 1 ? 's' : '' ?>
        · Mis à jour le <strong><?= htmlspecialchars($veille['derniere_maj']) ?></strong>
      </div>

      <!-- Grille articles -->
      <div id="vt-articles-grid" class="vt-articles-grid">
        <?php if (empty($tous)): ?>
          <div class="vt-vide" style="display:flex">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            <p>Aucun article disponible pour le moment.<br>Les flux seront rechargés automatiquement dans 12h.</p>
          </div>
        <?php else: ?>
          <?php foreach ($tous as $article):
            $tag_class = match($article['tag']) {
              'ddos'     => 'vt-tag-red',
              'defense'  => 'vt-tag-blue',
              'cert'     => 'vt-tag-orange',
              'actu'     => 'vt-tag-purple',
              'research' => 'vt-tag-green',
              'tools'    => 'vt-tag-teal',
              default    => 'vt-tag-grey',
            };
            $tag_label = match($article['tag']) {
              'ddos'     => 'DDoS',
              'defense'  => 'Défense',
              'cert'     => 'CERT / ANSSI',
              'actu'     => 'Actualité',
              'research' => 'Recherche',
              'tools'    => 'Outils',
              default    => ucfirst($article['tag']),
            };
          ?>
          <article class="vt-article-card reveal"
            data-source="<?= htmlspecialchars($article['tag']) ?>"
            data-titre="<?= htmlspecialchars(mb_strtolower($article['titre'])) ?>">
            <div class="vt-card-top">
              <span class="vt-card-tag <?= $tag_class ?>"><?= $tag_label ?></span>
              <time class="vt-card-date" datetime="<?= date('Y-m-d', $article['timestamp']) ?>"><?= htmlspecialchars($article['date']) ?></time>
            </div>
            <h3 class="vt-card-title"><?= htmlspecialchars($article['titre']) ?></h3>
            <p class="vt-card-resume"><?= htmlspecialchars($article['resume']) ?></p>
            <div class="vt-card-footer">
              <span class="vt-card-source">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 11a9 9 0 0 1 9 9"/><path d="M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1"/></svg>
                <?= htmlspecialchars($article['source']) ?>
              </span>
              <a href="<?= htmlspecialchars($article['lien']) ?>" target="_blank" rel="noopener noreferrer" class="vt-card-link">
                Lire l'article
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
              </a>
            </div>
          </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- État vide recherche -->
      <div class="vt-vide" id="vt-vide" style="display:none">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <p>Aucun article ne correspond à votre recherche.<br>Essayez : <em>botnet</em>, <em>cloudflare</em>, <em>syn flood</em>…</p>
      </div>

      <!-- Sources & méthodologie -->
      <div class="vt-sources-section reveal reveal-delay-1">
        <div class="vt-sources-header">
          <span class="vt-sources-num">—</span>
          <h3 class="vt-sources-title">Sources &amp; méthodologie de veille</h3>
        </div>
        <div class="vt-sources-body">
          <div class="vt-sources-col">
            <div class="vt-sources-col-label">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
              Mots-clés surveillés
            </div>
            <div class="vt-keywords">
              <span>DDoS</span><span>DoS attack</span><span>botnet</span>
              <span>SYN Flood</span><span>UDP Flood</span><span>HTTP Flood</span>
              <span>amplification DNS</span><span>Cloudflare</span><span>WAF</span>
              <span>mitigation</span><span>rate limiting</span><span>IDS / IPS</span>
              <span>AWS Shield</span><span>reverse proxy</span><span>load balancer</span>
              <span>haute disponibilité</span><span>cyber resilience</span><span>CERT-FR</span>
              <span>network security</span><span>threat intelligence</span>
            </div>
          </div>
          <div class="vt-sources-col">
            <div class="vt-sources-col-label">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/></svg>
              Outils &amp; méthodes
            </div>
            <ul class="vt-methodo-list">
              <li><span class="vt-methodo-dot"></span><strong>Google Alerts</strong> — alertes sur DDoS, cyberattaque, protection réseau</li>
              <li><span class="vt-methodo-dot"></span><strong>Flux RSS agrégés</strong> — CERT-FR, Cloudflare, The Hacker News, Krebs on Security</li>
              <li><span class="vt-methodo-dot"></span><strong>Feedly</strong> — agrégateur centralisant 14 sources cybersécurité</li>
              <li><span class="vt-methodo-dot"></span><strong>GitHub Topics</strong> — projets open-source liés à la mitigation DDoS</li>
              <li><span class="vt-methodo-dot"></span><strong>Script PHP + Cache JSON</strong> — récupération automatique toutes les 12h</li>
              <li><span class="vt-methodo-dot"></span><strong>Newsletters</strong> — ANSSI, Kaspersky, Microsoft Security, OWASP</li>
            </ul>
          </div>
          <div class="vt-sources-col">
            <div class="vt-sources-col-label">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
              Sources officielles
            </div>
            <div class="vt-official-links">
              <a href="https://www.cert.ssi.gouv.fr" target="_blank" rel="noopener">CERT-FR ↗</a>
              <a href="https://www.ssi.gouv.fr" target="_blank" rel="noopener">ANSSI ↗</a>
              <a href="https://blog.cloudflare.com" target="_blank" rel="noopener">Cloudflare Blog ↗</a>
              <a href="https://aws.amazon.com/blogs/security/" target="_blank" rel="noopener">AWS Security ↗</a>
              <a href="https://owasp.org" target="_blank" rel="noopener">OWASP ↗</a>
              <a href="https://thehackernews.com" target="_blank" rel="noopener">The Hacker News ↗</a>
              <a href="https://krebsonsecurity.com" target="_blank" rel="noopener">Krebs on Security ↗</a>
              <a href="https://www.microsoft.com/en-us/security/blog/" target="_blank" rel="noopener">Microsoft Security ↗</a>
              <a href="https://arxiv.org/list/cs.CR/recent" target="_blank" rel="noopener">arXiv — Cybersécurité ↗</a>
              <a href="https://www.cisa.gov/news-events/cybersecurity-advisories" target="_blank" rel="noopener">CISA Advisories ↗</a>
              <a href="https://www.redhat.com/en/blog/channel/security" target="_blank" rel="noopener">Red Hat Security ↗</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- CONTACT -->
  <section id="contact">
    <div class="section reveal">
      <div class="section-eyebrow">
        <span class="eyebrow-num">08</span><div class="eyebrow-rule"></div><span class="eyebrow-label">Contact</span>
      </div>
      <h2 class="section-title">Travaillons<br><em>ensemble</em></h2>
      <div class="contact-grid">
        <div class="contact-info-card reveal reveal-delay-1">
          <div class="contact-info-label">Informations</div>
          <div class="contact-row"><span class="cr-key">Nom</span><span class="cr-val">Manuella Tsoumou</span></div>
          <div class="contact-row"><span class="cr-key">Formation</span><span class="cr-val">BTS SIO SLAM</span></div>
          <div class="contact-row"><span class="cr-key">École</span><span class="cr-val">Efrei Paris</span></div>
          <div class="contact-row"><span class="cr-key">Alternance</span><span class="cr-val">Groupe Crit</span></div>
          <div class="contact-row"><span class="cr-key">GitHub</span><span class="cr-val"><a href="https://github.com/ManuellaTsoumou" target="_blank">github.com</a></span></div>
          <div class="contact-row"><span class="cr-key">LinkedIn</span><span class="cr-val"><a href="https://www.linkedin.com/in/manuella-tsoumou" target="_blank">linkedin.com</a></span></div>
        </div>
        <div class="form-wrap reveal reveal-delay-2">
          <div class="form-label-row">Envoyer un message</div>
          <div class="form-2col">
            <div class="form-group"><label for="f-nom">Nom</label><input type="text" id="f-nom" placeholder="Dupont"></div>
            <div class="form-group"><label for="f-prenom">Prénom</label><input type="text" id="f-prenom" placeholder="Jean"></div>
          </div>
          <div class="form-group"><label for="f-email">Email</label><input type="email" id="f-email" placeholder="jean@example.com"></div>
          <div class="form-group"><label for="f-tel">Téléphone</label><input type="tel" id="f-tel" placeholder="+33 6 00 00 00 00"></div>
          <div class="form-group"><label for="f-msg">Message</label><textarea id="f-msg" placeholder="Votre message..."></textarea></div>
          <button class="form-submit">Envoyer le message</button>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="footer-inner">
      <div class="footer-logo">MT<span>.</span></div>
      <span class="footer-copy">Manuella Tsoumou · BTS SIO SLAM · Efrei Paris · 2024–2026</span>
      <span class="footer-copy">Fait avec <span class="footer-heart">♥</span></span>
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>