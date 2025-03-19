<?php
/**
 * Template Name: Pricing
 */
?>

<?php while (have_posts()) : the_post(); ?>
  <?php get_template_part('templates/content', 'page'); ?>
  <?php if (0):{ // drop country selector due to just one billing currency now (AUD) ?>
  <div class="container">
    <div class="country-selector">
      <?php echo do_shortcode('[gravityform id="5" title="false" description="false"]'); ?>
    </div>
  </div>
  <?php } endif; ?>
  <?php get_template_part('templates/blocks/pricing', 'table'); ?>

  <?php if( have_rows('support_features') ): ?>
    <section class="pricing-plan-features">
      <div class="container">
        <div class="pricing-plan-features__bd">
  	
        <?php while( have_rows('support_features') ): the_row();
          // vars
          $support_heading = get_sub_field('support_features_heading');
          ?>
          <h2><?php echo $support_heading ?></h2>
          <?php get_template_part('templates/blocks/feature', 'icon-list'); ?>
        <?php endwhile; ?>

        </div>
      </div>
    </section>
  <?php endif; ?>
<?php endwhile; ?>
