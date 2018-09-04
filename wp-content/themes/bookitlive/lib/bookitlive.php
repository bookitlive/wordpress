<?php
/**
 * Add custom style to the admin WYSIWYG editor
 *
 * @param $buttons
 *
 * @return mixed
 */

Use Roots\Sage\Setup;

function custom_tinymce_buttons( $buttons ) {
  array_unshift( $buttons, 'styleselect' );
  return $buttons;
}
add_filter( 'mce_buttons', 'custom_tinymce_buttons' );


/**
 * Array of formats for TinyMCE
 *
 * @param $settings
 *
 * @return mixed
 */
function tiny_mce_before_init( $settings ) {
  $style_formats = array(
    array(
      'title' => 'Button',
      'selector' => 'a',
      'classes' => 'btn'
    ),
    array(
      'title' => 'Button primary',
      'selector' => 'a',
      'classes' => 'btn btn-primary'
    ),
    array(
      'title' => 'Styled tick list',
      'selector' => 'ul',
      'classes' => 'tick-list'
    ),
    array(
      'title' => 'Split Styled tick list',
      'selector' => 'ul',
      'classes' => 'tick-list--split'
    ),
    array(
      'title' => 'Lead Paragraph',
      'selector' => 'p',
      'classes' => 'lead'
    ),
    array(
      'title' => 'Lead LG Paragraph',
      'selector' => 'p',
      'classes' => 'lead--lg'
    )
  );
  $settings['style_formats'] = json_encode( $style_formats );
  return $settings;
}
add_filter( 'tiny_mce_before_init', 'tiny_mce_before_init' );

// Disable WP metabox style to speed up admin rendering
add_filter('acf/settings/remove_wp_meta_box', '__return_true');


/**
 * Function to group pages/templates and use a custom base wrapper
 * template
 *
 * @param $templates
 *
 * @return mixed
 */
function wrap_base_templates($templates) {
  if (Setup\container_page()) {
    array_unshift($templates, 'base-container.php');
  }
  return $templates;
}
add_filter('sage/wrap_base', 'wrap_base_templates');


/**
 * Defer Gravity form scripts to footer for non AJAX forms
 */
add_filter( 'gform_init_scripts_footer', '__return_true' );

if( function_exists('acf_add_options_page') ) {

  acf_add_options_page(array(
    'page_title' 	=> 'Theme Options',
    'parent_slug' => 'themes.php',
  ));

}

/**
 * Render SVG icons inline
 *
 * @param $icon
 *
 * @return bool|string
 */
function inline_svg( $icon ) {
  // Get file extension
  $iconext = pathinfo($icon, PATHINFO_EXTENSION);

  // If icon exists and is an svg
  if( $icon && $iconext === 'svg' ) {
    // Append site url and inline svg
    $icon = file_get_contents( get_site_url() . $icon);
  } elseif( $icon && $iconext === 'png' || $iconext === 'jpg') {
    $icon = '<img src="'. $icon .'" />';
  }

  return $icon;
}

function replace_core_jquery_version() {
  wp_deregister_script( 'jquery' );
  wp_register_script( 'jquery', "https://code.jquery.com/jquery-3.3.1.min.js", array(), '3.1.1' );
}
add_action( 'wp_enqueue_scripts', 'replace_core_jquery_version' );
