<?php
/**
 * Template Name: Pricing
 */
?>

<?php while (have_posts()) : the_post(); ?>
  <?php get_template_part('templates/content', 'page'); ?>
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




<!--        <ul class="icon-feature-list icon-feature-list--stacked">-->
<!--          <li>-->
<!--              <span class="icon-feature-list__icon">-->
<!--                --><?php //echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-person-phone.svg'); ?>
<!--              </span>-->
<!--            <h3>One-to-one support</h3>-->
<!--            <p>Benefit from training and support that’s unique to your business and staff.</p>-->
<!--          </li>-->
<!--          <li>-->
<!--              <span class="icon-feature-list__icon">-->
<!--                --><?php //echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-piggybank.svg'); ?>
<!--              </span>-->
<!--            <h3>Cost-saving</h3>-->
<!--            <p>Subscribe for one year and enjoy the discounted rate, or pay by the month.</p>-->
<!--          </li>-->
<!--          <li>-->
<!--              <span class="icon-feature-list__icon">-->
<!--                --><?php //echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-schedules.svg'); ?>
<!--              </span>-->
<!--            <h3>Flexible contracts</h3>-->
<!--            <p>Easily add on or take away features and upgrade or downgrade your plan.</p>-->
<!--          </li>-->
<!--          <li>-->
<!--              <span class="icon-feature-list__icon">-->
<!--                --><?php //echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-rocket.svg'); ?>
<!--              </span>-->
<!--            <h3>Hands-off setup</h3>-->
<!--            <p>Don't do a thing - we'll setup and configure everything for you.</p>-->
<!--          </li>-->
<!--          <li>-->
<!--              <span class="icon-feature-list__icon">-->
<!--                --><?php //echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-shield.svg'); ?>
<!--              </span>-->
<!--            <h3>Enhanced security</h3>-->
<!--            <p>Find trusted security technology and confidential data storage.</p>-->
<!--          </li>-->
<!--          <li>-->
<!--              <span class="icon-feature-list__icon">-->
<!--                --><?php //echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-model.svg'); ?>
<!--              </span>-->
<!--            <h3>Integrated with your model</h3>-->
<!--            <p>Take bookings with a range of different options, including in-person and over the phone.</p>-->
<!--          </li>-->
<!--        </ul>-->

<?php endwhile; ?>
