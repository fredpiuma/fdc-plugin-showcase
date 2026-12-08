<?php
/**
 * Plugin Name:       FDC Plugin Showcase
 * Plugin URI:        https://www.fredericodecastro.com.br/plugins-wordpress-woocommerce/
 * Description:       Vitrine dos plugins publicados no GitHub: post type "Plugin", campos SCF, botão de download do .zip, comando WP-CLI com botão de copiar e schema SoftwareApplication.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Frederico de Castro
 * Author URI:        https://www.fredericodecastro.com.br/
 * License:           GPL-2.0-or-later
 * Text Domain:       fdc-plugin-showcase
 */

defined( 'ABSPATH' ) || exit;

define( 'FDCPS_VERSION', '1.0.0' );
define( 'FDCPS_FILE', __FILE__ );
define( 'FDCPS_DIR', plugin_dir_path( __FILE__ ) );
define( 'FDCPS_URL', plugin_dir_url( __FILE__ ) );

/** Usuário do GitHub dono dos repositórios. Filtrável. */
define( 'FDCPS_GITHUB_USER', 'fredpiuma' );

const FDCPS_POST_TYPE = 'fdc_plugin';
const FDCPS_TAXONOMY  = 'fdc_plugin_tipo';

require_once FDCPS_DIR . 'includes/post-type.php';
require_once FDCPS_DIR . 'includes/fields.php';
require_once FDCPS_DIR . 'includes/data.php';
require_once FDCPS_DIR . 'includes/shortcodes.php';
require_once FDCPS_DIR . 'includes/schema.php';
require_once FDCPS_DIR . 'includes/admin.php';

register_activation_hook( __FILE__, 'fdcps_activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

function fdcps_activate() {
	fdcps_register_post_type();
	fdcps_register_taxonomy();

	foreach ( array( 'WooCommerce', 'WordPress', 'Sob medida' ) as $term ) {
		if ( ! term_exists( $term, FDCPS_TAXONOMY ) ) {
			wp_insert_term( $term, FDCPS_TAXONOMY );
		}
	}

	flush_rewrite_rules();
}
