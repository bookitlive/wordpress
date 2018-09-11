<?php echo get_template_part('templates/blocks/hero-block'); ?>
<?php echo get_template_part('templates/blocks/content-intro'); ?>

<?php if( have_rows('featured_solutions') ): ?>
  <section class="what-is-content">
    <div class="container">
      <?php while( have_rows('featured_solutions') ): the_row(); // vars
        $featured_solutions_heading = get_sub_field('featured_solutions_heading');
        ?>

        <h2 class="subhead"><?php echo $featured_solutions_heading; ?></h2>
        <?php echo get_template_part('templates/blocks/feature', 'icon-list'); ?>
      <?php endwhile; ?>
    </div>
  </section>
<?php endif; ?>


<?php wp_link_pages(['before' => '<nav class="page-nav"><p>' . __('Pages:', 'sage'), 'after' => '</p></nav>']); ?>
