<?php
add_action( 'wp_ajax_search_site_store', 'pzstore_handle_search_site_store' );
add_action( 'wp_ajax_nopriv_search_site_store', 'pzstore_handle_search_site_store' );

function pzstore_handle_search_site_store() {
    check_ajax_referer( 'catsy-ajax-nonce', 'nonce' );
    $address = isset( $_POST['address'] ) ? sanitize_text_field( $_POST['address'] ) : '';
    $results = pzstrloc_search_stores_by_name( $address );
    wp_send_json_success( $results );
}
