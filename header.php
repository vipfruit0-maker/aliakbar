<!doctype html><html <?php language_attributes(); ?> dir="rtl"><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<header class="aae-header"><div class="aae-wrap aae-headrow">
<a class="aae-logo" href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(get_bloginfo('name') ?: 'اپل استور'); ?></a>
<nav class="aae-nav"><?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'fallback_cb'=>false)); ?></nav>
<div class="aae-head-actions"><a href="<?php echo esc_url(function_exists('wc_get_page_permalink')?wc_get_page_permalink('myaccount'):wp_login_url()); ?>">حساب کاربری</a><a class="aae-cart" href="<?php echo esc_url(function_exists('wc_get_cart_url')?wc_get_cart_url():home_url('/')); ?>">سبد خرید <?php if(function_exists('WC') && WC()->cart): ?><b><?php echo intval(WC()->cart->get_cart_contents_count()); ?></b><?php endif; ?></a></div>
</div></header>
