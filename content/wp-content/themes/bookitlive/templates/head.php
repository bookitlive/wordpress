<head>
  <!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-65746838-1"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'UA-65746838-1');
  </script>

  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<?php if (defined('WP_PROXYURL')): ?>
  <link rel="shortcut icon" href="<?=WP_PROXYURL; ?>/favicon.ico"/>
  <link rel="apple-touch-icon" href="<?=WP_PROXYURL; ?>/images/touch-icon-iphone.png" />
  <link rel="apple-touch-icon" sizes="72x72" href="<?=WP_PROXYURL; ?>/images/touch-icon-ipad.png" />
  <link rel="apple-touch-icon" sizes="114x114" href="<?=WP_PROXYURL; ?>/images/touch-icon-iphone4.png" />
<?php endif; ?>
  <?php wp_head(); ?>
</head>
