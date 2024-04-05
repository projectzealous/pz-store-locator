<div id="pzstrloc-map-wrapper">
    <?php if( empty($stores) ): ?>
        <p class="error"><?php echo esc_html('No store found!','pz-store-locator'); ?></p>
    <?php endif; ?>
    <div class="pzstrloc-wrapper">
      <div class="pzstrloc-inputgroup">
        <input type="text" class="pzstrloc-input-address" placeholder="Enter an address or zipcode" aria-label="Enter an address or zipcode">
        <button class="pzstrloc-btn"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6 .1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"/></svg></button>
        <button class="pzstrloc-btn" id="pzstrloc-current"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M444.5 3.5L28.7 195.4c-48 22.4-32 92.8 19.2 92.8h175.9v175.9c0 51.2 70.4 67.2 92.8 19.2l191.9-415.8c16-38.4-25.6-80-64-64z"/></svg></button>
        <select class="pzstrloc-miles">
          <?php 
            foreach( pzstrloc_miles() as $mile_key => $mile_val ):
              ?>
                <option value="<?php echo $mile_key;?>" <?php selected( '30', $mile_key ) ?>><?php echo $mile_val; ?></option>
              <?php
            endforeach;
          ?>
        </select>
      </div>
      <div class="pzstrloc-states">
        <?php 
          foreach( pzstrloc_states() as $state_key => $state_val ):
            ?>
              <a href="/<?php echo $state_val;?>"><?php echo $state_key; ?></a>
            <?php
          endforeach;
        ?>
      </div>
    </div>
    <div id="pzstrloc-map" style="width:100%;height:520px;">
        <p class="loading-image"><?php echo esc_html('Loading...','pz-store-locator'); ?></p>
    </div>
</div>
<style>
  .pzstrloc-states a {
    text-decoration: none !important;
    font-weight: 600;
    margin: 0 5px;
  }
  .pzstrloc-states {
    width: 100%;
    text-align: right;
  }
  .pzstrloc-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
  }
  .pzstrloc-inputgroup {
    display: flex;
    width: 100%;
  }
  .pzstrloc-input-address {
    width: 100%;
    max-width: 250px !important;
    outline: 0;
    padding: 12px 15px !important;
    font-size: 14px;
  }
  .pzstrloc-miles {
    margin-left: 10px;
    padding: 12px !important;
    font-size: 14px !important;
  }
  .pzstrloc-btn {
    background-color: #005191;
    padding: 10px 15px;
    border-radius: 0;
    outline: 0;
    border: 0;
  }
  .pzstrloc-btn svg {
    width: 18px;
    vertical-align: middle;
    fill: #fff;
  }
  #pzstrloc-map .dashicons{
    font-size: 1em;
    vertical-align: -webkit-baseline-middle;
  }
  #pzstrloc-map .pzstrloc-phone-link{
    text-decoration: none;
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
    var map = null;

    const initMap       = ( geolocation = null ) => {

        document.getElementById("pzstrloc-map").innerHTML = '';
        const lat = geolocation ? geolocation.lat : parseFloat( storesData[0]['lat'] );
        const lng = geolocation ? geolocation.lng : parseFloat( storesData[0]['lng'] );

        var mapOptions = {
            center: [ lat, lng ],
            zoom: 10
        }
        // Creating a map object
        map = new L.map('pzstrloc-map', mapOptions);

        // Add store markers
        Object.entries(storesData).forEach(([key, value]) => {

            if ( !value['lat'] || !value['lng'] ) { return; }

            const timeSet = value['time'];

            let template = ` <div>`;

            if ( value['title'] ) {
              template += `<span class="dashicons dashicons-store"></span> ${value['title']}</br>`;
            }
            if ( value['address'] ) {
              template += `<span class="dashicons dashicons-location-alt"></span> ${value['address']}</br>`;
            }
            if ( value['phone'] ) {
              template += `<span class="dashicons dashicons-phone"></span> <a class="pzstrloc-phone-link" href="tel:${value['phone']}">${value['phone']}</a></br>`;
            }
            if ( value['website'] ) {
              template += `<span class="dashicons dashicons-admin-site"></span> ${value['website']}</br>`;
            }
            // for (const [key, value] of Object.entries(timeSet)) {
            //   if( !value || !value.length ){
            //       continue;
            //   }
            //   template += `<strong>${timeMap[key]}</strong></br>`;
              
            //   value.forEach( ( value, index, array ) => {
            //     template += `<span class="dashicons dashicons-clock"></span> ${value['time_start']} - ${value['time_end']}</br>`;
            //   });
            // }
            
            template += ` </div>`;

            new L.marker( [ parseFloat(value['lat'] ), parseFloat( value['lng'] )], { icon: mapIcon } )
                .bindPopup( template )
                .addTo(map);
        });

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
      map.panTo(new L.LatLng(crd.latitude, crd.longitude));
    }

    function error(err) {
      return;
    }

    // Start Load Map
    initMap();

    // Get Current Location
    document.getElementById("pzstrloc-current").addEventListener("click", function() {
      navigator.geolocation.getCurrentPosition(success, error, options);
    });

</script>