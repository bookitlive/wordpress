<?php

/**
 * Registers the `businesses` post type.
 */
function businesses_init() {
  register_post_type( 'businesses', array(
    'labels'                => array(
      'name'                  => __( 'Businesses', 'sage' ),
      'singular_name'         => __( 'Business', 'sage' ),
      'all_items'             => __( 'All Businesses', 'sage' ),
      'archives'              => __( 'Business Archives', 'sage' ),
      'attributes'            => __( 'Business Attributes', 'sage' ),
      'insert_into_item'      => __( 'Insert into Business', 'sage' ),
      'uploaded_to_this_item' => __( 'Uploaded to this Businesses', 'sage' ),
      'featured_image'        => _x( 'Featured Image', 'businesses', 'sage' ),
      'set_featured_image'    => _x( 'Set featured image', 'businesses', 'sage' ),
      'remove_featured_image' => _x( 'Remove featured image', 'businesses', 'sage' ),
      'use_featured_image'    => _x( 'Use as featured image', 'businesses', 'sage' ),
      'filter_items_list'     => __( 'Filter Businesses list', 'sage' ),
      'items_list_navigation' => __( 'Businesses list navigation', 'sage' ),
      'items_list'            => __( 'Businesses list', 'sage' ),
      'new_item'              => __( 'New Business', 'sage' ),
      'add_new'               => __( 'Add New', 'sage' ),
      'add_new_item'          => __( 'Add New Business', 'sage' ),
      'edit_item'             => __( 'Edit Business', 'sage' ),
      'view_item'             => __( 'View Business', 'sage' ),
      'view_items'            => __( 'View Businesses', 'sage' ),
      'search_items'          => __( 'Search Businesses', 'sage' ),
      'not_found'             => __( 'No Businesses found', 'sage' ),
      'not_found_in_trash'    => __( 'No Business found in trash', 'sage' ),
      'parent_item_colon'     => __( 'Parent Business:', 'sage' ),
      'menu_name'             => __( 'Businesses', 'sage' ),
    ),
    'public'                => true,
    'hierarchical'          => false,
    'show_ui'               => true,
    'show_in_nav_menus'     => true,
    'supports'              => array( 'title' ),
    'has_archive'           => true,
    'rewrite'               => array( 'slug' => 'business' ),
    'query_var'             => true,
    'menu_icon'             => 'dashicons-building',
    'show_in_rest'          => true,
    'rest_base'             => 'business',
    'rest_controller_class' => 'WP_REST_Posts_Controller',
  ) );

}
add_action( 'init', 'businesses_init' );

/**
 * Sets the post updated messages for the `businesses` post type.
 *
 * @param  array $messages Post updated messages.
 * @return array Messages for the `businesses` post type.
 */
function businesses_updated_messages( $messages ) {
  global $post;

  $permalink = get_permalink( $post );

  $messages['businesses'] = array(
    0  => '', // Unused. Messages start at index 1.
    /* translators: %s: post permalink */
    1  => sprintf( __( 'Business updated. <a target="_blank" href="%s">View Business</a>', 'sage' ), esc_url( $permalink ) ),
    2  => __( 'Custom field updated.', 'sage' ),
    3  => __( 'Custom field deleted.', 'sage' ),
    4  => __( 'Business updated.', 'sage' ),
    /* translators: %s: date and time of the revision */
    5  => isset( $_GET['revision'] ) ? sprintf( __( 'Business restored to revision from %s', 'sage' ), wp_post_revision_title( (int) $_GET['revision'], false ) ) : false,
    /* translators: %s: post permalink */
    6  => sprintf( __( 'Business published. <a href="%s">View Business</a>', 'sage' ), esc_url( $permalink ) ),
    7  => __( 'Business saved.', 'sage' ),
    /* translators: %s: post permalink */
    8  => sprintf( __( 'Business submitted. <a target="_blank" href="%s">Preview Business</a>', 'sage' ), esc_url( add_query_arg( 'preview', 'true', $permalink ) ) ),
    /* translators: 1: Publish box date format, see https://secure.php.net/date 2: Post permalink */
    9  => sprintf( __( 'Business scheduled for: <strong>%1$s</strong>. <a target="_blank" href="%2$s">Preview Business</a>', 'sage' ),
      date_i18n( __( 'M j, Y @ G:i' ), strtotime( $post->post_date ) ), esc_url( $permalink ) ),
    /* translators: %s: post permalink */
    10 => sprintf( __( 'Business draft updated. <a target="_blank" href="%s">Preview Business</a>', 'sage' ), esc_url( add_query_arg( 'preview', 'true', $permalink ) ) ),
  );

  return $messages;
}
add_filter( 'post_updated_messages', 'businesses_updated_messages' );

