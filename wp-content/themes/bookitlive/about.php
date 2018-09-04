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

  <?php if( have_rows('case_studies_slides', 'options') ): ?>
    <?php
      $bg_image = get_field('case_studies_background_image', 'options');
    ?>
    <section class="case-studies">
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
<?php endwhile; ?>
