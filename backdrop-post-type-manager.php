<?php
/**
 * Plugin Name:       Backdrop Post Type Manager
 * Plugin URI:        https://github.com/techkodeninja/backdrop-post-type-manager
 * Description:       Create and manage custom post types. Add as many types as you need — each one gets its own labels, supports, and web address. No types are included; you create them all.
 * Version:           0.1.0
 * Requires CP:       2.0
 * Requires PHP:      7.4
 * Author:            Benjamin Lu
 * Author URI:        https://luthemes.com/
 * License:           GPL-2.0+
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       backdrop-post-type-manager
 * Domain Path:       /languages
 *
 * @package Backdrop_Post_Type_Manager
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BACKDROP_POST_TYPE_MANAGER_VERSION', '0.1.0' );
define( 'BACKDROP_POST_TYPE_MANAGER_FILE', __FILE__ );
define( 'BACKDROP_POST_TYPE_MANAGER_DIR', plugin_dir_path( __FILE__ ) );
define( 'BACKDROP_POST_TYPE_MANAGER_URL', plugin_dir_url( __FILE__ ) );

/**
 * Load the type registry helpers.
 *
 * These only use ClassicPress core, so they are safe to load right away.
 * They are loaded here instead of through Composer's "files" autoload so
 * the framework bootstrap below can decide whether the bundled framework
 * is needed at all.
 */
require_once plugin_dir_path( __FILE__ ) . 'app/functions-types.php';

/**
 * Load the plugin text domain.
 */
function backdrop_post_type_manager_load_textdomain() {
	load_plugin_textdomain( 'backdrop-post-type-manager', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}

add_action( 'plugins_loaded', 'backdrop_post_type_manager_load_textdomain' );

/**
 * Activation and deactivation.
 *
 * The post types are registered on `init`, which has already run when a
 * plugin is activated. So activation only sets a flag, and the rewrite
 * rules are flushed on the next request, after the post types exist.
 */
register_activation_hook( __FILE__, function() {
	update_option( 'backdrop_post_type_manager_flush_rewrite_rules', true );
} );

register_deactivation_hook( __FILE__, function() {
	if ( function_exists( 'bptm_get_types' ) ) {
		foreach ( array_keys( bptm_get_types() ) as $type ) {
			unregister_post_type( $type );
		}
	}

	delete_option( 'backdrop_post_type_manager_flush_rewrite_rules' );
	flush_rewrite_rules();
} );

/**
 * Bootstrap the Backdrop framework.
 *
 * The plugin bundles Backdrop framework 2.0 in `vendor/`. Loading a second
 * copy alongside a theme's copy fatals, so the bundled copy is only loaded
 * when no framework is already present. A Backdrop theme loads its own
 * framework in functions.php, before `after_setup_theme` runs, so by the
 * time this runs the theme's copy is already there and this plugin reuses
 * it — one application per request.
 *
 * Runs late (priority 20) so a Backdrop theme has already booted its
 * application when there is one. If `after_setup_theme` has already fired
 * (for example, while the plugin is being activated), bootstrap right away.
 */
if ( did_action( 'after_setup_theme' ) ) {
	backdrop_post_type_manager_bootstrap();
} else {
	add_action( 'after_setup_theme', 'backdrop_post_type_manager_bootstrap', 20 );
}

function backdrop_post_type_manager_bootstrap(): void {

	// A framework is already loaded (the active theme's). Use it and
	// never touch the bundled copy.
	if ( class_exists( 'Backdrop\Core\Application' ) ) {
		backdrop_post_type_manager_register_autoloader();
	} else {
		// No theme framework: fall back to the bundled copy.
		$manager_autoload = plugin_dir_path( __FILE__ ) . 'vendor/autoload.php';

		if ( ! file_exists( $manager_autoload ) ) {
			add_action( 'admin_notices', function() {
				// Make sure the string is translated even if this runs
				// before the text domain loads on init.
				backdrop_post_type_manager_load_textdomain();

				printf(
					'<div class="notice notice-error"><p>%s</p></div>',
					esc_html__( 'Backdrop Post Type Manager is missing its dependencies. Run "composer install" in the plugin folder, or install a release ZIP.', 'backdrop-post-type-manager' )
				);
			} );

			return;
		}

		require_once $manager_autoload;
	}

	$manager = function_exists( 'Backdrop\booted' ) && Backdrop\booted() ? Backdrop\app() : new Backdrop\Core\Application();

	// The post types run on every request: they are registered on `init`.
	$manager->provider( BackdropPostTypeManager\PostTypes\Provider::class );

	// The manager screens only exist in the admin.
	if ( is_admin() ) {
		$manager->provider( BackdropPostTypeManager\Manager\Provider::class );
	}

	do_action( 'backdrop-post-type-manager/bootstrap', $manager );

	$manager->boot();
}

/**
 * Registers a PSR-4 autoloader for the plugin's own classes (`BackdropPostTypeManager\`).
 *
 * Used when the theme's framework is reused, so the bundled autoloader — which
 * would also load the bundled framework — is never required.
 */
function backdrop_post_type_manager_register_autoloader(): void {

	spl_autoload_register( function( $class ) {

		if ( 0 !== strpos( $class, 'BackdropPostTypeManager\\' ) ) {
			return;
		}

		$file = plugin_dir_path( __FILE__ ) . 'app/' . str_replace( '\\', '/', substr( $class, 24 ) ) . '.php';

		if ( file_exists( $file ) ) {
			require $file;
		}
	} );
}
