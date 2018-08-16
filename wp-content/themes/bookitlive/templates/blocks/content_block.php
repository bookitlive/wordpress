<?php if(get_sub_field('content_block')): ?>
<div class="content-block center layout-content-full">
  <div class="container">
    <div class="content-block__bd layout-row">
      <div class="content-block__column layout-column">
        <?php the_sub_field('content_block'); ?>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
