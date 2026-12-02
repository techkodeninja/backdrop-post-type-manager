<?php
/**
 * Post type registry helpers.
 *
 * The registry is one option, `backdrop_post_type_manager_types`, keyed by
 * post type name. Each row has `singular`, `plural`, `description`,
 * `icon`, `supports`, `taxonomies`, `rewrite`, `has_archive` and `public`
 * keys. The plugin ships with no types; every type is created here.
 *
 * @package   Backdrop Post Type Manager
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026. Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://github.com/techkodeninja/backdrop-post-type-manager
 */

/**
 * Returns the post type registry as stored, keyed by post type name.
 *
 * @since  0.1.0
 * @access public
 * @return array
 */
function bptm_get_type_rows(): array {

	$rows = get_option( 'backdrop_post_type_manager_types', [] );

	return is_array( $rows ) ? $rows : [];
}

/**
 * Post type names the manager will not let a type use, because ClassicPress
 * already uses them.
 *
 * @since  0.1.0
 * @access public
 * @return array
 */
function bptm_get_reserved_keys(): array {

	return apply_filters( 'bptm/reserved_keys', [
		'post', 'page', 'attachment', 'revision', 'nav_menu_item',
		'custom_css', 'customize_changeset', 'oembed_cache', 'user_request',
		'wp_block', 'wp_template', 'wp_template_part', 'wp_navigation',
		'wp_global_styles', 'wp_font_family', 'wp_font_face',
		'category', 'post_tag',
	] );
}

/**
 * Slugs a rewrite must not start with, because ClassicPress already uses
 * them for its own addresses.
 *
 * @since  0.1.0
 * @access public
 * @return array
 */
function bptm_get_reserved_slugs(): array {

	return apply_filters( 'bptm/reserved_slugs', [
		'post', 'posts', 'page', 'pages', 'category', 'tag', 'author', 'attachment', 'feed',
		'search', 'comments', 'embed', 'wp-admin', 'wp-content', 'wp-includes', 'wp-json',
	] );
}

/**
 * The supports checkboxes on the type form, as key => plain label.
 *
 * @since  0.1.0
 * @access public
 * @return array
 */
function bptm_get_supports_choices(): array {

	return [
		'title'         => esc_html__( 'Title',         'backdrop-post-type-manager' ),
		'editor'        => esc_html__( 'Editor',        'backdrop-post-type-manager' ),
		'excerpt'       => esc_html__( 'Excerpt',       'backdrop-post-type-manager' ),
		'thumbnail'     => esc_html__( 'Featured image', 'backdrop-post-type-manager' ),
		'custom-fields' => esc_html__( 'Custom fields', 'backdrop-post-type-manager' ),
		'revisions'     => esc_html__( 'Revisions',     'backdrop-post-type-manager' ),
	];
}

/**
 * The built-in taxonomies a type may use. This version does not manage
 * custom taxonomies.
 *
 * @since  0.1.0
 * @access public
 * @return array
 */
function bptm_get_taxonomy_choices(): array {

	return [
		'category' => esc_html__( 'Categories', 'backdrop-post-type-manager' ),
		'post_tag' => esc_html__( 'Tags',       'backdrop-post-type-manager' ),
	];
}

/**
 * Returns the rewrite slug for a type row. An explicit rewrite is used as
 * is; otherwise the type lives at its own key.
 *
 * @since  0.1.0
 * @access public
 * @param  string  $key      The post type name.
 * @param  string  $rewrite  The stored rewrite override, '' for the default.
 * @return string
 */
function bptm_get_type_rewrite( string $key, string $rewrite ): string {

	$rewrite = implode( '/', array_filter( array_map( 'sanitize_title', explode( '/', trim( $rewrite, '/' ) ) ) ) );

	return '' !== $rewrite ? $rewrite : sanitize_title( $key );
}

/**
 * Returns the labels for a post type, built from its singular and plural.
 * The user never touches labels; the full set is generated here.
 *
 * @since  0.1.0
 * @access public
 * @param  string  $singular
 * @param  string  $plural
 * @param  string  $type     Post type name, passed on to the filter.
 * @return array
 */
