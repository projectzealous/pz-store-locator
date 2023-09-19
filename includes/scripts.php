<?php 
defined( 'ABSPATH' ) || exit;
function pzstrloc_admin_scripts_callback( $hook  ){
    $screen    = get_current_screen();

    if( $screen->post_type !== 'pz-stores'){
        return false;
    }
    // Styles
    wp_enqueue_style( 'pzstrloc-leaflet-style', PZSTRLOC_URL.'assets/css/leaflet.css' );
    wp_enqueue_style( 'pzstrloc-geosearch-style', PZSTRLOC_URL.'assets/css/geosearch.css' );
    wp_enqueue_style( 'pzstrloc-daterangepicker-style', PZSTRLOC_URL.'assets/css/daterangepicker.css' );
    wp_enqueue_style( 'pzstrloc-styles', PZSTRLOC_URL.'assets/css/admin-styles.css' );

    // Script
    wp_enqueue_script( 'pzstrloc-moment', PZSTRLOC_URL.'assets/js/moment.min.js', array(), '1.0.0', true );
	wp_enqueue_script( 'pzstrloc-daterangepicker', PZSTRLOC_URL.'assets/js/daterangepicker.js', array(), '1.0.0', true );
	wp_enqueue_script( 'pzstrloc-script', PZSTRLOC_URL.'assets/js/scripts.js', array(), '1.0.0', true );

}
add_action( 'admin_enqueue_scripts', 'pzstrloc_admin_scripts_callback' );

function pzstrloc_scripts_callback(){
    global $post;
    if ( ! is_a( $post, 'WP_Post' ) || ! has_shortcode( $post->post_content, 'pz-multiple-location') ) {
		return false;
	}
    wp_enqueue_style( 'pzstrloc-leaflet-style', PZSTRLOC_URL.'assets/css/leaflet.css' );
    wp_enqueue_style( 'pzstrloc-geosearch-style', PZSTRLOC_URL.'assets/css/geosearch.css' );
    wp_enqueue_style('dashicons');

}
add_action( 'wp_enqueue_scripts', 'pzstrloc_scripts_callback' );
