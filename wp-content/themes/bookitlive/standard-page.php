<?php
/**
 * Template Name: Standard page
 */
?>

<?php while (have_posts()) : the_post(); ?>
  <?php echo get_template_part('templates/blocks/hero-block'); ?>
  <div class="container">
    <div class="content-block">
      <?php the_content(); ?>
    </div>
  </div>
<?php endwhile; ?>
