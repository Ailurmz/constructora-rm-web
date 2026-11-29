(function () {
  var d = document, root = d.documentElement;
  var $$ = function (s, c) { return [].slice.call((c || d).querySelectorAll(s)); };
  var quieto = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var dos = function (n) { return (n < 10 ? '0' : '') + n; };
  root.classList.add('js');
  requestAnimationFrame(function () { setTimeout(function () { root.classList.add('is-ready'); }, 80); });

  var top = d.querySelector('.top'), burger = d.querySelector('.burger');
  if (burger) burger.addEventListener('click', function () {
    var on = !d.body.classList.contains('menu-open');
    d.body.classList.toggle('menu-open', on);
    burger.setAttribute('aria-expanded', on);
    burger.setAttribute('aria-label', on ? 'Cerrar menú' : 'Abrir menú');
  });

  function cargar(v) { if (v.dataset.src && !v.getAttribute('src')) { v.src = v.dataset.src; v.load(); } }
  function reproducir(v) { cargar(v); var p = v.play(); if (p && p.catch) p.catch(function () {}); }
  var libres = $$('video[data-src]').filter(function (v) { return !v.closest('.hero__slide'); });
  if ('IntersectionObserver' in window) {
    var ioV = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        var v = e.target;
        if (e.isIntersecting) { if (!quieto) reproducir(v); else cargar(v); }
        else if (!v.paused) v.pause();
      });
    }, { rootMargin: '200px 0px', threshold: .01 });
    libres.forEach(function (v) { ioV.observe(v); });
  } else libres.forEach(cargar);

  var heroSec = d.querySelector('.hero');
  var av = d.querySelector('.avance i'), wa = d.querySelector('.wa'), tl = d.querySelector('.timeline'), navLinks = $$('.nav a');
  var secs = navLinks.map(function (a) { return d.querySelector(a.getAttribute('href')); });
  function alScroll() {
    var y = scrollY, h = root.scrollHeight - innerHeight, p = h > 0 ? Math.min(100, y / h * 100) : 0;
    var sobre = !!heroSec && y < heroSec.offsetHeight - (top ? top.offsetHeight : 0);
    if (top) { top.classList.toggle('is-sobre', sobre); top.classList.toggle('is-scrolled', !sobre && y > 10); }
    if (av) av.style.width = p + '%';
    if (wa) wa.classList.toggle('is-on', y > innerHeight * .8);
    if (tl) {
      var r = tl.getBoundingClientRect(), k = Math.max(0, Math.min(1, (innerHeight * .8 - r.top) / (r.height + innerHeight * .1)));
      tl.style.setProperty('--fill', (k * 100) + '%');
      $$('.etapa', tl).forEach(function (e, i, a) { e.classList.toggle('is-on', k > i / a.length || k >= .99); });
    }
    var cur = -1;
    secs.forEach(function (s, i) { if (s && s.getBoundingClientRect().top < innerHeight * .4) cur = i; });
    navLinks.forEach(function (a, i) { a.classList.toggle('is-here', i === cur); });
  }
  addEventListener('scroll', alScroll, { passive: true }); addEventListener('resize', alScroll); alScroll();

  if (!quieto) $$('.title,.hero-title,.dicho,.nos__title').forEach(function (h) {
    var n = 0, esHero = h.classList.contains('hero-title');
    (function recorrer(el) {
      [].slice.call(el.childNodes).forEach(function (c) {
        if (c.nodeType === 3) {
          var f = d.createDocumentFragment();
          c.textContent.split(/(\s+)/).forEach(function (t) {
            if (!t) return;
            if (/^\s+$/.test(t)) { f.appendChild(d.createTextNode(t)); return; }
            var w = d.createElement('span'), i = d.createElement('i'); w.className = 'w'; i.textContent = t;
            i.style.transitionDelay = ((esHero ? 300 : 0) + (n++) * (h.classList.contains('dicho') ? 22 : 55)) + 'ms'; w.appendChild(i); f.appendChild(w);
          });
          c.parentNode.replaceChild(f, c);
        } else if (c.nodeType === 1 && c.tagName !== 'BR') recorrer(c);
      });
    })(h);
  });

  function contar(el) {
    var m = el.textContent.match(/^(\D*)(\d+)(.*)$/); if (!m || quieto) return;
    var hasta = +m[2], t0 = null;
    (function f(t) { t0 = t0 || t; var k = Math.min(1, (t - t0) / 1600); el.textContent = m[1] + Math.round(hasta * (1 - Math.pow(1 - k, 3))) + m[3]; if (k < 1) requestAnimationFrame(f); })(performance.now());
  }
  var obs = $$('.title,.nos__title,.dicho,.sube,.revela,.cifra');
  if ('IntersectionObserver' in window && !quieto) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        e.target.classList.add('is-in'); io.unobserve(e.target);
        var n = e.target.querySelector('[data-cuenta]'); if (n) contar(n);
      });
    }, { threshold: .12, rootMargin: '0px 0px -50px 0px' });
    obs.forEach(function (el) {
      var hermanos = el.parentNode ? $$(':scope > .sube', el.parentNode) : [];
      var i = hermanos.indexOf(el); if (i > 0) el.style.transitionDelay = (i * 90) + 'ms';
      io.observe(el);
    });
  } else obs.forEach(function (el) { el.classList.add('is-in'); });

  function cota(caja, txt, css) {
    var c = d.createElement('span'); c.className = 'cota'; c.setAttribute('aria-hidden', 'true');
    c.innerHTML = '<i></i><b>' + txt + '</b>'; c.style.cssText = css; caja.appendChild(c);
    if (!quieto && c.animate) c.animate([{ clipPath: 'inset(-30px 50% -30px 50%)' }, { clipPath: 'inset(-30px 0 -30px 0)' }], { duration: 1400, easing: 'cubic-bezier(.22,1,.36,1)' });
  }

  var hero = d.querySelector('.hero__frame');
  if (hero) {
    var slides = $$('.hero__slide', hero), dots = hero.querySelector('.hero__dots'), et = hero.querySelector('.hero__etapa'), cnt = hero.querySelector('.hero__count');
    var actual = 0, T = 7000, reloj;
    hero.style.setProperty('--hero-t', T + 'ms');
    slides.forEach(function (s, i) {
      var b = d.createElement('button'); b.type = 'button'; b.setAttribute('role', 'tab'); b.setAttribute('aria-label', s.dataset.etapa);
      b.addEventListener('click', function () { ir(i); }); dots.appendChild(b);
      var v = s.querySelector('video'); if (v && i < 2) cargar(v);
    });
    var bots = $$('button', dots);
    var luz = hero.querySelector('.hero__luz'), primera = true;
    function ir(i) {
      var prev = slides[actual], pv = prev.querySelector('video');
      i = (i + slides.length) % slides.length;
      if (!primera && i === actual) return;
      bots[actual].classList.remove('is-on'); bots[actual].removeAttribute('aria-selected');
      slides.forEach(function (s) { s.classList.remove('is-prev', 'is-entra', 'is-quieto'); });
      if (!primera) { prev.classList.remove('is-on'); prev.classList.add('is-prev'); if (pv) setTimeout(function () { if (!prev.classList.contains('is-on')) pv.pause(); }, 1600); }
      actual = i;
      var s = slides[actual], v = s.querySelector('video');
      if (primera) s.classList.add('is-quieto');
      void s.offsetWidth;
      s.classList.add('is-on');
      if (!primera) { s.classList.add('is-entra'); if (luz && !quieto) { luz.classList.remove('barre'); void luz.offsetWidth; luz.classList.add('barre'); } }
      void bots[actual].offsetWidth; bots[actual].classList.add('is-on'); bots[actual].setAttribute('aria-selected', 'true');
      if (v) { try { v.currentTime = 0; } catch (e) {} if (!quieto) reproducir(v); else cargar(v); }
      var sig = slides[(actual + 1) % slides.length].querySelector('video'); if (sig) cargar(sig);
      et.innerHTML = s.dataset.etapa + '<small>' + s.dataset.sub + '</small>';
      cnt.textContent = dos(actual + 1) + ' / ' + dos(slides.length);
      primera = false;
      clearTimeout(reloj); if (!quieto && slides.length > 1) reloj = setTimeout(function () { ir(actual + 1); }, T);
    }
    if (slides.length) ir(0);
    if (innerWidth > 900) {
      hero.insertAdjacentHTML('beforeend', '<svg class="plano" viewBox="0 0 640 360" aria-hidden="true">' +
        '<line pathLength="1" x1="0" y1="340" x2="640" y2="340"/><path pathLength="1" d="M80 340V170h480v170"/><path pathLength="1" d="M60 170L180 90h280l120 80"/>' +
        '<path pathLength="1" d="M140 90V40h50v50"/><rect pathLength="1" x="130" y="210" width="70" height="90"/><rect pathLength="1" x="285" y="230" width="70" height="110"/>' +
        '<rect pathLength="1" x="440" y="210" width="70" height="90"/><path pathLength="1" d="M80 120V60M560 120V60M80 70h480"/></svg>');
      $$('.plano [pathLength]', hero).forEach(function (e, i) { e.style.animationDelay = (0.8 + i * 0.25) + 's'; });
      setTimeout(function () { cota(hero, 'Fachada 14,20 m', 'right:5%;width:min(32vw,480px);top:calc(var(--top-h) + 6%);height:0'); }, 1100);
    }
  }

  var visor = d.querySelector('.visor'), vista = { fotos: [], i: 0 };
  function pintar() {
    var img = visor.querySelector('.visor__stage img');
    img.src = vista.fotos[vista.i]; img.alt = vista.tit + ', foto ' + (vista.i + 1);
    visor.querySelector('.visor__tit small').textContent = dos(vista.i + 1) + ' / ' + dos(vista.fotos.length);
    $$('.visor__tira button', visor).forEach(function (b, j) { b.classList.toggle('is-on', j === vista.i); });
    var un = vista.fotos.length < 2;
    visor.querySelector('.visor__prev').hidden = un; visor.querySelector('.visor__next').hidden = un; visor.querySelector('.visor__tira').hidden = un;
  }
  function abrirVisor(fotos, i, tit) {
    vista = { fotos: fotos, i: i, tit: tit, desde: d.activeElement };
    visor.querySelector('.visor__tit').innerHTML = tit + '<small></small>';
    visor.querySelector('.visor__tira').innerHTML = fotos.map(function (f, j) { return '<button type="button" aria-label="Foto ' + (j + 1) + '"><img src="' + f.replace(/(\.webp)$/, '-sm$1') + '" alt=""></button>'; }).join('');
    $$('.visor__tira button', visor).forEach(function (b, j) { b.addEventListener('click', function () { vista.i = j; pintar(); }); });
    visor.hidden = false; requestAnimationFrame(function () { visor.classList.add('is-on'); });
    d.body.style.overflow = 'hidden'; pintar(); visor.querySelector('.visor__x').focus();
  }
  function cerrarVisor() {
    visor.classList.remove('is-on'); d.body.style.overflow = '';
    setTimeout(function () { visor.hidden = true; }, 400);
    if (vista.desde) vista.desde.focus();
  }
  if (visor) {
    var mover = function (n) { vista.i = (vista.i + n + vista.fotos.length) % vista.fotos.length; pintar(); };
    visor.querySelector('.visor__x').addEventListener('click', cerrarVisor);
    visor.querySelector('.visor__prev').addEventListener('click', function () { mover(-1); });
    visor.querySelector('.visor__next').addEventListener('click', function () { mover(1); });
    d.addEventListener('keydown', function (e) {
      if (visor.hidden) return;
      if (e.key === 'Escape') cerrarVisor();
      if (e.key === 'ArrowLeft') mover(-1);
      if (e.key === 'ArrowRight') mover(1);
    });
    var mos = $$('[data-visor]');
    var grande = function (m) { var im = m.querySelector('img'); return im.dataset.full || im.getAttribute('src'); };
    mos.forEach(function (f, i) {
      f.tabIndex = 0; f.setAttribute('role', 'button'); f.setAttribute('aria-label', 'Ampliar: ' + f.querySelector('img').alt);
      var abrir = function () { abrirVisor(mos.map(grande), i, 'La obra por dentro'); };
      f.addEventListener('click', abrir);
      f.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); abrir(); } });
    });
  }

  var vit = d.querySelector('.vitrina');
  if (vit) {
    var vs = $$('.vitrina__slide', vit), idx = $$('.indice button'), num = vit.querySelector('.vitrina__num'), va = 0, vReloj, arrastre = false;
    function verObra(i) {
      i = (i + vs.length) % vs.length; if (i === va) return;
      var prev = vs[va];
      vs.forEach(function (s) { s.classList.remove('is-out'); });
      prev.classList.remove('is-on'); prev.classList.add('is-out');
      va = i; vs[va].classList.add('is-on');
      idx.forEach(function (b, j) { b.classList.toggle('is-on', j === va); });
      num.textContent = dos(va + 1) + ' / ' + dos(vs.length);
      programar();
    }
    function programar() { clearTimeout(vReloj); if (!quieto) vReloj = setTimeout(function () { verObra(va + 1); }, 7000); }
    function abrirObra(s) { abrirVisor(s.dataset.galeria.split('|'), 0, s.querySelector('.vitrina__nombre').textContent.trim()); }
    $$('[data-paso]', vit).forEach(function (b) { b.addEventListener('click', function (e) { e.stopPropagation(); verObra(va + +b.dataset.paso); }); });
    idx.forEach(function (b, i) { b.addEventListener('click', function () { verObra(i); }); });
    var x0 = null;
    vit.addEventListener('pointerdown', function (e) { x0 = e.clientX; arrastre = false; });
    vit.addEventListener('pointerup', function (e) {
      if (x0 === null) return; var dx = e.clientX - x0;
      if (Math.abs(dx) > 50) { arrastre = true; verObra(va + (dx < 0 ? 1 : -1)); }
      x0 = null;
    });
    vit.addEventListener('click', function (e) {
      if (arrastre || e.target.closest('.vitrina__nav')) return;
      abrirObra(vs[va]);
    });
    if ('IntersectionObserver' in window) new IntersectionObserver(function (es) { es[0].isIntersecting ? programar() : clearTimeout(vReloj); }, { threshold: .4 }).observe(vit);
  }

  var fr = $$('.franja__media > *');
  if (fr.length && !quieto) {
    var pend = false;
    var px = function () {
      pend = false;
      fr.forEach(function (m) {
        var r = m.parentNode.parentNode.getBoundingClientRect(); if (r.bottom < 0 || r.top > innerHeight) return;
        m.style.setProperty('--py', (((r.top + r.height / 2 - innerHeight / 2) / innerHeight) * -8).toFixed(2) + '%');
      });
    };
    addEventListener('scroll', function () { if (!pend) { pend = true; requestAnimationFrame(px); } }, { passive: true }); px();
  }

  var P = function (dd) { return '<path pathLength="1" d="' + dd + '"/>'; };
  var svg = function (cls, vb, inner) { return '<svg class="' + cls + '" viewBox="' + vb + '" aria-hidden="true">' + inner + '</svg>'; };
  var CAPAS = [
    P('M30 440H770') + P('M110 440v22h580v-22') + P('M150 462v26M250 462v26M350 462v26M450 462v26M550 462v26M650 462v26') + '<path class="fino" pathLength="1" d="M60 452h20M720 452h20M40 470h30M730 470h30"/>',
    P('M130 440V240M310 440V150M490 440V150M670 440V150') + P('M120 340H680M120 240H680M300 150H680') + P('M130 340l90-100M310 340l90-100M490 340l90-100') +
      P('M740 440V60M728 440V60M728 60h12') + P('M728 72L740 84L728 96L740 108L728 120L740 132L728 144L740 156') + P('M600 60H790M734 60V30L620 60M734 30L790 60') + P('M640 60v64M632 124h16v10h-16z'),
    P('M130 440V240H310M310 440V150H670V440') + '<path class="fino" pathLength="1" d="M140 260h160M140 280h160M140 300h160M140 320h160M320 170h340M320 190h340M320 360h150M320 380h150M320 400h150M320 420h150"/>' +
      P('M160 370h120v70H160zM160 384h120M160 398h120M160 412h120M160 426h120') + P('M360 190h60v80h-60zM560 190h60v80h-60zM360 300h60v80h-60z') + P('M545 440v-120h70v120M580 320v120'),
    P('M290 150L490 70L690 150') + P('M110 240L220 190H310') + P('M600 100V60h34v66') + '<path class="fino" pathLength="1" d="M330 142L490 78L650 142M150 232l70-34"/>',
    P('M350 270h80M550 270h80M350 280v-6M430 280v-6M550 280v-6M630 280v-6') + P('M340 290h100M352 290v-14M364 290v-14M376 290v-14M388 290v-14M400 290v-14M412 290v-14M424 290v-14') +
      P('M390 190v80M360 230h60M590 190v80M560 230h60M390 300v80') + P('M560 380a6 6 0 1 0 0.1 0') + P('M60 440v-46M60 394c-28 0-34-44-6-54c4-26 40-26 46 0c26 6 22 54-8 54z') +
      P('M760 440v-30M760 410c-20 0-24-30-2-36c4-18 26-16 28 2c16 6 12 34-6 34z') + P('M90 60a26 26 0 1 0 0.1 0M90 18v-10M90 112v10M48 60H38M142 60h10M60 30l-7-7M120 30l7-7') +
      '<path class="fino" pathLength="1" d="M130 478H670M130 472v12M670 472v12M300 132V100M300 104H680M680 98v12"/>'
  ];
  var ROT = ['<text x="560" y="482">Platea H°A° · e=0,25 m</text>', '<text x="150" y="226">Viga 20×40</text>', '<text x="326" y="436">Mampostería 0,20</text>', '<text x="500" y="62">Cubierta 30°</text>', '<text x="365" y="497">14,20 m</text>'];
  $$('.lamina').forEach(function (lam) {
    var g = '<g class="grilla">'; for (var x = 0; x <= 800; x += 40) g += '<line x1="' + x + '" y1="0" x2="' + x + '" y2="500"/>'; for (var y = 0; y <= 500; y += 40) g += '<line x1="0" y1="' + y + '" x2="800" y2="' + y + '"/>'; g += '</g>';
    var inner = g; CAPAS.forEach(function (l, i) { inner += '<g class="l' + i + '">' + l + ROT[i] + '</g>'; });
    lam.insertAdjacentHTML('afterbegin', svg('casa', '0 0 800 505', inner));
    var sec = lam.closest('.arma'), wrap = sec && sec.querySelector('.wrap'), pasos = sec ? $$('.pasos li', sec) : [];
    var grupos = $$('.casa > g:not(.grilla)', lam), pct = lam.querySelector('.lamina__pct');
    var dibujar = function () {
      var p;
      if (innerWidth > 900 && wrap) { var r = wrap.getBoundingClientRect(); p = -r.top / Math.max(1, r.height - innerHeight) * 1.12; }
      else { var ra = lam.getBoundingClientRect(); p = (innerHeight * .9 - ra.top) / (ra.height + innerHeight * .4); }
      if (quieto) p = 1;
      p = Math.max(0, Math.min(1, p));
      grupos.forEach(function (gr, i) {
        var lp = Math.max(0, Math.min(1, p * grupos.length - i)), els = $$('[pathLength]', gr), n = els.length;
        els.forEach(function (e, j) { var ep = Math.max(0, Math.min(1, lp * 1.6 - j / n * .6)); e.style.strokeDasharray = '1'; e.style.strokeDashoffset = (1 - ep).toFixed(3); });
        var tx = gr.querySelector('text'); if (tx) tx.classList.toggle('is-on', lp > .7);
      });
      pasos.forEach(function (li, i) { li.classList.toggle('is-on', p * pasos.length > i + .05); });
      pct.textContent = Math.round(p * 100) + ' %';
    };
    addEventListener('scroll', function () { requestAnimationFrame(dibujar); }, { passive: true }); addEventListener('resize', dibujar); dibujar();
  });

  var ICO = [
    P('M14 58V8M10 58h8M14 8h40M14 8L4 16h10M14 14l8-6M46 8v18M42 26h8v6h-8zM20 58V40h22v18M26 58v-8h10v8'),
    P('M6 10h52v44H6zM6 30h22v24M28 10v12M28 38h30M40 38v16M46 10v14h12') + P('M14 46l6-6'),
    P('M4 46h56M4 46L18 22h28l14 24M18 22l11 24l17-24M18 22v-8M46 22v-8') + P('M10 54h44M10 50v8M54 50v8')];
  $$('.svc').forEach(function (el, i) { el.insertAdjacentHTML('afterbegin', svg('ico traza', '0 0 64 64', ICO[i % 3])); });

  var pie = d.querySelector('.pie__in');
  if (pie) pie.insertAdjacentHTML('beforebegin', svg('skyline traza', '0 0 1200 90',
    P('M0 88H1200') + P('M40 88V48l50-30l50 30v40M70 88V64h20v24') + P('M180 88V30h120v58M180 30l60-24l60 24M200 46h20v16h-20zM260 46h20v16h-20z') +
    P('M340 88V56h60v32M330 58l40-26l40 26') + P('M450 88V20h70v68M470 34h12M490 34h12M470 50h12M490 50h12M470 66h12M490 66h12') +
    P('M560 88V40l70-26l70 26v48M600 88V62h22v26M650 52h26v18h-26z') + P('M740 88V60h90v28M730 62l55-30l55 30') +
    P('M880 88V12M872 88h16M880 12h120M880 12l-18 10h18M970 12v22M964 34h12v8h-12z') + P('M900 88V58h80v30') +
    P('M1040 88V44l60-30l60 30v44M1080 88V64h22v24')));

  $$('.traza [pathLength]').forEach(function (q) { q.style.strokeDasharray = '1'; q.style.strokeDashoffset = quieto ? '0' : '1'; });
  var trazar = function (s) {
    var dur = s.classList.contains('skyline') ? 3.2 : 1.6;
    $$('[pathLength]', s).forEach(function (q, i) { q.style.transition = 'stroke-dashoffset ' + dur + 's cubic-bezier(.22,1,.36,1) ' + (i * .12) + 's'; q.getBoundingClientRect(); q.style.strokeDashoffset = '0'; });
  };
  if ('IntersectionObserver' in window && !quieto) {
    var io2 = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { trazar(e.target); io2.unobserve(e.target); } }); }, { threshold: .25 });
    $$('.traza').forEach(function (s) { io2.observe(s); });
  }

  var nosA = d.querySelector('.nos__a .revela');
  if (nosA && 'IntersectionObserver' in window && innerWidth > 900) {
    var io3 = new IntersectionObserver(function (es) { if (es[0].isIntersecting) { cota(nosA, '8,60 m', 'left:8%;right:8%;top:30px;height:0'); io3.disconnect(); } }, { threshold: .4 });
    io3.observe(nosA);
  }

  var mira = d.querySelector('.mira');
  if (mira && matchMedia('(pointer:fine)').matches && !quieto) {
    root.classList.add('con-mira');
    var mp = mira.querySelector('.mira__p'), aro = mira.querySelector('.mira__aro');
    var tx = -100, ty = -100, cx = -100, cy = -100, corriendo = false;
    var paso = function () {
      cx += (tx - cx) * .22; cy += (ty - cy) * .22;
      mp.style.transform = 'translate(' + cx + 'px,' + cy + 'px)';
      if (Math.abs(tx - cx) > .1 || Math.abs(ty - cy) > .1) requestAnimationFrame(paso); else corriendo = false;
    };
    d.addEventListener('pointermove', function (e) {
      if (e.pointerType !== 'mouse') return;
      tx = e.clientX; ty = e.clientY; mira.classList.add('is-on');
      var t = e.target;
      var ver = t.closest && t.closest('[data-mira]');
      var link = t.closest && t.closest('a,button,summary,label,[role="button"]');
      var campo = t.closest && t.closest('input,textarea,select');
      mira.classList.toggle('is-claro', !!(t.closest && (t.closest('[data-mira-claro]') || t.closest('.top.is-sobre'))) && !(t.closest('.visor')));
      mira.classList.toggle('is-ver', !!ver && !(link && !link.matches('[data-mira]')) );
      mira.classList.toggle('is-link', !!link && !ver);
      mira.classList.toggle('is-campo', !!campo);
      if (ver) aro.textContent = ver.dataset.mira;
      if (!corriendo) { corriendo = true; requestAnimationFrame(paso); }
    }, { passive: true });
    d.addEventListener('pointerleave', function () { mira.classList.remove('is-on'); });
    d.addEventListener('mouseout', function (e) { if (!e.relatedTarget) mira.classList.remove('is-on'); });
  }

  $$('form.form').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      var val = function (n) { var x = f.elements[n]; return x ? String(x.value || '').trim() : ''; }, err = f.querySelector('.form__err');
      if (!val('nombre')) { err.hidden = false; f.elements.nombre.focus(); return; }
      err.hidden = true;
      var msg = 'Hola Constructora RM, soy ' + val('nombre') + '. Quiero consultar por un proyecto.\n\n' +
        'Tipo de obra: ' + val('tipo') + (val('zona') ? '\nZona: ' + val('zona') : '') +
        '\nTerreno: ' + val('terreno') + '\nInicio: ' + val('inicio') + (val('mensaje') ? '\n\n' + val('mensaje') : '');
      window.open('https://wa.me/' + f.dataset.whatsapp + '?text=' + encodeURIComponent(msg), '_blank', 'noopener');
    });
  });

  d.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href^="#"]'); if (!a) return;
    var t = d.getElementById(a.getAttribute('href').slice(1)); if (!t) return;
    e.preventDefault();
    if (d.body.classList.contains('menu-open')) burger.click();
    scrollTo({ top: t.id === 'inicio' ? 0 : t.getBoundingClientRect().top + scrollY - (top ? top.offsetHeight : 0) + 1, behavior: quieto ? 'auto' : 'smooth' });
    history.replaceState(null, '', '#' + t.id);
  });
})();
