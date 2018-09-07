<?php echo get_template_part('templates/blocks/hero-block'); ?>
<?php echo get_template_part('templates/blocks/content-intro'); ?>
<?php if( have_rows('our_mission') ): ?>

  <section class="mission-content">
    <div class="container">
      <?php while( have_rows('our_mission') ): the_row(); ?>
        <?php echo get_template_part('templates/blocks/feature', 'icon-list'); ?>
      <?php endwhile; ?>
    </div>
  </section>
<?php endif; ?>


<?php wp_link_pages(['before' => '<nav class="page-nav"><p>' . __('Pages:', 'sage'), 'after' => '</p></nav>']); ?>
