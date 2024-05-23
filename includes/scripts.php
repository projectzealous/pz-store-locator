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
    wp_enqueue_style( 'pzstrloc-bootstrap-style', PZSTRLOC_URL.'assets/css/bootstrap.min.css' );
    wp_enqueue_style( 'pzstrloc-daterangepicker-style', PZSTRLOC_URL.'assets/css/daterangepicker.css' );
    wp_enqueue_style( 'pzstrloc-admin-styles', PZSTRLOC_URL.'assets/css/admin-styles.css' );

    // Script
    wp_enqueue_script( 'pzstrloc-moment-js', PZSTRLOC_URL.'assets/js/moment.min.js', array(), PZSTRLOC_VERSION, true );
    wp_enqueue_script( 'pzstrloc-bootstrap-js', PZSTRLOC_URL.'assets/js/bootstrap.min.js', array(), PZSTRLOC_VERSION, true );
    wp_enqueue_script( 'pzstrloc-repeater-js', PZSTRLOC_URL.'assets/js/jquery.repeater.min.js', array(), PZSTRLOC_VERSION, true );
	  wp_enqueue_script( 'pzstrloc-daterangepicker-js', PZSTRLOC_URL.'assets/js/daterangepicker.js', array(), PZSTRLOC_VERSION, true );
	  wp_enqueue_script( 'pzstrloc-script', PZSTRLOC_URL.'assets/js/scripts.js', array('pzstrloc-bootstrap-js', 'pzstrloc-daterangepicker-js', 'pzstrloc-repeater-js' ), '1.0.0', true );
    wp_localize_script( 'pzstrloc-script', 'pzstrlocAJAXHanlder',
		array( 
			'ajaxurl' => admin_url( 'admin-ajax.php' ), 'delElementMessage' => esc_html__( 'Are you sure you want to delete this element?', 'pz-store-locator')
		)
	);

}
add_action( 'admin_enqueue_scripts', 'pzstrloc_admin_scripts_callback' );

function pzstrloc_scripts_callback(){
  global $post;
  if ( ! is_a( $post, 'WP_Post' ) || ! has_shortcode( $post->post_content, 'pz-multiple-location') ) {
    return false;
  }

  wp_enqueue_style( 'pzstrloc-styles', PZSTRLOC_URL.'assets/css/styles.css', array(), PZSTRLOC_VERSION );
  wp_enqueue_style( 'pzstrloc-leaflet-style', PZSTRLOC_URL.'assets/css/leaflet.css', array(), PZSTRLOC_VERSION );
  wp_enqueue_style( 'pzstrloc-geosearch-style', PZSTRLOC_URL.'assets/css/geosearch.css', array(), PZSTRLOC_VERSION );
  wp_enqueue_style('dashicons');
}
add_action( 'wp_enqueue_scripts', 'pzstrloc_scripts_callback', 999 );

function pzstrloc_single_scripts_callback(){
  global $post;
  if ( ! is_singular('pz-stores') ) {
    return false;
  }

  wp_enqueue_style( 'pzstrloc-styles', PZSTRLOC_URL.'assets/css/styles.css', array(), PZSTRLOC_VERSION );
  wp_enqueue_style( 'pzstrloc-leaflet-style', PZSTRLOC_URL.'assets/css/leaflet.css', array(), PZSTRLOC_VERSION );
  wp_enqueue_style( 'pzstrloc-geosearch-style', PZSTRLOC_URL.'assets/css/geosearch.css', array(), PZSTRLOC_VERSION );
  wp_enqueue_style('dashicons');
}
add_action( 'wp_enqueue_scripts', 'pzstrloc_single_scripts_callback', 999 );