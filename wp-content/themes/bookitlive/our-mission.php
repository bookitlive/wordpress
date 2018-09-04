<?php
/**
 * Template Name: Our Mission
 */
?>

<?php while (have_posts()) : the_post(); ?>
  <?php get_template_part('templates/content', 'mission-page'); ?>
<?php endwhile; ?>
