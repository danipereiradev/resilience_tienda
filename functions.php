<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );

if ( !function_exists( 'chld_thm_cfg_parent_css' ) ):
    function chld_thm_cfg_parent_css() {
        wp_enqueue_style( 'chld_thm_cfg_parent', trailingslashit( get_template_directory_uri() ) . 'style.css', array(  ) );
    }
endif;
add_action( 'wp_enqueue_scripts', 'chld_thm_cfg_parent_css', 10 );
         
if ( !function_exists( 'child_theme_configurator_css' ) ):
    function child_theme_configurator_css() {
        wp_enqueue_style( 'chld_thm_cfg_child', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array( 'chld_thm_cfg_parent' ) );
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 10 );

// END ENQUEUE PARENT ACTION


function resilience_child_enqueue_assets() {
    wp_enqueue_style(
        'resilience-fonts',
        'https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@300;400;500;700&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'resilience-main-css',
        get_stylesheet_directory_uri() . '/assets/css/main.css',
        [ 'resilience-fonts', 'chld_thm_cfg_child' ],
        filemtime(get_stylesheet_directory() . '/assets/css/main.css')
    );

    $main_js_path = get_stylesheet_directory() . '/assets/js/main.js';

if ( file_exists( $main_js_path ) ) {
    wp_enqueue_script(
        'resilience-main-js',
        get_stylesheet_directory_uri() . '/assets/js/main.js',
        [],
        filemtime( $main_js_path ),
        true
    );
}
}
add_action('wp_enqueue_scripts', 'resilience_child_enqueue_assets');

function resilience_enable_classic_menus() {
    add_theme_support('menus');

    register_nav_menus([
        'main-menu' => 'Menú principal',
    ]);
}
add_action('after_setup_theme', 'resilience_enable_classic_menus');

