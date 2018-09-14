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
      <h3 class="trial-cta-form__heading">Integrate smart forms into<br>your user interface</h3>
      <p>See what we have to offer you and your clients. Embed BookitLive into your website</p>
      <p><a class="btn white solid" href="<?php the_permalink(71); ?>">Free Trial</a></p>
    </div>
  </div>
</div>
