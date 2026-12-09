/* Store edit screen: location picker map. Config comes from pzstrlocAdminMap. */
    const lat           = parseFloat( pzstrlocAdminMap.lat );
    const lng           = parseFloat( pzstrlocAdminMap.lng );
    const providerOSM   = new GeoSearch.OpenStreetMapProvider();  
    const country       = document.getElementById('pzstrloc_country');
    const zipcode       = document.getElementById('pzstrloc_zipcode');
    const state         = document.getElementById('pzstrloc_state');
    const city          = document.getElementById('pzstrloc_city');
    const street        = document.getElementById('pzstrloc_street');
    const addressLat    = document.getElementById('pzstrloc_lat');
    const addressLng    = document.getElementById('pzstrloc_lng');
    const mapIcon       = L.icon({
      iconUrl: pzstrlocAdminMap.iconUrl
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
        searchLabel: pzstrlocAdminMap.searchLabel,
        autoClose: true,
    });
    // map.addControl(search);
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
    var layer = new L.TileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');  
    // Adding layer to the map
    map.addLayer(layer);
