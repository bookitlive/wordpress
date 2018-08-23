
<?php if(get_sub_field('first_content_block') || get_sub_field('second_content_block') || get_sub_field('third_content_block')): ?>
<div class="content-block content-block--thirds layout-content-thirds">
  <div class="container">
    <div class="content-block__bd layout-row">
      <div class="content-block__column layout-column">
        <?php the_sub_field('first_content_block'); ?>
      </div>
      <div class="content-block__column layout-column">
        <?php the_sub_field('second_content_block'); ?>
      </div>
      <div class="content-block__column layout-column">
        <?php the_sub_field('third_content_block'); ?>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
