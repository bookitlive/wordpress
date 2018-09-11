<?php
/**
 * Template Name: What is Bookitlive
 */
?>

<?php while (have_posts()) : the_post(); ?>
  <?php get_template_part('templates/content', 'who-uses-page'); ?>
<?php endwhile; ?>
