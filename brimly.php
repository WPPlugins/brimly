<?php
/**
 * Plugin Name:       Brimly – Class Booking for Studios
 * Plugin URI:        https://brimly.fr/fonctionnalites/reservation-en-ligne
 * Description:       Show your Brimly class schedule, appointment booking, member area and contact form on your site. Members book, buy their passes and pay without leaving your pages.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Brimly
 * Author URI:        https://brimly.fr
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       brimly
 * Domain Path:       /languages
 *
 * @package Brimly
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BRIMLY_VERSION', '1.0.0' );
define( 'BRIMLY_FILE', __FILE__ );
define( 'BRIMLY_DIR', __DIR__ );

require_once BRIMLY_DIR . '/includes/widget.php';
require_once BRIMLY_DIR . '/includes/settings.php';
