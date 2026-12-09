// Escape a value for safe use in HTML text and attributes.
function pzstrloc_esc(value) {
  return String(value ?? '').replace(/[&<>"'`]/g, function (c) {
    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;', '`': '&#96;' }[c];
  });
}

// Escape a URL for an href/src, allowing only safe protocols.
function pzstrloc_esc_url(value) {
  const url = String(value ?? '').trim();
  if (!url) { return '#'; }
  if (/^[a-z][a-z0-9+.-]*:/i.test(url) && !/^(https?|mailto|tel):/i.test(url)) { return '#'; }
  return pzstrloc_esc(url);
}

// Website URL: add https:// when no protocol was entered.
function pzstrloc_esc_website(value) {
  const url = String(value ?? '').trim();
  return pzstrloc_esc_url(/^[a-z][a-z0-9+.-]*:/i.test(url) || url.startsWith('//') ? url : 'https://' + url);
}

const providerOSM     = new GeoSearch.OpenStreetMapProvider({ params: { countrycodes: 'au' } });  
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

function getNearbyStores(stores, centerLat, centerLng, maxDistanceKm) {
  const R = 6371; // Earth's radius in km
  function haversineDistance(lat1, lng1, lat2, lng2) {
    const toRad = angle => (angle * Math.PI) / 180;
    const dLat = toRad(lat2 - lat1);
    const dLng = toRad(lng2 - lng1);
    const a =
      Math.sin(dLat / 2) ** 2 +
      Math.cos(toRad(lat1)) *
        Math.cos(toRad(lat2)) *
        Math.sin(dLng / 2) ** 2;
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return R * c;
  }

  return stores
    .map(store => {
      const lat = parseFloat(store.lat);
      const lng = parseFloat(store.lng);
      const distance = haversineDistance(centerLat, centerLng, lat, lng);
      return { ...store, distance };
    })
    .filter(store => store.distance <= maxDistanceKm)
    .sort((a, b) => a.distance - b.distance);
}

function pzstrloc_get_au_now() {
  const dayMap = {
    Sun: 'sun', Mon: 'mon', Tue: 'tue', Wed: 'wed',
    Thu: 'thu', Fri: 'fri', Sat: 'sat',
  };

  const parts = new Intl.DateTimeFormat('en-US', {
    timeZone: 'Australia/Sydney',
    weekday: 'short',
    hour: '2-digit',
    minute: '2-digit',
    hourCycle: 'h23',
  }).formatToParts(new Date());

  let weekday = '';
  let hour = 0;
  let minute = 0;

  parts.forEach(part => {
    if (part.type === 'weekday') weekday = part.value;
    if (part.type === 'hour') hour = parseInt(part.value, 10);
    if (part.type === 'minute') minute = parseInt(part.value, 10);
  });

  return {
    day: dayMap[weekday],
    minutes: hour * 60 + minute,
  };
}

function pzstrloc_parse_time_to_minutes(timeStr) {
  if (!timeStr) return null;

  const match = timeStr.trim().match(/^(\d{1,2}):(\d{2})\s*(AM|PM)$/i);
  if (!match) return null;

  let hours = parseInt(match[1], 10);
  const minutes = parseInt(match[2], 10);
  const meridiem = match[3].toUpperCase();

  if (meridiem === 'PM' && hours !== 12) hours += 12;
  if (meridiem === 'AM' && hours === 12) hours = 0;

  return hours * 60 + minutes;
}

// Checks the store's schedule against the current time in Australia (not the visitor's local/browser time).
function pzstrloc_is_store_open(storeTime) {
  if (!storeTime) return false;

  const { day, minutes: nowMinutes } = pzstrloc_get_au_now();
  const daySchedule = storeTime[day];

  if (!daySchedule || String(daySchedule.available) === '1') {
    return false;
  }

  const slots = Array.isArray(daySchedule.slots) ? daySchedule.slots : [];

  return slots.some(slot => {
    const start = pzstrloc_parse_time_to_minutes(slot?.time_start);
    const end = pzstrloc_parse_time_to_minutes(slot?.time_end);
    if (start === null || end === null) return false;
    return nowMinutes >= start && nowMinutes <= end;
  });
}

function displayNearByStoreDistance(stores, centerLat, centerLng, maxDistanceKm) {
  const nearbyStores = getNearbyStores(stores, centerLat, centerLng, maxDistanceKm);
  const mapWrapper = document.getElementById('pzstrloc-map-wrapper');

  if (!mapWrapper) {
    return;
  }

  // Remove or create store container
  let storeDiv = document.getElementById('pzstrloc-store');

  if (!storeSelected) {
    // If it doesn't already exist, add the container
    if (!storeDiv) {
      storeDiv = document.createElement('div');
      storeDiv.id = 'pzstrloc-store';
      storeDiv.className = 'pzstrloc-groupstores';
      mapWrapper.appendChild(storeDiv);
    }
  } else {
    // Clear existing content
    if (storeDiv) {
      storeDiv.innerHTML = '';
    }
  }

  if (nearbyStores.length > 0) {
    let template = '';

    nearbyStores.forEach(function (store) {
      template += `
        <div class="pzstrloc-storedetails">`;

      if (store?.img_url) {
        template += `<img src="${pzstrloc_esc_url(store.img_url)}" alt="${pzstrloc_esc(store?.title || '')}" style="margin-bottom: 10px;" />`;
      }
		  
	  template += `<h5 class="pzstrloc-title"><a href="${pzstrloc_esc_url(store?.link || '#')}">${pzstrloc_esc(store?.title || 'Untitled Store')}</a></h5>`;

      if (store?.phone) {
        template += `<p class="pzstrloc-phone"><span class="dashicons dashicons-phone"></span> <a class="pzstrloc-phone-link" href="${pzstrloc_esc_url('tel:' + store.phone)}">${pzstrloc_esc(store.phone)}</a></p>`;
      }

      if (store?.address) {
        template += `<p class="pzstrloc-address"><span class="dashicons dashicons-location-alt"></span> ${pzstrloc_esc(store.address)}</p>`;
      }

      if (store?.time) {
        const isOpen = pzstrloc_is_store_open(store.time);
        const openStatus = isOpen ? 'Open now' : 'Closed now';
        const statusClass = isOpen ? 'pzstrloc-open' : 'pzstrloc-closed';
        template += `<p class="pzstrloc-time ${statusClass}"><span class="dashicons dashicons-clock"></span> ${openStatus}</p>`;
      }

      if (store?.website) {
        template += `<a href="${pzstrloc_esc_website(store.website)}" target="_blank" rel="noopener noreferrer" class="pzstrloc-website"><span class="dashicons dashicons-admin-site"></span> ${pzstrloc_esc(store.website)}</a>`;
      }

      if (store?.address) {
        const encodedAddress = encodeURIComponent(store.address);
        template += `<p class="pzstrloc-iframe"><iframe src="https://www.google.com/maps?q=${encodedAddress}&output=embed" width="100%" height="155" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></p>`;
      }

      template += `</div>`;
    });

    if (storeDiv) {
      storeDiv.innerHTML = template;
    }
  } else {
    if (storeDiv) {
      storeDiv.innerHTML = '<p>No nearby stores found.</p>';
    }
  }
}

// Start Load Map
initMap();

// Get Current Location
document.getElementById("pzstrloc-current").addEventListener("click", function() {
  navigator.geolocation.getCurrentPosition(success, error, options);
});

// Search Location
var typingTimer;
var search         = document.getElementById('pzstrloc-input-address');
var search_results = document.getElementById('search-result-wrapper');

search.addEventListener('keyup', () => {
  clearTimeout(typingTimer);

  search_results.style.removeProperty('max-height');
  search_results.style.removeProperty('overflow-y');

  if (search.value) {
    typingTimer = setTimeout(doneTyping, 1500);
  } else {
    search_results.innerHTML = '';
  }
});

async function searchSiteStore(address = '') {
  try {
    const response = await fetch( ajaxURL, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
      },
      body: new URLSearchParams({
        action: 'pzstrloc_search_site_store',
        nonce: security,
        address: address
      })
    });
    const data = await response.json();
    if (data.success) {
      return data.data;
    } else {
      return [];
    }
  } catch (error) {
    return [];
  }
}

async function doneTyping () {
  const input_wrapper = document.querySelector('.search-input-wrapper');
  const loader        = document.createElement("div");
  
  input_wrapper.setAttribute("class", "search-input-wrapper searching");
  loader.setAttribute('id', 'loading');
  input_wrapper.appendChild(loader);

  const providerResults   = await providerOSM.search({ query: search.value });
  const siteResult        = await searchSiteStore( search.value );
  const results           = [...siteResult, ...providerResults];
  search_results.innerHTML = '';

  if(results.length > 0) {
    results.forEach(function(item, index) {
      const placeID = item?.raw ? item['raw']['place_id'] : item?.place_id ;

      var option = document.createElement('div');
      option.className = 'search-option search-' + String(placeID).replace(/[^A-Za-z0-9_-]/g, '');
      option.textContent = item['label'];
      search_results.appendChild(option);
      option.setAttribute("data-lat", item['y']);
      option.setAttribute("data-lon", item['x']);
    });
    input_wrapper.setAttribute("class", "search-input-wrapper");
    document.getElementById("loading").remove();

    search_results.style.maxHeight = '600px';
    search_results.style.overflowY = 'scroll';

  } else {
    search_results.innerHTML = '<div class="search-option">No Address Found.</div>';
    input_wrapper.setAttribute("class", "search-input-wrapper");
    document.getElementById("loading").remove();
  }
}

// Set Selected Search Address
search_results.addEventListener("click", (event) => {
  var selected_option = event.target;
  search_results.style.removeProperty('max-height');
  search_results.style.removeProperty('overflow-y');

  if(!selected_option.getAttribute("data-lat") && !selected_option.getAttribute("data-lon")){
    search_results.innerHTML = '';
    return;
  }

  search.value = selected_option.innerText;
  pzstrloc_toggle_clear(search);

  current_location = {
    'lat': parseFloat(selected_option.getAttribute("data-lat")),
    'lon': parseFloat(selected_option.getAttribute("data-lon"))
  };

  const distanceKM = miles_selection ? miles_selection.value : 30 ;

  pzstrloc_set_loc([ parseFloat(selected_option.getAttribute("data-lat")), parseFloat(selected_option.getAttribute("data-lon")) ], 9, selected_option.innerText);
  pzstrloc_set_miles([ parseFloat(selected_option.getAttribute("data-lat")), parseFloat(selected_option.getAttribute("data-lon")) ], distanceKM );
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
  .bindPopup(pzstrloc_esc(label))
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

  // Display Newarby Stores
  // displayNearByStoreDistance(storesData, coords[0], coords[1], km);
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

    if ( value['img_url'] ) {
      template += `<img src="${pzstrloc_esc_url(value['img_url'])}" alt="${pzstrloc_esc(value['title'])}" style="margin-bottom:12px;" />`;
    }

    if ( value['title'] ) {
      template += `<a class="pzstrloc-link" href="${pzstrloc_esc_url(value['link'])}"><span class="dashicons dashicons-store"></span> ${pzstrloc_esc(value['title'])}</a></br>`;
    }
    if ( value['address'] ) {
      template += `<span class="dashicons dashicons-location-alt"></span> ${pzstrloc_esc(value['address'])}</br>`;
    }
    if ( value['phone'] ) {
      template += `<span class="dashicons dashicons-phone"></span> <a class="pzstrloc-phone-link" href="${pzstrloc_esc_url('tel:' + value['phone'])}">${pzstrloc_esc(value['phone'])}</a></br>`;
    }
    if ( value['website'] ) {
      template += `<a href="${pzstrloc_esc_website(value['website'])}" target="_blank" rel="noopener noreferrer" class="pzstrloc-website"><span class="dashicons dashicons-admin-site"></span> ${pzstrloc_esc(value['website'])}</a>`;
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

// Clear ("X") buttons for the search fields
function pzstrloc_toggle_clear(input) {
  if (input && input.parentElement) {
    input.parentElement.classList.toggle('has-value', input.value.length > 0);
  }
}

function pzstrloc_add_clear_button(input, onClear) {
  if (!input || !input.parentElement) { return; }

  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'pzstrloc-clear';
  button.setAttribute('aria-label', 'Clear search');
  input.parentElement.appendChild(button);

  const clear = () => {
    input.value = '';
    pzstrloc_toggle_clear(input);
    onClear();
    input.focus();
  };

  button.addEventListener('click', clear);
  input.addEventListener('input', () => pzstrloc_toggle_clear(input));
  input.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && input.value) { clear(); }
  });
  pzstrloc_toggle_clear(input);
}

// Address search: clear results and reset the map.
pzstrloc_add_clear_button(search, function () {
  clearTimeout(typingTimer);
  search_results.innerHTML = '';
  search_results.style.removeProperty('max-height');
  search_results.style.removeProperty('overflow-y');

  current_location = null;
  if (theMarker != undefined) { map.removeLayer(theMarker); theMarker = undefined; }
  if (theCircle != undefined) { map.removeLayer(theCircle); theCircle = undefined; }
  if (allMarkers && allMarkers.eachLayer) {
    allMarkers.eachLayer(function (layer) { layer.setOpacity(1); });
  }
  map.setView(center_coords, zoom_lvl);
});

// Store name search: show all stores again.
pzstrloc_add_clear_button(document.getElementById('pzstrloc-search-store'), function () {
  handleSearch();
});

// Map Location list
const storeListWrapper  = document.getElementById('pzstrloc-store-list-wrapper');
const storeContainer    = document.getElementById('pzstrloc-store');
const pagination        = document.getElementById('pzstrloc-store-pagination');
const searchInput       = document.getElementById('pzstrloc-search-store');

let currentPage = 1;
const itemsPerPage = 12;

function renderStores(filteredData, page = 1) {
  storeContainer.innerHTML = '';
  pagination.innerHTML = '';

  const totalPages = Math.ceil(filteredData.length / itemsPerPage);
  currentPage = Math.max(1, Math.min(page, totalPages)); // ensure page bounds

  const startIndex = (currentPage - 1) * itemsPerPage;
  const paginatedItems = filteredData.slice(startIndex, startIndex + itemsPerPage);

  paginatedItems.forEach(store => {
    const storeEl = document.createElement('div');
    storeEl.classList.add('pzstrloc-storedetails'); 

    let template = '';

    if (store?.img_url) {
      template += `<img src="${pzstrloc_esc_url(store.img_url)}" alt="${pzstrloc_esc(store?.title || '')}" style="margin-bottom: 10px;" />`;
    }
		
	template += `<h5 class="pzstrloc-title"><a href="${pzstrloc_esc_url(store?.link || '#')}">${pzstrloc_esc(store?.title || 'Untitled Store')}</a></h5>`;
		
    if (store?.phone) {
      template += `<p class="pzstrloc-phone"><span class="dashicons dashicons-phone"></span> <a class="pzstrloc-phone-link" href="${pzstrloc_esc_url('tel:' + store.phone)}">${pzstrloc_esc(store.phone)}</a></p>`;
    }
    if (store?.address) {
      template += `<p class="pzstrloc-address"><span class="dashicons dashicons-location-alt"></span> ${pzstrloc_esc(store.address)}</p>`;
    }
    if (store?.time) {
      const isOpen = pzstrloc_is_store_open(store.time);
      const openStatus = isOpen ? 'Open now' : 'Closed now';
      const statusClass = isOpen ? 'pzstrloc-open' : 'pzstrloc-closed';
      template += `<p class="pzstrloc-time ${statusClass}"><span class="dashicons dashicons-clock"></span> ${openStatus}</p>`;
    }
    if (store?.website) {
      template += `<a href="${pzstrloc_esc_website(store.website)}" target="_blank" rel="noopener noreferrer" class="pzstrloc-website"><span class="dashicons dashicons-admin-site"></span> ${pzstrloc_esc(store.website)}</a>`;
    }
    if (store?.address) {
      const encodedAddress = encodeURIComponent(store.address);
      template += `<p class="pzstrloc-iframe"><iframe src="https://www.google.com/maps?q=${encodedAddress}&output=embed" width="100%" height="155" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></p>`;
    }

    storeEl.innerHTML = template;
    storeContainer.appendChild(storeEl);
  });

  // --- Pagination ---
  const createButton = (text, pageNum, isActive = false, isDisabled = false) => {
    const btn = document.createElement('button');
    btn.textContent = text;
    if (isActive) btn.classList.add('active');
    btn.disabled = isDisabled;
    btn.addEventListener('click', () => renderStores(filteredData, pageNum));
    return btn;
  };

  // Prev Button
  if (currentPage > 1) {
    pagination.appendChild(createButton('Prev', currentPage - 1));
  }

  // Page Numbers
  for (let i = 1; i <= totalPages; i++) {
    pagination.appendChild(createButton(i, i, i === currentPage));
  }

  // Next Button
  if (currentPage < totalPages) {
    pagination.appendChild(createButton('Next', currentPage + 1));
  }
}

function handleSearch() {
  const searchTerm = searchInput.value.toLowerCase();
  const filtered = storesData.filter(store => store.title.toLowerCase().includes(searchTerm));
  currentPage = 1;
  renderStores(filtered, currentPage);
}

searchInput.addEventListener('input', handleSearch);

// Initialize
renderStores(storesData, currentPage);
