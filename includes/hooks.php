<?php 
defined( 'ABSPATH' ) || exit;
// Register Custom Post Type
function pzstrloc_store_post_type() {

	$labels = array(
		'name'                  => _x( 'Stores', 'Post Type General Name', 'pz-store-locator' ),
		'singular_name'         => _x( 'Store', 'Post Type Singular Name', 'pz-store-locator' ),
		'menu_name'             => __( 'Stores', 'pz-store-locator' ),
		'name_admin_bar'        => __( 'Store', 'pz-store-locator' ),
		'archives'              => __( 'Store Archives', 'pz-store-locator' ),
		'attributes'            => __( 'Store Attributes', 'pz-store-locator' ),
		'parent_item_colon'     => __( 'Parent Store:', 'pz-store-locator' ),
		'all_items'             => __( 'All Stores', 'pz-store-locator' ),
		'add_new_item'          => __( 'Add New Store', 'pz-store-locator' ),
		'add_new'               => __( 'Add New', 'pz-store-locator' ),
		'new_item'              => __( 'New Store', 'pz-store-locator' ),
		'edit_item'             => __( 'Edit Store', 'pz-store-locator' ),
		'update_item'           => __( 'Update Store', 'pz-store-locator' ),
		'view_item'             => __( 'View Store', 'pz-store-locator' ),
		'view_items'            => __( 'View Stores', 'pz-store-locator' ),
		'search_items'          => __( 'Search Store', 'pz-store-locator' ),
		'not_found'             => __( 'Not found', 'pz-store-locator' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'pz-store-locator' ),
		'featured_image'        => __( 'Featured Image', 'pz-store-locator' ),
		'set_featured_image'    => __( 'Set featured image', 'pz-store-locator' ),
		'remove_featured_image' => __( 'Remove featured image', 'pz-store-locator' ),
		'use_featured_image'    => __( 'Use as featured image', 'pz-store-locator' ),
		'insert_into_item'      => __( 'Insert into item', 'pz-store-locator' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'pz-store-locator' ),
		'items_list'            => __( 'Stores list', 'pz-store-locator' ),
		'items_list_navigation' => __( 'Stores list navigation', 'pz-store-locator' ),
		'filter_items_list'     => __( 'Filter items list', 'pz-store-locator' ),
	);
	$args = array(
		'label'                 => __( 'Store', 'pz-store-locator' ),
		'description'           => __( 'List of Stores', 'pz-store-locator' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'thumbnail'),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
    	'menu_icon'             => 'dashicons-location',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => false,
		'exclude_from_search'   => true,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
    	'rewrite'               => array( 'slug' => 'stores' ),
	);
	register_post_type( 'pz-stores', $args );

}
add_action( 'init', 'pzstrloc_store_post_type', 0 );

// Meta boxes
function pzstrloc_render_meta_box(){
    global $post;
    include_once PZSTRLOC_PATH . 'templates/meta-box.php';
}
function pzstrloc_custom_meta_boxes( $post_type, $post ) {
    add_meta_box( 
        'pzstrloc-meta-box',
        __( 'Store Information', 'pz-store-locator' ),
        'pzstrloc_render_meta_box',
        'pz-stores',
        'normal',
        'default'
    );
}
add_action( 'add_meta_boxes', 'pzstrloc_custom_meta_boxes', 10, 2 );

