<?php 
    $address    = get_post_meta($post->ID, 'pzstrloc_address',true );
    $lat        = get_post_meta($post->ID, 'pzstrloc_lat',true );
    $lng        = get_post_meta($post->ID, 'pzstrloc_lng',true );
?>
<div class="pzstrloc-map-wrapper">
    <div id="pzstrloc-map"></div>
    <input type="hidden" name="pzstrloc_lat" id="pzstrloc_lat" value="<?php echo esc_attr( $lat ); ?>" />
    <input type="hidden" name="pzstrloc_lng" id="pzstrloc_lng" value="<?php echo esc_attr( $lng ); ?>" />
    <p><?php echo esc_html('Note: Drag the marker for the exact Store location', 'pz_store_locator'); ?></p>
</div>
<table class="form-table" >
    <tr>
        <th><?php echo esc_html('Address', 'pz_store_locator'); ?></th>
        <td>
            <input type="text" name="pzstrloc_address" id="pzstrloc_address" value="<?php echo esc_attr( $address ); ?>" <?php echo empty($address) ? 'readonly' : '' ; ?> required style="width:100%"/>
        </td>
    </tr>
    <tr>
        <th><?php echo esc_html('Phone No.', 'pz_store_locator'); ?></th>
        <td>
            <input type="text" name="pzstrloc_phone" id="pzstrloc_phone" value="<?php echo esc_attr( get_post_meta($post->ID, 'pzstrloc_phone',true ) ); ?>" />
        </td>
    </tr>
    <tr>
        <th><?php echo esc_html('Time', 'pz_store_locator'); ?></th>
        <td>
            <input type="text" name="pzstrloc_time" class="pzstrloc_timepicker" id="pzstrloc_time" value="<?php echo esc_attr( get_post_meta($post->ID, 'pzstrloc_time',true ) ); ?>" />
        </td>
    </tr>
    <tr>
        <th><?php echo esc_html('Website', 'pz_store_locator'); ?></th>
        <td>
            <input type="text" name="pzstrloc_website" id="pzstrloc_website" value="<?php echo esc_attr( get_post_meta($post->ID, 'pzstrloc_website',true ) ); ?>" />
        </td>
    </tr>
</table>
<script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/leaflet.js' ); ?>"></script>
<script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/geosearch.js' ); ?>"></script>
<script>
    const lat           = <?php echo $lat ? $lat : PZSTRLOC_DEFAULT_LAT;  ?>;
    const lng           = <?php echo $lng ? $lng : PZSTRLOC_DEFAULT_LNG;  ?>;
    const providerOSM   = new GeoSearch.OpenStreetMapProvider();  
    const address       = document.getElementById('pzstrloc_address');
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
            console.log( "event : ", event );
            var position = event.target._latlng;
            addressLat.value = position.lat;
            addressLng.value = position.lng;
        });

    const search = new GeoSearch.GeoSearchControl({
        provider: providerOSM,
        style: 'bar',
        searchLabel: '<?php echo esc_attr("Search Address", "pz_store_locator"); ?>',
        autoClose: true,
    });
    map.addControl(search);
    map.on('geosearch/showlocation', function(result) { 
        myMarker.setLatLng(result.marker._latlng);
        address.value = result.location.label;
        address.removeAttribute('readonly')
        addressLat.value = result.marker._latlng.lat;
        addressLng.value = result.marker._latlng.lng;
    });     
    
    
    // Creating a Layer object
    var layer = new L.TileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');  
    // Adding layer to the map
    map.addLayer(layer);

    // Disabled the address field when no value
    address.addEventListener("input", (event) => {
        if( event.target.value.length == 0){
            event.target.setAttribute('readonly', 'readonly');
        }
    });

</script>