function bptm_type_labels( string $singular = '', string $plural = '', string $type = '' ): array {

	$singular = $singular ?: esc_html__( 'Type',  'backdrop-post-type-manager' );
	$plural   = $plural   ?: esc_html__( 'Types', 'backdrop-post-type-manager' );
	$lower    = function_exists( 'mb_strtolower' ) ? mb_strtolower( $plural ) : strtolower( $plural );

	/* translators: %s: post type name, e.g. Theme. */
	$new = esc_html__( 'New %s', 'backdrop-post-type-manager' );

	$labels = [
		'name'                  => $plural,
		'singular_name'         => $singular,
		'menu_name'             => $plural,
		'name_admin_bar'        => $singular,
		'add_new'               => sprintf( $new, $singular ),
		/* translators: %s: post type name. */
		'add_new_item'          => sprintf( esc_html__( 'Add New %s', 'backdrop-post-type-manager' ), $singular ),
		/* translators: %s: post type name. */
		'edit_item'             => sprintf( esc_html__( 'Edit %s', 'backdrop-post-type-manager' ), $singular ),
		'new_item'              => sprintf( $new, $singular ),
		/* translators: %s: post type name. */
		'view_item'             => sprintf( esc_html__( 'View %s', 'backdrop-post-type-manager' ), $singular ),
		/* translators: %s: post type name, plural. */
		'view_items'            => sprintf( esc_html__( 'View %s', 'backdrop-post-type-manager' ), $plural ),
		/* translators: %s: post type name, plural. */
		'search_items'          => sprintf( esc_html__( 'Search %s', 'backdrop-post-type-manager' ), $plural ),
		/* translators: %s: post type name, plural and lowercase. */
		'not_found'             => sprintf( esc_html__( 'No %s found', 'backdrop-post-type-manager' ), $lower ),
		/* translators: %s: post type name, plural and lowercase. */
		'not_found_in_trash'    => sprintf( esc_html__( 'No %s found in trash', 'backdrop-post-type-manager' ), $lower ),
		'all_items'             => $plural,
		/* translators: %s: post type name. */
		'archives'              => sprintf( esc_html__( '%s Archives', 'backdrop-post-type-manager' ), $singular ),
		/* translators: %s: post type name. */
		'attributes'            => sprintf( esc_html__( '%s Attributes', 'backdrop-post-type-manager' ), $singular ),
		/* translators: %s: post type name. */
		'featured_image'        => sprintf( esc_html__( '%s Image', 'backdrop-post-type-manager' ), $singular ),
		/* translators: %s: post type name. */
		'set_featured_image'    => sprintf( esc_html__( 'Set %s image', 'backdrop-post-type-manager' ), $singular ),
		/* translators: %s: post type name. */
		'remove_featured_image' => sprintf( esc_html__( 'Remove %s image', 'backdrop-post-type-manager' ), $singular ),
		/* translators: %s: post type name. */
		'use_featured_image'    => sprintf( esc_html__( 'Use as %s image', 'backdrop-post-type-manager' ), $singular ),
		/* translators: %s: post type name. */
		'insert_into_item'      => sprintf( esc_html__( 'Insert into %s', 'backdrop-post-type-manager' ), $singular ),
		/* translators: %s: post type name. */
		'uploaded_to_this_item' => sprintf( esc_html__( 'Uploaded to this %s', 'backdrop-post-type-manager' ), $singular ),
		/* translators: %s: post type name, plural and lowercase. */
		'filter_items_list'     => sprintf( esc_html__( 'Filter %s list', 'backdrop-post-type-manager' ), $lower ),
		/* translators: %s: post type name, plural. */
		'items_list_navigation' => sprintf( esc_html__( '%s list navigation', 'backdrop-post-type-manager' ), $plural ),
		/* translators: %s: post type name, plural. */
		'items_list'            => sprintf( esc_html__( '%s list', 'backdrop-post-type-manager' ), $plural ),
		/* translators: %s: post type name. */
		'item_published'        => sprintf( esc_html__( '%s published.', 'backdrop-post-type-manager' ), $singular ),
		/* translators: %s: post type name. */
		'item_published_privately' => sprintf( esc_html__( '%s published privately.', 'backdrop-post-type-manager' ), $singular ),
		/* translators: %s: post type name. */
		'item_reverted_to_draft' => sprintf( esc_html__( '%s reverted to draft.', 'backdrop-post-type-manager' ), $singular ),
		/* translators: %s: post type name. */
		'item_scheduled'        => sprintf( esc_html__( '%s scheduled.', 'backdrop-post-type-manager' ), $singular ),
		/* translators: %s: post type name. */
		'item_updated'          => sprintf( esc_html__( '%s updated.', 'backdrop-post-type-manager' ), $singular ),
	];

	return apply_filters( 'bptm/type/labels', $labels, $type );
}

