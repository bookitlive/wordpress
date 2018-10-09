<?php get_template_part('templates/page', 'header'); ?>
<div class="content-block">
<div class="container">
<div class="alert alert-warning center">
  <p>
    <?php _e('Sorry, but the page you were trying to view does not exist.', 'sage'); ?>
  </p>
  <p>
    <?php _e('If you need further help you can', 'sage'); ?>
    <a href="<?php the_permalink(139); ?>"><?php _e('Contact Us', 'sage'); ?></a> <?php _e('or', 'sage'); ?>
    <a href="https://help.bookitlive.net"><?php _e('View our help pages', 'sage'); ?></a>
  </p>
</div>
</div>
</div>
