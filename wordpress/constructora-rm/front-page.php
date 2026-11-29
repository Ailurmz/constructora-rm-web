<?php
defined( 'ABSPATH' ) || exit;
$rm = esc_url( trailingslashit( get_template_directory_uri() ) );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Constructora RM integra arquitectura, cálculo estructural y ejecución de obras en Buenos Aires, con más de 25 años de oficio. Un solo equipo responsable desde el terreno hasta la entrega de llaves.">
<meta name="theme-color" content="#ffffff">
<link rel="preload" href="<?php echo $rm; ?>assets/fonts/crimson-pro.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?php echo $rm; ?>assets/fonts/uncut-400.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?php echo $rm; ?>assets/media/f/rm-15.webp" as="image">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#contenido">Saltar al contenido</a>
<div class="avance" aria-hidden="true"><i></i></div>

<header class="top is-sobre">
  <a class="top__logo" href="#inicio" aria-label="Constructora RM, inicio"><img src="<?php echo $rm; ?>assets/img/logo-rm.png" alt="Constructora RM" width="866" height="375"></a>
  <nav class="nav" aria-label="Principal">
    <a href="#nosotros">Nosotros</a>
    <a href="#servicios">Servicios</a>
    <a href="#obras">Obras</a>
    <a href="#proceso">Proceso</a>
    <a href="#backstage">Backstage</a>
    <a href="#faq">Preguntas</a>
  </nav>
  <a class="top__tel" href="https://wa.me/5491125591891" target="_blank" rel="noopener">+54 9 11 2559-1891</a>
  <a class="btn btn--rojo btn--sm" href="#contacto">Consultar</a>
  <button class="burger" type="button" aria-label="Abrir menú" aria-expanded="false"><span></span><span></span></button>
</header>

<main id="contenido">

<section id="inicio" class="hero" aria-label="Portada" data-mira-claro>
  <div class="hero__frame">
    <div class="hero__slide is-on" data-etapa="Tu casa" data-sub="Residencia clásica">
      <video muted loop playsinline autoplay preload="auto" poster="<?php echo $rm; ?>assets/media/v/hero-casa.webp" data-src="<?php echo $rm; ?>assets/media/v/hero-casa.mp4" aria-label="Vivienda clásica terminada por Constructora RM al atardecer"></video>
    </div>
    <div class="hero__slide" data-etapa="El proyecto" data-sub="Arquitectura y cálculo">
      <video muted loop playsinline preload="none" poster="<?php echo $rm; ?>assets/media/v/amb-planos.webp" data-src="<?php echo $rm; ?>assets/media/v/amb-planos.mp4"></video>
    </div>
    <div class="hero__slide" data-etapa="La obra" data-sub="Estructura de hormigón armado">
      <video muted loop playsinline preload="none" poster="<?php echo $rm; ?>assets/media/v/hero-obra.webp" data-src="<?php echo $rm; ?>assets/media/v/hero-obra.mp4" aria-label="Losa armada lista para hormigonar"></video>
    </div>
    <span class="hero__luz" aria-hidden="true"></span>
    <div class="hero__in">
      <div class="hero__txt">
        <p class="rot"><b>34°S</b> Constructora · Buenos Aires · +25 años de oficio</p>
        <h1 class="hero-title">Construimos <em>confianza</em></h1>
        <p class="hero__lead">Del terreno a la llave: arquitectura, cálculo estructural y ejecución de obras con un solo equipo responsable.</p>
        <div class="hero__cta">
          <a class="btn btn--rojo" href="#contacto">Consultá tu proyecto <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M1 8h13M9 3l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3"/></svg></a>
          <a class="btn btn--claro" href="#obras">Ver obras</a>
        </div>
      </div>
      <div class="hero__meta" aria-live="polite">
        <p class="hero__etapa">Tu casa<small>Residencia clásica</small></p>
        <div class="hero__dots" role="tablist" aria-label="Etapas"></div>
        <p class="dato dato--claro hero__count">01 / 03</p>
      </div>
    </div>
  </div>
</section>

