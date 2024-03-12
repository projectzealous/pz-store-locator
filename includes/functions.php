<?php 
defined( 'ABSPATH' ) || exit;

// Function helper
function pzstrloc_get_stores(){
    global $wpdb;
    return $wpdb->get_results( "SELECT ID, post_title as title FROM {$wpdb->posts} WHERE post_type LIKE 'pz-stores' AND post_status LIKE 'publish'", ARRAY_A );
}
function pzstrloc_store_timing(){
    return [
        'mon' => __('Monday', 'pz_store_locator'),
        'tue' => __('Tuesday', 'pz_store_locator'),
        'wed' => __('Wednesday', 'pz_store_locator'),
        'thu' => __('Thursday', 'pz_store_locator'),
        'fri' => __('Friday', 'pz_store_locator'),
        'sat' => __('Saturday', 'pz_store_locator'),
        'sun' => __('Sunday', 'pz_store_locator'),
    ];
}
function pzstrloc_get_stores_data(){
    $data               = [];
    $stores             = pzstrloc_get_stores();
    $store_time_slot    = pzstrloc_store_timing();

    if( !empty( $stores ) ){
        $data = array_map( function( $store ) use($store_time_slot){

            $time_schedule      = [];
            foreach ( $store_time_slot as $key => $value ) {
                $time_schedule[$key] = get_post_meta( $store['ID'], $key.'_time', true );
            }

            $address = array(
                get_post_meta( $store['ID'], 'pzstrloc_street', true ),
                get_post_meta( $store['ID'], 'pzstrloc_city', true ),
                get_post_meta( $store['ID'], 'pzstrloc_state', true ),
                get_post_meta( $store['ID'], 'pzstrloc_zipcode', true ),
                get_post_meta( $store['ID'], 'pzstrloc_country', true )
            );
            
            $store['lat']       = get_post_meta( $store['ID'], 'pzstrloc_lat', true );
            $store['lng']       = get_post_meta( $store['ID'], 'pzstrloc_lng', true );
            $store['address']   = implode(", ", array_filter($address) );
            $store['phone']     = get_post_meta( $store['ID'], 'pzstrloc_phone', true );
            $store['time']      = $time_schedule;
            $store['website']   = get_post_meta( $store['ID'], 'pzstrloc_website', true );
            return $store;
        }, $stores );
    }
    return $data;
}
function pzstrloc_shortcode_callback( ){
	ob_start();
    $stores =  pzstrloc_get_stores_data();
    include_once PZSTRLOC_PATH . 'templates/stores.php';
    return ob_get_clean();
}
add_shortcode( 'pz-multiple-location', 'pzstrloc_shortcode_callback' );