/**
 * Validates one post type row from the manager form.
 *
 * Returns the cleaned row (or null when it cannot be saved), any error
 * messages, and the post type name. `$editing` is the post type name being
 * edited, '' when adding a new type. The name of an existing type never
 * changes; a new type's name is its key.
 *
 * @since  0.1.0
 * @access public
 * @param  array   $input    The submitted row.
 * @param  array   $rows     The current registry, keyed by post type name.
 * @param  string  $editing  The post type name being edited, '' to add one.
 * @return array
 */
function bptm_validate_type_row( array $input, array $rows, string $editing = '' ): array {

	$errors   = [];
	$reserved = bptm_get_reserved_keys();
	$slugs    = bptm_get_reserved_slugs();

	// Key: lowercase letters, numbers and underscores, up to 20 characters.
	$key = sanitize_key( $input['key'] ?? '' );

	if ( '' === $key ) {
		$errors[] = esc_html__( 'A post type key is required.', 'backdrop-post-type-manager' );
	} elseif ( 20 < strlen( $key ) ) {
		$errors[] = esc_html__( 'The post type key must be 20 characters or fewer.', 'backdrop-post-type-manager' );
	} elseif ( ! preg_match( '/^[a-z0-9_]+$/', $key ) ) {
		$errors[] = esc_html__( 'The post type key may only use lowercase letters, numbers and underscores.', 'backdrop-post-type-manager' );
	} elseif ( in_array( $key, $reserved, true ) ) {
		$errors[] = sprintf(
			/* translators: %s: the key that was rejected. */
			esc_html__( '"%s" is a reserved post type name.', 'backdrop-post-type-manager' ),
			esc_html( $key )
		);
	}

	if ( '' === $editing ) {
		if ( '' !== $key && isset( $rows[ $key ] ) ) {
			$errors[] = sprintf(
				/* translators: %s: the key that was rejected. */
				esc_html__( 'A post type named "%s" already exists.', 'backdrop-post-type-manager' ),
				esc_html( $key )
			);
		} elseif ( '' !== $key && post_type_exists( $key ) ) {
			$errors[] = sprintf(
				/* translators: %s: the key that was rejected. */
				esc_html__( 'A post type named "%s" is already registered by something else.', 'backdrop-post-type-manager' ),
				esc_html( $key )
			);
		}

		$name = $key;
	} else {
		$name = $editing;

		if ( ! isset( $rows[ $name ] ) ) {
			$errors[] = esc_html__( 'That post type no longer exists.', 'backdrop-post-type-manager' );
		} elseif ( $key !== $name ) {
			$errors[] = esc_html__( 'The post type key cannot be changed.', 'backdrop-post-type-manager' );
		}
	}

	// Labels.
	$singular = sanitize_text_field( $input['singular'] ?? '' );
	$plural   = sanitize_text_field( $input['plural'] ?? '' );

	if ( '' === $singular ) {
		$singular = ucfirst( $key );
	}

	if ( '' === $plural ) {
		$plural = $singular;
	}

	// Description.
	$description = sanitize_textarea_field( $input['description'] ?? '' );

	// Menu icon.
	$icon = sanitize_text_field( $input['icon'] ?? '' );
	$icon = '' !== $icon ? $icon : 'dashicons-admin-post';

	// Rewrite slug: slug segments, so a path like "work/themes" works.
	$rewrite = implode( '/', array_filter( array_map( 'sanitize_title', explode( '/', trim( (string) ( $input['rewrite'] ?? '' ), '/' ) ) ) ) );

	// Supports and taxonomies: only the choices on the form.
	$supports   = array_intersect( (array) ( $input['supports'] ?? [] ), array_keys( bptm_get_supports_choices() ) );
	$taxonomies = array_intersect( (array) ( $input['taxonomies'] ?? [] ), array_keys( bptm_get_taxonomy_choices() ) );

	// Checkboxes.
	$has_archive = ! empty( $input['has_archive'] );
	$public      = ! empty( $input['public'] );

	// The effective rewrite must be unique and must not start with a
	// reserved slug.
	if ( empty( $errors ) ) {
		$effective = bptm_get_type_rewrite( $name, $rewrite );
		$first     = strtok( $effective, '/' );

		if ( in_array( $first, $slugs, true ) ) {
			$errors[] = sprintf(
				/* translators: %s: the rewrite slug that was rejected. */
				esc_html__( 'The rewrite "%s" starts with a reserved slug.', 'backdrop-post-type-manager' ),
				esc_html( $effective )
			);
		}

		foreach ( $rows as $other_name => $other_row ) {

			if ( $other_name === $editing || ! is_array( $other_row ) ) {
				continue;
			}

			$other = bptm_get_type_rewrite(
				sanitize_key( $other_name ),
				(string) ( $other_row['rewrite'] ?? '' )
			);

			if ( $other === $effective ) {
				$errors[] = sprintf(
					/* translators: 1: the rewrite slug, 2: the post type name already using it. */
					esc_html__( 'The rewrite "%1$s" is already used by "%2$s".', 'backdrop-post-type-manager' ),
					esc_html( $effective ),
					esc_html( $other_name )
				);
				break;
			}
		}
	}

	if ( ! empty( $errors ) ) {
		return [ 'row' => null, 'errors' => $errors, 'name' => $name ?? '' ];
	}

	return [
		'row'    => [
			'singular'    => $singular,
			'plural'      => $plural,
			'description' => $description,
			'icon'        => $icon,
			'supports'    => array_values( $supports ),
			'taxonomies'  => array_values( $taxonomies ),
			'rewrite'     => $rewrite,
			'has_archive' => $has_archive,
			'public'      => $public,
		],
		'errors' => [],
		'name'   => $name,
	];
}