<section id="nosotros" class="sec nos">
  <div class="wrap">
    <div class="nos__grid">
      <figure class="nos__a">
        <div class="revela"><img src="<?php echo $rm; ?>assets/media/f/rm-02-md.webp" alt="Aníbal Ramírez revisando los planos frente a una vivienda terminada" loading="lazy" class="foco-alto"></div>
        <figcaption class="pie-foto"><span class="dato">Aníbal Ramírez · En obra</span><span class="dato">+25 años</span></figcaption>
      </figure>
      <div class="nos__txt">
        <p class="rot sube"><b>01</b> Quién está detrás</p>
        <h2 class="nos__title">Soy Aníbal Ramírez. <em>Familia y asociados.</em></h2>
        <p class="dicho nos__dicho">Trabajo en la construcción hace más de 25 años. Empecé como contratista por mi cuenta, obra por obra, con un compromiso: <em>cumplir lo que prometo.</em></p>
        <p class="lead sube">Hoy estoy consolidando Constructora RM junto a mi familia y un grupo de asociados de confianza. Armamos un equipo de arquitectura, cálculo estructural y obra para acompañarte desde el terreno hasta la entrega de llaves, con alguien que responde en cada etapa.</p>
        <p class="lead sube">Cada obra la sigo de cerca. Para nosotros no es un trabajo más: es la casa de una familia que nos eligió.</p>
        <blockquote class="nos__quote sube">Construimos espacios, pero sobre todo construimos relaciones basadas en la confianza.<span class="nos__firma">Aníbal Ramírez</span></blockquote>
        <div class="nos__cta sube">
          <a class="btn btn--rojo" href="https://wa.me/5491125591891?text=Hola%20An%C3%ADbal%2C%20quiero%20consultar%20por%20una%20obra." target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2.2a9.7 9.7 0 0 0-8.4 14.6L2.3 21.7l5-1.3A9.7 9.7 0 1 0 12 2.2Zm0 17.7a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 19.9Zm4.4-6c-.2-.1-1.4-.7-1.7-.8-.2-.1-.4-.1-.5.1l-.8.9c-.1.2-.3.2-.5.1a6.6 6.6 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.6.3 2.7 2.7 0 0 0-.9 2c0 1.2.9 2.3 1 2.5.1.1 1.7 2.7 4.2 3.8 1.6.7 2.2.7 3 .6.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.5-.5Z"/></svg> Escribile a Aníbal por WhatsApp</a>
          <a class="link" href="#obras">Ver sus obras</a>
        </div>
      </div>
      <figure class="nos__b">
        <div class="revela"><img src="<?php echo $rm; ?>assets/media/f/rm-101-md.webp" alt="Fachada de una vivienda clásica terminada" loading="lazy"></div>
        <figcaption class="pie-foto"><span class="dato">Residencia Clásica · Entrega</span></figcaption>
      </figure>
    </div>
    <div class="cifras">
      <div class="cifra sube"><p class="cifra__n" data-cuenta>+25</p><p class="chico">años de oficio en la construcción</p></div>
      <div class="cifra sube"><p class="cifra__n" data-cuenta>3</p><p class="chico">disciplinas integradas: arquitectura, cálculo y obra</p></div>
      <div class="cifra sube"><p class="cifra__n" data-cuenta>1</p><p class="chico">equipo de familia y asociados, responsable de principio a fin</p></div>
    </div>
  </div>
</section>

