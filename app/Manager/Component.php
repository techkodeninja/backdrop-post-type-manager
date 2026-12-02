<?php
/**
 * Post type manager component.
 *
 * The admin screen for creating post types: a list of the types in the
 * registry, and an add/edit form. The plugin ships with no types; every
 * type is created here.
 *
 * @package   Backdrop Post Type Manager
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026. Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://github.com/techkodeninja/backdrop-post-type-manager
 */

namespace BackdropPostTypeManager\Manager;

use Backdrop\Contracts\Bootable;

/**
 * Manager component.
 *
 * @since  0.1.0
 * @access public
 */
class Component implements Bootable {

	/**
	 * Top-level menu hook suffix.
	 *
	 * @since  0.1.0
	 * @access public
	 * @var    string
	 */
	public $menu_hook = '';

	/**
	 * Add New submenu hook suffix.
	 *
	 * @since  0.1.0
	 * @access public
	 * @var    string
	 */
	public $add_hook = '';

	/**
	 * Validation errors from the last save attempt, if any.
	 *
	 * Set by handle_form_actions() on the load-{$hook} action so the
	 * form can show them. The save itself runs before any output.
	 *
	 * @since  0.1.0
	 * @access public
	 * @var    array
	 */
	public $form_errors = [];

	/**
	 * Form values from the last save attempt, if any.
	 *
	 * @since  0.1.0
	 * @access public
	 * @var    array|null
	 */
	public $form_values = null;

	/**
	 * Sets up the Post Types menu and the manager pages.
	 *
	 * @since  0.1.0
	 * @access public
	 * @return void
	 */
	public function boot(): void {

		// Priority 10, after Backdrop Manager's own menu (priority 9),
		// so the parent menu exists first when this plugin nests under
		// it. When Backdrop Manager is not active, the priority does
		// not matter: this plugin registers its own top-level menu.
		add_action( 'admin_menu', [ $this, 'admin_menu' ], 10 );
	}

	/**
	 * Adds the manager pages.
	 *
	 * When Backdrop Manager is active, the pages nest under its menu.
	 * Otherwise this plugin keeps its own top-level "Post Types" menu,
	 * so it works on its own. The page slugs never change either way,
	 * so every link to the list and the form keeps working.
	 *
	 * @since  0.1.0
	 * @access public
	 * @return void
	 */
	public function admin_menu(): void {

		// Backdrop Manager is active: nest under its menu.
		if ( defined( 'BACKDROP_MANAGER_VERSION' ) ) {

			$this->menu_hook = add_submenu_page(
				'backdrop-manager',
				esc_html__( 'Post Types', 'backdrop-post-type-manager' ),
				esc_html__( 'Post Type Manager', 'backdrop-post-type-manager' ),
				'manage_options',
				'backdrop-post-type-manager',
				[ $this, 'list_page' ]
			);

			// The add/edit form has no menu item: it is reached from
			// the Add New button on the list (and the Edit links).
			// Registered under a null parent so the page exists and
			// its URL works, without showing in any menu.
			$this->add_hook = add_submenu_page(
				null,
				esc_html__( 'Add New Post Type', 'backdrop-post-type-manager' ),
				esc_html__( 'Add New Post Type', 'backdrop-post-type-manager' ),
				'manage_options',
				'backdrop-post-type-manager-new',
				[ $this, 'form_page' ]
			);
		} else {

			// No Backdrop Manager: our own top-level menu.
			$this->menu_hook = add_menu_page(
				esc_html__( 'Post Types', 'backdrop-post-type-manager' ),
				esc_html__( 'Post Type Manager', 'backdrop-post-type-manager' ),
				'manage_options',
				'backdrop-post-type-manager',
				[ $this, 'list_page' ],
				'dashicons-admin-post'
			);

			// The list again as the first submenu, so it appears in the
			// submenu as well as the top-level menu.
			add_submenu_page(
				'backdrop-post-type-manager',
				esc_html__( 'Post Types', 'backdrop-post-type-manager' ),
				esc_html__( 'Post Type Manager', 'backdrop-post-type-manager' ),
				'manage_options',
				'backdrop-post-type-manager',
				[ $this, 'list_page' ]
			);

			// The add/edit form has no menu item: it is reached from
			// the Add New button on the list (and the Edit links).
			// Registered under a null parent so the page exists and
			// its URL works, without showing in any menu.
			$this->add_hook = add_submenu_page(
				null,
				esc_html__( 'Add New Post Type', 'backdrop-post-type-manager' ),
				esc_html__( 'Add New Post Type', 'backdrop-post-type-manager' ),
				'manage_options',
				'backdrop-post-type-manager-new',
				[ $this, 'form_page' ]
			);
		}

		// Handle deletes, saves and the not-found redirect before any
		// output, so wp_safe_redirect() can send its headers. The page
		// callbacks run after the admin header is printed, which is too
		// late to redirect and left a blank page after saving.
		add_action( 'load-' . $this->menu_hook, [ $this, 'handle_list_actions' ] );
		add_action( 'load-' . $this->add_hook, [ $this, 'handle_form_actions' ] );
	}

