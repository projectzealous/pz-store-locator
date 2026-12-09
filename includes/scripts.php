<?php 
defined( 'ABSPATH' ) || exit;

/**
 * Asset version: plugin version plus the file's last-modified time,
 * so browsers load the new file whenever it changes.
 *
 * @param string $path Path relative to the plugin folder.
 * @return string
 */
function pzstrloc_asset_version( $path ) {
    $file = PZSTRLOC_PATH . $path;
    return file_exists( $file ) ? PZSTRLOC_VERSION . '.' . filemtime( $file ) : PZSTRLOC_VERSION;
}

// Register map scripts (enqueued by the templates that render a map).
function pzstrloc_register_map_scripts() {
    wp_register_script( 'pzstrloc-leaflet-js', PZSTRLOC_URL.'assets/js/leaflet.js', array(), pzstrloc_asset_version( 'assets/js/leaflet.js' ), true );
    wp_register_script( 'pzstrloc-geosearch-js', PZSTRLOC_URL.'assets/js/geosearch.js', array( 'pzstrloc-leaflet-js' ), pzstrloc_asset_version( 'assets/js/geosearch.js' ), true );
    wp_register_script( 'pzstrloc-map-scripts', PZSTRLOC_URL.'assets/js/map-scripts.js', array( 'pzstrloc-leaflet-js', 'pzstrloc-geosearch-js' ), pzstrloc_asset_version( 'assets/js/map-scripts.js' ), true );
    wp_register_script( 'pzstrloc-admin-map', PZSTRLOC_URL.'assets/js/admin-map.js', array( 'pzstrloc-leaflet-js', 'pzstrloc-geosearch-js' ), pzstrloc_asset_version( 'assets/js/admin-map.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'pzstrloc_register_map_scripts', 5 );
add_action( 'admin_enqueue_scripts', 'pzstrloc_register_map_scripts', 5 );

/**
 * Enqueue the front-end map and pass it the store data.
 *
 * @param array $stores Store data rendered on the map.
 */
function pzstrloc_enqueue_map_scripts( $stores ) {
    wp_enqueue_script( 'pzstrloc-map-scripts' );
    wp_add_inline_script(
        'pzstrloc-map-scripts',
        sprintf(
            'const timeMap = %1$s; const storesData = %2$s; const ajaxURL = %3$s; const security = %4$s; const mapIcon = L.icon({ iconUrl: %5$s }); const defaultIcon = L.icon({ iconUrl: %6$s });',
            wp_json_encode( pzstrloc_store_timing() ),
            wp_json_encode( $stores ),
            wp_json_encode( admin_url( 'admin-ajax.php' ) ),
            wp_json_encode( wp_create_nonce( 'pzstrloc-ajax-nonce' ) ),
            wp_json_encode( PZSTRLOC_URL . 'assets/images/ais-marker.png' ),
            wp_json_encode( PZSTRLOC_URL . 'assets/images/marker.png' )
        ),
        'before'
    );
}
function pzstrloc_admin_scripts_callback( $hook  ){
    $screen    = get_current_screen();

    if( $screen->post_type !== 'pz-stores'){
        return false;
    }
    // Styles
    wp_enqueue_style( 'pzstrloc-leaflet-style', PZSTRLOC_URL.'assets/css/leaflet.css', array(), pzstrloc_asset_version( 'assets/css/leaflet.css' ) );
    wp_enqueue_style( 'pzstrloc-geosearch-style', PZSTRLOC_URL.'assets/css/geosearch.css', array(), pzstrloc_asset_version( 'assets/css/geosearch.css' ) );
    wp_enqueue_style( 'pzstrloc-bootstrap-style', PZSTRLOC_URL.'assets/css/bootstrap.min.css', array(), pzstrloc_asset_version( 'assets/css/bootstrap.min.css' ) );
    wp_enqueue_style( 'pzstrloc-daterangepicker-style', PZSTRLOC_URL.'assets/css/daterangepicker.css', array(), pzstrloc_asset_version( 'assets/css/daterangepicker.css' ) );
    wp_enqueue_style( 'pzstrloc-admin-styles', PZSTRLOC_URL.'assets/css/admin-styles.css', array(), pzstrloc_asset_version( 'assets/css/admin-styles.css' ) );

    // Script
    wp_enqueue_script( 'pzstrloc-bootstrap-js', PZSTRLOC_URL.'assets/js/bootstrap.min.js', array(), pzstrloc_asset_version( 'assets/js/bootstrap.min.js' ), true );
    wp_enqueue_script( 'pzstrloc-repeater-js', PZSTRLOC_URL.'assets/js/jquery.repeater.min.js', array(), pzstrloc_asset_version( 'assets/js/jquery.repeater.min.js' ), true );
	  wp_enqueue_script( 'pzstrloc-daterangepicker-js', PZSTRLOC_URL.'assets/js/daterangepicker.js', array( 'jquery', 'moment' ), pzstrloc_asset_version( 'assets/js/daterangepicker.js' ), true );
	  wp_enqueue_script( 'pzstrloc-script', PZSTRLOC_URL.'assets/js/scripts.js', array( 'jquery', 'pzstrloc-bootstrap-js', 'pzstrloc-daterangepicker-js', 'pzstrloc-repeater-js' ), pzstrloc_asset_version( 'assets/js/scripts.js' ), true );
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

  wp_enqueue_style( 'pzstrloc-styles', PZSTRLOC_URL.'assets/css/styles.css', array(), pzstrloc_asset_version( 'assets/css/styles.css' ) );
  wp_enqueue_style( 'pzstrloc-leaflet-style', PZSTRLOC_URL.'assets/css/leaflet.css', array(), pzstrloc_asset_version( 'assets/css/leaflet.css' ) );
  wp_enqueue_style( 'pzstrloc-geosearch-style', PZSTRLOC_URL.'assets/css/geosearch.css', array(), pzstrloc_asset_version( 'assets/css/geosearch.css' ) );
  wp_enqueue_style('dashicons');
}
add_action( 'wp_enqueue_scripts', 'pzstrloc_scripts_callback', 999 );

function pzstrloc_single_scripts_callback(){
  global $post;
  if ( ! is_singular('pz-stores') ) {
    return false;
  }

  wp_enqueue_style( 'pzstrloc-styles', PZSTRLOC_URL.'assets/css/styles.css', array(), pzstrloc_asset_version( 'assets/css/styles.css' ) );
  wp_enqueue_style( 'pzstrloc-leaflet-style', PZSTRLOC_URL.'assets/css/leaflet.css', array(), pzstrloc_asset_version( 'assets/css/leaflet.css' ) );
  wp_enqueue_style( 'pzstrloc-geosearch-style', PZSTRLOC_URL.'assets/css/geosearch.css', array(), pzstrloc_asset_version( 'assets/css/geosearch.css' ) );
  wp_enqueue_style('dashicons');
}
add_action( 'wp_enqueue_scripts', 'pzstrloc_single_scripts_callback', 999 );