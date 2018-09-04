<?php
/**
 * Template Name: Industries landing
 */
?>

<?php while (have_posts()) : the_post(); ?>
  <?php get_template_part('templates/content', 'page'); ?>

  <section>
    <?php get_template_part('templates/blocks/content', 'article-summary'); ?>
  </section>

  <?php get_template_part('templates/blocks/content', 'business-category-list'); ?>
<?php endwhile; ?>
