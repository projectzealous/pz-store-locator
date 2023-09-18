<?php 
defined( 'ABSPATH' ) || exit;

// Function helper
function pzstrloc_get_stores(){
    global $wpdb;
    return $wpdb->get_results( "SELECT ID, post_title as title FROM {$wpdb->posts} WHERE post_type LIKE 'pz-stores' AND post_status LIKE 'publish'", ARRAY_A );
}
function pzstrloc_get_stores_data(){
    $data = [];
    $stores = pzstrloc_get_stores();
    if( !empty( $stores ) ){
        $data = array_map( function( $store ){
            $store['lat']       = get_post_meta( $store['ID'], 'pzstrloc_lat', true );
            $store['lng']       = get_post_meta( $store['ID'], 'pzstrloc_lng', true );
            $store['address']   = get_post_meta( $store['ID'], 'pzstrloc_address', true );
            $store['phone']     = get_post_meta( $store['ID'], 'pzstrloc_phone', true );
            $store['time']      = get_post_meta( $store['ID'], 'pzstrloc_time', true );
            $store['website']   = get_post_meta( $store['ID'], 'pzstrloc_website', true );
            return $store;
        }, $stores );
    }
    return $data;
}

// Shortcode 

function pzstrloc_shortcode_callback( ){
	ob_start();
    $stores =  pzstrloc_get_stores_data();
    include_once PZSTRLOC_PATH . 'templates/stores.php';
    return ob_get_clean();
}
add_shortcode( 'pz-multiple-location', 'pzstrloc_shortcode_callback' );