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
    <a class="brand" href="<?=defined('WP_PROXYURL') ? WP_PROXYURL : esc_url(home_url('/')); ?>">
      <span class="sr-only"><?php bloginfo('name'); ?></span>
      <span class="logo">
        <?php
        $logo = get_template_directory_uri() . '/dist/images/logo.svg';
        $logomark = get_template_directory_uri() . '/dist/images/logo-logomark.svg';

        echo '<span class="logomark">' . inline_svg($logomark) . '</span>';
        echo '<span class="logotext">' . inline_svg($logo) . '</span>';
        ?>
      </span>
    </a>
    <div class="banner__actions">
      <a class="btn btn-primary" href="<?php the_permalink(71) ?>">Free trial</a>
      <a class="btn btn-primary" href="/login">Login</a>
<?php if (0):{ // 2021-06-04 terry: switching of search ?>
      <a class="search-link" href="<?php the_permalink(1248); ?>">
        <span class="sr-only">Search Businesses</span>
        <?php
          $icon = get_template_directory_uri() . '/dist/images/icon-search.svg';
          echo inline_svg($icon);
        ?>
      </a>
<?php }endif; ?>
    </div>
  </div>
</header>
