<?php
/*
 * Category Slider
 */
?>

<div class="category-slider">
  <!-- Additional required wrapper -->
  <div class="swiper-wrapper">
    <!-- Slides -->
    <?php
      /**
       * Display all business type categories as slider
       * List first 6 links in each category.
       */
      $custom_terms = get_terms('business_type');
      usort($custom_terms, function($a, $b) {
        return get_field('business_category_sort_order', $a) - get_field('business_category_sort_order', $b);
      }); ?>

      <?php foreach($custom_terms as $custom_term) {
        wp_reset_query();
        $args = array(
          'post_type' => 'businesses',
          'posts_per_page' => 6,
          'order' => 'ASC',
          'orderby' => 'title',
          'tax_query' => array(
            array(
              'taxonomy' => 'business_type',
              'field'    => 'slug',
              'terms'    => $custom_term->slug,
            ),
          ),
        );

        $loop = new WP_Query($args);
        if ($loop->have_posts()) {
          $cat_icon = get_field('business_category_icon', $custom_term); ?>
          <div class="swiper-slide">
            <div class="card">
              <header class="card__hd">
                <span class="card__icon">
                  <?php echo inline_svg($cat_icon); ?>
                </span>
                <h3 class="card__heading"><?php echo $custom_term->name; ?></h3>
              </header>
              <div class="card__bd">
                <ul>
                <?php while( $loop->have_posts()) : $loop->the_post(); ?>
                  <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                <?php endwhile; ?>
                </ul>
              </div>
              <div class="card__ft">
                <a href="<?php echo get_post_type_archive_link('businesses'); ?>/#business-<?php echo sanitize_title($custom_term->name); ?>">View more</a>
              </div>
            </div>
          </div>
        <?php
        }
      }
      ?>
  </div>
  <div class="category-swiper-pagination swiper-pagination"></div>
</div>
