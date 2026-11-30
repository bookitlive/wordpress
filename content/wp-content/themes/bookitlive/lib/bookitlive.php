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

  // If passing through array
  // then assumed is WP attachment.
  if ( is_array($icon) ) {
    $iconurl = $icon['url'];
    $id = $icon['id'];
    $attachment = wp_get_attachment_image_src( $id, 'thumbnail' )[0];
  } else {
    // Otherwise assumed theme svg
    $iconurl = $icon;
    $attachment = $icon;
  }

  // Get file extension
  $iconext = pathinfo($iconurl, PATHINFO_EXTENSION);

  //If icon exists and is an svg
  if( $icon && $iconext === 'svg' ) {
    // Inline svg
    // Convert URL to filesystem path to avoid HTTP request
    $file_path = str_replace(
        content_url(),
        WP_CONTENT_DIR,
        $attachment
    );
    $icon = file_get_contents( $file_path );
  } elseif( $icon && $iconext === 'png' || $iconext === 'jpg') {
    // Otherwise output as a standard image
    $icon = '<img src="'. $iconurl .'" />';
  }

  return $icon;
}

/**
 * Deregister WP jquery
 * Add our version
 */
function replace_core_jquery_version() {
  wp_deregister_script( 'jquery' );
  wp_register_script( 'jquery', "https://code.jquery.com/jquery-3.7.1.min.js", array(), '3.7.1', true );
}
add_action( 'wp_enqueue_scripts', 'replace_core_jquery_version' );

/**
 * Custom Recent_Posts widget class
 * Based off core Recent posts
 *
 * @since 2.8.0
 */
class bookitlive_Widget_Recent_Posts extends WP_Widget {

  function __construct() {
    $widget_ops = array('classname' => 'bookitlive_widget_recent_entries', 'description' => __( "The most recent posts on your site") );
    parent::__construct('bookitlive_recent-posts', __('Bookitlive Recent Posts'), $widget_ops);
    $this->alt_option_name = 'bookitlive_widget_recent_entries';

    add_action( 'save_post', array($this, 'flush_widget_cache') );
    add_action( 'deleted_post', array($this, 'flush_widget_cache') );
    add_action( 'switch_theme', array($this, 'flush_widget_cache') );
  }

  function widget($args, $instance) {
    $cache = wp_cache_get('bookitlive_widget_recent_posts', 'widget');

    if ( !is_array($cache) )
      $cache = array();

    if ( ! isset( $args['widget_id'] ) )
      $args['widget_id'] = $this->id;

    if ( isset( $cache[ $args['widget_id'] ] ) ) {
      echo $cache[ $args['widget_id'] ];
      return;
    }

    ob_start();
    extract($args);

    $number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 10;
    if ( ! $number )
      $number = 10;

    $r = new WP_Query( apply_filters( 'widget_posts_args', array( 'posts_per_page' => $number, 'no_found_rows' => true, 'post_status' => 'publish', 'ignore_sticky_posts' => true ) ) );
    if ($r->have_posts()) :
      ?>
      <?php echo $before_widget; ?>
      <ul>
        <?php while ( $r->have_posts() ) : $r->the_post(); ?>
          <li>
            <time datetime="<?php echo get_the_date('c'); ?>" class="post-date"><?php echo get_the_date('l, jS F Y'); ?></time>
            <a href="<?php the_permalink() ?>" title="<?php echo esc_attr( get_the_title() ? get_the_title() : get_the_ID() ); ?>"><?php if ( get_the_title() ) the_title(); else the_ID(); ?></a>
          </li>
        <?php endwhile; ?>
      </ul>
      <?php echo $after_widget; ?>
      <?php
      // Reset the global $the_post as this query will have stomped on it
      wp_reset_postdata();

    endif;

    $cache[$args['widget_id']] = ob_get_flush();
    wp_cache_set('bookitlive_widget_recent_posts', $cache, 'widget');
  }

  function update( $new_instance, $old_instance ) {
    $instance = $old_instance;
    $instance['number'] = (int) $new_instance['number'];
    $this->flush_widget_cache();

    $alloptions = wp_cache_get( 'alloptions', 'options' );
    if ( isset($alloptions['bookitlive_widget_recent_entries']) )
      delete_option('bookitlive_widget_recent_entries');

    return $instance;
  }

  function flush_widget_cache() {
    wp_cache_delete('bookitlive_widget_recent_posts', 'widget');
  }

  function form( $instance ) {
    $number = isset( $instance['number'] ) ? absint( $instance['number'] ) : 3;
    ?>
    <p><label for="<?php echo $this->get_field_id( 'number' ); ?>"><?php _e( 'Number of posts to show:' ); ?></label>
      <input id="<?php echo $this->get_field_id( 'number' ); ?>" name="<?php echo $this->get_field_name( 'number' ); ?>" type="text" value="<?php echo $number; ?>" size="3" /></p>
    <?php
  }
}

function bookitlive_register_custom_widgets() {
  register_widget( 'bookitlive_Widget_Recent_Posts' );
}
add_action( 'widgets_init', 'bookitlive_register_custom_widgets' );


/**
 * Load a component into a template while supplying data.
 *
 * @param string $slug The slug name for the generic template.
 * @param array $params An associated array of data that will be extracted into the templates scope
 * @param bool $output Whether to output component or return as string.
 * @return string
 */
function get_component($slug, array $params = array(), $output = true) {
  if(!$output) ob_start();
  if (!$template_file = locate_template("templates/blocks/{$slug}.php", false, false)) {
    trigger_error(sprintf(__('Error locating %s for inclusion', 'sage'), $file), E_USER_ERROR);
  }
  extract($params, EXTR_SKIP);
  require($template_file);
  if(!$output) return ob_get_clean();
}

// with wordpress under a sub-folder, change references to the homepage
// directly to the root domain where the main site is actually located
function bookitlive_root_home_url($url)
{
  return $url === 'WP_HOME' ? dirname($url) : $url;
}
add_filter( 'home_url', 'bookitlive_root_home_url');
