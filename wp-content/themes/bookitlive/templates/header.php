<header class="banner">
  <div class="container">
    <nav id="nav-primary" class="nav-primary">
      <?php
      if (has_nav_menu('primary_navigation')) :
        wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'nav']);
      endif;
      ?>
    </nav>
    <a class="brand" href="<?= esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
    <div class="banner__actions">
      <a class="btn btn-primary" href="#">Free trial</a><a class="btn btn-primary" href="#">Login</a>
    </div>
  </div>
</header>
