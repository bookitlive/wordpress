<article <?php post_class(); ?>>
  <header>
    <?php get_template_part('templates/entry-meta'); ?>
    <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
  </header>
  <div class="entry-summary">
    <?php the_excerpt(); ?>
  </div>

  <?php if (has_post_thumbnail()): ?>
  <div class="entry-feature">
    <?php the_post_thumbnail('full-feature'); ?>
  </div>
  <?php endif; ?>
</article>
