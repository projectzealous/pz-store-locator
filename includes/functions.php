<?php 
defined( 'ABSPATH' ) || exit;

// Function helper
function pzstrloc_map_store_limit( ){
    return apply_filters( 'pzstrloc_map_store_limit', 1000 );
}
function pzstrloc_get_stores( $limit = null ){
    global $wpdb;
    if( $limit ){
        return $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_title as title FROM {$wpdb->posts} WHERE post_type LIKE 'pz-stores' AND post_status LIKE 'publish' LIMIT %d", $limit ), ARRAY_A );
    }
    return $wpdb->get_results( "SELECT ID, post_title as title FROM {$wpdb->posts} WHERE post_type LIKE 'pz-stores' AND post_status LIKE 'publish'", ARRAY_A );
}
function pzstrloc_store_timing(){
    return [
        'mon' => __('Monday', 'pz-store-locator'),
        'tue' => __('Tuesday', 'pz-store-locator'),
        'wed' => __('Wednesday', 'pz-store-locator'),
        'thu' => __('Thursday', 'pz-store-locator'),
        'fri' => __('Friday', 'pz-store-locator'),
        'sat' => __('Saturday', 'pz-store-locator'),
        'sun' => __('Sunday', 'pz-store-locator'),
    ];
}
function pzstrloc_get_stores_data( $limit = null, $excl_no_geo = true ){
    $limit              = (int)$limit ? (int)$limit : pzstrloc_map_store_limit();
    $data               = [];
    $stores             = pzstrloc_get_stores( $limit );
    $store_time_slot    = pzstrloc_store_timing();

    if( !empty( $stores ) ){
        $data = array_filter( array_map( function( $store ) use($store_time_slot, $excl_no_geo ){
            $lat            = get_post_meta( $store['ID'], 'pzstrloc_lat', true );
            $lng            = get_post_meta( $store['ID'], 'pzstrloc_lng', true );

            if( $excl_no_geo && ( !$lat || !$lng ) ){
                return [];
            }

            $time_schedule  = [];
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
            
            $store['lat']       = $lat;
            $store['lng']       = $lng;
            $store['address']   = implode(", ", array_filter($address) );
            $store['phone']     = get_post_meta( $store['ID'], 'pzstrloc_phone', true );
            $store['time']      = $time_schedule;
            $store['website']   = get_post_meta( $store['ID'], 'pzstrloc_website', true );
            return $store;
        }, $stores ) );
    }
    return $data;
}
function pzstrloc_shortcode_callback( ){
	ob_start();
    $stores =  pzstrloc_get_stores_data( NULL, true );
    include_once PZSTRLOC_PATH . 'templates/stores.php';
    return ob_get_clean();
}
add_shortcode( 'pz-multiple-location', 'pzstrloc_shortcode_callback' );