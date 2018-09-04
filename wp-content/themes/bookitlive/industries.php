<?php
/**
 * Template Name: Industries template
 */
?>

<?php while (have_posts()) : the_post(); ?>
  <?php get_template_part('templates/content', 'industries-page'); ?>
<?php endwhile; ?>
