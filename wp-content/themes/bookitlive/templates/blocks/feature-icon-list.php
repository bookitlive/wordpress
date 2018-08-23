<?php if( have_rows('icon_list') ): ?>
  <?php while( have_rows('icon_list') ): the_row();  // Loop over the group ?>
    <ul class="icon-feature-list">
      <?php
      // Loop over the repeater field
      while( have_rows('icon_list_list_item') ): the_row();
        // Get icon field
        $icon = get_sub_field('icon_list_icon');
        $svg = '';
        // Get file extension
        $iconext = pathinfo($icon, PATHINFO_EXTENSION);

        // If icon exists and is an svg
        if( $icon && $iconext === 'svg' ) {
          // Append site url and inline svg
          $svg = file_get_contents( get_site_url() . $icon);
        }
      ?>
        <li>
          <span class="icon-feature-list__icon"><?php if( $svg ): echo $svg; endif; ?></span>
          <h3><?php the_sub_field('icon_list_heading'); ?></h3>
          <?php the_sub_field('icon_list_copy'); ?>
        </li>
      <?php endwhile; // End repeater ?>
    </ul>
  <?php endwhile; // End group ?>
<?php endif; ?>
