<?php
/**
 * Manager service provider.
 *
 * @package   Backdrop Post Type Manager
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026. Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://github.com/techkodeninja/backdrop-post-type-manager
 */

namespace BackdropPostTypeManager\Manager;

use Backdrop\Core\ServiceProvider;

/**
 * Manager provider.
 *
 * @since  0.1.0
 * @access public
 */
class Provider extends ServiceProvider {

	/**
	 * Binds the manager to the container.
	 *
	 * @since  0.1.0
	 * @access public
	 * @return void
	 */
	public function register(): void {
		$this->app->singleton( 'backdrop-post-type-manager/manager', Component::class );
	}

	/**
	 * Boots the manager.
	 *
	 * @since  0.1.0
	 * @access public
	 * @return void
	 */
	public function boot(): void {
		$this->app->resolve( 'backdrop-post-type-manager/manager' )->boot();
	}
}
