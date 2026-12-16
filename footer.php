<footer class="aae-footer"><div class="aae-wrap aae-footer-grid">
<div><h3><?php bloginfo('name'); ?></h3><p>اقلام مورد علاقه خود را با بهترین تجربه خرید آنلاین پیدا کنید.</p></div>
<div><h4>شرکت</h4><?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'fallback_cb'=>'__return_empty_string')); ?></div>
<div><h4>پشتیبانی</h4><a href="<?php echo esc_url(home_url('/contact')); ?>">تماس با ما</a><a href="<?php echo esc_url(home_url('/privacy-policy')); ?>">حریم خصوصی</a></div>
<div><h4>حساب کاربری</h4><a href="<?php echo esc_url(function_exists('wc_get_page_permalink')?wc_get_page_permalink('myaccount'):wp_login_url()); ?>">داشبورد و سفارش‌ها</a></div>
</div><div class="aae-copy">© <?php echo date_i18n('Y'); ?> تمام حقوق محفوظ است.</div></footer><?php wp_footer(); ?></body></html>
