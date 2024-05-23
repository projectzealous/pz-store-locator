const providerOSM   = new GeoSearch.OpenStreetMapProvider({ params: { countrycodes: 'au' } });  
var map = null;
var current_location = null;
var miles_selection = document.getElementById('pzstrloc-miles');
var formatted_data = null;
var theMarker;
var allMarkers = [];
var theCircle;
var storeSelected = document.getElementById('pzstrloc-store');
var center_coords = [];
var zoom_lvl = 6;

const initMap = () => {
  document.getElementById("pzstrloc-map").innerHTML = '';

  // Set Center via 1st Location in site
  const lat = parseFloat( storesData[0]['lat'] );
  const lng = parseFloat( storesData[0]['lng'] );

  if(typeof storeSelected  !== 'undefined' && storeSelected !== null){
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
if(typeof miles_selection  !== 'undefined' && miles_selection !== null){
	miles_selection.addEventListener("change", function() {
	  if(!current_location){
		alert('Please set your location / searched address.');
		return;
	  }

	  pzstrloc_set_miles([current_location.lat, current_location.lon], miles_selection.value);
	});
}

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