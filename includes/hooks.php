<?php 
defined( 'ABSPATH' ) || exit;
// Register Custom Post Type
function pzstrloc_store_post_type() {

	$labels = array(
		'name'                  => _x( 'Stores', 'Post Type General Name', 'pz_store_locator' ),
		'singular_name'         => _x( 'Store', 'Post Type Singular Name', 'pz_store_locator' ),
		'menu_name'             => __( 'Stores', 'pz_store_locator' ),
		'name_admin_bar'        => __( 'Store', 'pz_store_locator' ),
		'archives'              => __( 'Store Archives', 'pz_store_locator' ),
		'attributes'            => __( 'Store Attributes', 'pz_store_locator' ),
		'parent_item_colon'     => __( 'Parent Store:', 'pz_store_locator' ),
		'all_items'             => __( 'All Stores', 'pz_store_locator' ),
		'add_new_item'          => __( 'Add New Store', 'pz_store_locator' ),
		'add_new'               => __( 'Add New', 'pz_store_locator' ),
		'new_item'              => __( 'New Store', 'pz_store_locator' ),
		'edit_item'             => __( 'Edit Store', 'pz_store_locator' ),
		'update_item'           => __( 'Update Store', 'pz_store_locator' ),
		'view_item'             => __( 'View Store', 'pz_store_locator' ),
		'view_items'            => __( 'View Stores', 'pz_store_locator' ),
		'search_items'          => __( 'Search Store', 'pz_store_locator' ),
		'not_found'             => __( 'Not found', 'pz_store_locator' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'pz_store_locator' ),
		'featured_image'        => __( 'Featured Image', 'pz_store_locator' ),
		'set_featured_image'    => __( 'Set featured image', 'pz_store_locator' ),
		'remove_featured_image' => __( 'Remove featured image', 'pz_store_locator' ),
		'use_featured_image'    => __( 'Use as featured image', 'pz_store_locator' ),
		'insert_into_item'      => __( 'Insert into item', 'pz_store_locator' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'pz_store_locator' ),
		'items_list'            => __( 'Stores list', 'pz_store_locator' ),
		'items_list_navigation' => __( 'Stores list navigation', 'pz_store_locator' ),
		'filter_items_list'     => __( 'Filter items list', 'pz_store_locator' ),
	);
	$args = array(
		'label'                 => __( 'Store', 'pz_store_locator' ),
		'description'           => __( 'List of Stores', 'pz_store_locator' ),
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

// Meta boxes
function pzstrloc_render_meta_box(){
    global $post;
    include_once PZSTRLOC_PATH . 'templates/meta-box.php';
}
function pzstrloc_custom_meta_boxes( $post_type, $post ) {
    add_meta_box( 
        'pzstrloc-meta-box',
        __( 'Store Information', 'pz_store_locator' ),
        'pzstrloc_render_meta_box',
        'pz-stores',
        'normal',
        'default'
    );
}
add_action( 'add_meta_boxes', 'pzstrloc_custom_meta_boxes', 10, 2 );

// Save meatabox hooke
function pzstrloc_save_custom_meta_boxes( $post_id, $post ){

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