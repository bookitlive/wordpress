<?php
$image = get_sub_field('full_image_image');
?>
<div class="image-block">
  <div class="container">
    <div class="image-block__bd">
      <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
    </div>
  </div>
</div>
