<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<?php if (defined('WP_PROXYURL')): ?>
  <link rel="shortcut icon" href="<?=WP_PROXYURL; ?>/favicon.ico"/>
  <link rel="apple-touch-icon" href="<?=WP_PROXYURL; ?>/images/touch-icon-iphone.png" />
  <link rel="apple-touch-icon" sizes="72x72" href="<?=WP_PROXYURL; ?>/images/touch-icon-ipad.png" />
  <link rel="apple-touch-icon" sizes="114x114" href="<?=WP_PROXYURL; ?>/images/touch-icon-iphone4.png" />
<?php endif; ?>

  <!-- Google Tag Manager -->
 <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-TJM73Z3K');</script>
  <!-- End Google Tag Manager -->

  <!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-65746838-1"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'UA-65746838-1');
  </script>

  <?php wp_head(); ?>
</head>
