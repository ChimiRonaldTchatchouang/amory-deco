'use strict';
(() => {
  const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const calme = matchMedia('(prefers-reduced-motion: reduce)');
  const memoire = { lire(k) { try { return localStorage.getItem(k); } catch { return null; } }, ecrire(k, v) { try { localStorage.setItem(k, v); } catch {} } };

  // En-tête : se cache en descendant, revient en remontant
  const tete = $('.tete'), burger = $('.burger');
  let y0 = 0;
  addEventListener('scroll', () => {
    const y = scrollY;
    tete.classList.toggle('est-descendue', y > 40);
    document.body.classList.toggle('apres-hero', y > innerHeight * .6);
    if (Math.abs(y - y0) > 6) { tete.classList.toggle('est-cachee', y > y0 && y > 420 && !tete.contains(document.activeElement)); y0 = y; }
  }, { passive: true });
  const menu = (o) => { document.body.classList.toggle('menu-ouvert', o); burger.setAttribute('aria-expanded', o); };
  burger.addEventListener('click', () => menu(!document.body.classList.contains('menu-ouvert')));
  addEventListener('keydown', (e) => { if (e.key === 'Escape') menu(false); });
  $$('.pilule a').forEach((a) => a.addEventListener('click', () => menu(false)));

  // Hero : trois scènes, profondeur à la souris
  $$('[data-hero]').forEach((h) => {
    const scenes = $$('[data-scene]', h), cartes = $$('[data-carte]', h), jauge = $('.jauge i', h);
    let i = 0, minuterie;
    const aller = (n) => {
      i = (n + scenes.length) % scenes.length;
      scenes.forEach((s, k) => { s.classList.toggle('est-active', k === i); s.setAttribute('aria-hidden', k !== i); });
      cartes.forEach((c, k) => { c.hidden = k !== i; });
      jauge.style.transform = `translateX(${i * 100}%)`;
    };
    const stop = () => clearInterval(minuterie);
    const jouer = () => { stop(); if (!calme.matches) minuterie = setInterval(() => { if (!document.hidden && scrollY < innerHeight * .7) aller(i + 1); }, 6500); };
    $('[data-suiv]', h).addEventListener('click', () => { stop(); aller(i + 1); });
    $('[data-prec]', h).addEventListener('click', () => { stop(); aller(i - 1); });
    h.addEventListener('focusin', stop);
    calme.addEventListener('change', jouer);
    let x0 = null;
    h.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, { passive: true });
    h.addEventListener('touchend', (e) => { const d = e.changedTouches[0].clientX - x0; if (Math.abs(d) > 50) { stop(); aller(i + (d < 0 ? 1 : -1)); } }, { passive: true });
    if (matchMedia('(hover: hover)').matches) h.addEventListener('pointermove', (e) => {
      if (calme.matches) return;
      const x = e.clientX / innerWidth - .5, y = e.clientY / innerHeight - .5;
      $$('[data-profondeur]', scenes[i]).forEach((o) => { const p = +o.dataset.profondeur; o.style.setProperty('--x', x * p * 2 + 'px'); o.style.setProperty('--y', y * p + 'px'); });
    });
    scenes[0].classList.remove('est-active');
    requestAnimationFrame(() => requestAnimationFrame(() => aller(0)));
    jouer();
  });

  // Phrase qui s'éclaire à la lecture
  const lectures = $$('[data-lecture]').map((p) => { p.innerHTML = p.textContent.trim().split(/\s+/).map((m) => `<span>${m}</span>`).join(' '); return { p, mots: $$('span', p) }; });
  const lire = () => lectures.forEach(({ p, mots }) => {
    const r = p.getBoundingClientRect(); if (!r.height) return;
    const f = calme.matches ? 1 : (innerHeight * .88 - r.top) / (r.height + innerHeight * .3);
    mots.forEach((m, k) => m.style.setProperty('--o', Math.min(1, Math.max(.22, (f * mots.length - k) / 3))));
  });
  if (lectures.length) { addEventListener('scroll', lire, { passive: true }); addEventListener('resize', lire); lire(); }

  // Apparition des blocs
  if ('IntersectionObserver' in window && !calme.matches) {
    const oeil = new IntersectionObserver((v) => v.forEach((x) => { if (x.isIntersecting) { x.target.classList.add('est-la'); oeil.unobserve(x.target); } }), { rootMargin: '0px 0px -8% 0px' });
    $$('.entete,.voir>*,.ambiance>*,.famille-bulle,.services article,.ruban a,.tuile,.exemple>*,.vedette-haut,.formule,.matieres figure,.portrait,.bulle,.liste article,.grille a,.trois>div,.fil li,.porte').forEach((b) => {
      if (b.getBoundingClientRect().top < innerHeight) return;
      b.classList.add('vient'); b.style.setProperty('--d', [...b.parentNode.children].indexOf(b) % 3); oeil.observe(b);
    });
  }

  // Volets
  $$('[data-volets]').forEach((v) => {
    const l = $$('.volet', v), ouvrir = (a) => l.forEach((x) => x.classList.toggle('est-ouvert', x === a));
    l.forEach((a) => {
      a.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') ouvrir(a); });
      a.addEventListener('focus', () => ouvrir(a));
      a.addEventListener('click', (e) => { if (!a.classList.contains('est-ouvert')) { e.preventDefault(); e.stopImmediatePropagation(); ouvrir(a); } });
      a.addEventListener('pointerdown', () => { if (!a.classList.contains('est-ouvert')) setTimeout(() => ouvrir(a), 0); });
    });
  });

  // Cadres « Par où commencer » au doigt : la forme suit le défilement et répond à chaque appui
  if (matchMedia('(hover: none)').matches) {
    const cadres = $$('.galet'); let prevu = 0;
    const viser = () => { prevu = 0; const m = innerHeight / 2; cadres.forEach((c) => { const r = c.getBoundingClientRect(); c.classList.toggle('est-vise', r.height > 0 && r.top < m && r.bottom > m); }); };
    if (cadres.length) { addEventListener('scroll', () => { prevu = prevu || requestAnimationFrame(viser); }, { passive: true }); viser(); }
    const lacher = () => cadres.forEach((c) => c.classList.remove('est-touche'));
    cadres.forEach((c) => { c.addEventListener('pointerdown', () => c.classList.add('est-touche')); ['pointerup', 'pointercancel', 'pointerleave'].forEach((k) => c.addEventListener(k, () => setTimeout(lacher, 160))); });
    addEventListener('pageshow', lacher);
  }

  // Six étapes : une carte toutes les 3 secondes, en pause dès qu'on y touche
  $$('[data-defile]').forEach((d) => {
    const piste = $('.chemin', d), cartes = $$('li', piste), points = $$('.points i', d), bouton = $('[data-pause]', d);
    let n = 0, minuterie = 0, visible = false, tenu = false, arret = calme.matches, auto = 0;
    const marquer = () => { cartes.forEach((c, k) => c.classList.toggle('est-la-carte', k === n)); points.forEach((p, k) => { p.className = k < n ? 'fait' : k === n ? 'en-cours' : ''; }); };
    const aller = (k) => { n = k % cartes.length; auto = Date.now(); piste.scrollTo({ left: cartes[n].offsetLeft - cartes[0].offsetLeft, behavior: 'smooth' }); marquer(); };
    const jouer = () => { clearTimeout(minuterie); const marche = visible && !tenu && !arret; d.classList.toggle('en-pause', !marche && visible); bouton.setAttribute('aria-label', arret ? 'Relancer le défilement' : 'Mettre le défilement en pause'); if (marche) minuterie = setTimeout(() => { if (!document.hidden) aller(n + 1); jouer(); }, 3000); };
    new IntersectionObserver((v) => { visible = v[0].isIntersecting; if (visible) marquer(); jouer(); }, { threshold: .35 }).observe(piste);
    piste.addEventListener('scroll', () => { if (Date.now() - auto < 1200) return; const x = piste.scrollLeft, k = cartes.reduce((m, c, i) => Math.abs(c.offsetLeft - cartes[0].offsetLeft - x) < Math.abs(cartes[m].offsetLeft - cartes[0].offsetLeft - x) ? i : m, 0); if (k !== n) { n = k; marquer(); } }, { passive: true });
    const tenir = () => { tenu = true; jouer(); }, rendre = () => { tenu = false; marquer(); jouer(); };
    piste.addEventListener('pointerdown', tenir); ['pointerup', 'pointercancel'].forEach((k) => addEventListener(k, (e) => { if (tenu && e.pointerType !== 'mouse') rendre(); }));
    piste.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') tenir(); }); piste.addEventListener('pointerleave', (e) => { if (e.pointerType === 'mouse') rendre(); });
    piste.addEventListener('focus', () => { if (piste.matches(':focus-visible')) tenir(); }); piste.addEventListener('blur', () => { if (tenu) rendre(); });
    bouton.addEventListener('click', () => { arret = !arret; marquer(); jouer(); });
  });

  // Couleur du mur
  $$('[data-ambiance]').forEach((a) => {
    const v = $$('.cadre img', a), b = $$('.teintes button', a), t = $$('[aria-live] p', a);
    let haut = 1;
    b.forEach((x, k) => x.addEventListener('click', () => {
      b.forEach((y, j) => y.setAttribute('aria-pressed', j === k)); t.forEach((y, j) => { y.hidden = j !== k; });
      v.forEach((y) => { if (y !== v[k]) y.classList.remove('est-vue'); });
      if (k) { v[k].style.zIndex = ++haut; v[k].classList.add('est-vue'); }
    }));
  });

  // Galerie, comparaison
  $$('[data-galerie]').forEach((g) => $$('.chip', g).forEach((c) => c.addEventListener('click', () => {
    $$('.chip', g).forEach((x) => x.setAttribute('aria-pressed', x === c));
    const f = () => $$('[data-espace]', g).forEach((p) => { p.hidden = !!c.dataset.type && p.dataset.espace !== c.dataset.type; p.classList.add('est-la'); });
    document.startViewTransition && !calme.matches ? document.startViewTransition(f) : f();
  })));
  $$('[data-compare]').forEach((c) => $('input', c).addEventListener('input', (e) => c.style.setProperty('--p', e.target.value + '%')));

  const versWhatsapp = (m) => `https://wa.me/${document.body.dataset.whatsapp || ''}?text=${encodeURIComponent(m)}`;

  // Galerie : image agrandie
  $$('.loupe').forEach((d) => {
    const toutes = $$('[data-agrandir]'); let n = 0;
    const vues = () => toutes.filter((x) => !x.hidden);
    const voir = (k) => { const v = vues(); n = (k + v.length) % v.length; const i = $('img', v[n]); $('img', d).src = i.src; $('img', d).alt = i.alt; $('p', d).textContent = v[n].dataset.agrandir; };
    toutes.forEach((x) => x.addEventListener('click', () => { voir(vues().indexOf(x)); d.showModal(); }));
    $('[data-prec]', d).addEventListener('click', () => voir(n - 1)); $('[data-suiv]', d).addEventListener('click', () => voir(n + 1));
    d.addEventListener('keydown', (e) => { if (e.key === 'ArrowLeft') voir(n - 1); if (e.key === 'ArrowRight') voir(n + 1); });
    d.addEventListener('click', (e) => { if (e.target === d || e.target.closest('[data-fermer]')) d.close(); });
    $('[data-ambiance-choisie]', d).addEventListener('click', () => { const z = $('[name=projet]'), m = 'Ambiance choisie dans la galerie : ' + $('p', d).textContent; try { sessionStorage.setItem('mh.ambiance', m); } catch {} if (z) z.value = m; d.close(); });
  });

  // Sommaire des services
  $$('[data-vers]').forEach((b) => b.addEventListener('click', () => document.getElementById(b.dataset.vers).scrollIntoView({ behavior: calme.matches ? 'auto' : 'smooth', block: 'start' })));

  // Fin commune : WhatsApp s'ouvre avec le message prêt, une copie est gardée sur le site
  const terminer = (f, fini, texte, lien) => {
    const url = versWhatsapp(texte); lien.href = url; $('[data-rouvrir]', fini).href = url;
    if (f.hasAttribute('action')) fetch(f.action, { method: 'POST', body: new FormData(f), keepalive: true }).catch(() => {});
    setTimeout(() => { f.hidden = true; const m = fini.closest('[data-merci]'); if (m) m.hidden = false; fini.hidden = false; fini.focus({ preventScroll: true }); fini.scrollIntoView({ block: 'center' }); }, 400);
  };
  const bonContact = (c) => /^\S+@\S+\.\S+$/.test(c) || c.replace(/\D/g, '').length >= 8;

  // Réservation d'un conseil
  $$('[data-creneau]').forEach((f) => {
    const zone = $('[data-jours]', f), err = $('.erreur', f), lien = $('[data-envoyer]', f), d = new Date(); let jour = '';
    for (let k = 0; k < 10;) {
      d.setDate(d.getDate() + 1); if (!d.getDay() || (d.getDate() === 1 && !d.getMonth())) continue; k++;
      const b = document.createElement('button'), long = d.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' });
      b.type = 'button'; b.setAttribute('aria-pressed', 'false'); b.setAttribute('aria-label', long);
      [d.toLocaleDateString('fr-FR', { weekday: 'short' }).replace('.', ''), d.getDate(), d.toLocaleDateString('fr-FR', { month: 'short' }).replace('.', '')].forEach((t, i) => { const s = document.createElement(i === 1 ? 'strong' : 'span'); s.textContent = t; b.append(s); });
      b.addEventListener('click', () => { jour = long; f.elements.jour.value = long; $$('button', zone).forEach((x) => x.setAttribute('aria-pressed', x === b)); err.hidden = true; });
      zone.append(b);
    }
    f.addEventListener('submit', (e) => { e.preventDefault(); lien.click(); });
    f.addEventListener('input', () => { err.hidden = true; });
    lien.addEventListener('click', (e) => {
      const v = (k) => f.elements[k].value.trim();
      const [dit, champ] = !v('projet') ? ['Choisissez le sujet de votre question.'] : !jour ? ['Choisissez un jour.'] : !v('moment') ? ['Choisissez un moment de la journée.'] : !v('prenom') ? ['Indiquez votre prénom.', 'prenom'] : !bonContact(v('contact')) ? ['Vérifiez votre téléphone.', 'contact'] : !v('ville') ? ['Indiquez votre ville.', 'ville'] : [''];
      err.textContent = dit; err.hidden = !dit; if (dit) { e.preventDefault(); if (champ) f.elements[champ].focus(); return; }
      terminer(f, $('[data-fini]', f.parentNode), `Bonjour Cindy, je souhaite réserver un conseil en décoration.\n\n*Prénom :* ${v('prenom')}\n*Jour :* ${jour}\n*Moment :* ${v('moment').toLowerCase()}\n*Sujet :* ${v('projet').toLowerCase()}\n*Ville :* ${v('ville')}\n*Téléphone :* ${v('contact')}\n\nPouvez-vous me confirmer l’heure ?`, lien);
    });
  });

  // Message libre de la page Contact
  $$('[data-message]').forEach((f) => {
    const err = $('.erreur', f), lien = $('[data-envoyer]', f), v = (k) => f.elements[k].value.trim();
    f.addEventListener('submit', (e) => { e.preventDefault(); lien.click(); });
    f.addEventListener('input', () => { err.hidden = true; });
    lien.addEventListener('click', (e) => {
      const k = !v('prenom') ? 'prenom' : !v('texte') ? 'texte' : '';
      if (k) { e.preventDefault(); err.textContent = k === 'prenom' ? 'Indiquez votre prénom.' : 'Écrivez votre message.'; err.hidden = false; return f.elements[k].focus(); }
      terminer(f, $('[data-fini]', f.parentNode), `Bonjour Cindy, je suis ${v('prenom')}.\n\n${v('texte')}`, lien);
    });
  });

  // Demande de projet
  $$('[data-demande]').forEach((f) => {
    const etapes = $$('fieldset', f), err = $('.erreur', f), retour = $('[data-retour]', f), suite = $('[data-continuer]', f), wa = $('[data-par-whatsapp]', f);
    let n = 0;
    const val = (k) => (f.elements[k]?.value || '').trim();
    const budget = () => { f.elements.budget.value = val('budget_type') === 'montant' ? (val('montant') ? val('montant') + ' FCFA environ' : 'Montant à préciser') : val('budget_type') ? 'À définir ensemble' : ''; };
    const dire = (m) => { err.textContent = m; err.hidden = !m; };
    const montrer = (focus) => {
      etapes.forEach((e, k) => { e.hidden = k !== n; });
      const fin = n === etapes.length - 1;
      retour.hidden = !n; suite.hidden = fin; wa.hidden = !fin;
      $('.progres i', f).style.width = (n + 1) * 25 + '%'; $('[data-etape-texte]', f).textContent = `Question ${n + 1} sur 4`;
      if (fin) recap(); dire(''); if (focus) { const c = $('input', etapes[n]); c && c.focus({ preventScroll: true }); if (f.getBoundingClientRect().top < 0) f.scrollIntoView({ block: 'start' }); }
    };
    const manque = () => n === 0 && !val('espace') ? 'Choisissez un espace pour continuer.' : n === 1 && !val('service') ? 'Choisissez un service, ou « Je ne sais pas encore ».' : n === 2 && !val('ville') ? 'Indiquez la ville du projet.' : n === 2 && !val('budget_type') ? 'Choisissez une réponse pour le budget.' : '';
    const avancer = () => { const m = manque(); if (m) return dire(m); budget(); n++; montrer(true); };
    suite.addEventListener('click', avancer);
    retour.addEventListener('click', () => { n--; montrer(true); });
    f.addEventListener('change', (e) => { if (e.target.name === 'budget_type') $('[data-montant]', f).hidden = e.target.value !== 'montant'; dire(''); });
    f.addEventListener('keydown', (e) => { if (e.key === 'Enter' && e.target.tagName === 'INPUT' && n < 3) { e.preventDefault(); avancer(); } });
    const message = () => { budget(); return ['Bonjour Cindy, je souhaite démarrer un projet de décoration.', '', `*Prénom :* ${val('prenom')}`, `*Espace :* ${val('espace')}`, `*Service :* ${val('service')}`, `*Ville :* ${val('ville')}`, `*Budget :* ${val('budget')}`, `*Contact :* ${val('contact')}`, val('projet') && `*Projet :* ${val('projet')}`].filter((x) => x !== false && x !== undefined).filter((x, k) => x || k === 1).join('\n'); };
    const recap = () => { budget(); $('[data-recap]', f).replaceChildren(...[['Espace', 'espace'], ['Service', 'service'], ['Ville', 'ville'], ['Budget', 'budget']].map(([t, k]) => { const d = document.createElement('div'), a = document.createElement('dt'), b = document.createElement('dd'); a.textContent = t; b.textContent = val(k); d.append(a, b); return d; })); };
    wa.addEventListener('click', (e) => {
      const [dit, champ] = !val('prenom') ? ['Indiquez votre prénom.', 'prenom'] : !bonContact(val('contact')) ? ['Vérifiez votre téléphone ou votre email.', 'contact'] : !f.elements.accord.checked ? ['Votre accord est nécessaire pour vous répondre.', 'accord'] : [''];
      dire(dit); if (dit) { e.preventDefault(); return f.elements[champ].focus(); }
      terminer(f, $('[data-merci] [data-fini]'), message(), wa);
    });
    f.addEventListener('submit', (e) => { e.preventDefault(); if (n === 3) wa.click(); });
    const p = new URLSearchParams(location.search);
    const s = p.get('service') && $(`[data-cle="${CSS.escape(p.get('service'))}"]`, f), esp = p.get('espace') && $$('[name=espace]', f).find((x) => x.value === p.get('espace'));
    if (s) s.checked = true; if (esp) esp.checked = true;
    try { const m = sessionStorage.getItem('mh.ambiance'); if (m) { f.elements.projet.value = m; sessionStorage.removeItem('mh.ambiance'); } } catch {}
    montrer(false);
  });

  // Services extérieurs : seulement après accord
  const charger = (src) => { const s = document.createElement('script'); s.src = src; s.async = true; document.head.append(s); };
  const cle = document.body.dataset.smartsupp, boite = $('.accord-chat');
  const chat = () => { if (!cle) return; window._smartsupp = window._smartsupp || {}; window._smartsupp.key = cle; const f = window.smartsupp = window.smartsupp || function () { f._.push(arguments); }; f._ = f._ || []; charger('https://www.smartsuppchat.com/loader.js?'); };
  const choix = memoire.lire('mh.services');
  if (choix === 'oui') chat(); else if (!choix && cle) setTimeout(() => { boite.hidden = false; }, 9000);
  $$('[data-accord]').forEach((b) => b.addEventListener('click', () => { memoire.ecrire('mh.services', b.dataset.accord); boite.hidden = true; if (b.dataset.accord === 'oui') chat(); }));
})();
