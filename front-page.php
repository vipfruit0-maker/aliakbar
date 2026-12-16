<?php get_header(); ?>
<main><?php
if (have_posts()) { while(have_posts()) { the_post(); the_content(); } }
if (!is_page() || !get_post_field('post_content', get_queried_object_id())) {
  echo do_shortcode('[aae_apple_home]');
}
?></main>
<?php get_footer(); ?>
