<div class="bk-pricing-container">
  <div class="container">
    <div class="bk-pricing-bd">
      <ul class="bk-pricing-list">
        <?php while ( have_rows('pricing_table') ) : the_row(); ?>
          <li <?php if( get_sub_field('pricing_popular') ): echo 'class="bk-popular"'; endif;?>>
            <header class="bk-pricing-header">
              <h2><?php the_sub_field('pricing_name'); ?></h2>

              <p><?php the_sub_field('pricing_description'); ?></p>

              <div class="bk-price">
                <?php if ( get_sub_field('pricing_cost') ): ?>
                  <span class="bk-currency">$</span>
                <?php endif; ?>
                <span class="bk-value"><?php the_sub_field('pricing_cost'); ?></span>
                <span class="<?php if ( !get_sub_field('pricing_cost') ): echo 'bk-no-value'; endif; ?> bk-duration"><?php the_sub_field('pricing_duration'); ?></span>
              </div>

              <a class="bk-select btn solid green" href="<?php the_sub_field('pricing_button_link'); ?>"><?php the_sub_field('pricing_button_text'); ?></a>
            </header> <!-- .bk-pricing-header -->

            <div class="bk-pricing-body">
              <ul class="bk-pricing-features">
                <?php while ( have_rows('pricing_features') ) : the_row(); ?>
                  <li><?php the_sub_field('pricing_feature'); ?></li>
                <?php endwhile; ?>
              </ul>
            </div> <!-- .bk-pricing-body -->
          </li>
        <?php endwhile; ?>
      </ul>
    </div>
  </div>
</div>
