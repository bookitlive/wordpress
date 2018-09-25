<div class="business-category-lists">
  <div class="business-category-lists__hd">
    <div class="container">
      <h2 class="subhead">List of Business</h2>
      <h3>Businesses Using Online Booking Software</h3>
    </div>
  </div>

  <div class="business-category-lists__content">
    <div class="container">
      <?php
      $custom_terms = get_terms('business_type');

      usort($custom_terms, function($a, $b) {
        return get_field('business_category_sort_order', $a) - get_field('business_category_sort_order', $b);
      });

      echo '<ul class="category-nav tab-nav">';
        foreach($custom_terms as $custom_term) {
          wp_reset_query();
          $args = array(
            'post_type' => 'businesses',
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
            $cat_icon = get_field('business_category_icon', $custom_term);
            echo '<li><a href="#' . sanitize_title($custom_term->name) . '"><span class="sr-only">' . $custom_term->name . '</span>'. inline_svg($cat_icon) .'</a></li>';
          }
        }
      echo '</ul>'; ?>


      <div class="tab-container">
        <?php
        foreach($custom_terms as $custom_term) {
          wp_reset_query();
          $tabs_args = array(
            'post_type' => 'businesses',
            'posts_per_page' => -1,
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

          $loopTabs = new WP_Query($tabs_args);
          $count = 1;
          $posts_to_show = 3;
          if ($loopTabs->found_posts > 12) {
            $posts_to_show = 5;
          }
          if ($loopTabs->have_posts()) { ?>
            <section id="<?php echo sanitize_title($custom_term->name); ?>">
            <h4 class="business-category-lists__section-heading"><?php echo $custom_term->name; ?></h4>
              <div class="category-lists">
                <ul class="category-list">
                  <?php
                  while( $loopTabs->have_posts()) : $loopTabs->the_post();
                    echo '<li><a href="'. get_the_permalink() .'">'. get_the_title() .'</a></li>';
                    if($count % $posts_to_show === 0 && $count !== $loopTabs->found_posts) {
                      echo '</ul><ul class="category-list">';
                    }
                    $count++;
                  endwhile;
                  ?>
                </ul>
              </div>
            </section><?php
          }
        }
        ?>
      </div>
    </div><!-- /.container -->
  </div><!-- /.business-category-lists__content -->
</div>