<section id="servicios" class="sec servicios">
  <div class="wrap">
    <div class="svc-head">
      <p class="rot sube"><b>02</b> Servicios</p>
      <h2 class="title">Todo lo que tu obra necesita, <em>en un mismo lugar.</em></h2>
      <p class="lead sube">Integramos arquitectura, cálculo estructural y ejecución para que tu proyecto avance sin intermediarios.</p>
    </div>
    <div class="svc-grid">
      <article class="svc sube">
        <h3>Contratista general</h3>
        <p>Ejecutamos obras con gestión integral, coordinando cada etapa para garantizar calidad, plazos y una ejecución eficiente.</p>
        <ul><li>Dirección y gestión de obra</li><li>Coordinación de gremios</li><li>Control de costos y plazos</li></ul>
      </article>
      <article class="svc sube">
        <h3>Arquitectura</h3>
        <p>Diseñamos espacios funcionales y estéticos, con soluciones adaptadas a las necesidades de cada cliente.</p>
        <ul><li>Anteproyecto y proyecto</li><li>Documentación técnica</li><li>Trámites y planos municipales</li></ul>
      </article>
      <article class="svc sube">
        <h3>Cálculo estructural</h3>
        <p>Diseño y dimensionamiento de estructuras seguras y eficientes para cada proyecto.</p>
        <ul><li>Hormigón armado y metálicas</li><li>Memorias de cálculo</li><li>Verificación en obra</li></ul>
      </article>
    </div>
    <div class="remodela">
      <figure class="revela"><img src="<?php echo $rm; ?>assets/media/f/rm-20-md.webp" alt="Cambio de cubierta en una casa de ladrillo" loading="lazy"></figure>
      <div>
        <p class="rot sube"><b>+</b> Ampliaciones y remodelaciones</p>
        <p class="dicho sube">También renovamos lo que ya existe: techos, ampliaciones y reformas integrales, <em>con la misma exigencia de obra nueva.</em></p>
        <a class="link sube" href="#contacto">Consultar por una remodelación</a>
      </div>
    </div>
  </div>
</section>

<section id="obras" class="sec obras">
  <div class="wrap">
    <div class="obras__head">
      <p class="rot sube"><b>03</b> Obras</p>
      <h2 class="title">Obras que <em>trascienden</em> el tiempo.</h2>
      <p class="chico sube">Viviendas unifamiliares en barrios de zona norte, oeste y sur. Tocá una obra para ver su galería.</p>
    </div>
  </div>
  <div class="vitrina" aria-roledescription="carrusel" aria-label="Obras destacadas" data-mira-claro>
    <div class="vitrina__slide is-on" data-mira="Ver obra" data-galeria="<?php echo $rm; ?>assets/media/f/rm-15.webp|<?php echo $rm; ?>assets/media/f/rm-101.webp|<?php echo $rm; ?>assets/media/f/rm-102.webp">
      <img src="<?php echo $rm; ?>assets/media/f/rm-15.webp" alt="Residencia clásica terminada" loading="lazy">
      <div class="vitrina__info"><p class="vitrina__tipo">Vivienda unifamiliar · Llave en mano</p><h3 class="vitrina__nombre">Residencia Clásica</h3><button class="btn btn--claro btn--sm" type="button" data-abrir>Ver obra</button></div>
    </div>
    <div class="vitrina__slide" data-mira="Ver obra" data-galeria="<?php echo $rm; ?>assets/media/f/rm-12.webp">
      <img src="<?php echo $rm; ?>assets/media/f/rm-12.webp" alt="Residencia con techo de pizarra, contrafrente terminado" loading="lazy" class="foco-alto">
      <div class="vitrina__info"><p class="vitrina__tipo">Vivienda unifamiliar · Techo de pizarra</p><h3 class="vitrina__nombre">Residencia Mansarda <span>· Entrega</span></h3><button class="btn btn--claro btn--sm" type="button" data-abrir>Ver obra</button></div>
    </div>
    <div class="vitrina__slide" data-mira="Ver obra" data-galeria="<?php echo $rm; ?>assets/media/f/rm-02.webp">
      <img src="<?php echo $rm; ?>assets/media/f/rm-02.webp" alt="Residencia con fachada de piedra" loading="lazy" class="foco-alto">
      <div class="vitrina__info"><p class="vitrina__tipo">Vivienda unifamiliar · Fachada en piedra</p><h3 class="vitrina__nombre">Residencia de Piedra <span>· Entrega</span></h3><button class="btn btn--claro btn--sm" type="button" data-abrir>Ver obra</button></div>
    </div>
    <div class="vitrina__slide" data-mira="Ver avance" data-galeria="<?php echo $rm; ?>assets/media/f/rm-01.webp|<?php echo $rm; ?>assets/media/f/rm-06.webp">
      <img src="<?php echo $rm; ?>assets/media/f/rm-01.webp" alt="Casa de una planta en obra fina" loading="lazy">
      <div class="vitrina__info"><p class="vitrina__tipo">Vivienda en una planta · Obra fina</p><h3 class="vitrina__nombre">Casa Horizontal <span>· En curso</span></h3><button class="btn btn--claro btn--sm" type="button" data-abrir>Ver avance</button></div>
    </div>
    <div class="vitrina__slide" data-mira="Ver avance" data-galeria="<?php echo $rm; ?>assets/media/f/rm-16.webp|<?php echo $rm; ?>assets/media/f/rm-09.webp|<?php echo $rm; ?>assets/media/f/rm-13.webp|<?php echo $rm; ?>assets/media/f/rm-07.webp|<?php echo $rm; ?>assets/media/f/rm-11.webp|<?php echo $rm; ?>assets/media/f/rm-03.webp|<?php echo $rm; ?>assets/media/f/rm-17.webp|<?php echo $rm; ?>assets/media/f/rm-08.webp">
      <img src="<?php echo $rm; ?>assets/media/f/rm-09.webp" alt="Losa armada lista para hormigonar" loading="lazy">
      <div class="vitrina__info"><p class="vitrina__tipo">Estructura de hormigón armado</p><h3 class="vitrina__nombre">Obra en Estructura <span>· En curso</span></h3><button class="btn btn--claro btn--sm" type="button" data-abrir>Ver avance</button></div>
    </div>
    <p class="vitrina__num">01 / 05</p>
    <div class="vitrina__nav">
      <button type="button" data-paso="-1" aria-label="Obra anterior"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M15 8H2M7 3L2 8l5 5" fill="none" stroke="currentColor" stroke-width="1.3"/></svg></button>
      <button type="button" data-paso="1" aria-label="Obra siguiente"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M1 8h13M9 3l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3"/></svg></button>
    </div>
  </div>
  <div class="indice">
    <button type="button" class="is-on"><b>Residencia Clásica</b><small>Llave en mano</small></button>
    <button type="button"><b>Residencia Mansarda</b><small>Techo de pizarra</small></button>
    <button type="button"><b>Residencia de Piedra</b><small>Fachada en piedra</small></button>
    <button type="button"><b>Casa Horizontal</b><small>Obra fina en curso</small></button>
    <button type="button"><b>Obra en Estructura</b><small>Hormigón armado</small></button>
  </div>
