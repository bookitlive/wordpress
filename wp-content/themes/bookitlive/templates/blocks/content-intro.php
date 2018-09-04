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
		?>

    <?php if ($heading || $content): ?>
    <div class="intro-block<?php if($icon) echo ' intro-block--has-icon'; ?>">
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
    </div>
    <?php endif; ?>

	<?php endwhile; ?>
<?php endif; ?>

