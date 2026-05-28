<?php
/**
 * LUMIS Child — functions.php
 */

/* ── Supprimer les styles Hello Elementor ── */
function lumis_remove_hello_styles() {
    wp_dequeue_style('hello-elementor-style');
    wp_dequeue_style('hello-elementor-theme-style');
    wp_dequeue_style('hello-elementor');
    wp_dequeue_style('hello-elementor-header-footer');
}
add_action('wp_enqueue_scripts', 'lumis_remove_hello_styles', 99);

/* ── Polices Google + CSS principal ── */
function lumis_enqueue_assets() {
    wp_enqueue_style(
        'lumis-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,600;1,300;1,600&family=Syne:wght@400;500;700&display=swap',
        [], null
    );
    wp_enqueue_style(
        'lumis-style',
        get_stylesheet_uri(),
        ['lumis-google-fonts'], '1.1'
    );
}
add_action('wp_enqueue_scripts', 'lumis_enqueue_assets');

/* ── Forcer fond noir via inline CSS ── */
function lumis_force_dark_bg() {
    echo '<style id="lumis-dark-fix">
        html, body,
        .site, .site-content, #content, #primary, main,
        article, .entry-content, .page-content,
        .elementor-section-wrap, .e-con, .elementor-page,
        .wp-site-blocks, .hentry, .page-template-default {
            background: #0a0804 !important;
            background-color: #0a0804 !important;
        }
    </style>';
}
add_action('wp_head', 'lumis_force_dark_bg', 999);

/* ── Menu principal ── */
function lumis_register_menus() {
    register_nav_menus([
        'primary' => 'Menu Principal',
        'footer'  => 'Menu Footer',
    ]);
}
add_action('after_setup_theme', 'lumis_register_menus');

/* ── Support images et titre ── */
add_theme_support('post-thumbnails');
add_theme_support('title-tag');

/* ── CPT Projet ── */
function lumis_register_cpt_projet() {
    register_post_type('projet', [
        'labels' => [
            'name'          => 'Projets',
            'singular_name' => 'Projet',
            'add_new_item'  => 'Ajouter un projet',
            'edit_item'     => 'Modifier le projet',
        ],
        'public'      => true,
        'has_archive' => true,
        'show_in_menu'=> true,
        'supports'    => ['title', 'editor', 'thumbnail', 'excerpt'],
        'menu_icon'   => 'dashicons-portfolio',
        'rewrite'     => ['slug' => 'projets'],
        'taxonomies'  => ['categorie_projet'],
    ]);

    register_taxonomy('categorie_projet', 'projet', [
        'labels' => [
            'name'          => 'Catégories',
            'singular_name' => 'Catégorie',
        ],
        'hierarchical' => true,
        'public'       => true,
        'rewrite'      => ['slug' => 'categorie-projet'],
    ]);
}
add_action('init', 'lumis_register_cpt_projet');

/* LUMIS functions.php v1.0 — chargement terminé */