	/**
	 * Renders a notice for the list page, from the `bptm_notice` query arg.
	 *
	 * @since  0.1.0
	 * @access public
	 * @return void
	 */
	public function list_notice(): void {

		$notice = isset( $_GET['bptm_notice'] ) ? sanitize_key( wp_unslash( $_GET['bptm_notice'] ) ) : '';

		if ( 'added' === $notice ) {
			$message = esc_html__( 'Post type added.', 'backdrop-post-type-manager' );
			$class   = 'notice-success';
		} elseif ( 'updated' === $notice ) {
			$message = esc_html__( 'Post type updated.', 'backdrop-post-type-manager' );
			$class   = 'notice-success';
		} elseif ( 'deleted' === $notice ) {
			$message = esc_html__( 'Post type deleted. Its posts are not deleted, but they are not shown anywhere until the post type is added again.', 'backdrop-post-type-manager' );
			$class   = 'notice-success';
		} elseif ( 'not-found' === $notice ) {
			$message = esc_html__( 'That post type no longer exists.', 'backdrop-post-type-manager' );
			$class   = 'notice-error';
		} else {
			return;
		}

		printf(
			'<div class="notice %s is-dismissible"><p>%s</p></div>',
			esc_attr( $class ),
			$message // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Already escaped with esc_html__() above.
		);
	}

	/**
	 * Handles the list-page delete action, before any output.
	 *
	 * Runs on the load-{$hook} action, so the redirect after deleting
	 * can send its headers. Deleting from the page callback was too
	 * late and left a blank page.
	 *
	 * @since  0.1.0
	 * @access public
	 * @return void
	 */
	public function handle_list_actions(): void {

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to manage post types.', 'backdrop-post-type-manager' ) );
		}

