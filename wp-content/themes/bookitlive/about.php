<?php
/**
 * Template Name: About
 */
?>

<?php while (have_posts()) : the_post(); ?>
  <?php echo get_template_part('templates/blocks/hero-block'); ?>
  <?php echo get_template_part('templates/blocks/content-intro'); ?>
  <?php
  while ( the_flexible_field('content_blocks') ) {
    get_template_part( 'templates/blocks/'. get_row_layout() );
  }
  ?>

<section class="case-studies">
    <div class="case-studies__bd">
      <div class="container">
        <div class="case-study-content">
          <div class="case-study-slider">
            <div class="swiper-wrapper">
              <!-- Slides -->
              <div class="swiper-slide">
                <h3 class="subhead">Case Studies</h3>
                <p class="lead">Read about our clients who have used BookitLive
                  to get time back in their day and made their customer
                  relations simple. </p>
              </div>
              <div class="swiper-slide">
                <h3 class="subhead">Case Studies</h3>
                <p class="lead">Read about our clients who have used BookitLive
                  to get time back in their day and made their customer
                  relations simple. </p>
              </div>
            </div>
            <div class="case-swiper-pagination swiper-pagination"></div>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php endwhile; ?>
