<?php 
    wp_nonce_field( 'pzstrloc_action', 'pzstrloc_nonce_field' );
    $email      = get_post_meta($post->ID, 'pzstrloc_email',true );
    $address    = get_post_meta($post->ID, 'pzstrloc_address',true );
    $lat        = get_post_meta($post->ID, 'pzstrloc_lat',true );
    $lng        = get_post_meta($post->ID, 'pzstrloc_lng',true );
    $street     = get_post_meta($post->ID, 'pzstrloc_street',true );
    $city       = get_post_meta($post->ID, 'pzstrloc_city',true );
    $state      = get_post_meta($post->ID, 'pzstrloc_state',true );
    $zipcode    = get_post_meta($post->ID, 'pzstrloc_zipcode',true );
    $country    = get_post_meta($post->ID, 'pzstrloc_country',true );
    $maplink    = get_post_meta($post->ID, 'pzstrloc_maplink',true );
    
?>
<h3><?php echo __('Store Address','pz-store-locator'); ?></h3>
<div class="pzstrloc-map-wrapper">
    <div id="pzstrloc-map"></div>
    <p><?php echo esc_html('Note: Drag the marker for the exact Store location', 'pz-store-locator'); ?></p>
</div>
<div class="container">
    <div class="row">  
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_fname"><?php echo esc_html('First Name', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_fname" id="pzstrloc_fname" value="<?php echo esc_attr( get_post_meta($post->ID, 'pzstrloc_fname',true ) ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_lname"><?php echo esc_html('Last Name', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_lname" id="pzstrloc_lname" value="<?php echo esc_attr( get_post_meta($post->ID, 'pzstrloc_lname',true ) ); ?>" />
            </div>
        </div>  
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_phone"><?php echo esc_html('Phone No.', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_phone" id="pzstrloc_phone" value="<?php echo esc_attr( get_post_meta($post->ID, 'pzstrloc_phone',true ) ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_website"><?php echo esc_html('Website', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_website" id="pzstrloc_website" value="<?php echo esc_attr( get_post_meta($post->ID, 'pzstrloc_website',true ) ); ?>" />
            </div>
        </div>   
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_lat"><?php echo esc_html('Latitude', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_lat" id="pzstrloc_lat" value="<?php echo esc_attr( $lat ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_lng"><?php echo esc_html('Longitude', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_lng" id="pzstrloc_lng" value="<?php echo esc_attr( $lng ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_email"><?php echo esc_html('Email', 'pz-store-locator'); ?></label>
                <input type="email" class="form-control" name="pzstrloc_email" id="pzstrloc_email" value="<?php echo esc_attr( $email ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_street"><?php echo esc_html('Street', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_street" id="pzstrloc_street" value="<?php echo esc_attr( $street ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_city"><?php echo esc_html('City', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_city" id="pzstrloc_city" value="<?php echo esc_attr( $city ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_state"><?php echo esc_html('State', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_state" id="pzstrloc_state" value="<?php echo esc_attr( $state ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_zipcode"><?php echo esc_html('Postal Code', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_zipcode" id="pzstrloc_zipcode" value="<?php echo esc_attr( $zipcode ); ?>" />
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <div class="form-group">
                <label for="pzstrloc_country"><?php echo esc_html('Country', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_country" id="pzstrloc_country" value="<?php echo esc_attr( $country ); ?>" />
            </div>
        </div>
        <div class="col-md-12 mb-2">
            <div class="form-group">
                <label for="pzstrloc_maplink"><?php echo esc_html('Map Link', 'pz-store-locator'); ?></label>
                <input type="text" class="form-control" name="pzstrloc_maplink" id="pzstrloc_maplink" value="<?php echo esc_attr( $maplink ); ?>" />
            </div>
        </div>
    </div>
</div>
<?php include_once PZSTRLOC_PATH . 'templates/timeslot.tpl.php'; ?>
<script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/leaflet.js' ); ?>"></script>
<script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/geosearch.js' ); ?>"></script>
<script>
    const lat           = <?php echo $lat ? $lat : PZSTRLOC_DEFAULT_LAT;  ?>;
    const lng           = <?php echo $lng ? $lng : PZSTRLOC_DEFAULT_LNG;  ?>;
    const providerOSM   = new GeoSearch.OpenStreetMapProvider();  
    const country       = document.getElementById('pzstrloc_country');
    const zipcode       = document.getElementById('pzstrloc_zipcode');
    const state         = document.getElementById('pzstrloc_state');
    const city          = document.getElementById('pzstrloc_city');
    const street        = document.getElementById('pzstrloc_street');
    const addressLat    = document.getElementById('pzstrloc_lat');
    const addressLng    = document.getElementById('pzstrloc_lng');
    const mapIcon       = L.icon({
        iconUrl: "<?php echo esc_url( PZSTRLOC_URL.'assets/images/icon.png' ); ?>"
    });
    // Creating map options
    var mapOptions = {
        center: [ lat, lng ],
        zoom: 10
    }
    // Creating a map object
    var map = new L.map('pzstrloc-map', mapOptions);
    
    myMarker = new L.marker( [ lat, lng ], { draggable: 'true',  icon: mapIcon } )
        .addTo(map)
        .on('dragend', function(event) {
            var position = event.target._latlng;
            addressLat.value = position.lat;
            addressLng.value = position.lng;
        });

    const search = new GeoSearch.GeoSearchControl({
        provider: providerOSM,
        style: 'bar',
        searchLabel: '<?php echo esc_attr("Search Address", "pz-store-locator"); ?>',
        autoClose: true,
    });
    map.addControl(search);
    map.on('geosearch/showlocation', function(result) { 
        const addressValue = result.location.label;
        const addressArr   = addressValue.split(',').reverse();

        country.value   = addressArr[0] ?? '';
        zipcode.value   = addressArr[1] ?? '';
        state.value     = addressArr[2] ?? '';
        city.value      = addressArr[3] ?? '';

        if( addressArr.length > 4 ){
            street.value = addressArr.slice(4).reverse().join(', ');
        }

        myMarker.setLatLng(result.marker._latlng);
        addressLat.value = result.marker._latlng.lat;
        addressLng.value = result.marker._latlng.lng;
    });     
    
    
    // Creating a Layer object
    var layer = new L.TileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');  
    // Adding layer to the map
    map.addLayer(layer);

</script>