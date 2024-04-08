<?php 
defined( 'ABSPATH' ) || exit;

// Function helper
function pzstrloc_get_stores($state = null){
    global $wpdb;
    
    if( !empty($state) ){
      return 
      $wpdb->get_results(
        "SELECT p.ID, p.post_title AS title FROM {$wpdb->posts} p INNER JOIN {$wpdb->postmeta} AS pm 
        ON pm.post_id  = p.ID WHERE pm.meta_value = '{$state}' 
        AND p.post_type LIKE 'pz-stores' AND p.post_status LIKE 'publish'", ARRAY_A
      );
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
function pzstrloc_states(){
  $states = array(
    'WA'  => 'western-australia',
    'VIC' => 'victoria',
    'TAS' => 'tasmania',
    'NSW' => 'new-south-wales',
    'QLD' => 'queensland',
    'NT'  => 'northern-territory',
    'ACT' => 'australian-capital-territory',
    'SA'  => 'southern-australia',
  );
  return apply_filters('pzstrloc_states', $states);
}
function pzstrloc_miles(){
  $miles = array(
    '5'   => '5 mi',
    '10'  => '10 mi',
    '20'  => '20 mi',
    '30'  => '30 mi',
    '40'  => '40 mi',
    '50'  => '50 mi',
    '75'  => '75 mi',
    '100' => '100 mi',
    '125' => '125 mi',
    '150' => '150 mi',
    '200' => '200 mi',
    '250' => '250 mi',
    '300' => '300 mi',
  );
  return apply_filters('pzstrloc_miles', $miles);
}
function pzstrloc_get_stores_data( $excl_no_geo = true, $state = null ){
    $data               = [];
    $stores             = pzstrloc_get_stores($state);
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
            $store['maplink']   = get_post_meta( $store['ID'], 'pzstrloc_maplink', true );
            return $store;
        }, $stores ) );
    }
    return $data;
}
function pzstrloc_shortcode_callback( $atts ){
  $a = shortcode_atts( array(
    'state' => null
  ), $atts );

	ob_start();
    $stores =  pzstrloc_get_stores_data( true, $a['state'] );
    include_once PZSTRLOC_PATH . 'templates/stores.php';
  return ob_get_clean();
}
add_shortcode( 'pz-multiple-location', 'pzstrloc_shortcode_callback' );