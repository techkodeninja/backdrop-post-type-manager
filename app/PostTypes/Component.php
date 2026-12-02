<?php
/**
 * Post types component.
 *
 * Registers every post type in the registry on `init`, and flushes the
 * rewrite rules when the registry changes.
 *
 * @package   Backdrop Post Type Manager
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026. Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://github.com/techkodeninja/backdrop-post-type-manager
 */

namespace BackdropPostTypeManager\PostTypes;

use Backdrop\Contracts\Bootable;

/**
 * Post types component.
 *
 * @since  0.1.0
 * @access public
 */
class Component implements Bootable {

	/**
	 * Registers the post types and flushes rewrite rules when flagged.
	 *
	 * @since  0.1.0
	 * @access public
	 * @return void
	 */
	public function boot(): void {

		add_action( 'init', [ $this, 'register_post_types' ] );

		// Flush after registration, so the new rules exist when they flush.
		add_action( 'init', [ $this, 'maybe_flush_rewrite_rules' ], 20 );
	}

	/**
	 * Registers every post type in the registry.
	 *
	 * @since  0.1.0
	 * @access public
	 * @return void
	 */
	public function register_post_types(): void {

		foreach ( bptm_get_types() as $type => $config ) {

			$args = [
				'labels'             => bptm_type_labels( $config['singular'], $config['plural'], $type ),
				'description'        => $config['description'],
				'public'             => $config['public'],
				'publicly_queryable' => $config['public'],
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_rest'       => true,
				'has_archive'        => $config['has_archive'],
				'menu_icon'          => $config['icon'],
				'supports'           => $config['supports'],
				'taxonomies'         => $config['taxonomies'],
				'rewrite'            => [
					'slug'       => $config['rewrite'],
					'with_front' => false,
				],
			];

			register_post_type( $type, apply_filters( 'bptm/type/args', $args, $type ) );
		}
	}

	/**
	 * Flushes the rewrite rules once when the registry changed.
	 *
	 * @since  0.1.0
	 * @access public
	 * @return void
	 */
	public function maybe_flush_rewrite_rules(): void {

		if ( get_option( 'backdrop_post_type_manager_flush_rewrite_rules' ) ) {
			flush_rewrite_rules();
			delete_option( 'backdrop_post_type_manager_flush_rewrite_rules' );
		}
	}
}
