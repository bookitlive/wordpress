<?php echo get_template_part('templates/blocks/hero-block'); ?>
<?php echo get_template_part('templates/blocks/content-intro'); ?>

<?php if( have_rows('featured_solutions') ): ?>
  <section class="what-is-content">
    <div class="container">
      <div class="what-is-content__bd">
        <?php while( have_rows('featured_solutions') ): the_row(); // vars
          $featured_solutions_heading = get_sub_field('featured_solutions_heading');
          ?>

          <h2 class="subhead"><?php echo $featured_solutions_heading; ?></h2>
          <?php echo get_template_part('templates/blocks/feature', 'icon-list'); ?>
        <?php endwhile; ?>

        <div class="watch-video">
          <div class="video-img">
            <?php $image = get_field('video_placeholder_image'); ?>
            <?php if ($image): ?>
              <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
            <?php endif; ?>
          </div>
          <div class="embed-container">
          <?php the_field('video'); ?>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>


<?php wp_link_pages(['before' => '<nav class="page-nav"><p>' . __('Pages:', 'sage'), 'after' => '</p></nav>']); ?>
