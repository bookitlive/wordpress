<?php
/**
 * Intro block
 */
?>

<?php if( have_rows('intro') ): ?>
	<?php while( have_rows('intro') ): the_row();
		// vars
    $heading = get_sub_field('intro_heading');
    $content = get_sub_field('intro_text');
    $icon = get_sub_field('intro_icon');
    $intro_layout = get_sub_field('intro_layout');
    $bg_image = get_sub_field('intro_image');

    $intro_class = '';

    switch ($intro_layout) {
      case "with_icon":
        $intro_class = 'intro-block--has-icon';
        break;
      case "simple":
        $intro_class = 'intro-block--simple';
        break;
      case "with_image":
        $intro_class = 'intro-block--has-image';
        break;
      default:
        $intro_class = 'intro-block--simple';
    }

		?>

    <?php if ($heading || $content): ?>
    <div class="intro-block<?php echo ' ' . $intro_class; ?>">
      <div class="container">
        <?php if($icon): ?>
        <div class="intro-block__icon">
          <?php echo inline_svg($icon); ?>
        </div>
        <?php endif; ?>
        <div class="intro-block__bd">
          <?php if($heading): ?>
          <h2><?php echo $heading; ?></h2>
          <?php endif; ?>

          <?php echo $content; ?>
        </div>
      </div>
      <?php if( $bg_image ): ?>
        <div class="intro-block__image">
          <div style="background-image: url(<?php echo $bg_image['url']; ?>);"></div>
        </div>
      <?php endif; ?>
    </div>
    <?php endif; ?>

	<?php endwhile; ?>
<?php endif; ?>