</section>

<section class="franja" aria-label="Del plano a la obra" data-mira-claro>
  <div class="franja__media"><video muted loop playsinline preload="none" poster="<?php echo $rm; ?>assets/media/v/amb-dibujo.webp" data-src="<?php echo $rm; ?>assets/media/v/amb-dibujo.mp4"></video></div>
  <p class="franja__txt sube">Cada casa empieza con una línea en un plano y termina con <em>una familia adentro.</em></p>
  <p class="franja__dato">Proyecto · Esc. 1:50</p>
</section>

<section id="proceso" class="sec">
  <div class="wrap">
    <div class="proc-head">
      <p class="rot sube"><b>04</b> Proceso</p>
      <h2 class="title">De los cimientos <em>a la llave.</em></h2>
      <p class="lead sube">Cuatro etapas claras, con un responsable en cada una y avances que vas viendo semana a semana.</p>
    </div>
    <div class="timeline">
      <div class="etapa">
        <div class="etapa__media"><video muted loop playsinline preload="none" poster="<?php echo $rm; ?>assets/media/v/amb-maqueta.webp" data-src="<?php echo $rm; ?>assets/media/v/amb-maqueta.mp4"></video></div>
        <span class="dato">01</span><h3>Proyecto</h3><p>Escuchamos tu idea, relevamos el terreno y diseñamos la propuesta con presupuesto.</p>
      </div>
      <div class="etapa">
        <div class="etapa__media"><img src="<?php echo $rm; ?>assets/media/f/rm-08-sm.webp" alt="Armadura de viga sobre la losa" loading="lazy"></div>
        <span class="dato">02</span><h3>Cálculo</h3><p>Definimos la estructura y la documentación técnica para construir seguro.</p>
      </div>
      <div class="etapa">
        <div class="etapa__media"><img src="<?php echo $rm; ?>assets/media/f/rm-10-md.webp" alt="Equipo hormigonando la escalera" loading="lazy"></div>
        <span class="dato">03</span><h3>Ejecución</h3><p>Construimos con materiales de primera línea y control de calidad en cada etapa.</p>
      </div>
      <div class="etapa">
        <div class="etapa__media"><img src="<?php echo $rm; ?>assets/media/f/rm-12-sm.webp" alt="Vivienda terminada lista para entregar" loading="lazy"></div>
        <span class="dato">04</span><h3>Entrega</h3><p>Revisamos cada detalle con vos y te entregamos la llave en el plazo acordado.</p>
      </div>
    </div>
  </div>
