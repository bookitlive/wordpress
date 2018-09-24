<?php
/**
 * Template Name: Forms
 */
?>

<?php while (have_posts()) : the_post(); ?>
  <?php echo get_template_part('templates/blocks/hero-block'); ?>

  <?php if (get_the_content()): ?>
  <div class="main-content">
    <div class="container">
      <?php the_content(); ?>
    </div>
  </div>
  <?php endif; ?>

  <?php if (get_field('form_id')): ?>
  <div class="form-wrap">
    <div class="container">
      <div class="form-wrap__bd">
      <?php
      $show_description = get_field('form_show_description');
      $show_description = isset($show_description) ? true : false;
      echo do_shortcode('[gravityform id="'. (int)get_field('form_id') .'" title="false" description="'. $show_description . '"]');
      ?>
      </div>
    </div>
  </div>
  <?php endif; ?>
<?php endwhile; ?>