/**
 * Registers the `business_type` taxonomy,
 * for use with 'bussinesses'.
 */
function business_type_init() {
  register_taxonomy( 'business_type', array( 'businesses' ), array(
    'hierarchical'      => true,
    'public'            => true,
    'show_in_nav_menus' => true,
    'show_ui'           => true,
    'show_admin_column' => false,
    'query_var'         => true,
    'rewrite'           => true,
    'capabilities'      => array(
      'manage_terms'  => 'edit_posts',
      'edit_terms'    => 'edit_posts',
      'delete_terms'  => 'edit_posts',
      'assign_terms'  => 'edit_posts',
    ),
    'labels'            => array(
      'name'                       => __( 'Business Types', 'sage' ),
      'singular_name'              => _x( 'Business Type', 'taxonomy general name', 'sage' ),
      'search_items'               => __( 'Search Business Types', 'sage' ),
      'popular_items'              => __( 'Popular Business Types', 'sage' ),
      'all_items'                  => __( 'All Business Types', 'sage' ),
      'parent_item'                => __( 'Parent Business Type', 'sage' ),
      'parent_item_colon'          => __( 'Parent Business Type:', 'sage' ),
      'edit_item'                  => __( 'Edit Business Type', 'sage' ),
      'update_item'                => __( 'Update Business Type', 'sage' ),
      'view_item'                  => __( 'View Business Type', 'sage' ),
      'add_new_item'               => __( 'New Business Type', 'sage' ),
      'new_item_name'              => __( 'New Business Type', 'sage' ),
      'separate_items_with_commas' => __( 'Separate Business Types with commas', 'sage' ),
      'add_or_remove_items'        => __( 'Add or remove Business Types', 'sage' ),
      'choose_from_most_used'      => __( 'Choose from the most used Business Types', 'sage' ),
      'not_found'                  => __( 'No Business Types found.', 'sage' ),
      'no_terms'                   => __( 'No Business Types', 'sage' ),
      'menu_name'                  => __( 'Business Types', 'sage' ),
      'items_list_navigation'      => __( 'Business Types list navigation', 'sage' ),
      'items_list'                 => __( 'Business Types list', 'sage' ),
      'most_used'                  => _x( 'Most Used', 'business_type', 'sage' ),
      'back_to_items'              => __( '&larr; Back to Business Types', 'sage' ),
    ),
    'show_in_rest'      => true,
    'rest_base'         => 'business_type',
    'rest_controller_class' => 'WP_REST_Terms_Controller',
  ) );

}
add_action( 'init', 'business_type_init' );

/**
 * Sets the post updated messages for the `business_type` taxonomy.
 *
 * @param  array $messages Post updated messages.
 * @return array Messages for the `business_type` taxonomy.
 */
function business_type_updated_messages( $messages ) {

  $messages['business_type'] = array(
    0 => '', // Unused. Messages start at index 1.
    1 => __( 'Business Type added.', 'sage' ),
    2 => __( 'Business Type deleted.', 'sage' ),
    3 => __( 'Business Type updated.', 'sage' ),
    4 => __( 'Business Type not added.', 'sage' ),
    5 => __( 'Business Type not updated.', 'sage' ),
    6 => __( 'Business Types deleted.', 'sage' ),
  );

  return $messages;
}
add_filter( 'term_updated_messages', 'business_type_updated_messages' );
