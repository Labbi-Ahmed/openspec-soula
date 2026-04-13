<?php
/**
 * Plugin Name: Openspec Soula
 * Plugin URI:  https://welabs.dev
 * Description: Custom plugin by weLabs
 * Version: 0.0.1
 * Author: WeLabs
 * Author URI: https://welabs.dev
 * Text Domain: openspec-soula
 * WC requires at least: 5.0.0
 * Domain Path: /languages/
 * Requires Plugins: 
 * License: GPL2
 */
use WeLabs\OpenspecSoula\OpenspecSoula;

// don't call the file directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'OPENSPEC_SOULA_FILE' ) ) {
    define( 'OPENSPEC_SOULA_FILE', __FILE__ );
}

if ( ! defined( 'OPENSPEC_SOULA_BASENAME' ) ) {
    define( 'OPENSPEC_SOULA_BASENAME', plugin_basename( __FILE__ ) );
}

require_once __DIR__ . '/vendor/autoload.php';

/**
 * Load Openspec_Soula Plugin when all plugins loaded
 *
 * @return \WeLabs\OpenspecSoula\OpenspecSoula
 */
function welabs_openspec_soula() {
    return OpenspecSoula::init();
}

// Lets Go....
welabs_openspec_soula();
