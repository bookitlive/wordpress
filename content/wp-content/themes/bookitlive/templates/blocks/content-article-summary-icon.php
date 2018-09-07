<?php
/**
 * Article summary icon block
 */
?>
<?php if( have_rows('articles') ): ?>
<div class="article-summary-icon">
  <div class="container">
    <div class="article-summary-icon__bd">
    <?php while( have_rows('articles') ): the_row();
      // vars
      $article_title = get_sub_field('articles_title');
      $article_excerpt = get_sub_field('articles_excerpt');
      $article_link = get_sub_field('articles_link');

      $article_icon = get_sub_field('articles_icon');
      ?>

      <article>
        <h3><?php echo $article_title; ?></h3>
        <p><?php echo $article_excerpt; ?></p>
        <?php if( $article_icon ): ?>
        <p class="article-summary-icon__icon">
           <?php echo inline_svg($article_icon); ?>
        </p>
        <?php endif; ?>
        <p><a href="<?php echo $article_link['url']; ?>" class="btn">Learn More</a></p>
      </article>
    <?php endwhile; ?>
    </div>
  </div>
</div>
<?php endif; ?>
