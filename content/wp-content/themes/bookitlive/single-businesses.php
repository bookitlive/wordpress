<?php while( have_rows('business_landing') ): the_row(); ?>
  <?php echo get_component('hero-block', array('layout' =>'left', 'trial_btn' => true)); ?>
  <?php echo get_template_part('templates/blocks/content-intro'); ?>
  <?php echo get_template_part('templates/blocks/content_diamond_image_block'); ?>

  <?php if( have_rows('business_landing_half_bleed_image_and_content') ): ?>
    <section class="business-half-blood-prince content-block layout-half-blood">
      <div class="container">
        <div class="business-half-blood-prince__bd content-block__bd layout-row">
        <?php while( have_rows('business_landing_half_bleed_image_and_content') ): the_row();
          // vars
          $half_blood_copy = get_sub_field('half_bleed_image_and_content_copy');
          $half_blood_image = get_sub_field('half_bleed_image_and_content_image');
          ?>
          <div class="content-block__column layout-column">
          <?php echo $half_blood_copy; ?>
          </div>
          <div class="content-block__image layout-column">
            <img src="<?php echo $half_blood_image['url']; ?>" alt="<?php echo $half_blood_image['alt']; ?>">
          </div>
        <?php endwhile; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>
  <?php get_the_term_list( $post->ID, 'business_type' ) ?>

  <?php if( have_rows('business_landing_reviews') ): ?>
  <section class="business-reviews">
    <div class="container">
      <div class="business-reviews__bd">
        <h2>Reviews</h2>

          <div class="reviews">
        	<?php while( have_rows('business_landing_reviews') ): the_row();
        		// vars
            $review_name = get_sub_field('business_landing_review_name');
            $review_date = get_sub_field('business_landing_review_date', false, false);
            $review_text = get_sub_field('business_landing_review_text');

            $review_date = new DateTime($review_date);
        		?>
            <div class="review">
              <div class="review__name"><?php echo $review_name; ?></div>
              <time datetime="<?php echo $review_date->format( 'c' ); ?>" class="review__date"><?php echo $review_date->format('jS M Y'); ?></time>
              <div class="review__copy">
                <?php echo $review_text; ?>
              </div>
            </div>
        	<?php endwhile; ?>
          </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <section class="specialised-features article-summary-icon">
    <div class="container">
      <h2 class="subhead center">Specialised Features perfect for this business</h2>
      <div class="specialised-features__bd article-summary-icon__bd">
        <?php $posts = get_sub_field('business_landing_related_features');

        if( $posts ): ?>
            <?php foreach( $posts as $post): // variable must be called $post (IMPORTANT) ?>
              <?php
              setup_postdata($post);
              $feature_icon = get_field('feature_icon');
              $feature_blurb = get_field('summary_blurb');
              ?>
            <article>
              <h3><?php the_title(); ?></h3>
              <p><?php echo $feature_blurb; ?></p>
              <?php if( $feature_icon ): ?>
                <p class="article-summary-icon__icon">
                  <?php echo inline_svg($feature_icon); ?>
                </p>
              <?php endif; ?>
              <p><a href="<?php the_permalink(); ?>" class="btn">Learn More</a></p>
            </article>
            <?php endforeach; ?>
          <?php wp_reset_postdata(); // IMPORTANT - reset the $post object so the rest of the page works correctly ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

<?php endwhile; ?>
