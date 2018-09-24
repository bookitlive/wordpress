<?php echo get_template_part('templates/blocks/hero-block'); ?>
<?php echo get_template_part('templates/blocks/content-intro'); ?>

<?php
  while ( the_flexible_field('content_blocks') ) {
    get_template_part( 'templates/blocks/'. get_row_layout() );
  }
?>

<?php if (get_field('form_id')): ?>
<div class="form-wrap">
  <div class="container">
    <div class="form-wrap__bd">
      <?php if( is_page(139) ): // Contact page ?>
      <h2 class="subhead">Send us a Message</h2>
      <?php endif; ?>
    <?php echo do_shortcode('[gravityform id="'. (int)get_field('form_id') .'" title="false" description="false"]'); ?>
    </div>
  </div>
</div>
<?php endif; ?>
<?php wp_link_pages(['before' => '<nav class="page-nav"><p>' . __('Pages:', 'sage'), 'after' => '</p></nav>']); ?>
