<?php get_header(); ?>
<main class="aae-wrap aae-content"><?php if(have_posts()): while(have_posts()):the_post(); ?><article <?php post_class(); ?>><h1><?php the_title(); ?></h1><?php the_content(); ?></article><?php endwhile; else: ?><p>محتوایی یافت نشد.</p><?php endif; ?></main>
<?php get_footer(); ?>