		// Delete a type. Its posts are left alone.
		if ( isset( $_GET['action'], $_GET['type'] ) && 'delete' === $_GET['action'] ) {

			$type = sanitize_key( wp_unslash( $_GET['type'] ) );

			check_admin_referer( 'bptm_delete_post_type_' . $type );

			$rows = bptm_get_type_rows();

			if ( isset( $rows[ $type ] ) ) {
				unset( $rows[ $type ] );
				update_option( 'backdrop_post_type_manager_types', $rows );
			}

			wp_safe_redirect( add_query_arg( 'bptm_notice', 'deleted', admin_url( 'admin.php?page=backdrop-post-type-manager' ) ) );
			exit;
		}
	}

	/**
	 * Renders the post type list.
	 *
	 * @since  0.1.0
	 * @access public
	 * @return void
	 */
	public function list_page(): void {

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to manage post types.', 'backdrop-post-type-manager' ) );
		}

		$rows     = bptm_get_type_rows();
		$supports = bptm_get_supports_choices();
		$labels   = [
			'edit'   => esc_html__( 'Edit',   'backdrop-post-type-manager' ),
			'delete' => esc_html__( 'Delete', 'backdrop-post-type-manager' ),
			'view'   => esc_html__( 'View',   'backdrop-post-type-manager' ),
		]; ?>

		<div class="wrap">
			<h1 class="wp-heading-inline"><?php esc_html_e( 'Post Types', 'backdrop-post-type-manager' ); ?></h1>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=backdrop-post-type-manager-new' ) ); ?>" class="page-title-action"><?php esc_html_e( 'Add New', 'backdrop-post-type-manager' ); ?></a>

			<?php $this->list_notice(); ?>

			<p class="description">
				<?php esc_html_e( 'Every post type is a row. This plugin ships with no types — add one to get started, such as Docs or Themes.', 'backdrop-post-type-manager' ); ?>
			</p>

			<?php if ( empty( $rows ) ) : ?>
				<p><?php esc_html_e( 'No post types yet.', 'backdrop-post-type-manager' ); ?></p>
			<?php else : ?>
				<table class="widefat striped">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Type key', 'backdrop-post-type-manager' ); ?></th>
							<th><?php esc_html_e( 'Labels', 'backdrop-post-type-manager' ); ?></th>
							<th><?php esc_html_e( 'Supports', 'backdrop-post-type-manager' ); ?></th>
							<th><?php esc_html_e( 'Actions', 'backdrop-post-type-manager' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $rows as $key => $row ) :

							if ( ! is_array( $row ) ) {
								continue;
							}

							$key       = sanitize_key( $key );
							$edit_url  = add_query_arg( 'type', $key, admin_url( 'admin.php?page=backdrop-post-type-manager-new' ) );
							$delete_url = wp_nonce_url(
								add_query_arg( [ 'action' => 'delete', 'type' => $key ], admin_url( 'admin.php?page=backdrop-post-type-manager' ) ),
								'bptm_delete_post_type_' . $key
							);

							$supported = [];

							foreach ( (array) ( $row['supports'] ?? [] ) as $support ) {
								if ( isset( $supports[ $support ] ) ) {
									$supported[] = $supports[ $support ];
								}
							}

							$public      = ! isset( $row['public'] ) || ! empty( $row['public'] );
							$has_archive = ! empty( $row['has_archive'] );
							$view_url    = ( $public && $has_archive )
								? home_url( '/' . bptm_get_type_rewrite( $key, (string) ( $row['rewrite'] ?? '' ) ) . '/' )
								: '';
							?>
							<tr>
								<td><code><?php echo esc_html( $key ); ?></code></td>
								<td>
									<?php echo esc_html( $row['singular'] ?? '' ); ?><br />
									<span class="description"><?php echo esc_html( $row['plural'] ?? '' ); ?></span>
								</td>
								<td><?php echo ! empty( $supported ) ? esc_html( implode( ', ', $supported ) ) : '&mdash;'; ?></td>
								<td>
									<a href="<?php echo esc_url( $edit_url ); ?>"><?php echo esc_html( $labels['edit'] ); ?></a> |
									<a href="<?php echo esc_url( $delete_url ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Delete this post type? Its posts are not deleted.', 'backdrop-post-type-manager' ) ); ?>');"><?php echo esc_html( $labels['delete'] ); ?></a>
									<?php if ( '' !== $view_url ) : ?>
										| <a href="<?php echo esc_url( $view_url ); ?>"><?php echo esc_html( $labels['view'] ); ?></a>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
	<?php }

	/**
	 * Handles the form-page save and the not-found redirect, before
	 * any output.
	 *
	 * Runs on the load-{$hook} action, so the redirect after saving can
	 * send its headers. Saving from the page callback was too late and
	 * left a blank page after a successful save. On a failed save the
	 * errors and the posted values are kept for the form to show.
	 *
	 * @since  0.1.0
	 * @access public
	 * @return void
	 */
	public function handle_form_actions(): void {

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to manage post types.', 'backdrop-post-type-manager' ) );
		}

		$editing = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : '';
		$rows    = bptm_get_type_rows();
		$row     = '' !== $editing ? ( $rows[ $editing ] ?? null ) : null;

		if ( '' !== $editing && null === $row ) {
			wp_safe_redirect( add_query_arg( 'bptm_notice', 'not-found', admin_url( 'admin.php?page=backdrop-post-type-manager' ) ) );
			exit;
		}

		if ( isset( $_POST['bptm_save_post_type'] ) ) {

			check_admin_referer( 'bptm_save_post_type' );

			$posted = isset( $_POST['bptm_post_type'] ) && is_array( $_POST['bptm_post_type'] ) ? wp_unslash( $_POST['bptm_post_type'] ) : [];
			$values = array_merge( is_array( $row ) ? $row : $this->default_row(), $posted );

			// Unchecked boxes are not submitted, so they must be cleared
			// here or an uncheck would never take effect.
			$values['supports']    = $posted['supports'] ?? [];
			$values['taxonomies']  = $posted['taxonomies'] ?? [];
			$values['has_archive'] = ! empty( $posted['has_archive'] );
			$values['public']      = ! empty( $posted['public'] );

			$result = bptm_validate_type_row( $posted, $rows, $editing );

			if ( ! empty( $result['errors'] ) ) {
				$this->form_errors = $result['errors'];
				$this->form_values = $values;
				return;
			}

			$rows[ $result['name'] ] = $result['row'];
			update_option( 'backdrop_post_type_manager_types', $rows );

			wp_safe_redirect( add_query_arg( 'bptm_notice', '' === $editing ? 'added' : 'updated', admin_url( 'admin.php?page=backdrop-post-type-manager' ) ) );
			exit;
		}
	}

	/**
	 * Default values for a new post type row.
	 *
	 * @since  0.1.0
	 * @access private
	 * @return array
	 */
	private function default_row(): array {

		return [
			'singular'    => '',
			'plural'      => '',
			'description' => '',
			'icon'        => 'dashicons-admin-post',
			'supports'    => [ 'title', 'editor', 'excerpt', 'thumbnail' ],
			'taxonomies'  => [],
			'rewrite'     => '',
			'has_archive' => true,
			'public'      => true,
		];
	}

	/**
	 * Renders the add/edit form.
	 *
	 * The save itself runs before any output, in handle_form_actions().
	 *
	 * @since  0.1.0
	 * @access public
	 * @return void
	 */
	public function form_page(): void {

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to manage post types.', 'backdrop-post-type-manager' ) );
		}

		$editing = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : '';
		$rows    = bptm_get_type_rows();
		$row     = '' !== $editing ? ( $rows[ $editing ] ?? null ) : null;

		// The save ran before any output (see handle_form_actions()).
		// On a failed save it leaves the errors and the posted values
		// here for the form to show.
		$errors = $this->form_errors;
		$values = null !== $this->form_values ? $this->form_values : ( is_array( $row ) ? $row : $this->default_row() );

		$supports   = bptm_get_supports_choices();
		$taxonomies = bptm_get_taxonomy_choices();
		$action_url = admin_url( 'admin.php?page=backdrop-post-type-manager-new' . ( '' !== $editing ? '&type=' . $editing : '' ) ); ?>

		<div class="wrap">
			<h1><?php echo '' !== $editing ? esc_html__( 'Edit Post Type', 'backdrop-post-type-manager' ) : esc_html__( 'Add New Post Type', 'backdrop-post-type-manager' ); ?></h1>

			<?php if ( '' !== $editing ) : ?>
				<p><code><?php echo esc_html( $editing ); ?></code></p>
				<p class="description">
					<?php esc_html_e( 'The post type key never changes. Changing the rewrite slug only changes the web address; the posts stay attached.', 'backdrop-post-type-manager' ); ?>
				</p>
			<?php endif; ?>

			<?php if ( ! empty( $errors ) ) : ?>
				<div class="notice notice-error"><p><?php echo implode( '<br />', $errors ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Errors are already escaped in bptm_validate_type_row(). ?></p></div>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( $action_url ); ?>">
				<?php wp_nonce_field( 'bptm_save_post_type' ); ?>

				<table class="form-table" role="presentation">
					<tbody>
						<tr>
							<th scope="row"><label for="bptm-key"><?php esc_html_e( 'Post type key', 'backdrop-post-type-manager' ); ?></label></th>
							<td>
								<input type="text" id="bptm-key" class="regular-text code" name="bptm_post_type[key]" value="<?php echo esc_attr( '' !== $editing ? $editing : ( $values['key'] ?? '' ) ); ?>" <?php echo '' !== $editing ? 'readonly' : ''; ?> />
								<p class="description">
									<?php esc_html_e( 'Lowercase letters, numbers and underscores, up to 20 characters. This is the name ClassicPress uses for the type; it never changes after the type is added.', 'backdrop-post-type-manager' ); ?>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="bptm-singular"><?php esc_html_e( 'Singular label', 'backdrop-post-type-manager' ); ?></label></th>
							<td><input type="text" id="bptm-singular" class="regular-text" name="bptm_post_type[singular]" value="<?php echo esc_attr( $values['singular'] ?? '' ); ?>" /></td>
						</tr>
						<tr>
							<th scope="row"><label for="bptm-plural"><?php esc_html_e( 'Plural label', 'backdrop-post-type-manager' ); ?></label></th>
							<td><input type="text" id="bptm-plural" class="regular-text" name="bptm_post_type[plural]" value="<?php echo esc_attr( $values['plural'] ?? '' ); ?>" /></td>
						</tr>
						<tr>
							<th scope="row"><label for="bptm-description"><?php esc_html_e( 'Description', 'backdrop-post-type-manager' ); ?></label></th>
							<td>
								<textarea id="bptm-description" class="large-text" rows="3" name="bptm_post_type[description]"><?php echo esc_textarea( $values['description'] ?? '' ); ?></textarea>
								<p class="description">
									<?php esc_html_e( 'Shown in the admin and available to themes.', 'backdrop-post-type-manager' ); ?>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="bptm-icon"><?php esc_html_e( 'Menu icon', 'backdrop-post-type-manager' ); ?></label></th>
							<td>
								<input type="text" id="bptm-icon" class="regular-text code" name="bptm_post_type[icon]" value="<?php echo esc_attr( $values['icon'] ?? '' ); ?>" />
								<p class="description">
									<?php esc_html_e( 'A Dashicon class, for example dashicons-admin-post.', 'backdrop-post-type-manager' ); ?>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Supports', 'backdrop-post-type-manager' ); ?></th>
							<td>
								<fieldset>
									<?php foreach ( $supports as $support => $label ) : ?>
										<label>
											<input type="checkbox" name="bptm_post_type[supports][]" value="<?php echo esc_attr( $support ); ?>" <?php checked( in_array( $support, (array) ( $values['supports'] ?? [] ), true ) ); ?> />
											<?php echo esc_html( $label ); ?>
										</label><br />
									<?php endforeach; ?>
								</fieldset>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Taxonomies', 'backdrop-post-type-manager' ); ?></th>
							<td>
								<fieldset>
									<?php foreach ( $taxonomies as $taxonomy => $label ) : ?>
										<label>
											<input type="checkbox" name="bptm_post_type[taxonomies][]" value="<?php echo esc_attr( $taxonomy ); ?>" <?php checked( in_array( $taxonomy, (array) ( $values['taxonomies'] ?? [] ), true ) ); ?> />
											<?php echo esc_html( $label ); ?>
										</label><br />
									<?php endforeach; ?>
								</fieldset>
								<p class="description">
									<?php esc_html_e( 'Only the built-in categories and tags. This version does not manage custom taxonomies.', 'backdrop-post-type-manager' ); ?>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="bptm-rewrite"><?php esc_html_e( 'Rewrite slug', 'backdrop-post-type-manager' ); ?></label></th>
							<td>
								<input type="text" id="bptm-rewrite" class="regular-text code" name="bptm_post_type[rewrite]" value="<?php echo esc_attr( $values['rewrite'] ?? '' ); ?>" />
								<p class="description">
									<?php esc_html_e( 'Leave empty to use the post type key as the web address. A plain slug, such as "themes".', 'backdrop-post-type-manager' ); ?>
								</p>
								<?php if ( '' !== $editing ) : ?>
									<p class="description">
										<?php
										printf(
											/* translators: %s: the current archive URL. */
											esc_html__( 'Current archive: %s', 'backdrop-post-type-manager' ),
											'<code>' . esc_url( home_url( '/' . bptm_get_type_rewrite( $editing, (string) ( $values['rewrite'] ?? '' ) ) . '/' ) ) . '</code>'
										);
										?>
									</p>
								<?php endif; ?>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Archive', 'backdrop-post-type-manager' ); ?></th>
							<td>
								<label>
									<input type="checkbox" name="bptm_post_type[has_archive]" value="1" <?php checked( ! empty( $values['has_archive'] ) ); ?> />
									<?php esc_html_e( 'Has an archive page', 'backdrop-post-type-manager' ); ?>
								</label>
								<p class="description">
									<?php esc_html_e( 'Give this type a public archive page at its web address.', 'backdrop-post-type-manager' ); ?>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Visibility', 'backdrop-post-type-manager' ); ?></th>
							<td>
								<label>
									<input type="checkbox" name="bptm_post_type[public]" value="1" <?php checked( ! empty( $values['public'] ) ); ?> />
									<?php esc_html_e( 'Public', 'backdrop-post-type-manager' ); ?>
								</label>
								<p class="description">
									<?php esc_html_e( 'Show this type on the site. Uncheck for a type used only in the admin.', 'backdrop-post-type-manager' ); ?>
								</p>
							</td>
						</tr>
					</tbody>
				</table>

				<?php submit_button( '' !== $editing ? esc_attr__( 'Update Post Type', 'backdrop-post-type-manager' ) : esc_attr__( 'Add Post Type', 'backdrop-post-type-manager' ), 'primary', 'bptm_save_post_type' ); ?>
			</form>
		</div>
	<?php }
}
