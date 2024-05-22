<div id="pzstrloc-map-wrapper">
  <div class="pzstrloc-wrapper">
    <h1 class="pzstrloc-entry-title"><?php echo esc_html( 'Store Locator' ); ?><?php echo !empty($state) ? '<span> | '.$state.'</span>' : ''; ?></h1>
    <div class="pzstrloc-states">
      <?php 
        if(!empty(pzstrloc_get_settings())):
          foreach( pzstrloc_get_settings() as $key => $val ):
            ?>
              <a href="<?php echo $val['url'];?>"><?php echo $val['name']; ?></a>
            <?php
          endforeach;
        endif;
      ?>
    </div>
  </div>
  <div class="pzstrloc-inputgroup">
    <div class="pzstrloc-search-wrapper">
      <div class="search-input-wrapper">
        <input type="text" class="pzstrloc-input-address" id="pzstrloc-input-address" placeholder="Enter an address or zipcode" aria-label="Enter an address or zipcode">
        <div id="search-result-wrapper" class="search-result-wrapper"></div>
      </div>
      <button class="pzstrloc-btn" id="pzstrloc-current"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M444.5 3.5L28.7 195.4c-48 22.4-32 92.8 19.2 92.8h175.9v175.9c0 51.2 70.4 67.2 92.8 19.2l191.9-415.8c16-38.4-25.6-80-64-64z"/></svg></button>
    </div>
    <select id="pzstrloc-miles" class="pzstrloc-miles">
      <?php 
        foreach( pzstrloc_miles() as $mile_key => $mile_val ):
          ?>
            <option value="<?php echo $mile_key;?>" <?php selected( '30', $mile_key ) ?>><?php echo $mile_val; ?></option>
          <?php
        endforeach;
      ?>
    </select>
  </div>
  <?php if( empty($stores) ): ?>
      <h2 class="error"><?php echo esc_html('No store found!','pz-store-locator'); ?></h2>
  <?php else: ?>
    <div id="pzstrloc-map" style="width:100%;height:520px;">
      <p class="loading-image"><?php echo esc_html('Loading...','pz-store-locator'); ?></p>
    </div>
    <?php if(!empty($state)): ?>
      <?php include PZSTRLOC_PATH . 'templates/group-stores.php'; ?>
    <?php endif; ?>
  <?php endif; ?>
