<?php while (have_posts()) : the_post(); ?>
  <?php if( have_rows('home_hero') ): ?>
    <?php while( have_rows('home_hero') ): the_row(); ?>
        <div class="swiper-container hero-slider">
          <!-- Additional required wrapper -->
          <div class="swiper-wrapper">
            <?php while( have_rows('home_hero_content_slider') ): the_row(); ?>
              <div class="swiper-slide">
                <?php
                $nav_title = get_sub_field('home_hero_content_slide_title');
                $main_heading = get_sub_field('hero_main_head');
                $content = get_sub_field('hero_text');
                $has_cta = get_sub_field('hero_call_to_action');
                $button_text = get_sub_field('hero_button_text');
                $button_link = get_sub_field('hero_button_link');
                $bg_image = get_sub_field('hero_image');

                if ($main_heading):
                  ?>
                  <div data-title="<?php echo $nav_title; ?>" class="hero hero--has-bg-image hero--left-aligned" <?php if($bg_image) echo ' style="background-image: url(' . $bg_image['sizes']['hero'] . ')"'; ?>>
                    <div class="hero__bd">
                      <div class="container">
                        <div class="hero__content">
                          <h1 class="hero__main-heading"><?php echo $main_heading; ?></h1>

                          <?php if($content): ?>
                            <p><?php echo $content; ?></p>
                          <?php endif; ?>

                          <?php if($has_cta): ?>
                            <p><a class="btn solid white" href="<?php echo $button_link['url']; ?>"><?php echo $button_text; ?></a></p>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endif; ?>
              </div>
            <?php endwhile; ?>
          </div>
        </div>

      <div class="hm-hero-nav">
        <div class="container">
          <ol class="hero-pagination"></ol>
        </div>
      </div>
    <?php endwhile; ?>
  <?php endif; ?>

  <?php

  $brand_images = get_field('brands');

  if ($brand_images): ?>
  <section class="brand-logos">
    <div class="container">
      <ul>
        <?php foreach ($brand_images as $image): ?>
          <li>
            <img src="<?php echo $image['url']; ?>"
                 alt="<?php echo $image['alt']; ?>"
                 title="<?php echo $image['title']; ?>"
                 width="<?php echo $image['width'] / 2; ?>"
            />
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
  <?php endif; ?>

  <?php if( have_rows('home_features') ): ?>
    <section class="hm-features">
      <div class="container">
        <div class="hm-features__bd">
        <?php while( have_rows('home_features') ): the_row();
          $feature_content = get_sub_field('home_features_content');
          ?>
          <?php echo $feature_content; ?>
          <?php get_template_part('templates/blocks/feature', 'icon-list'); ?>
        <?php endwhile; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php $who_uses_content = get_field('who_uses_bookitlive'); ?>
  <?php if ($who_uses_content): ?>
  <section class="hm-who-uses">
    <div class="container">
      <div class="hm-who-uses__bd">
        <?php echo $who_uses_content; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <section class="hm-categories">
    <div class="container">
      <?php get_template_part('templates/blocks/category-slider'); ?>
    </div>
  </section>

  <?php if( have_rows('case_studies_slides', 'options') ): ?>
    <?php
    $bg_image = get_field('case_studies_background_image', 'options');
    ?>
    <section class="case-studies">
      <header class="case-studies__hd">
        <div class="container">
          <h2>Take the time back in your day and concentrate<br>on what you do best</h2>
        </div>
      </header>
      <div class="case-studies__bd" style="background-image: url('<?php echo $bg_image['sizes']['hero']; ?>');">
        <div class="container">
          <div class="case-study-content">
            <h3 class="subhead">Case Studies</h3>
            <div class="case-study-slider">
              <div class="swiper-wrapper">
                <?php while( have_rows('case_studies_slides', 'options') ): the_row();
                  // vars
                  $slide_content = get_sub_field('case_studies_slide_content', 'options');
                  $company = get_sub_field('case_studies_slide_company', 'options');
                  $category = get_sub_field('case_studies_slide_category', 'options');
                  ?>
                  <div class="swiper-slide">
                    <div class="lead">
                      <?php echo $slide_content; ?>
                    </div>
                    <p><?php echo $company; ?><br>
                      <?php echo $category; ?></p>
                  </div>
                <?php endwhile; ?>
              </div>
              <div class="case-swiper-pagination swiper-pagination"></div>
            </div>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section class="hm-news">
    <div class="container">
      <h2>Latest News</h2>
      <?php
        $news_args = array(
          'post_type' => 'post',
          'posts_per_page' => 3,
        );

        $news_query = new WP_Query( $news_args );
      ?>
      <div class="latest-news">
        <?php while ($news_query->have_posts()): $news_query->the_post(); ?>
          <article <?php post_class(); ?>>
            <header>
              <?php get_template_part('templates/entry-meta'); ?>
              <h3 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            </header>
            <div class="entry-summary">
              <?php the_excerpt(); ?>
            </div>
            <?php if( has_post_thumbnail() ): ?>
              <div class="entry-summary-feature">
                <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail('summary-feature'); ?>
                </a>
              </div>
            <?php endif; ?>
          </article>
        <?php endwhile; ?>
      </div>
      <?php wp_reset_query(); ?>
    </div>
  </section>
<?php endwhile; ?>