</section>

<section id="construccion" class="sec arma">
  <div class="wrap">
    <div class="arma__in">
      <div class="arma__txt">
        <p class="rot"><b>05</b> Así se levanta</p>
        <h2 class="title">Así se levanta <em>una casa RM.</em></h2>
        <p class="chico">Bajá despacio: cada etapa se dibuja como en el plano, con el mismo orden y control que aplicamos en obra.</p>
        <ol class="pasos">
          <li><b>01</b> Cimientos y platea</li>
          <li><b>02</b> Estructura de hormigón</li>
          <li><b>03</b> Muros y aberturas</li>
          <li><b>04</b> Techos y cubiertas</li>
          <li><b>05</b> Terminaciones y entrega</li>
        </ol>
      </div>
      <div class="lamina">
        <div class="lamina__pie"><span>Plano de obra · Vivienda unifamiliar · Esc. 1:100</span><span class="lamina__pct">0 %</span></div>
      </div>
    </div>
  </div>
</section>

<section class="sec sec--zonas" aria-label="Zonas de trabajo">
  <div class="zonas" data-mira-claro>
    <div class="zona">
      <video muted loop playsinline preload="none" poster="<?php echo $rm; ?>assets/media/v/amb-ciudad.webp" data-src="<?php echo $rm; ?>assets/media/v/amb-ciudad.mp4"></video>
      <div class="zona__txt"><p class="dato dato--claro">34°36′S · 58°22′O</p><h3>Ciudad de Buenos Aires</h3><p>Viviendas, ampliaciones y obras entre medianeras.</p></div>
    </div>
    <div class="zona">
      <img src="<?php echo $rm; ?>assets/media/f/rm-102-md.webp" alt="Vivienda terminada en el Gran Buenos Aires" loading="lazy">
      <div class="zona__txt"><p class="dato dato--claro">Norte · Oeste · Sur</p><h3>Gran Buenos Aires</h3><p>Casas en barrios cerrados, chacras y lotes abiertos.</p></div>
    </div>
  </div>
  <div class="wrap zonas__pie"><p class="dicho sube">Del lote vacío a la ciudad: <em>trabajamos donde está tu terreno.</em></p></div>
</section>

