<?php 
defined( 'ABSPATH' ) || exit;

// Function helper
function pzstrloc_get_stores( $state = null ) {
    $args = array(
        'post_type'      => 'pz-stores',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
        'no_found_rows'  => true,
    );

    if ( ! empty( $state ) ) {
        $args['meta_key']   = 'pzstrloc_state'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
        $args['meta_value'] = $state; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
    }

    return array_map(
        function ( $post ) {
            return array(
                'ID'    => $post->ID,
                'title' => $post->post_title,
            );
        },
        get_posts( $args )
    );
}

/**
 * Meta query clauses requiring a store to have coordinates.
 */
function pzstrloc_has_geo_meta_query() {
    return array(
        'relation' => 'AND',
        array(
            'key'     => 'pzstrloc_lat',
            'value'   => '',
            'compare' => '!=',
        ),
        array(
            'key'     => 'pzstrloc_lng',
            'value'   => '',
            'compare' => '!=',
        ),
    );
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
  if ( empty( trim( $address ) ) ) {
      return null;
  }

  // Break into words, remove commas and empty values.
  $search_terms = array_filter(
      array_map(
          function ( $part ) {
              return trim( str_replace( ',', '', $part ) );
          },
          explode( ' ', $address )
      )
  );

  if ( empty( $search_terms ) ) {
      return null;
  }

  // Match any search word against any address field (case-insensitive).
  $pattern       = implode( '|', array_map( 'preg_quote', $search_terms ) );
  $address_query = array( 'relation' => 'OR' );
  foreach ( array( 'pzstrloc_street', 'pzstrloc_city', 'pzstrloc_state', 'pzstrloc_zipcode' ) as $field ) {
      $address_query[] = array(
          'key'     => $field,
          'value'   => $pattern,
          'compare' => 'REGEXP',
      );
  }

  $posts = get_posts(
      array(
          'post_type'      => 'pz-stores',
          'post_status'    => 'publish',
          'posts_per_page' => -1,
          'no_found_rows'  => true,
          'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
              'relation' => 'AND',
              pzstrloc_has_geo_meta_query(),
              $address_query,
          ),
      )
  );

  $results = array_map(
      function ( $post ) {
          return (object) array(
              'place_id'   => $post->ID,
              'store_name' => $post->post_title,
              'label'      => implode(
                  ', ',
                  array(
                      get_post_meta( $post->ID, 'pzstrloc_street', true ),
                      get_post_meta( $post->ID, 'pzstrloc_city', true ),
                      get_post_meta( $post->ID, 'pzstrloc_state', true ),
                      get_post_meta( $post->ID, 'pzstrloc_zipcode', true ),
                  )
              ),
              'y'          => get_post_meta( $post->ID, 'pzstrloc_lat', true ),
              'x'          => get_post_meta( $post->ID, 'pzstrloc_lng', true ),
          );
      },
      $posts
  );

  usort(
      $results,
      function ( $a, $b ) {
          return strcasecmp( $a->label, $b->label );
      }
  );

  return $results;
}

function pzstrloc_search_stores_by_name( $store_name ) {
  $store_name = sanitize_text_field( $store_name );

  if ( empty( trim( $store_name ) ) ) {
      return null;
  }

  $posts = get_posts(
      array(
          'post_type'      => 'pz-stores',
          'post_status'    => 'publish',
          'posts_per_page' => -1,
          'no_found_rows'  => true,
          's'              => $store_name,
          'search_columns' => array( 'post_title' ),
          'orderby'        => 'title',
          'order'          => 'ASC',
          'meta_query'     => pzstrloc_has_geo_meta_query(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
      )
  );

  return array_map(
      function ( $post ) {
          return (object) array(
              'place_id' => $post->ID,
              'label'    => $post->post_title,
              'y'        => get_post_meta( $post->ID, 'pzstrloc_lat', true ),
              'x'        => get_post_meta( $post->ID, 'pzstrloc_lng', true ),
          );
      },
      $posts
  );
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