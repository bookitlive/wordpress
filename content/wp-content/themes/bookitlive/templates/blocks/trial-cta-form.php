<?php
/**
 * Trial CTA form
 */
?>

<div class="trial-cta-form">
  <div class="container">
    <div class="trial-cta-form__bd">
      <div class="trial-cta-form__icon">
        <?php echo file_get_contents(get_template_directory_uri() . '/dist/images/logomark-white.svg'); ?>
      </div>
      <h3 class="trial-cta-form__heading">Are you a big business that needs a custom online booking solution?</h3>
      <p>See what we have to offer you and your customers.</p>
      <p><a class="btn white solid" href="<?php the_permalink(815); ?>">Learn More</a></p>
    </div>
  </div>
</div>