<section id="backstage" class="sec">
  <div class="wrap">
    <div class="bs-head">
      <p class="rot sube"><b>06</b> Backstage</p>
      <h2 class="title">La obra <em>por dentro.</em></h2>
      <p class="chico sube">Planificamos la logística, supervisamos al equipo y controlamos cada etapa. Te mostramos el avance real, sin filtros.</p>
    </div>
    <div class="mosaico">
      <figure class="mo1 revela" data-visor data-mira="Ampliar"><img src="<?php echo $rm; ?>assets/media/f/rm-10-md.webp" data-full="<?php echo $rm; ?>assets/media/f/rm-10.webp" alt="Equipo hormigonando la escalera y la losa" loading="lazy"><figcaption>Hormigonado de escalera</figcaption></figure>
      <figure class="mo2 revela" data-visor data-mira="Ampliar"><img src="<?php echo $rm; ?>assets/media/f/rm-17-md.webp" data-full="<?php echo $rm; ?>assets/media/f/rm-17.webp" alt="Operario atando el hierro de la losa" loading="lazy"><figcaption>Armadura de losa</figcaption></figure>
      <figure class="mo3 revela" data-visor data-mira="Ampliar"><img src="<?php echo $rm; ?>assets/media/f/rm-05-md.webp" data-full="<?php echo $rm; ?>assets/media/f/rm-05.webp" alt="Apuntalamiento de madera bajo la losa" loading="lazy"><figcaption>Apuntalamiento</figcaption></figure>
      <figure class="mo4 revela" data-visor data-mira="Ampliar"><img src="<?php echo $rm; ?>assets/media/f/rm-13-md.webp" data-full="<?php echo $rm; ?>assets/media/f/rm-13.webp" alt="Equipo atando la armadura de la losa" loading="lazy"><figcaption>Armadura de losa</figcaption></figure>
      <figure class="mo5 revela" data-visor data-mira="Ampliar"><img src="<?php echo $rm; ?>assets/media/f/rm-04-md.webp" data-full="<?php echo $rm; ?>assets/media/f/rm-04.webp" alt="Equipo armando el encofrado" loading="lazy"><figcaption>Encofrado</figcaption></figure>
      <figure class="mo6 revela" data-visor data-mira="Ampliar"><img src="<?php echo $rm; ?>assets/media/f/rm-11-md.webp" data-full="<?php echo $rm; ?>assets/media/f/rm-11.webp" alt="Losa encofrada con fenólicos" loading="lazy"><figcaption>Encofrado de losa</figcaption></figure>
      <figure class="mo7 revela" data-visor data-mira="Ampliar"><img src="<?php echo $rm; ?>assets/media/f/rm-16-md.webp" data-full="<?php echo $rm; ?>assets/media/f/rm-16.webp" alt="Equipo completo sobre la losa armada" loading="lazy"><figcaption>Equipo propio</figcaption></figure>
      <figure class="mo8 revela" data-visor data-mira="Ampliar"><img src="<?php echo $rm; ?>assets/media/f/rm-18-md.webp" data-full="<?php echo $rm; ?>assets/media/f/rm-18.webp" alt="Operarios sobre el encofrado de la losa" loading="lazy"><figcaption>Fenólicos</figcaption></figure>
      <figure class="mo9 revela" data-visor data-mira="Ampliar"><img src="<?php echo $rm; ?>assets/media/f/rm-07-md.webp" data-full="<?php echo $rm; ?>assets/media/f/rm-07.webp" alt="Borde de losa armada listo para hormigonar" loading="lazy"><figcaption>Losa lista para hormigonar</figcaption></figure>
      <div class="mo10"><a href="https://www.instagram.com/construcciones.rm_/" target="_blank" rel="noopener">@construcciones.rm_ <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8" fill="none" stroke="currentColor" stroke-width="1.3"/></svg></a></div>
    </div>
  </div>
</section>

<section id="testimonios" class="sec sec--pegada">
  <div class="wrap">
    <div class="voces-head">
      <p class="rot sube"><b>07</b> Clientes</p>
      <h2 class="title">La confianza se construye <em>obra a obra.</em></h2>
    </div>
    <div class="testis">
      <figure class="testi sube"><blockquote class="testi__txt">Cumplieron cada plazo y nos mostraron el avance todas las semanas. Entramos a vivir en la fecha que nos prometieron.</blockquote><figcaption class="testi__who">Familia de Pilar · Vivienda unifamiliar</figcaption></figure>
      <figure class="testi sube"><blockquote class="testi__txt">Un solo equipo para el proyecto, el cálculo y la obra. Eso nos ahorró meses de idas y vueltas entre profesionales.</blockquote><figcaption class="testi__who">Cliente particular · Residencia en Nordelta</figcaption></figure>
      <figure class="testi sube"><blockquote class="testi__txt">La terminación es impecable. Se nota el cuidado en cada detalle, desde los cimientos hasta la última moldura.</blockquote><figcaption class="testi__who">Propietario · Casa estilo clásico francés</figcaption></figure>
    </div>
    <div class="valores sube"><span>Calidad</span><span>Compromiso</span><span>Experiencia</span><span>Confianza</span></div>
  </div>
</section>

