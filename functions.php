<?php
if (!defined('ABSPATH')) exit;
define('AAE_THEME_VERSION','1.0.0');
function aae_setup(){
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('woocommerce');
  add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
  register_nav_menus(array('primary'=>__('منوی اصلی','ahura-apple-elementor')));
}
add_action('after_setup_theme','aae_setup');
function aae_assets(){
  wp_enqueue_style('aae-fonts', get_template_directory_uri().'/assets/css/fonts.css',array(),AAE_THEME_VERSION);
  wp_enqueue_style('aae-style', get_stylesheet_uri(),array('aae-fonts'),AAE_THEME_VERSION);
  wp_enqueue_style('aae-main', get_template_directory_uri().'/assets/css/main.css',array('aae-style'),AAE_THEME_VERSION);
}
add_action('wp_enqueue_scripts','aae_assets');
function aae_elementor_width(){ return 'full_width'; }
add_filter('elementor/page_templates/canvas/should_render', '__return_true');
add_filter('body_class',function($c){$c[]='aae-site';return $c;});
