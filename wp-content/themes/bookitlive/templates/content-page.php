<?php echo get_template_part('templates/blocks/hero-block'); ?>
<?php echo get_template_part('templates/blocks/content-intro'); ?>
<!--<div class="content-block">-->
<!--  <div class="container">-->
<!--    --><?php //the_content(); ?>
<!--  </div>-->
<!--</div>-->
<?php
  while ( the_flexible_field('content_blocks') ) {
    get_template_part( 'templates/blocks/'. get_row_layout() );
  }
?>
<?php //echo get_template_part('templates/blocks/content-article-summary'); ?>
<?php //echo get_template_part('templates/blocks/content-thirds'); ?>
<?php //echo get_template_part('templates/blocks/content-block'); ?>
<?php //echo get_template_part('templates/blocks/image-block'); ?>
<?php //echo get_template_part('templates/blocks/trial-cta-form'); ?>
<?php wp_link_pages(['before' => '<nav class="page-nav"><p>' . __('Pages:', 'sage'), 'after' => '</p></nav>']); ?>
