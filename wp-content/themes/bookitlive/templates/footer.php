<?php
use Roots\Sage\Setup;
if (Setup\display_global_cta()) :
  echo get_template_part('templates/blocks/trial-cta-form');
endif
?>
<footer class="content-info">
  <div class="container">
    <div class="copyright">
      &copy; Copyright 2008 - 2018 bookitlive<sup>&trade;</sup> International Pty. Ltd. All Rights Reserved.
    </div>

    <div class="footer-menus">
      <div class="footer-menu__top-level">
        <?php
        if (has_nav_menu('footer_one_navigation')) :
          wp_nav_menu(['theme_location' => 'footer_one_navigation', 'menu_class' => 'nav', 'walker' => new Walker_Nav_Menu()]);
        endif;
        ?>

        <ul class="social">
          <li><a href="#">Social</a></li>
          <li><a href="#">Social</a></li>
          <li><a href="#">Social</a></li>
        </ul>

        <ul id="menu-footer-two" class="nav">
          <li class="menu-item">
            <a href="#">Terms &amp; Conditions</a>
          </li>
          <li class="menu-item">
            <a href="#">FAQ</a>
          </li>
          <li class="menu-item">
            <a href="#">Security</a>
          </li>
        </ul>
      </div>

      <div class="footer-menu__features">
        <?php
        if (has_nav_menu('footer_three_navigation')) :
          wp_nav_menu(['theme_location' => 'footer_three_navigation', 'menu_class' => 'nav', 'walker' => new Walker_Nav_Menu()]);
        endif;
        ?>
<!--        <h4>Features</h4>-->
<!--      <ul id="menu-footer-two" class="nav nav--ft-two">-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Accept Online Payments</a>-->
<!--        </li>-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Appointment Reminders</a>-->
<!--        </li>-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Client Management</a>-->
<!--        </li>-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Branding</a>-->
<!--        </li>-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Smart Forms</a>-->
<!--        </li>-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Course &amp; Class Bookings</a>-->
<!--        </li>-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Notification Templates</a>-->
<!--        </li>-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Phone Bookings &amp; Virtual Receptionist</a>-->
<!--        </li>-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Booking Widgets</a>-->
<!--        </li>-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Voucher &amp; Coupon Codes</a>-->
<!--        </li>-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Flexible Booking Scheduling</a>-->
<!--        </li>-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Mini Website</a>-->
<!--        </li>-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Promotions</a>-->
<!--        </li>-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Smartphone &amp; Tablet Compatible</a>-->
<!--        </li>-->
<!--        <li class="menu-item">-->
<!--          <a href="#">Scheduling Downtime</a>-->
<!--        </li>-->
<!--      </ul>-->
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
