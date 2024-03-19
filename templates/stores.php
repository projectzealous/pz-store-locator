<div id="pzstrloc-map-wrapper">
    <?php if( empty($stores) ): ?>
        <p class="error"><?php echo esc_html('No store found!','pz-store-locator'); ?></p>
    <?php endif; ?>
    <div id="pzstrloc-map" style="width:100%;height:520px;">
        <p class="loading-image"><?php echo esc_html('Loading...','pz-store-locator'); ?></p>
    </div>
</div>
<style>
    #pzstrloc-map .dashicons{
        font-size: 1em;
        vertical-align: -webkit-baseline-middle;
    }
</style>
<?php if( ! empty($stores) ): ?>
    <script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/leaflet.js' ); ?>"></script>
    <script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/geosearch.js' ); ?>"></script>
    <script>
        const timeMap       = <?php echo wp_json_encode( pzstrloc_store_timing() ); ?>;
        const storesData    = Object.values( <?php echo wp_json_encode( $stores ); ?> );
        const providerOSM   = new GeoSearch.OpenStreetMapProvider();  
        const mapIcon       = L.icon({
            iconUrl: "<?php echo esc_url( PZSTRLOC_URL.'assets/images/icon.png' ); ?>"
        });

        const initMap       = ( geolocation = null ) => {
            document.getElementById("pzstrloc-map").innerHTML = '';
            const lat = geolocation ? geolocation.lat : parseFloat( storesData[0]['lat'] );
            const lng = geolocation ? geolocation.lng : parseFloat( storesData[0]['lng'] );

            var mapOptions = {
                center: [ lat, lng ],
                zoom: 10
            }
            // Creating a map object
            var map = new L.map('pzstrloc-map', mapOptions);

            // Add store markers
            for (var i = 0; i < storesData.length; i++) {

                if ( ! storesData[i]['lat'] || ! storesData[i]['lat'] ) { continue; }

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
        }

        const options = {
            enableHighAccuracy: true,
            timeout: 5000,
            maximumAge: 0,
        };

        function success(pos) {
            const crd = pos.coords;
            initMap( {lat: crd.latitude, lng:crd.longitude} );
        }

        function error(err) {
            initMap();
        }

        navigator.geolocation.getCurrentPosition(success, error, options);

    </script>
<?php endif; ?>