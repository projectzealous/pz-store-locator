<?php
defined( 'ABSPATH' ) || exit;
add_action( 'wp_ajax_pzstrloc_search_site_store', 'pzstrloc_handle_search_site_store' );
add_action( 'wp_ajax_nopriv_pzstrloc_search_site_store', 'pzstrloc_handle_search_site_store' );

function pzstrloc_handle_search_site_store() {
    check_ajax_referer( 'pzstrloc-ajax-nonce', 'nonce' );
    $address = isset( $_POST['address'] ) ? sanitize_text_field( wp_unslash( $_POST['address'] ) ) : '';
    $results = pzstrloc_search_stores_by_name( $address );
    wp_send_json_success( $results );
}
