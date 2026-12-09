=== PZ Store Locator ===
Contributors: projectzealous01
Tags: store locator, locations, map, leaflet, geolocation
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add an interactive store locator map so visitors can quickly find your nearest store, opening hours and directions.

== Description ==

PZ Store Locator adds a store locator to your website using a free, interactive Leaflet map powered by OpenStreetMap. No API key is required.

Add your stores in the WordPress admin, place a shortcode on any page, and visitors can search by address or postcode, use their current location, and see the nearest stores within a chosen distance.

= Features =

* **Interactive map** – Zoom, pan and click store markers on a Leaflet map with street and satellite views.
* **Address and postcode search** – Visitors type an address or postcode and see the stores closest to it.
* **Use my location** – Find nearby stores using the visitor's current location (with their browser's permission).
* **Distance filter** – Show stores within 5 km up to 1000 km of the searched location.
* **Store name search** – Filter the store list by name, with pagination.
* **Store details** – Address, phone, email, website, featured image and opening hours for each store.
* **Opening hours** – Set one or more time slots per day, or mark a day as closed.
* **Single store pages** – Each store has its own page with a map and a "Get Directions" link.
* **Filter by state** – Show only the stores of one state with a shortcode attribute, and add state links above the map.
* **Easy location picking** – Search for an address or drag the marker on the store edit screen to set the exact coordinates.

= Shortcode =

Show all stores:

`[pz-multiple-location]`

Show only the stores of one state (matches the store's State field):

`[pz-multiple-location state="Victoria"]`

== Installation ==

1. Upload the `pz-store-locator` folder to the `/wp-content/plugins/` directory, or install the plugin through the **Plugins → Add New** screen in WordPress.
2. Activate the plugin through the **Plugins** screen.
3. Go to **Stores → Add New** and add your store details. Search for the address or drag the map marker to set the store's location.
4. Optional: go to **Stores → Settings** to add state links shown above the map.
5. Add the `[pz-multiple-location]` shortcode to any page or post.

== Frequently Asked Questions ==

= Do I need a Google Maps API key? =

No. The plugin uses Leaflet with OpenStreetMap, which do not require an API key.

= Why is a store not showing on the map? =

Only published stores with a latitude and longitude are shown. Edit the store and set its location using the address search or by dragging the marker.

= How do I show stores from only one state? =

Use the `state` attribute, for example `[pz-multiple-location state="Victoria"]`. The value must match the store's State field.

= Which countries does the address search support? =

The address search on the store locator page currently returns results in Australia.

= How do I mark a store as closed on a certain day? =

Edit the store and tick **Close** next to that day in the Scheduled Time section.

= Can I change the distance options? =

Yes. Developers can use the `pzstrloc_miles` filter to change the list of distance options.

== External services ==

This plugin connects to the following third-party services to display maps, search addresses and provide directions.

**OpenStreetMap tile servers**
Used to display the street map on the store locator, single store pages and the store edit screen. The visitor's browser requests map images from `tile.openstreetmap.org`, which sends their IP address and the visible map area. This happens whenever a map is displayed.
[Tile Usage Policy](https://operations.osmfoundation.org/policies/tiles/) – [Privacy Policy](https://osmfoundation.org/wiki/Privacy_Policy)

**OpenStreetMap Nominatim**
Used to search addresses and postcodes. The text typed into the search box is sent to `nominatim.openstreetmap.org` when a visitor or administrator searches for an address.
[Usage Policy](https://operations.osmfoundation.org/policies/nominatim/) – [Privacy Policy](https://osmfoundation.org/wiki/Privacy_Policy)

**Esri ArcGIS World Imagery**
Used to display the satellite map layer. The visitor's browser requests map images from `server.arcgisonline.com`, which sends their IP address and the visible map area, when the satellite view is shown.
[Terms of Use](https://www.esri.com/en-us/legal/terms/full-master-agreement) – [Privacy Policy](https://www.esri.com/en-us/privacy/overview)

**Google Maps**
The store list on the store locator page shows a small embedded Google Map for each store. The store's address is sent to `www.google.com`, together with the visitor's IP address, when the store list is displayed. The "Get Directions" link on single store pages opens Google Maps with the store's address; no data is sent until the visitor clicks the link.
[Terms of Service](https://policies.google.com/terms) – [Privacy Policy](https://policies.google.com/privacy)

== Third-party libraries ==

This plugin includes the following open-source libraries:

* [Leaflet](https://leafletjs.com/) 1.9.4 – BSD 2-Clause License
* [Leaflet GeoSearch](https://github.com/smeijer/leaflet-geosearch) – MIT License
* [Bootstrap](https://getbootstrap.com/) 5.3.3 – MIT License
* [Date Range Picker](https://www.daterangepicker.com/) – MIT License
* [jQuery Repeater](https://github.com/DubFriend/jquery.repeater) 1.2.2 – MIT License

== Changelog ==

= 1.0.5 =
* Security: Escaped all output, sanitized and unslashed all input, and prepared database queries.
* Improvement: Use WordPress queries instead of direct database calls.
* Improvement: All scripts are now properly enqueued.
* Improvement: Use the Moment.js library included with WordPress.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.5 =
Security and compatibility improvements. Recommended for all users.
