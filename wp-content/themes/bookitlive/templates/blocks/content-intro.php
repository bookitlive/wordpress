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

    $svg = '';
    // Get file extension
    $iconext = pathinfo($icon, PATHINFO_EXTENSION);

    // If icon exists and is an svg
    if( $icon && $iconext === 'svg' ) {
      // Append site url and inline svg
      $svg = file_get_contents( get_site_url() . $icon);
    }
		?>

    <?php if ($heading || $content): ?>
    <div class="intro-block<?php if($svg) echo ' intro-block--has-icon'; ?>">
      <div class="container">
        <?php if($svg): ?>
        <div class="intro-block__icon">
          <?php echo $svg; ?>
        </div>
        <?php endif; ?>
        <div class="intro-block__bd">
          <?php if($heading): ?>
          <h2><?php echo $heading; ?></h2>
          <?php endif; ?>

          <?php echo $content; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

	<?php endwhile; ?>
<?php endif; ?>

