<?php if( have_rows('stacked_content_image_blocks') ): ?>
  <div class="block-content-image-callout">
    <?php while( have_rows('stacked_content_image_blocks') ): the_row();
      // vars
      $stacked_image = get_sub_field('stacked_content_image_image');
      $stacked_heading = get_sub_field('stacked_content_image_heading');
      $stacked_copy = get_sub_field('stacked_content_image_copy');
      ?>

      <div class="content-image-callout">
        <div class="content-image-callout__copy">
          <h3 class="content-image-callout__heading"><?php echo $stacked_heading ?></h3>
          <p><?php echo $stacked_copy; ?></p>
        </div>
        <div class="content-image-callout__image">
          <img src="<?php echo $stacked_image['url']; ?>" alt="<?php echo $stacked_image['alt'] ?>">
        </div>
      </div>

    <?php endwhile; ?>
  </div>
<?php endif; ?>

