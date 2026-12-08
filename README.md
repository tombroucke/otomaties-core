# Otomaties core

## Installation

```sh
composer require tombroucke/otomaties-core
```

## Features

### ACF

- Hide ACF screen in production (`WP_ENV == 'production'`) & staging environments (`WP_ENV == 'staging'`). To overrule: `add_filter('acf/settings/show_admin', '__return_false');`

### Admin

- Disable comments, remove from admin. To enable comments: `add_filter('otomaties_open_comments', '__return_true');`
- Adds an environment indicator for staging and development environments. To disable: `add_filter('otomaties_enable_environment_indicator', '__return_false');`
- Remove unnecessary admin menus (comments) and admin bar nodes (WordPress logo, comments). To change: `add_filter('otomaties_admin_bar_unnecessary_menus', fn ($menus) => $menus);` and `add_filter('otomaties_admin_bar_unnecessary_nodes', fn ($nodes) => $nodes);`
- Move Yoast SEO metabox to the bottom. To disable: `add_filter('otomaties_yoast_seo_to_bottom', '__return_false');`
- Set default discussion options on first run: `default_comment_status`, `default_ping_status`, `moderation_notify` & `comments_notify` are disabled. To skip one, add a filter before the migration runs, e.g.: `add_filter('otomaties_set_default_default_comment_status', '__return_false');`. Available filters: `otomaties_set_default_default_comment_status`, `otomaties_set_default_default_ping_status`, `otomaties_set_default_moderation_notify`, `otomaties_set_default_comments_notify`

### Branding

- Logo on login screen
- Logo in toolbar
- Admin footer

To disable: `add_filter('otomaties_whitelabel', '__return_true');` or installed the mu-plugin: `composer require tombroucke/whitelabel-otomaties-core`

### Frontend

- Disable emojis. To enable: `add_filter('otomaties_disable_emojis', '__return_false');`
- Set default image link type to 'file'. To change: `add_filter('otomaties_set_default_image_default_link_type', '__return_false');`
- Clean up head section
- Redirect single search result. To disable: `add_filter('otomaties_redirect_single_search_result', '__return_false');`
- Disable the `/random` content redirect. To enable: `add_filter('otomaties_wp_enable_random_content_redirect', '__return_true');`
- Add shortcode for e-mailaddress obfuscation: `[email]info@example.com[email]` or `[email address="info@example.com"]`

### Privacy

- Replace YouTube embeds with youtube-nocookie.com. To disable: `add_filter('otomaties_replace_youtube_with_youtube_nocookie', '__return_false');`

### Security

#### Notices for

- `WP_DEBUG` or `DISALLOW_FILE_EDIT` is `TRUE`
- debug.log is publicly accesible
- No security plugin active.

#### Login screen

- Add generic error to login screen. To disable: `add_filter('otomaties_generic_login_error', '__return_false');`

#### SSL

- Force HTTPS on attachments

#### General

- Disable updating of critical options `users_can_register` & `default_role`. To disable: `add_filter('otomaties_disable_update_critical_options', '__return_false');`
- Disable promotion of users to administrator. We can't provide a custom message, instead `Not enough data to create this user.` will be displayed. To temporarily circumvent or disable: `add_filter('otomaties_disable_administrator_promotion', '__return_false');`
- Disallow assigning the administrator role via the REST API. To disable: `add_filter('otomaties_disable_insert_admin_user', '__return_false');`
- Require authentication (`edit_posts` capability) for the REST batch endpoint (`/batch/v1`). To disable: `add_filter('otomaties_require_auth_for_batch', '__return_false');`
- Hide the `/wp/v2/users` REST endpoints for users without the `edit_posts` capability. To disable: `add_filter('otomaties_disable_user_endpoints', '__return_false');`

### Otomaties Connect

- Otomaties connect can fetch data over the rest API. Secured authentication with a public/private key pair.
- Incidents can be reported to Otomaties Connect using `otomatiesCore()->make(Connect::class)->reportIncident($message, $context)`

#### Connection

In your `.env` file or `wp-config.php` file, add the `OTOMATIES_CONNECT_KEY` constant from the Otomaties connect portal.

```
OTOMATIES_CONNECT_KEY='XXXX-XXXX-XXXX-XXXX'
```

```php
define('OTOMATIES_CONNECT_KEY', 'XXXX-XXXX-XXXX-XXXX');
```

### Revision

- revision.txt needs to be in web root
- format: 'YmdHis {{commit hash}}'
- Show revision in admin footer for administrator role
- Show revision in console for all environments except production

To disable revisions: `add_filter('otomaties_display_revision', '__return_false');`

### Views

- Override the path of a view template: `add_filter('otomaties_core_view', fn ($view, $context) => $view, 10, 2);`

## Building

There is a separate command to build the `vendor_prefixed` directory. Additional production dependencies should be added in the `composer.json` file under `extra.require-scoped`, after which the `vendor_prefixed` should be rebuilt.

### Prerequisites

- **jq** (`brew install jq`)
- **php-scoper** (`composer global require humbug/php-scoper`)

### Build command

- To build the `vendor_prefixed` directory, run `bash scoper.sh`.
