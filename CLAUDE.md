# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project overview

NavHub is a classic, server-rendered WordPress navigation theme. It uses PHP templates, jQuery, Bootstrap, Font Awesome, and vendored JavaScript/CSS assets. There is no compilation or dependency-install step; edit `css/nav.css` and the readable portions of `js/app.js` directly. The first line of `js/app.js` is bundled perfect-scrollbar code, not theme logic.

The current theme metadata in `style.css` declares WordPress 6.0+ (tested up to 6.6) and PHP 5.6+. Pretty permalinks are required.

## Development and validation

Install or symlink this directory as `wp-content/themes/navhub` in a WordPress installation, then activate the **NavHub** theme. The repository cannot run as a standalone PHP application. After activation, and after changing rewrite rules, visit **Settings → Permalinks → Save Changes** in WordPress to flush rewrites.

```bash
# Syntax-check one PHP file
php -l functions.php

# Syntax-check all PHP files in the theme
find . -type f -name '*.php' -print0 | xargs -0 -n1 php -l
```

There is no configured build, lint framework, automated test suite, or single-test command. Functional changes need verification in a WordPress installation. Content for manual testing is managed under the **网址** post type; navigation categories should have at most two levels, and parent categories should not contain sites. Use a page with the **投稿模板** template to test visitor submissions.

## Architecture

### Bootstrap and global behavior

- `functions.php` loads `inc/inc.php`, which is the main composition point for the theme.
- `inc/inc.php` loads the bundled Codestar framework, asset registration, content types, homepage queries, and AJAX handlers. It also contains global WordPress hooks, search customization, visibility helpers, thumbnail/favicon helpers, and the custom `/go/` route.
- `inc/register.php` registers all front-end assets, replaces WordPress jQuery with the bundled jQuery 3.7.1, and exposes `theme.ajaxurl` to JavaScript. Theme options control optional lazy loading.

### Configuration and content model

Codestar Framework 1.0.2 is vendored under `inc/frame/`; it is initialized on WordPress's `init` hook. Theme-specific configuration belongs in:

- `inc/frame/config/framework.config.php`: global theme settings, stored in the `_navhub_options` WordPress option and read through `io_get_option()`.
- `inc/frame/config/metabox.config.php`: fields for individual navigation sites.
- `inc/frame/config/taxonomy.config.php`: icon, ordering, and visibility fields for navigation categories.

`inc/post-type.php` registers the `sites` and `bulletin` post types and the hierarchical `favorites` taxonomy for sites. Important metadata contracts shared by admin fields, queries, and templates are:

- Sites: `_sites_link`, `_sites_sescribe`, `_sites_order`, `_thumbnail`, `_wechat_qr`, and `_visible`.
- Categories: `_term_order`, `_term_ico`, and `_view_user`.

Sites and categories sort by their numeric order values in descending order. Visibility checks go through `io_is_visible()`; preserve its distinction between public, logged-in, and administrator-only content when adding queries or templates.

### Rendering flow and template coupling

- `templates/header-nav.php` builds the sidebar and assigns the top-level `$categories` array. `index.php` subsequently reuses that variable, so include order matters.
- The homepage calls `fav_con()` from `inc/fav-content.php` for each visible category. That function performs a `WP_Query` ordered by `_sites_order` and renders `templates/site-card.php`.
- `templates/site-card.php` is also used by taxonomy, search, and single-site related-content templates. It expects its caller to provide the current `$post`, `$link_url`, and `$default_ico`; it is not an independent template with its own query.
- Site cards can open either `single-sites.php` or the external URL. Optional internal redirection uses `/go/?url=<base64-encoded-url>`. Missing custom icons fall back to the configured remote favicon service.
- `taxonomy-favorites.php` handles category pages, while `search.php` shares the site-card renderer. Search hooks in `inc/inc.php` include both posts and sites and extend matching to post metadata.

Custom rewrites map site detail URLs to `/sites/<ID>.html` and the redirect page to `/go/`. The `/go/` route is dispatched through `custom_page` in `inc/inc.php` to `go.php`.

### Visitor submissions and AJAX

`template-contribute.php` contains both the submission form and its inline jQuery. It posts to WordPress `admin-ajax.php` using `theme.ajaxurl` and the actions `contribute_post`, `img_upload`, and `img_remove`. The active handlers are in `inc/ajax.php`; successful submissions become pending `sites` posts with the metadata listed above. `inc/contribute-ajax.php` and `inc/img-upload.php` are deprecated standalone implementations—update `inc/ajax.php` instead of those copies.

Translations use the `i_theme` text domain and files under `languages/` (theme settings also use `io_setting` in some places).
