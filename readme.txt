=== Backdrop Post Type Manager ===
Contributors:      techkodeninja
Tags:              post types, custom post types, classicpress
Requires at least: 2.0
Tested up to:      2.7
Requires PHP:      7.4
Stable tag:        0.1.0
License:           GPLv2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Create and manage custom post types. Add as many types as you need, each with its own labels, supports, and web address.

== Description ==

Backdrop Post Type Manager lets you create custom post types from one admin screen — no code, no second plugin. Add as many types as you need: Docs, Themes, Testimonials, or anything else. Each type gets its own labels, description, menu icon, supports, taxonomies, rewrite slug, archive, and visibility.

The plugin ships with no types. You create them all here, under Post Types in the admin menu.

Types are stored in one option and registered on `init`. The rewrite rules are flushed whenever the list changes, so a new type's archive works right away. Each type gets its own top-level menu with the icon you picked, and its labels are built from the singular and plural you type — there is no label editor to fill in. When Backdrop Manager is active, the manager screens nest under its menu instead of having their own top-level "Post Types" menu; when it is not active, this plugin keeps its own top-level menu.

It runs on the Backdrop framework 2.0, bundled with the plugin and shared with the active theme when one is present.

== Installation ==

1. Upload the `backdrop-post-type-manager` folder to your `/wp-content/plugins/` directory.
2. Activate the plugin through the Plugins screen.
3. Go to Post Type Manager in the admin menu and click Add New on the list to create your first type.

== Frequently Asked Questions ==

= Does it come with any post types? =

No. The plugin ships empty on purpose. Every type is one you create on the Post Types screen.

= What can I set for each type? =

The post type key, singular and plural labels, description, menu icon, supports (title, editor, excerpt, featured image, custom fields, revisions), the built-in categories and tags, the rewrite slug, whether it has an archive page, and whether it is public.

= Can a type use custom taxonomies? =

Not in this version. A type can use the built-in categories and tags only. Custom taxonomy management is not built yet.

= What happens if I change the rewrite slug? =

Only the web address changes. The posts stay attached to the type, because the post type key — the name ClassicPress uses for the type — never changes.

= What happens if I delete a type? =

Its posts are not deleted, but they are not shown anywhere until the post type is added again.

= Where do the types appear in the admin? =

Each type gets its own top-level menu, with the icon from its settings. The manager itself lives under Post Type Manager — under Backdrop Manager when that plugin is active, or as its own top-level menu when it is not.

== Changelog ==

= 0.1.0 =
* Initial release. Create and manage custom post types from one admin screen, with no types included. Runs on the Backdrop framework 2.0.
* Each type has a key, singular and plural labels, description, menu icon, supports, built-in taxonomies, rewrite slug, archive, and visibility settings.
* Labels are built from the singular and plural; the rewrite rules flush whenever the list changes.
* The manager screens nest under Backdrop Manager when it is active, and keep their own top-level "Post Type Manager" menu when it is not.
* The add/edit form has no menu item of its own: it is reached from the Add New button on the list and the Edit links.