/**
 * Returns every managed post type, keyed by post type name. Each entry has
 * `singular`, `plural`, `description`, `icon`, `supports`, `taxonomies`,
 * `rewrite`, `has_archive` and `public` keys. Use the `bptm/types` filter
 * to add more from code.
 *
 * @since  0.1.0
 * @access public
 * @return array
 */
function bptm_get_types(): array {

	$types = [];

	foreach ( bptm_get_type_rows() as $name => $row ) {

		$name = sanitize_key( $name );

		if ( '' === $name || 20 < strlen( $name ) || isset( $types[ $name ] ) || ! is_array( $row ) ) {
			continue;
		}

		$supports   = array_intersect( (array) ( $row['supports'] ?? [] ), array_keys( bptm_get_supports_choices() ) );
		$taxonomies = array_intersect( (array) ( $row['taxonomies'] ?? [] ), array_keys( bptm_get_taxonomy_choices() ) );

		$types[ $name ] = [
			'singular'    => ! empty( $row['singular'] ) ? (string) $row['singular'] : ucfirst( $name ),
			'plural'      => ! empty( $row['plural'] ) ? (string) $row['plural'] : ( ! empty( $row['singular'] ) ? (string) $row['singular'] : ucfirst( $name ) ),
			'description' => isset( $row['description'] ) && is_scalar( $row['description'] ) ? (string) $row['description'] : '',
			'icon'        => ! empty( $row['icon'] ) ? (string) $row['icon'] : 'dashicons-admin-post',
			'supports'    => array_values( $supports ),
			'taxonomies'  => array_values( $taxonomies ),
			'rewrite'     => bptm_get_type_rewrite( $name, (string) ( $row['rewrite'] ?? '' ) ),
			'has_archive' => ! empty( $row['has_archive'] ),
			'public'      => ! isset( $row['public'] ) || ! empty( $row['public'] ),
		];
	}

	return apply_filters( 'bptm/types', $types );
}

/**
 * Flags the rewrite rules for a flush when the post type registry changes.
 * The flush runs on the next request, after the post types have been
 * registered with the new slugs.
 *
 * @since  0.1.0
 * @access public
 * @return void
 */
add_action( 'add_option_backdrop_post_type_manager_types', function() {
	update_option( 'backdrop_post_type_manager_flush_rewrite_rules', true );
} );

add_action( 'update_option_backdrop_post_type_manager_types', function() {
	update_option( 'backdrop_post_type_manager_flush_rewrite_rules', true );
} );
