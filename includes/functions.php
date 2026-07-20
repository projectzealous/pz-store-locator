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
        AND p.post_type LIKE 'pz-stores' AND p.post_status LIKE 'publish' ORDER BY p.post_title ASC", ARRAY_A
      );
    }

    return $wpdb->get_results( "SELECT ID, post_title as title FROM {$wpdb->posts} WHERE post_type LIKE 'pz-stores' AND post_status LIKE 'publish' ORDER BY p.post_title ASC", ARRAY_A );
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
function pzstrloc_miles(){
  $miles = array(
    '5'   => '5 km',
    '10'  => '10 km',
    '20'  => '20 km',
    '30'  => '30 km',
    '40'  => '40 km',
    '50'  => '50 km',
    '75'  => '75 km',
    '100' => '100 km',
    '125' => '125 km',
    '150' => '150 km',
    '200' => '200 km',
    '250' => '250 km',
    '300' => '300 km',
    '500' => '500 km',
    '1000' => '1000 km',
  );
  return apply_filters('pzstrloc_miles', $miles);
}
function pzstrloc_get_stores_data( $excl_no_geo = true, $state = null ){
    $data               = [];
    $stores             = pzstrloc_get_stores($state);
    $store_time_slot    = pzstrloc_store_timing();

    if( !empty( $stores ) ){
        $data = array_values( array_filter( array_map( function( $store ) use($store_time_slot, $excl_no_geo ){
            $lat            = get_post_meta( $store['ID'], 'pzstrloc_lat', true );
            $lng            = get_post_meta( $store['ID'], 'pzstrloc_lng', true );
            $img_url        = get_the_post_thumbnail_url( $store['ID'], 'full' ); 

            if( $excl_no_geo && ( !$lat || !$lng ) ){
                return [];
            }

            $time_schedule  = [];
            foreach ( $store_time_slot as $key => $value ) {
                $time_schedule[$key] = array(
                    'available' => get_post_meta( $store['ID'], $key.'_available', true ),
                    'slots'     => get_post_meta( $store['ID'], $key.'_time', true ),
                );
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
            $store['link']      = get_the_permalink( $store['ID'] );
            $store['phone']     = get_post_meta( $store['ID'], 'pzstrloc_phone', true );
            $store['email']     = get_post_meta( $store['ID'], 'pzstrloc_email', true );
            $store['time']      = $time_schedule;
            $store['website']   = get_post_meta( $store['ID'], 'pzstrloc_website', true );
            $store['img_url']   = $img_url;
            return $store;
        }, $stores ) ) );
    }
    return $data;
}

function pzstrloc_search_stores( $address ) {
  global $wpdb;

  if ( empty( trim( $address ) ) ) {
      return null;
  }

  $search_parts = explode( ' ', $address ); // break into words

  // Remove commas and trim each word
  $cleanParts = array_map( function( $part ) {
      return trim( str_replace( ',', '', $part ) );
  }, $search_parts );

  // Optional: Remove empty values
  $search_terms = array_filter( $cleanParts );

  $like_clauses = [];
  $params       = [];

  foreach ( $search_terms as $term ) {
      $like = '%' . $wpdb->esc_like( $term ) . '%';
      $like_clauses[] = "(pm_street.meta_value LIKE %s OR pm_city.meta_value LIKE %s OR pm_state.meta_value LIKE %s OR pm_zipcode.meta_value LIKE %s)";
      $params[] = $like;
      $params[] = $like;
      $params[] = $like;
      $params[] = $like;
  }

  $sql = "
      SELECT DISTINCT p.ID AS place_id, p.post_title AS store_name,
          -- Concatenate all address components into one field 'label'
          CONCAT(
              IFNULL(pm_street.meta_value, ''),
              ', ',
              IFNULL(pm_city.meta_value, ''),
              ', ',
              IFNULL(pm_state.meta_value, ''),
              ', ',
              IFNULL(pm_zipcode.meta_value, '')
          ) AS label,
          -- Get the latitude and longitude
          lat.meta_value AS y,
          lng.meta_value AS x
      FROM {$wpdb->posts} AS p
      LEFT JOIN {$wpdb->postmeta} AS pm_street ON pm_street.post_id = p.ID AND pm_street.meta_key = 'pzstrloc_street'
      LEFT JOIN {$wpdb->postmeta} AS pm_city ON pm_city.post_id = p.ID AND pm_city.meta_key = 'pzstrloc_city'
      LEFT JOIN {$wpdb->postmeta} AS pm_state ON pm_state.post_id = p.ID AND pm_state.meta_key = 'pzstrloc_state'
      LEFT JOIN {$wpdb->postmeta} AS pm_zipcode ON pm_zipcode.post_id = p.ID AND pm_zipcode.meta_key = 'pzstrloc_zipcode'
      LEFT JOIN {$wpdb->postmeta} AS lat ON lat.post_id = p.ID AND lat.meta_key = 'pzstrloc_lat'
      LEFT JOIN {$wpdb->postmeta} AS lng ON lng.post_id = p.ID AND lng.meta_key = 'pzstrloc_lng'
      WHERE p.post_type = 'pz-stores'
        AND p.post_status = 'publish'
        AND (" . implode( ' OR ', $like_clauses ) . ")
        AND lat.meta_value IS NOT NULL
        AND lat.meta_value != ''
        AND lng.meta_value IS NOT NULL
        AND lng.meta_value != ''
      GROUP BY p.ID 
      ORDER BY label ASC
  ";

  return $wpdb->get_results( $wpdb->prepare( $sql, ...$params ) );
}

function pzstrloc_search_stores_by_name( $store_name ) {
  global $wpdb;

  if ( empty( trim( $store_name ) ) ) {
      return null;
  }

  $sql = "
      SELECT DISTINCT p.ID AS place_id, p.post_title AS label,
          lat.meta_value AS y,
          lng.meta_value AS x
      FROM {$wpdb->posts} AS p
      LEFT JOIN {$wpdb->postmeta} AS lat ON lat.post_id = p.ID AND lat.meta_key = 'pzstrloc_lat'
      LEFT JOIN {$wpdb->postmeta} AS lng ON lng.post_id = p.ID AND lng.meta_key = 'pzstrloc_lng'
      WHERE p.post_type = 'pz-stores' 
        AND p.post_title LIKE %s
        AND p.post_status = 'publish'
        AND lat.meta_value IS NOT NULL
        AND lat.meta_value != ''
        AND lng.meta_value IS NOT NULL
        AND lng.meta_value != ''
      GROUP BY p.ID 
      ORDER BY label ASC
  ";

  return $wpdb->get_results( $wpdb->prepare( $sql, '%'.sanitize_text_field( $store_name ).'%' ) );
}

function pzstrloc_shortcode_callback( $atts ){
  $a = shortcode_atts( array(
    'state' => null
  ), $atts );

	ob_start();
    $state = $a['state'];
    $stores =  pzstrloc_get_stores_data( true, $state );
    include_once PZSTRLOC_PATH . 'templates/stores.php';
  return ob_get_clean();
}
add_shortcode( 'pz-multiple-location', 'pzstrloc_shortcode_callback' );

function pzstrloc_get_settings() {
  $settings = !empty(get_option('pzstrloc_settings', null )) ? get_option('pzstrloc_settings', null ) : null;
  return apply_filters( 'pzstrloc_get_settings_option', $settings );
}

function pzstrloc_current_store( $id ){
  $data               = [];
  $store_time_slot    = pzstrloc_store_timing();
  $img_url            = get_the_post_thumbnail_url( $id, 'full' ); 

  $time_schedule  = [];
  foreach ( $store_time_slot as $key => $value ) {
    $time_schedule[$key] = get_post_meta( $id, $key.'_time', true );
  }

  $address = array(
    get_post_meta( $id, 'pzstrloc_street', true ),
    get_post_meta( $id, 'pzstrloc_city', true ),
    get_post_meta( $id, 'pzstrloc_state', true ),
    get_post_meta( $id, 'pzstrloc_zipcode', true ),
    get_post_meta( $id, 'pzstrloc_country', true )
  );

  $data[] = array(
    'title'   => get_the_title( $id ),
    'lat'     => get_post_meta( $id, 'pzstrloc_lat', true ),
    'lng'     => get_post_meta( $id, 'pzstrloc_lng', true ),
    'address' => implode(", ", array_filter($address) ),
    'link'    => get_the_permalink( $id ),
    'phone'   => get_post_meta( $id, 'pzstrloc_phone', true ),
    'email'   => get_post_meta( $id, 'pzstrloc_email', true ),
    'time'    => $time_schedule,
    'website' => get_post_meta( $id, 'pzstrloc_website', true ),
    'img_url' => $img_url
  );

  return $data;
}