</div>
<?php if( !empty($stores) ): ?>
  <script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/leaflet.js' ); ?>"></script>
  <script src="<?php echo esc_url( PZSTRLOC_URL.'assets/js/geosearch.js' ); ?>"></script>
  <script>
    const timeMap       = <?php echo wp_json_encode( pzstrloc_store_timing() ); ?>;
    const storesData    = <?php echo wp_json_encode( $stores ); ?>;
    const providerOSM   = new GeoSearch.OpenStreetMapProvider({ params: { countrycodes: 'au' } });  
    const mapIcon       = L.icon({
      iconUrl: "<?php echo esc_url( PZSTRLOC_URL.'assets/images/ais-marker.png' ); ?>"
    });
    const defaultIcon   = L.icon({
      iconUrl: "<?php echo esc_url( PZSTRLOC_URL.'assets/images/marker.png' ); ?>"
    });
    var map = null;
    var current_location = null;
    var miles_selection = document.getElementById('pzstrloc-miles');
    var formatted_data = null;
    var theMarker;
    var allMarkers = [];
    var theCircle;
    var stateSelected = document.getElementById('pzstrloc-groupstores');
    var center_coords = [];
    var zoom_lvl = 6;

    const initMap = () => {
      document.getElementById("pzstrloc-map").innerHTML = '';

      // Set Center via 1st Location in site
      const lat = parseFloat( storesData[0]['lat'] );
      const lng = parseFloat( storesData[0]['lng'] );

      if(typeof stateSelected  !== 'undefined' && stateSelected !== null){
        center_coords = [ lat, lng ];
      } else {
        // Center of Australia
        center_coords = [ -25.274400, 133.775100 ];
        zoom_lvl = 4;
      }

      var mapOptions = {
        center: center_coords,
        zoom: zoom_lvl
      }

      // Creating a map object
      map = new L.map('pzstrloc-map', mapOptions);

      // Format data for GeoJSON
      pzstrloc_data_format(storesData);

      // Add store markers
      allMarkers = L.geoJson(formatted_data, {
        pointToLayer(feature, latlng) {
          return L.marker(latlng, {icon: mapIcon});
        },
      }).bindPopup(function (layer) {
        return layer.feature.properties.popup;
      }).addTo(map);
      
      // Creating a Layer object
      // var layer = new L.TileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');  

      var layer = new L.TileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community'
      });  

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
      current_location = {
        'lat': crd.latitude,
        'lon': crd.longitude
      };
      pzstrloc_set_loc([ parseFloat(crd.latitude), parseFloat(crd.longitude) ], 9, 'Current Location');
      pzstrloc_set_miles([ parseFloat(crd.latitude), parseFloat(crd.longitude) ], miles_selection.value);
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

    // Search Location
    var typingTimer;
    var search = document.getElementById('pzstrloc-input-address');
    var search_results = document.getElementById('search-result-wrapper');

    search.addEventListener('keyup', () => {
      clearTimeout(typingTimer);
      if (search.value) {
        typingTimer = setTimeout(doneTyping, 1500);
      }
    });

    async function doneTyping () {
      const input_wrapper = document.querySelector('.search-input-wrapper');
      const loader = document.createElement("div");
      
      input_wrapper.setAttribute("class", "search-input-wrapper searching");
      loader.setAttribute('id', 'loading');
      input_wrapper.appendChild(loader);

      const results = await providerOSM.search({ query: search.value });
      search_results.innerHTML = '';

      if(results.length > 0) {
        results.forEach(function(item, index) {
          search_results.innerHTML += `<div class="search-option search-${item['raw']['place_id']}">${item['label']}</div>`;
          var option = document.querySelector(`.search-${item['raw']['place_id']}`);
          option.setAttribute("data-lat", item['y']);
          option.setAttribute("data-lon", item['x']);
        });
        input_wrapper.setAttribute("class", "search-input-wrapper");
        document.getElementById("loading").remove();
      } else {
        search_results.innerHTML = '<div class="search-option">No Address Found.</div>';
        input_wrapper.setAttribute("class", "search-input-wrapper");
        document.getElementById("loading").remove();
      }
    }

    // Set Selected Search Address
    search_results.addEventListener("click", (event) => {
      var selected_option = event.target;

      if(!selected_option.getAttribute("data-lat") && !selected_option.getAttribute("data-lon")){
        search_results.innerHTML = '';
        return;
      }

      current_location = {
        'lat': parseFloat(selected_option.getAttribute("data-lat")),
        'lon': parseFloat(selected_option.getAttribute("data-lon"))
      };
      pzstrloc_set_loc([ parseFloat(selected_option.getAttribute("data-lat")), parseFloat(selected_option.getAttribute("data-lon")) ], 9, selected_option.innerText);
      pzstrloc_set_miles([ parseFloat(selected_option.getAttribute("data-lat")), parseFloat(selected_option.getAttribute("data-lon")) ], miles_selection.value);
      search_results.innerHTML = '';
    });

    // Set Miles Selection
    miles_selection.addEventListener("change", function() {
      if(!current_location){
        alert('Please set your location / searched address.');
        return;
      }

      pzstrloc_set_miles([current_location.lat, current_location.lon], miles_selection.value);
    });

    // Helper Functions
    function pzstrloc_set_loc(coords, zoom, label) {
      // Reset Current Marker
      if (theMarker != undefined) {
			  map.removeLayer(theMarker);
      };
      
      map.flyTo(coords, zoom);
      theMarker = L.marker( coords, { icon: defaultIcon } )
      .bindPopup(label)
      .addTo(map);
    }

    function pzstrloc_set_miles(coords, km) {
      var onRadiusLoc = [];
      var theRadius = km * 1000;  //1000 meters in a km 

      allMarkers.eachLayer(function(layer) {
        lat_lon = layer.getLatLng();

        // Distance from our circle marker To current point in meters
        distance_from_centerPoint = lat_lon.distanceTo(coords);

        // See if meters is within radius, add the to array
        if (distance_from_centerPoint <= theRadius) {
          onRadiusLoc.push(layer); 
          layer.setOpacity(1); 
        } else {
          layer.setOpacity(0);
        }
      });

      // Reset Geofence
      if (theCircle != undefined) {
        map.removeLayer(theCircle);
      };

      theCircle = L.circle(coords, theRadius , {
        color: '#005191',
        stroke: true,
        weight: 3,
        fillOpcaity: 1,
        opacity: 1
      }).addTo(map);

      map.fitBounds(theCircle.getBounds());
    }

    function pzstrloc_data_format(data) {
      formatted_data = ({
        "type": "FeatureCollection",
        "features": []
      });

      Object.entries(data).forEach(([key, value]) => {

        if ( !value['lat'] || !value['lng'] ) { return; }

        const timeSet = value['time'];

        let template = ` <div>`;

        if ( value['title'] ) {
          template += `<a class="pzstrloc-link" href="${value['link']}"><span class="dashicons dashicons-store"></span> ${value['title']}</a></br>`;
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

        var item = ({
          "type": "Feature",
          "geometry": {
            "type": "Point",
            "coordinates": [value['lng'], value['lat']]
          },
          "properties": {
            "title": value['title'],
            "address": value['address'],
            "phone": value['phone'],
            "time": null,
            "website": value['website'],
            "popup": template
          }
        });
        formatted_data.features.push(item);
      });
    }
  </script>
<?php endif; ?>