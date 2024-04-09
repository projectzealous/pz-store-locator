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
		'supports'              => array( 'title'),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
    'menu_icon'             => 'dashicons-location',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => true,
		'publicly_queryable'    => false,
		'capability_type'       => 'post',
    'rewrite'               => array( 'slug' => 'stores' ),
	);
	register_post_type( 'pz-stores', $args );

}
add_action( 'init', 'pzstrloc_store_post_type', 0 );

function pzstrloc_store_state() {

  $labels = array(
    'name'              => _x( 'Store Categories', 'taxonomy general name', 'pz-store-locator' ),
    'singular_name'     => _x( 'Store Category', 'taxonomy singular name', 'pz-store-locator' ),
    'search_items'      => __( 'Search Store Categories', 'pz-store-locator' ),
    'all_items'         => __( 'All Store Categories', 'pz-store-locator' ),
    'parent_item'       => __( 'Parent Store Category', 'pz-store-locator' ),
    'parent_item_colon' => __( 'Parent Store Category:', 'pz-store-locator' ),
    'edit_item'         => __( 'Edit Store Category', 'pz-store-locator' ),
    'update_item'       => __( 'Update Store Category', 'pz-store-locator' ),
    'add_new_item'      => __( 'Add New Store Category', 'pz-store-locator' ),
    'new_item_name'     => __( 'New Store Category Name', 'pz-store-locator' ),
    'menu_name'         => __( 'Store Categories', 'pz-store-locator' ),
  );

  $args = array(
    'hierarchical'      => true,
    'labels'            => $labels,
    'show_ui'           => true,
    'show_admin_column' => true,
    'query_var'         => true,
    'rewrite'           => array( 'slug' => '/' ),
  );

  register_taxonomy( 'pz-store-category', array( 'pz-stores' ), $args );
}
add_action( 'init', 'pzstrloc_store_state', 0 );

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
    || ! wp_verify_nonce( $_POST['pzstrloc_nonce_field'], 'pzstrloc_action' ) 
	) {
		return false;
	}

	if( isset($_POST['pzstrloc_fname']) ){
        update_post_meta( $post_id, 'pzstrloc_fname', sanitize_text_field( $_POST['pzstrloc_fname'] ) );
    }
	if( isset($_POST['pzstrloc_lname']) ){
        update_post_meta( $post_id, 'pzstrloc_lname', sanitize_text_field( $_POST['pzstrloc_lname'] ) );
    }
    if( isset($_POST['pzstrloc_lat']) ){
        update_post_meta( $post_id, 'pzstrloc_lat', sanitize_text_field( $_POST['pzstrloc_lat'] ) );
    }
    if( isset($_POST['pzstrloc_lng']) ){
        update_post_meta( $post_id, 'pzstrloc_lng', sanitize_text_field( $_POST['pzstrloc_lng'] ) );
    }
    if( isset($_POST['pzstrloc_street']) ){
        update_post_meta( $post_id, 'pzstrloc_street', sanitize_text_field( $_POST['pzstrloc_street'] ) );
    }
	if( isset($_POST['pzstrloc_city']) ){
        update_post_meta( $post_id, 'pzstrloc_city', sanitize_text_field( $_POST['pzstrloc_city'] ) );
    }
	if( isset($_POST['pzstrloc_state']) ){
        update_post_meta( $post_id, 'pzstrloc_state', sanitize_text_field( $_POST['pzstrloc_state'] ) );
    }
	if( isset($_POST['pzstrloc_zipcode']) ){
        update_post_meta( $post_id, 'pzstrloc_zipcode', sanitize_text_field( $_POST['pzstrloc_zipcode'] ) );
    }
	if( isset($_POST['pzstrloc_country']) ){
        update_post_meta( $post_id, 'pzstrloc_country', sanitize_text_field( $_POST['pzstrloc_country'] ) );
    }
    if( isset($_POST['pzstrloc_phone']) ){
        update_post_meta( $post_id, 'pzstrloc_phone', sanitize_text_field( $_POST['pzstrloc_phone'] ) );
    }
	if( isset($_POST['pzstrloc_email']) ){
        update_post_meta( $post_id, 'pzstrloc_email', sanitize_text_field( $_POST['pzstrloc_email'] ) );
    }
    if( isset($_POST['pzstrloc_time']) ){
        update_post_meta( $post_id, 'pzstrloc_time', sanitize_text_field( $_POST['pzstrloc_time'] ) );
    }
    if( isset($_POST['pzstrloc_website']) ){
        update_post_meta( $post_id, 'pzstrloc_website', sanitize_text_field( $_POST['pzstrloc_website'] ) );
    }
	// Saving time schedule
	$store_time = array_keys( pzstrloc_store_timing() );
	foreach ( $store_time as $time_slot ) {
		$time_key = $time_slot.'_time';
		if( !isset( $_POST[ $time_key ] ) ){
			continue;
		}
		update_post_meta( $post_id, $time_key, (array)$_POST[ $time_key ] );
	}
}
add_action('save_post_pz-stores', 'pzstrloc_save_custom_meta_boxes', 10, 2);

function pzstrloc_archive($template) {
  global $post;   
  if( $post && $post->post_type !=  'pz-stores'){
    return $template;
  }
  if( is_archive() ){
    return PZSTRLOC_PATH . 'templates/archive.php';
  }
  return $template;
}
add_filter( 'template_include', 'pzstrloc_archive' );

add_filter( 'body_class', 'pzstrloc_pages' );
function pzstrloc_pages( $classes ) {
  global $post;
	if ( is_tax(array('pz-store-category')) || has_shortcode( $post->post_content, 'pz-multiple-location') ) {
    $classes[] = 'pzstrloc-page';
  }
	return $classes;
}