<section id="faq" class="sec faq-sec">
  <div class="wrap">
    <div class="faq">
      <div class="faq__txt">
        <p class="rot sube"><b>08</b> Preguntas</p>
        <h2 class="title">Antes de empezar <em>tu obra.</em></h2>
        <p class="chico sube">Las dudas que más nos consultan. Si la tuya no está, escribinos y te respondemos en el día.</p>
        <div class="sube"><a class="btn btn--linea" href="#contacto">Hacer una consulta</a></div>
      </div>
      <div class="faq__list sube">
        <details><summary>¿Cuánto cuesta construir por metro cuadrado?</summary><p>Depende del tipo de obra, las terminaciones y la zona. Después de una primera reunión y la visita al terreno te entregamos un presupuesto detallado por etapas, sin costos ocultos.</p></details>
        <details><summary>¿Cuánto tarda una obra?</summary><p>Una vivienda unifamiliar suele llevar entre 10 y 14 meses desde el inicio de obra. Antes de empezar acordamos un cronograma con fechas para cada etapa.</p></details>
        <details><summary>¿Se encargan de los planos y permisos municipales?</summary><p>Sí. Nuestro equipo de arquitectura prepara la documentación técnica y gestiona los trámites y planos municipales necesarios para construir.</p></details>
        <details><summary>¿Puedo ver cómo avanza mi obra?</summary><p>Sí. Te enviamos avances con fotos y visitamos la obra juntos en cada etapa clave, para que sepas siempre en qué punto está.</p></details>
        <details><summary>¿En qué zonas trabajan?</summary><p>Trabajamos en Ciudad de Buenos Aires, zona norte, oeste y sur del Gran Buenos Aires. Consultanos por otras localidades.</p></details>
      </div>
    </div>
  </div>
</section>

<section class="franja" aria-label="Tu próxima obra" data-mira-claro>
  <div class="franja__media"><video muted loop playsinline preload="none" poster="<?php echo $rm; ?>assets/media/v/amb-cielo.webp" data-src="<?php echo $rm; ?>assets/media/v/amb-cielo.mp4"></video></div>
  <p class="franja__txt sube">Tu próxima obra empieza <em>con una charla.</em></p>
  <p class="franja__dato">Cota +0,00 · Inicio de obra</p>
</section>

<section id="contacto" class="sec">
  <div class="wrap">
    <div class="ct">
      <div class="ct__txt">
        <p class="rot sube"><b>09</b> Contacto</p>
        <h2 class="title">Contanos <em>tu proyecto.</em></h2>
        <p class="chico sube">Completá el formulario y se abre WhatsApp con tu consulta lista para enviar. Te respondemos en menos de 24 horas con los próximos pasos.</p>
        <ul class="directo sube">
          <li><a href="https://wa.me/5491125591891" target="_blank" rel="noopener"><span>WhatsApp</span><span>+54 9 11 2559-1891</span></a></li>
          <li><a href="https://wa.me/5491140585229" target="_blank" rel="noopener"><span>WhatsApp · Staff</span><span>+54 9 11 4058-5229</span></a></li>
          <li><a href="https://www.instagram.com/construcciones.rm_/" target="_blank" rel="noopener"><span>Instagram</span><span>@construcciones.rm_</span></a></li>
          <li><span><span>Zona</span><span>CABA y Gran Buenos Aires</span></span></li>
        </ul>
      </div>
      <form class="form sube" data-whatsapp="5491125591891" novalidate>
        <div class="form__row">
          <div class="campo"><label for="f-nombre">Nombre</label><input id="f-nombre" name="nombre" autocomplete="name" required></div>
          <div class="campo"><label for="f-zona">Zona del terreno</label><input id="f-zona" name="zona" placeholder="Pilar, Nordelta, CABA…"></div>
        </div>
        <fieldset class="campo campo--grupo">
          <legend>Tipo de obra</legend>
          <div class="chips">
            <label><input type="radio" name="tipo" value="Vivienda" checked><span>Vivienda</span></label>
            <label><input type="radio" name="tipo" value="Edificio"><span>Edificio</span></label>
            <label><input type="radio" name="tipo" value="Obra institucional"><span>Institucional</span></label>
            <label><input type="radio" name="tipo" value="Ampliación o remodelación"><span>Ampliación o remodelación</span></label>
            <label><input type="radio" name="tipo" value="Solo arquitectura o cálculo"><span>Solo arquitectura o cálculo</span></label>
          </div>
        </fieldset>
        <div class="form__row">
          <div class="campo"><label for="f-terreno">¿Tenés terreno?</label><select id="f-terreno" name="terreno"><option>Sí</option><option>Estoy buscando</option><option>Ya tengo una construcción</option></select></div>
          <div class="campo"><label for="f-inicio">¿Cuándo querés empezar?</label><select id="f-inicio" name="inicio"><option>Lo antes posible</option><option>En los próximos 6 meses</option><option>Más adelante</option></select></div>
        </div>
        <div class="campo"><label for="f-msj">Contanos tu proyecto</label><textarea id="f-msj" name="mensaje" rows="3" placeholder="Metros, cantidad de plantas, lo que tengas en mente…"></textarea></div>
        <p class="form__err" hidden>Completá tu nombre para poder responderte.</p>
        <button class="btn btn--rojo" type="submit">Enviar consulta por WhatsApp <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M1 8h13M9 3l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3"/></svg></button>
        <p class="form__nota">Se abre WhatsApp con tu mensaje armado. No guardamos tus datos.</p>
      </form>
    </div>
  </div>
