<?php
  $layout = get_sub_field('content_diamond_image_block_layout');
  $image = get_sub_field('content_diamond_image_block_image');
  $content = get_sub_field('content_diamond_image_block_content');

  $class = '';

  switch ($layout) {
    case "img_last":
      $class = 'layout-diamond layout-diamond-last';
      break;
    case "img_first":
      $class = 'layout-diamond layout-diamond-first';
      break;
    default:
      $class = 'layout-diamond layout-diamond-first';
  }

?>
<?php if ($content): ?>
<div class="content-block content-block--diamond <?php echo $class; ?>">
  <div class="container">
    <div class="content-block__bd layout-row">
      <div class="content-block__column content-block__image layout-column">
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
