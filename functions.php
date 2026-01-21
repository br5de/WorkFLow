<?php
if (!defined('ABSPATH')) exit;

/**
 * Workflow Hub - functions.php (Corregido y en Español)
 */

function workflowhub_setup() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', array(
    'search-form',
    'comment-form',
    'comment-list',
    'gallery',
    'caption',
    'style',
    'script',
  ));

  register_nav_menus(array(
    'primary' => __('Menú Principal', 'workflow-hub'),
    'footer'  => __('Menú Footer', 'workflow-hub'),
  ));
}
add_action('after_setup_theme', 'workflowhub_setup');

function workflowhub_assets() {
  wp_enqueue_style('workflowhub-style', get_stylesheet_uri(), array(), '1.0.1');
}
add_action('wp_enqueue_scripts', 'workflowhub_assets');

/**
 * Shortcode: Nota de Afiliados
 * Uso: [affiliate_note]
 */
function workflowhub_affiliate_note_shortcode() {
  $text = 'Nota de transparencia: Algunos enlaces en esta página son enlaces de afiliados. Si compras a través de ellos, podemos recibir una pequeña comisión sin costo extra para ti.';
  return '<div class="affiliate-note">' . esc_html($text) . '</div>';
}
add_shortcode('affiliate_note', 'workflowhub_affiliate_note_shortcode');

/**
 * Tiempo de lectura estimado (Usado en grids y singles)
 */
function estimated_reading_time($content) {
  $words = str_word_count(wp_strip_all_tags($content));
  $minutes = max(1, ceil($words / 220));
  return $minutes . ' min lectura'; // Traducido al español
}

/**
 * Descripciones de Categoría por defecto
 */
function category_description_fallback($name) {
  $map = array(
    'Hardware'      => 'Teclados, ratones, monitores y equipamiento ergonómico.',
    'Software & AI' => 'Apps de productividad, herramientas IA y soluciones digitales.',
    'Software e IA' => 'Apps de productividad, herramientas IA y soluciones digitales.', // Por si usas el nombre en español
    'Guides'        => 'Tutoriales paso a paso y guías prácticas.',
    'Guías'         => 'Tutoriales paso a paso y guías prácticas.',
    'Comparisons'   => 'Comparativas a fondo de productos y servicios.',
  );
  return isset($map[$name]) ? $map[$name] : 'Explora artículos en esta categoría.';
}

/**
 * Scripts para animaciones (GSAP)
 */
function workflowhub_stack_cards_scripts() {
  if (!is_front_page()) return;

  wp_enqueue_script(
    'gsap',
    'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
    array(),
    '3.12.5',
    true
  );

  wp_enqueue_script(
    'gsap-scrolltrigger',
    'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
    array('gsap'),
    '3.12.5',
    true
  );

  wp_enqueue_script(
    'workflowhub-stack-cards',
    get_stylesheet_directory_uri() . '/assets/js/stack-cards.js',
    array('gsap', 'gsap-scrolltrigger'),
    '1.0.0',
    true
  );
}
add_action('wp_enqueue_scripts', 'workflowhub_stack_cards_scripts', 20);


/* ==========================================================================
   FUNCIÓN VITAL PARA EL MENÚ (Esto faltaba y por eso desapareció el header)
   ========================================================================== */
function workflow_fallback_menu() {
    echo '<ul class="nav-menu">';
    
    // 1. Blog
    $blog_class = (is_home() || (is_archive() && !is_page())) ? 'current-menu-item' : '';
    echo '<li class="' . $blog_class . '"><a href="' . home_url('/blog') . '">Blog</a></li>';
    
    // 2. Hardware
    $hw_class = is_page('hardware') ? 'current-menu-item' : '';
    echo '<li class="' . $hw_class . '"><a href="' . home_url('/hardware') . '">Hardware</a></li>';
    
    // 3. Software e IA
    $sw_class = is_page('software-ia') ? 'current-menu-item' : '';
    echo '<li class="' . $sw_class . '"><a href="' . home_url('/software-ia') . '">Software e IA</a></li>';

    // 4. Guías
    $guides_class = is_page('guias') ? 'current-menu-item' : '';
    echo '<li class="' . $guides_class . '"><a href="' . home_url('/guias') . '">Guías</a></li>';

    // 5. Sobre Nosotros
    $about_class = is_page('sobre-nosotros') ? 'current-menu-item' : '';
    echo '<li class="' . $about_class . '"><a href="' . home_url('/sobre-nosotros') . '">Sobre Nosotros</a></li>';
    
    echo '</ul>';
}
