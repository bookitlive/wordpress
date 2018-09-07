<?php
  $layout = get_sub_field('image_content_block_layout');
  $image = get_sub_field('image_content_block_image');
  $content = get_sub_field('image_content_block_content');

  $class = '';

  switch ($layout) {
    case "third_last":
      $class = 'layout-twothird-third';
      break;
    case "third_first":
      $class = 'layout-third-twothird';
      break;
    default:
      $class = 'layout-third-twothird';
  }

?>
<?php if ($content): ?>
<div class="content-block <?php echo $class; ?>">
  <div class="container">
    <div class="content-block__bd layout-row">
      <div class="content-block__column layout-column">
        <?php if ($image):  ?>
        <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
        <?php endif; ?>
      </div>
      <div class="content-block__column layout-column">
        <?php echo $content; ?>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
