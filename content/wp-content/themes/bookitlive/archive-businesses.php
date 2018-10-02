<div class="hero">
  <div class="hero__bd">
    <div class="container">
      <div class="hero__content">
        <h1 class="hero__main-heading">Business listings</h1>
      </div>
    </div>
  </div>
</div>

<div class="container">
  <?php if (!have_posts()) : ?>
    <div class="alert alert-warning">
      <?php _e('Sorry, no results were found.', 'sage'); ?>
    </div>
    <?php get_search_form(); ?>

    <?php endif; ?>

    <div class="business-archive-list">
    <?php
    $custom_terms = get_terms('business_type');
    usort($custom_terms, function($a, $b) {
      return get_field('business_category_sort_order', $a) - get_field('business_category_sort_order', $b);
    });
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

      $businessLoop = new WP_Query($tabs_args);

      if ($businessLoop->have_posts()) {
        $cat_icon = get_field('business_category_icon', $custom_term);
        ?>
        <div id="business-<?php echo sanitize_title($custom_term->name); ?>" class="card">
          <header class="card__hd">
            <span class="card__icon">
              <?php echo inline_svg($cat_icon); ?>
            </span>
            <h2 class="card__heading"><?php echo $custom_term->name; ?></h2>
          </header>
          <div class="card__bd">
            <ul>
              <?php while( $businessLoop->have_posts()) : $businessLoop->the_post(); ?>
                <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
              <?php endwhile; ?>
            </ul>
          </div>
        </div>
      <?php
      }
    }
    ?>
    </div>

</div>
