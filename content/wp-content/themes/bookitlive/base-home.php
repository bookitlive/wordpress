<?php

use Roots\Sage\Setup;
use Roots\Sage\Wrapper;

?>

<!doctype html>
<html <?php language_attributes(); ?>>
  <?php get_template_part('templates/head'); ?>
  <body <?php body_class(); ?>>
    <!--[if IE]>
      <div class="alert alert-warning">
        <?php _e('You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.', 'sage'); ?>
      </div>
    <![endif]-->
    <?php
      do_action('get_header');
      get_template_part('templates/header');
    ?>
    <div class="wrap" role="document">
      <?php if( have_rows('hero', get_option('page_for_posts')) ): ?>
        <?php while( have_rows('hero', get_option('page_for_posts')) ): the_row(); ?>
          <?php
          $variation = get_sub_field('hero_variation');
          $sub_heading = get_sub_field('hero_sub_head');
          $main_heading = get_sub_field('hero_main_head');
          $content = get_sub_field('hero_text');
          $icon = get_sub_field('hero_icon');
          $has_cta = get_sub_field('hero_call_to_action');
          $button_text = get_sub_field('hero_button_text');
          $button_link = get_sub_field('hero_button_link');
          $bg_image = get_sub_field('hero_image');
          $display_only_bg_image = get_sub_field('hero_background_image_option');

          $variation_classes = array();

          if ($variation === 'left') {
            $variation_classes[] = 'hero--left-aligned';
          }

          if ($bg_image) {
            $variation_classes[] = 'hero--has-bg-image';
          }

          if ($display_only_bg_image) {
            $variation_classes[] = 'hero--has-full-image';
          }

          if ($main_heading):
            ?>
            <div class="hero<?php echo ' ' . join(' ', $variation_classes); ?>" <?php if($bg_image) echo ' style="background-image: url(' . $bg_image['sizes']['hero'] . ')"'; ?>>
              <div class="hero__bd">
                <div class="container">
                  <div class="hero__content">
                    <?php if($sub_heading): ?>
                      <div class="hero__subhead"><?php echo $sub_heading; ?></div>
                    <?php endif; ?>

                    <h1 class="hero__main-heading"><?php echo $main_heading; ?></h1>

                    <?php if($content): ?>
                      <p><?php echo $content; ?></p>
                    <?php endif; ?>

                    <?php if($has_cta): ?>
                      <p><a class="btn solid white" href="<?php echo $button_link['url']; ?>"><?php echo $button_text; ?></a></p>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>
        <?php endwhile; ?>
      <?php endif; ?>
      <div class="content container">
        <main id="main" class="main">
          <?php include Wrapper\template_path(); ?>
        </main><!-- /.main -->
        <?php if (Setup\display_sidebar()) : ?>
          <aside class="sidebar">
            <?php include Wrapper\sidebar_path(); ?>
          </aside><!-- /.sidebar -->
        <?php endif; ?>
      </div><!-- /.content -->
    </div><!-- /.wrap -->
    <?php
      do_action('get_footer');
      get_template_part('templates/footer');
      wp_footer();
    ?>
  </body>
</html>
