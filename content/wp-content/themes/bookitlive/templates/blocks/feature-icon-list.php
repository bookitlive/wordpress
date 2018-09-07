<?php if( have_rows('icon_list') ): ?>
  <?php while( have_rows('icon_list') ): the_row();  // Loop over the group ?>
    <?php
    $list_layout = get_sub_field('icon_list_list_layout');

    $list_class = '';

    switch ($list_layout) {
      case "vertical":
        $list_class = 'icon-feature-list--vertical';
        break;
      case "stacked":
        $list_class = 'icon-feature-list--stacked';
        break;
      default:
        $list_class = 'icon-feature-list--vertical';
    }
    ?>
    <ul class="icon-feature-list <?php echo $list_class; ?>">
      <?php
      // Loop over the repeater field
      while( have_rows('icon_list_list_item') ): the_row();
        // Get icon field
        $icon = get_sub_field('icon_list_icon');
      ?>
        <li>
          <span class="icon-feature-list__icon"><?php if( $icon ): echo inline_svg($icon); endif; ?></span>
          <h3><?php the_sub_field('icon_list_heading'); ?></h3>
          <?php the_sub_field('icon_list_copy'); ?>
        </li>
      <?php endwhile; // End repeater ?>
    </ul>
  <?php endwhile; // End group ?>
<?php endif; ?>
