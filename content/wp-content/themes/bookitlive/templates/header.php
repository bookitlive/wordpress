<header class="banner">
  <a class="skip-links" href="#main">Skip to main content</a>
  <div class="container">
    <nav id="nav-primary" class="nav-primary">
      <?php
      if (has_nav_menu('primary_navigation')) :
        wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'nav']);
      endif;
      ?>
    </nav>
    <a class="brand" href="<?=defined('WP_PROXYURL') ? WP_PROXYURL : esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
    <div class="banner__actions">
      <a class="btn btn-primary" href="<?php the_permalink(71) ?>">Free trial</a>
      <a class="btn btn-primary" href="/login">Login</a>
      <a class="search-link" href="<?php the_permalink(1248); ?>">
        <span class="sr-only">Search Businesses</span>
        <?php
          $icon = get_template_directory_uri() . '/dist/images/icon-search.svg';
          echo inline_svg($icon);
        ?>
      </a>
    </div>
  </div>
</header>