</section>

</main>

<footer class="pie" data-mira-claro>
  <div class="wrap">
    <div class="pie__in">
      <a class="pie__logo" href="#inicio" aria-label="Volver al inicio"><img src="<?php echo $rm; ?>assets/img/logo-rm.png" alt="Constructora RM" loading="lazy" width="866" height="375"></a>
      <p class="pie__desc">Integramos arquitectura, cálculo estructural y ejecución de obras para desarrollar proyectos sólidos, funcionales y duraderos.</p>
      <div class="pie__links">
        <a href="https://wa.me/5491125591891" target="_blank" rel="noopener">WhatsApp +54 9 11 2559-1891</a>
        <a href="https://wa.me/5491140585229" target="_blank" rel="noopener">WhatsApp +54 9 11 4058-5229</a>
        <a href="https://www.instagram.com/construcciones.rm_/" target="_blank" rel="noopener">Instagram</a>
        <a href="#obras">Obras</a>
      </div>
      <p class="pie__claim">Construimos ideas. Creamos espacios. <em>Generamos confianza.</em></p>
      <p class="pie__legal"><span>© 2026 Constructora RM · Buenos Aires</span><span>Web: <a href="https://altoagencia.com" target="_blank" rel="noopener">ALTO</a></span></p>
    </div>
  </div>
</footer>

<a class="wa" href="https://wa.me/5491125591891?text=Hola%20Constructora%20RM%2C%20quiero%20consultar%20por%20un%20proyecto." target="_blank" rel="noopener" aria-label="Escribinos por WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2.2a9.7 9.7 0 0 0-8.4 14.6L2.3 21.7l5-1.3A9.7 9.7 0 1 0 12 2.2Zm0 17.7a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 19.9Zm4.4-6c-.2-.1-1.4-.7-1.7-.8-.2-.1-.4-.1-.5.1l-.8.9c-.1.2-.3.2-.5.1a6.6 6.6 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.6.3 2.7 2.7 0 0 0-.9 2c0 1.2.9 2.3 1 2.5.1.1 1.7 2.7 4.2 3.8 1.6.7 2.2.7 3 .6.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.5-.5Z"/></svg></a>

<div class="visor" role="dialog" aria-modal="true" aria-label="Galería" hidden>
  <div class="visor__top"><p class="visor__tit"></p><button class="visor__x" type="button" aria-label="Cerrar galería"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M2 2l12 12M14 2L2 14" fill="none" stroke="currentColor" stroke-width="1.3"/></svg></button></div>
  <div class="visor__stage">
    <button class="visor__prev" type="button" aria-label="Foto anterior"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M15 8H2M7 3L2 8l5 5" fill="none" stroke="currentColor" stroke-width="1.3"/></svg></button>
    <img alt="">
    <button class="visor__next" type="button" aria-label="Foto siguiente"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M1 8h13M9 3l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3"/></svg></button>
  </div>
  <div class="visor__tira"></div>
</div>

<div class="mira" aria-hidden="true"><div class="mira__p"><span class="mira__cruz"></span><span class="mira__punto"></span><span class="mira__aro">Ver obra</span></div></div>

<?php wp_footer(); ?>
</body>
</html>
