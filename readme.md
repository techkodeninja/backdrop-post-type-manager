# Backdrop Post Type Manager

Create and manage custom post types from one admin screen — no code, no
second plugin. Add as many types as you need: Docs, Themes, Testimonials,
or anything else. Each type gets its own labels, description, menu icon,
supports, taxonomies, rewrite slug, archive, and visibility.

The plugin ships with **no types**. You create them all here.

## Adding a type

Go to **Post Type Manager** in the admin menu (under **Backdrop Manager**
when it is active) and click **Add New** on the list.

- **Post type key** — lowercase letters, numbers and underscores, up to 20
  characters, for example `docs`. This is the name ClassicPress uses for
  the type; it never changes after the type is added.
- **Singular / Plural labels** — for example "Doc" and "Docs". The labels
  on every admin screen are built from these two.
- **Description** — shown in the admin and available to themes.
- **Menu icon** — a Dashicon class, for example `dashicons-admin-post`.
- **Supports** — what an item of this type can have: title, editor,
  excerpt, featured image, custom fields, revisions.
- **Taxonomies** — the built-in categories and tags, if the type should
  use them. This version does not manage custom taxonomies.
- **Rewrite slug** — leave empty to use the post type key as the web
  address, or type a plain slug such as `themes`.
- **Has an archive page** — give the type a public archive at its web
  address.
- **Public** — show the type on the site. Uncheck for a type used only in
  the admin.

Changing the rewrite slug only changes the web address; the posts stay
attached. Deleting a type does not delete its posts, but they are not
shown anywhere until the type is added again.

## How it works

Types are stored in one option (`backdrop_post_type_manager_types`) and
registered on `init`. The rewrite rules are flushed whenever the list
changes, so a new type's archive works right away. Each type gets its own
top-level menu with the icon you picked.

When Backdrop Manager is active, the manager screens nest under its menu
instead of having their own top-level "Post Types" menu. When it is not
active, this plugin keeps its own top-level menu, so it works on its own.

## Changelog

See `readme.txt` for the full changelog. Current version: 0.1.0 (unreleased).
