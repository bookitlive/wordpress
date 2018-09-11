<?php
/**
 * Template Name: Features landing
 */
?>

<?php while (have_posts()) : the_post(); ?>
  <?php get_template_part('templates/content', 'page'); ?>

  <?php if( have_rows('featured_solutions') ): ?>
  <section class="featured-solutions">
    <div class="container">
      <div class="featured-solutions__bd">

        <?php while( have_rows('featured_solutions') ): the_row();
          // vars
          $featured_solutions_heading = get_sub_field('featured_solutions_heading');
          ?>

          <h2><?php echo $featured_solutions_heading; ?></h2>
          <?php get_template_part('templates/blocks/feature', 'icon-list'); ?>
        <?php endwhile; ?>

      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if( have_rows('featured_bookings') ): ?>
  <section class="featured-bookings">
    <div class="container">
      <div class="featured-bookings__bd">
      <?php while( have_rows('featured_bookings') ): the_row();
        // vars
        $featured_bookings_copy = get_sub_field('featured_bookings_copy');
        ?>
        <?php echo $featured_bookings_copy; ?>

        <?php get_template_part('templates/blocks/content-stacked-image-content'); ?>
      <?php endwhile; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if( have_rows('featured_articles') ): ?>
  <section class="featured-specialised-features">

    <?php while( have_rows('featured_articles') ): the_row();
      // vars
      $featured_articles_copy = get_sub_field('featured_articles_copy');
      ?>
      <div class="container">
        <div class="featured-specialised-features__bd">
          <?php echo $featured_articles_copy; ?>
        </div>
      </div>

      <?php get_template_part('templates/blocks/content', 'article-summary-icon'); ?>
    <?php endwhile; ?>

  </section>
  <?php endif; ?>


<?php endwhile; ?>
