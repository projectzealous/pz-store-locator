<?php
defined( 'ABSPATH' ) || exit;
    wp_nonce_field( 'pzstrloc_action', 'pzstrloc_nonce_field' );
    $pzstrloc_email      = get_post_meta($post->ID, 'pzstrloc_email',true );
    $pzstrloc_lat        = get_post_meta($post->ID, 'pzstrloc_lat',true );
    $pzstrloc_lng        = get_post_meta($post->ID, 'pzstrloc_lng',true );
    $pzstrloc_street     = get_post_meta($post->ID, 'pzstrloc_street',true );
    $pzstrloc_city       = get_post_meta($post->ID, 'pzstrloc_city',true );
    $pzstrloc_state      = get_post_meta($post->ID, 'pzstrloc_state',true );
    $pzstrloc_zipcode    = get_post_meta($post->ID, 'pzstrloc_zipcode',true );
    $pzstrloc_country    = get_post_meta($post->ID, 'pzstrloc_country',true );
    
?>
<h3><?php esc_html_e( 'Store Address', 'pz-store-locator' ); ?></h3>
<div class="pzstrloc-map-wrapper">
    <div id="pzstrloc-map"></div>
    <p><?php echo esc_html__('Note: Drag the marker for the exact Store location', 'pz-store-locator'); ?></p>
</div>
<div class="container">
    <div class="row">   
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_phone"><?php echo esc_html__('Phone No.', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_phone" id="pzstrloc_phone" value="<?php echo esc_attr( get_post_meta($post->ID, 'pzstrloc_phone',true ) ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_website"><?php echo esc_html__('Website', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_website" id="pzstrloc_website" value="<?php echo esc_attr( get_post_meta($post->ID, 'pzstrloc_website',true ) ); ?>" />
            </div>
        </div>   
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_lat"><?php echo esc_html__('Latitude', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_lat" id="pzstrloc_lat" value="<?php echo esc_attr( $pzstrloc_lat ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_lng"><?php echo esc_html__('Longitude', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_lng" id="pzstrloc_lng" value="<?php echo esc_attr( $pzstrloc_lng ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_email"><?php echo esc_html__('Email', 'pz-store-locator'); ?></label>
                <input type="email" class="form-control" name="pzstrloc_email" id="pzstrloc_email" value="<?php echo esc_attr( $pzstrloc_email ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_street"><?php echo esc_html__('Street', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_street" id="pzstrloc_street" value="<?php echo esc_attr( $pzstrloc_street ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_city"><?php echo esc_html__('City', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_city" id="pzstrloc_city" value="<?php echo esc_attr( $pzstrloc_city ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_state"><?php echo esc_html__('State', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_state" id="pzstrloc_state" value="<?php echo esc_attr( $pzstrloc_state ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_zipcode"><?php echo esc_html__('Postal Code', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_zipcode" id="pzstrloc_zipcode" value="<?php echo esc_attr( $pzstrloc_zipcode ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_country"><?php echo esc_html__('Country', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_country" id="pzstrloc_country" value="<?php echo esc_attr( $pzstrloc_country ); ?>" />
            </div>
        </div>
    </div>
</div>
<?php include_once PZSTRLOC_PATH . 'templates/timeslot.tpl.php'; ?>
<?php
wp_enqueue_script( 'pzstrloc-admin-map' );
wp_localize_script(
    'pzstrloc-admin-map',
    'pzstrlocAdminMap',
    array(
        'lat'         => (float) ( $pzstrloc_lat ? $pzstrloc_lat : PZSTRLOC_DEFAULT_LAT ),
        'lng'         => (float) ( $pzstrloc_lng ? $pzstrloc_lng : PZSTRLOC_DEFAULT_LNG ),
        'iconUrl'     => PZSTRLOC_URL . 'assets/images/ais-marker.png',
        'searchLabel' => __( 'Search Address', 'pz-store-locator' ),
    )
);
