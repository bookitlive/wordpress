<?php
/**
 * Article summary block
 */
?>

<div class="article-summary">
  <div class="container">
    <div class="article-summary__bd">
      <?php if( have_rows('articles_block') ): ?>
      	
      	<?php while( have_rows('articles_block') ): the_row();
      		// vars
          $article_block_title = get_sub_field('articles_block_title');
          $article_block_excerpt = get_sub_field('articles_block_excerpt');
          $article_block_link = get_sub_field('articles_block_link');
          $article_block_image = get_sub_field('articles_block_image');
      		?>

          <article>
            <div class="article-summary__img">
              <a href="<?php echo $article_block_link['url']; ?>" title="Learn more about <?php echo $article_block_title; ?>">
                <img src="<?php echo $article_block_image['url']; ?>" alt="<?php echo $article_block_image['alt']; ?>">
              </a>
            </div>
            <div class="article-summary__content">
              <h3><?php echo $article_block_title; ?></h3>
              <p><?php echo $article_block_excerpt; ?></p>
              <p><a href="<?php echo $article_block_link['url']; ?>" class="btn">Learn More</a></p>
            </div>
          </article>
      	<?php endwhile; ?>
      
      <?php endif; ?>
    </div>
  </div>
</div>
