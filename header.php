<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="loader">
  <div class="loader-logo">LU<span>M</span>IS</div>
  <div class="loader-bar-wrap"><div class="loader-bar" id="loader-bar"></div></div>
  <div class="loader-pct" id="loader-pct">0%</div>
</div>

<div class="cursor-dot" id="cdot"></div>
<div class="cursor-outline" id="cring"></div>
<div class="toast" id="toast">✓ Message reçu — on revient vers vous sous 24h</div>

<nav id="nav">
  <a href="<?php echo home_url('/'); ?>" class="logo">LU<span>M</span>IS</a>
  <ul class="nav-links" id="navlinks">
    <?php
    wp_nav_menu([
        'menu'        => 'Menu Principal',
        'container'   => false,
        'items_wrap'  => '%3$s',
        'walker'      => new LUMIS_Nav_Walker(),
    ]);
    ?>
    <li><a href="<?php echo get_permalink(get_page_by_path('contact')); ?>" class="btn-nav">Démarrer un projet</a></li>
  </ul>
  <div class="hamburger" id="hbg"><span></span><span></span><span></span></div>
</nav>

<?php
class LUMIS_Nav_Walker extends Walker_Nav_Menu {
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        if (strpos(strtolower($item->title), 'contact') !== false) return;
        $output .= '<li><a href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a></li>';
    }
}
?>
<!-- LUMIS Header v1.0 -->
