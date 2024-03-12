<?php
/**
 * Plugin Name: PZ Multiple Locations
 * Plugin URI: https://proj-z.com/
 * Description: Add a customizable store locator to your WordPress site effortlessly. Help visitors find your nearest locations with ease using interactive maps, search filters, and geolocation. Customize the design to match your site's style, manage locations easily, and offer step-by-step directions. Make it user-friendly, responsive, and SEO-friendly. Perfect for any business with multiple locations. Shortcode [pz-multiple-location]
 * Version: 1.0.1
 * Author: <a href="https://proj-z.com/">Project Zealous</a>
 * Requires at least: 6.1
 * Tested up to: 6.2
 * Text Domain: pz_store_locator
 * License:      GPL2
 * License URI:  https://www.gnu.org/licenses/gpl-2.0.html
 * Domain Path: /languages/
 */

 /*
PZ Multiple Locations is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
any later version.
 
PZ Multiple Locations is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.
 
You should have received a copy of the GNU General Public License
along with PZ Multiple Locations. If not, see <http://www.gnu.org/licenses/>.
*/


// Make sure we don't expose any info if called directly
if ( !function_exists( 'add_action' ) ) {
	echo 'Hi there!  I\'m just a plugin, not much I can do when called directly.';
	exit;
}

define( 'PZSTRLOC_FILE', __FILE__ );
define( 'PZSTRLOC_URL', plugin_dir_url( PZSTRLOC_FILE ) );
define( 'PZSTRLOC_PATH', plugin_dir_path( PZSTRLOC_FILE ) );
define( 'PZSTRLOC_VERSION', '1.0.0' );
define( 'PZSTRLOC_HOME_URL', home_url() );
define( 'PZSTRLOC_BASENAME', plugin_basename( PZSTRLOC_FILE ) );

define( 'PZSTRLOC_DEFAULT_LAT', 10.780940 );
define( 'PZSTRLOC_DEFAULT_LNG', 122.465012 );

// Includes File
require_once PZSTRLOC_PATH . 'includes/functions.php';
require_once PZSTRLOC_PATH . 'includes/hooks.php';
require_once PZSTRLOC_PATH . 'includes/ajax.php';
require_once PZSTRLOC_PATH . 'includes/scripts.php';

register_activation_hook( __FILE__, 'pzstrloc_rewrite_flush' );
function pzstrloc_rewrite_flush() {
	// First, we "add" the custom post type via the above written function.
	// Note: "add" is written with quotes, as CPTs don't get added to the DB,
	// They are only referenced in the post_type column with a post entry,
	// when you add a post of this CPT.
	pzstrloc_store_post_type();

	// ATTENTION: This is *only* done during plugin activation hook in this example!
	// You should *NEVER EVER* do this on every page load!!
	flush_rewrite_rules();
}