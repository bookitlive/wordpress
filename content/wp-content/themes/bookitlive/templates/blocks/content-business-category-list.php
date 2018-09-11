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



<!--      <ul class="category-nav tab-nav">-->
<!--        <li>-->
<!--          <a href="#health">-->
<!--            <span class="sr-only">Health</span>-->
<!--            --><?php //echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-health.svg'); ?>
<!--          </a>-->
<!--        </li>-->
<!--        <li>-->
<!--          <a href="#government">-->
<!--            --><?php //echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-government.svg'); ?>
<!--            <span class="sr-only">Government</span>-->
<!--          </a>-->
<!--        </li>-->
<!--        <li>-->
<!--          <a href="#universities">-->
<!--            --><?php //echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-university.svg'); ?>
<!--            <span class="sr-only">Universities</span>-->
<!--          </a>-->
<!--        </li>-->
<!--        <li>-->
<!--          <a href="#accounting-finance">-->
<!--            --><?php //echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-accounting-finance.svg'); ?>
<!--            <span class="sr-only">Accounting & Finance</span>-->
<!--          </a>-->
<!--        </li>-->
<!--        <li>-->
<!--          <a href="#activities-tours">-->
<!--            --><?php //echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-activities-tours.svg'); ?>
<!--            <span class="sr-only">Activities & Tours</span>-->
<!--          </a>-->
<!--        </li>-->
<!--        <li>-->
<!--          <a href="#installation-maintenance">-->
<!--            --><?php //echo file_get_contents(get_template_directory_uri() . '/dist/images/icon-maintenance-repairs.svg'); ?>
<!--            <span class="sr-only">Installation & Maintenance</span>-->
<!--          </a>-->
<!--        </li>-->
<!--      </ul>-->

      <div class="tab-container">
        <?php
        foreach($custom_terms as $custom_term) {
          wp_reset_query();
          $tabs_args = array(
            'post_type' => 'businesses',
            'tax_query' => array(
              array(
                'taxonomy' => 'business_type',
                'field'    => 'slug',
                'terms'    => $custom_term->slug,
              ),
            ),
          );

          $loopTabs = new WP_Query($tabs_args);
          if ($loopTabs->have_posts()) { ?>
            <section id="<?php echo sanitize_title($custom_term->name); ?>">
            <h4 class="business-category-lists__section-heading"><?php echo $custom_term->name; ?></h4>
              <div class="category-lists">
                <ul class="category-list">
                  <?php
                  while( $loopTabs->have_posts()) : $loopTabs->the_post();
                    echo '<li><a href="'. get_the_permalink() .'">'. get_the_title() .'</a></li>';
                  endwhile;
                  ?>
                </ul>
              </div>
            </section><?php
          }
        }
        ?>
<!--        <section class="tab-content" id="health">-->
<!--          <h4 class="business-category-lists__section-heading">Healthcare</h4>-->
<!--          <div class="category-lists">-->
<!--            <ul class="category-list">-->
<!--              <li><a href="#">Dental practices</a></li>-->
<!--              <li><a href="#">Tattoo studio Piercing</a></li>-->
<!--              <li><a href="#">Teeth Whitening</a></li>-->
<!--              <li><a href="#">Treatment Centres Laser</a></li>-->
<!--              <li><a href="#">Vaccination Services</a></li>-->
<!--              <li><a href="#">Spray tanning</a></li>-->
<!--            </ul>-->
<!--            <ul class="category-list">-->
<!--              <li><a href="#">Dental practices</a></li>-->
<!--              <li><a href="#">Tattoo studio Piercing</a></li>-->
<!--              <li><a href="#">Teeth Whitening</a></li>-->
<!--              <li><a href="#">Treatment Centres Laser</a></li>-->
<!--              <li><a href="#">Vaccination Services</a></li>-->
<!--              <li><a href="#">Spray tanning</a></li>-->
<!--            </ul>-->
<!--            <ul class="category-list">-->
<!--              <li><a href="#">Dental practices</a></li>-->
<!--              <li><a href="#">Tattoo studio Piercing</a></li>-->
<!--              <li><a href="#">Teeth Whitening</a></li>-->
<!--              <li><a href="#">Treatment Centres Laser</a></li>-->
<!--              <li><a href="#">Vaccination Services</a></li>-->
<!--              <li><a href="#">Spray tanning</a></li>-->
<!--            </ul>-->
<!--            <ul class="category-list">-->
<!--              <li><a href="#">Dental practices</a></li>-->
<!--              <li><a href="#">Tattoo studio Piercing</a></li>-->
<!--              <li><a href="#">Teeth Whitening</a></li>-->
<!--              <li><a href="#">Treatment Centres Laser</a></li>-->
<!--              <li><a href="#">Vaccination Services</a></li>-->
<!--              <li><a href="#">Spray tanning</a></li>-->
<!--            </ul>-->
<!--          </div>-->
<!--        </section>-->
<!--        <section class="tab-content" id="government">-->
<!--          <h4 class="business-category-lists__section-heading">Government</h4>-->
<!--          something-->
<!--        </section>-->
<!--        <section class="tab-content" id="universities">-->
<!--          <h4 class="business-category-lists__section-heading">Universities</h4>-->
<!--          more things-->
<!--        </section>-->
<!--        <section class="tab-content" id="accounting-finance">-->
<!--          <h4 class="business-category-lists__section-heading">Accounting &amp; Finance</h4>-->
<!--          moar-->
<!--        </section>-->
<!--        <section class="tab-content" id="activities-tours">-->
<!--          <h4 class="business-category-lists__section-heading">Activities &amp; Tours</h4>-->
<!--          <ul class="category-list">-->
<!--            <li><a href="#">Dental practices</a></li>-->
<!--            <li><a href="#">Tattoo studio Piercing</a></li>-->
<!--            <li><a href="#">Teeth Whitening</a></li>-->
<!--            <li><a href="#">Treatment Centres Laser</a></li>-->
<!--            <li><a href="#">Vaccination Services</a></li>-->
<!--            <li><a href="#">Spray tanning</a></li>-->
<!--          </ul>-->
<!--        </section>-->
<!--        <section class="tab-content" id="installation-maintenance">-->
<!--          <h4 class="business-category-lists__section-heading">Installation &amp; Maintenance</h4>-->
<!--          <div class="category-lists">-->
<!--            <ul class="category-list">-->
<!--              <li>Something</li>-->
<!--            </ul>-->
<!--          </div>-->
<!--        </section>-->
      </div>
    </div><!-- /.container -->
  </div><!-- /.business-category-lists__content -->
</div>
