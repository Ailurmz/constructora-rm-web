<?php
defined( 'ABSPATH' ) || exit;
$rm = esc_url( trailingslashit( get_template_directory_uri() ) );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="<?php echo esc_url( home_url( '/' ) ); ?>#contenido">Saltar al contenido</a>
<div class="avance" aria-hidden="true"><i></i></div>

<header class="top">
  <a class="top__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>#inicio" aria-label="Constructora RM, inicio"><img src="<?php echo $rm; ?>assets/img/logo-rm.png" alt="Constructora RM" width="866" height="375"></a>
  <nav class="nav" aria-label="Principal">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>#nosotros">Nosotros</a>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>#servicios">Servicios</a>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>#obras">Obras</a>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>#proceso">Proceso</a>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>#backstage">Backstage</a>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>#faq">Preguntas</a>
  </nav>
  <a class="top__tel" href="https://wa.me/5491125591891" target="_blank" rel="noopener">+54 9 11 2559-1891</a>
  <a class="btn btn--rojo btn--sm" href="<?php echo esc_url( home_url( '/' ) ); ?>#contacto">Consultar</a>
  <button class="burger" type="button" aria-label="Abrir menú" aria-expanded="false"><span></span><span></span></button>
</header>

<main id="contenido" class="rm-pagina">
<?php
if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();
		the_title( '<h1>', '</h1>' );
		the_content();
	}
} else {
	echo '<h1>' . esc_html__( 'Página no encontrada', 'constructora-rm' ) . '</h1>';
	echo '<p><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Volver al inicio', 'constructora-rm' ) . '</a></p>';
}
?>
</main>
<footer class="pie" data-mira-claro>
  <div class="wrap">
    <div class="pie__in">
      <a class="pie__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>#inicio" aria-label="Volver al inicio"><img src="<?php echo $rm; ?>assets/img/logo-rm.png" alt="Constructora RM" loading="lazy" width="866" height="375"></a>
      <p class="pie__desc">Integramos arquitectura, cálculo estructural y ejecución de obras para desarrollar proyectos sólidos, funcionales y duraderos.</p>
      <div class="pie__links">
        <a href="https://wa.me/5491125591891" target="_blank" rel="noopener">WhatsApp +54 9 11 2559-1891</a>
        <a href="https://wa.me/5491140585229" target="_blank" rel="noopener">WhatsApp +54 9 11 4058-5229</a>
        <a href="https://www.instagram.com/construcciones.rm_/" target="_blank" rel="noopener">Instagram</a>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>#obras">Obras</a>
      </div>
      <p class="pie__claim">Construimos ideas. Creamos espacios. <em>Generamos confianza.</em></p>
      <p class="pie__legal"><span>© 2026 Constructora RM · Buenos Aires</span><span>Web: <a href="https://altoagencia.com" target="_blank" rel="noopener">ALTO</a></span></p>
    </div>
  </div>
</footer>

<a class="wa" href="https://wa.me/5491125591891?text=Hola%20Constructora%20RM%2C%20quiero%20consultar%20por%20un%20proyecto." target="_blank" rel="noopener" aria-label="Escribinos por WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2.2a9.7 9.7 0 0 0-8.4 14.6L2.3 21.7l5-1.3A9.7 9.7 0 1 0 12 2.2Zm0 17.7a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 19.9Zm4.4-6c-.2-.1-1.4-.7-1.7-.8-.2-.1-.4-.1-.5.1l-.8.9c-.1.2-.3.2-.5.1a6.6 6.6 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.6.3 2.7 2.7 0 0 0-.9 2c0 1.2.9 2.3 1 2.5.1.1 1.7 2.7 4.2 3.8 1.6.7 2.2.7 3 .6.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.5-.5Z"/></svg></a>

<?php wp_footer(); ?>
</body>
</html>
