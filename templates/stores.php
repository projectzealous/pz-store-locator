<div id="pzstrloc-map-wrapper">
    <?php if( empty($stores) ): ?>
        <p class="error"><?php echo esc_html('No store found!','pz-store-locator'); ?></p>
    <?php endif; ?>
    <div id="pzstrloc-map" style="width:100%;height:520px;"></div>
</div>
<style>
    #pzstrloc-map .dashicons{
        font-size: 1em;
        vertical-align: -webkit-baseline-middle;
    }
</style>
<script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/leaflet.js' ); ?>"></script>
<script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/geosearch.js' ); ?>"></script>
<script>
    const timeMap       = <?php echo wp_json_encode( pzstrloc_store_timing() ); ?>;
    const storesData    = <?php echo wp_json_encode( $stores ); ?>;
    const providerOSM   = new GeoSearch.OpenStreetMapProvider();  
    const mapIcon       = L.icon({
        iconUrl: "<?php echo esc_url( PZSTRLOC_URL.'assets/images/icon.png' ); ?>"
    });

    // Creating map options
    var mapOptions = {
        center: [ parseFloat(storesData[0]['lat'] ), parseFloat( storesData[0]['lng'] )],
        zoom: 10
    }
     // Creating a map object
    var map = new L.map('pzstrloc-map', mapOptions);

    // Add store markers
    for (var i = 0; i < storesData.length; i++) {
        const timeSet = storesData[i]['time'];

        let template = `
            <div>
                <span class="dashicons dashicons-store"></span> ${storesData[i]['title']}</br>
                <span class="dashicons dashicons-location-alt"></span> ${storesData[i]['address']}</br>
                <span class="dashicons dashicons-phone"></span> ${storesData[i]['phone']}</br>
                <span class="dashicons dashicons-admin-site"></span> ${storesData[i]['website']}</br>`;
        for (const [key, value] of Object.entries(timeSet)) {
            if( !value || !value.length ){
                continue;
            }
            template += `<strong>${timeMap[key]}</strong></br>`;
            
            value.forEach( ( value, index, array ) => {
                template += `<span class="dashicons dashicons-clock"></span> ${value['time_start']} - ${value['time_end']}</br>`;
            });
        }
        
        template += ` </div>
        `;

        new L.marker( [ parseFloat(storesData[i]['lat'] ), parseFloat( storesData[i]['lng'] )], { draggable: 'true',  icon: mapIcon } )
            .bindPopup( template )
            .addTo(map);
    }

    // Creating a Layer object
    var layer = new L.TileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');  
    // Adding layer to the map
    map.addLayer(layer);

</script>