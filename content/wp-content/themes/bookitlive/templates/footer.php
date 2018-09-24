<?php
use Roots\Sage\Setup;
if (Setup\display_global_cta()) :
  echo get_template_part('templates/blocks/trial-cta-form');
endif
?>
<footer class="content-info">
  <div class="container">
    <div class="copyright">
      &copy; Copyright 2008 - <?php echo date('Y'); ?> bookitlive<sup>&trade;</sup> International Pty. Ltd. All Rights Reserved.
    </div>

    <div class="footer-menus">
      <div class="footer-menu__top-level">
        <?php
        if (has_nav_menu('footer_one_navigation')) :
          wp_nav_menu(['theme_location' => 'footer_one_navigation', 'menu_class' => 'nav', 'walker' => new Walker_Nav_Menu()]);
        endif;
        ?>

        <ul class="social">
          <li><a href="https://www.facebook.com/pages/bookitlive/103528713021412">Facebook</a></li>
          <li><a href="https://twitter.com/bookitlive">Twitter</a></li>
          <li><a href="https://www.linkedin.com/company/bookitlive/">LinkedIn</a></li>
        </ul>

        <?php
        if (has_nav_menu('footer_two_navigation')) :
          wp_nav_menu(['theme_location' => 'footer_two_navigation', 'menu_class' => 'nav', 'walker' => new Walker_Nav_Menu()]);
        endif;
        ?>
      </div>

      <div class="footer-menu__features">
        <?php
        if (has_nav_menu('footer_three_navigation')) :
          wp_nav_menu(['theme_location' => 'footer_three_navigation', 'menu_class' => 'nav', 'walker' => new Walker_Nav_Menu()]);
        endif;
        ?>
    </div>

      <div class="footer-menu__industries">
        <?php
        if (has_nav_menu('footer_four_navigation')) :
          wp_nav_menu(['theme_location' => 'footer_four_navigation', 'menu_class' => 'nav', 'walker' => new Walker_Nav_Menu()]);
        endif;
        ?>
      </div>
    </div>
    <?php dynamic_sidebar('sidebar-footer'); ?>
  </div>
</footer>
