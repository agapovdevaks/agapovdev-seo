<?php
/**
 * Plugin Name: AGAPOVDEV SEO
 * Plugin URI: https://agapov.dev/product/agapovdev-seo/
 * Description: Independent SEO toolkit for WordPress: metadata, social previews, schema, redirects, 404 monitoring, internal links, breadcrumbs and bulk editing.
 * Version: 1.1.0
 * Author: AGAPOVDEV
 * Author URI: https://agapov.dev/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: agapovdev-seo
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'AGDSEO_VERSION', '1.1.0' );
define( 'AGDSEO_FILE', __FILE__ );
define( 'AGDSEO_DIR', plugin_dir_path( __FILE__ ) );
define( 'AGDSEO_URL', plugin_dir_url( __FILE__ ) );

require_once AGDSEO_DIR . 'includes/class-agdseo-admin.php';
require_once AGDSEO_DIR . 'includes/class-agdseo-meta.php';
require_once AGDSEO_DIR . 'includes/class-agdseo-frontend.php';
require_once AGDSEO_DIR . 'includes/class-agdseo-redirects.php';
require_once AGDSEO_DIR . 'includes/class-agdseo-404.php';
require_once AGDSEO_DIR . 'includes/class-agdseo-content-insights.php';
require_once AGDSEO_DIR . 'includes/class-agdseo-audit.php';

function agdseo_defaults() {
    return array(
        'separator'              => '|',
        'site_name'              => get_bloginfo( 'name' ),
        'default_description'    => get_bloginfo( 'description' ),
        'home_title'             => '',
        'home_description'       => '',
        'entity_type'            => 'Organization',
        'organization_name'      => get_bloginfo( 'name' ),
        'organization_logo'      => '',
        'default_social_image'   => '',
        'enable_social'          => 1,
        'enable_schema'          => 1,
        'enable_redirects'       => 1,
        'enable_404'             => 1,
        'enable_internal_links'  => 1,
        'enable_orphaned'        => 1,
        'enable_breadcrumbs'     => 1,
        'twitter_site'           => '',
        'facebook_page'          => '',
    );
}

function agdseo_get_settings() {
    return wp_parse_args( get_option( 'agdseo_settings', array() ), agdseo_defaults() );
}

register_activation_hook( __FILE__, function() {
    if ( false === get_option( 'agdseo_settings', false ) ) {
        add_option( 'agdseo_settings', agdseo_defaults() );
    }
    if ( false === get_option( 'agdseo_redirects', false ) ) {
        add_option( 'agdseo_redirects', array() );
    }
    if ( false === get_option( 'agdseo_404_log', false ) ) {
        add_option( 'agdseo_404_log', array() );
    }
} );

add_action( 'plugins_loaded', function() {
    new AGDSEO_Admin();
    new AGDSEO_Meta();
    new AGDSEO_Frontend();
    new AGDSEO_Redirects();
    new AGDSEO_404_Monitor();
    new AGDSEO_Content_Insights();
} );