// Save meatabox hooke
function pzstrloc_save_custom_meta_boxes( $post_id, $post ){

	if ( ! isset( $_POST['pzstrloc_nonce_field'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pzstrloc_nonce_field'] ) ), 'pzstrloc_action' )
	) {
		return false;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return false;
	}

	$text_fields = array(
		'pzstrloc_lat',
		'pzstrloc_lng',
		'pzstrloc_street',
		'pzstrloc_city',
		'pzstrloc_state',
		'pzstrloc_zipcode',
		'pzstrloc_country',
		'pzstrloc_phone',
		'pzstrloc_time',
	);
	foreach ( $text_fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}
	if ( isset( $_POST['pzstrloc_email'] ) ) {
		update_post_meta( $post_id, 'pzstrloc_email', sanitize_email( wp_unslash( $_POST['pzstrloc_email'] ) ) );
	}
	if ( isset( $_POST['pzstrloc_website'] ) ) {
		update_post_meta( $post_id, 'pzstrloc_website', esc_url_raw( wp_unslash( $_POST['pzstrloc_website'] ) ) );
	}

	// Saving time schedule
	$store_time = array_keys( pzstrloc_store_timing() );
	foreach ( $store_time as $time_slot ) {
		$time_key = $time_slot . '_time';
		if ( ! isset( $_POST[ $time_key ] ) || ! is_array( $_POST[ $time_key ] ) ) {
			continue;
		}

		$time_slots = array();
		$posted_slots = map_deep( wp_unslash( $_POST[ $time_key ] ), 'sanitize_text_field' );
		foreach ( $posted_slots as $slot ) {
			if ( ! is_array( $slot ) ) {
				continue;
			}
			$time_slots[] = array(
				'time_start' => isset( $slot['time_start'] ) ? $slot['time_start'] : '',
				'time_end'   => isset( $slot['time_end'] ) ? $slot['time_end'] : '',
			);
		}
		update_post_meta( $post_id, $time_key, $time_slots );

		// ---- SAVE AVAILABILITY CHECKBOX ----
		$available_key = $time_slot . '_available';
		update_post_meta( $post_id, $available_key, isset( $_POST[ $available_key ] ) ? '1' : '0' );
	}
}
add_action('save_post_pz-stores', 'pzstrloc_save_custom_meta_boxes', 10, 2);

function pzstrloc_set_settings() {
  add_submenu_page(
    'edit.php?post_type=pz-stores',
    __( 'Store Settings', 'pz-store-locator' ),
    __( 'Settings', 'pz-store-locator' ),
    'manage_options',
    'pz-stores-settings',
    'pzstrloc_settings_page_callback'
  );
}
add_action( 'admin_menu', 'pzstrloc_set_settings' );

function pzstrloc_settings_page_callback() {
  include_once PZSTRLOC_PATH . 'templates/admin-settings.php';
}

function pzstrloc_register_settings(){
  register_setting(
    'pzstrloc_settings_group',
    'pzstrloc_settings',
    array(
      'type'              => 'array',
      'sanitize_callback' => 'pzstrloc_sanitize_settings',
      'default'           => array(),
    )
  );
}

/**
 * Sanitize the state links option: a list of array( 'name' => ..., 'url' => ... ).
 *
 * @param mixed $input Submitted value.
 * @return array
 */
function pzstrloc_sanitize_settings( $input ) {
  $sanitized = array();

  if ( ! is_array( $input ) ) {
    return $sanitized;
  }

  foreach ( $input as $row ) {
    if ( ! is_array( $row ) ) {
      continue;
    }

    $name = isset( $row['name'] ) ? sanitize_text_field( $row['name'] ) : '';
    $url  = isset( $row['url'] ) ? esc_url_raw( $row['url'] ) : '';

    if ( '' === $name && '' === $url ) {
      continue;
    }

    $sanitized[] = array(
      'name' => $name,
      'url'  => $url,
    );
  }

  return $sanitized;
}
add_action( 'admin_init', 'pzstrloc_register_settings' );

function pzstrloc_template($template) {
  global $post;   
  if( $post && $post->post_type !=  'pz-stores'){
    return $template;
  }
  if( is_single() ){
    if ( file_exists( PZSTRLOC_PATH . 'templates/single.php' ) ) {
      return PZSTRLOC_PATH . 'templates/single.php';
    }
  }
  return $template;
}
add_filter( 'single_template', 'pzstrloc_template' );