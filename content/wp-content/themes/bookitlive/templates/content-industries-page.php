<?php echo get_template_part('templates/blocks/hero-block'); ?>
<?php echo get_template_part('templates/blocks/content-intro'); ?>

<section class="industry-features">
  <div class="container">
    <div class="industry-features__bd">
    <?php echo get_template_part('templates/blocks/content-stacked-image-content'); ?>
    </div>
  </div>
</section>

<?php
  while ( the_flexible_field('content_blocks') ) {
    get_template_part( 'templates/blocks/'. get_row_layout() );
  }
?>

<?php wp_link_pages(['before' => '<nav class="page-nav"><p>' . __('Pages:', 'sage'), 'after' => '</p></nav>']); ?>
