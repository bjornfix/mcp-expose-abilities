# MCP Expose Abilities

Give an AI assistant WordPress tools it can use to finish real site work: inspect pages, correct selected content, organise media, update menus and check installed plugins.

[![Release 3.0.118](https://img.shields.io/badge/release-3.0.118-blue.svg)](https://downloads.devenia.com/mcp-expose-abilities.zip)
[![License](https://img.shields.io/badge/license-GPL--2.0--or--later-blue.svg)](https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
[![WordPress](https://img.shields.io/badge/WordPress-6.9%2B-blue.svg)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-purple.svg)](https://www.php.net/)

**Stable tag:** 3.0.118<br>
**Tested up to:** 7.2<br>
**License:** GPL-2.0-or-later<br>
**Tags:** mcp, ai, automation, content, rest-api

## What It Does

MCP Expose Abilities supplies 88 WordPress operations through the WordPress Abilities API. With WordPress MCP Adapter and a compatible authenticated client, your assistant can read the site's actual records and make the changes you request.

For example, ask it to find a named set of articles, inspect their contact details, and turn the selected phone numbers into clickable links. The assistant can read each result back and report which pages changed. The plugin supplies the operations; your client handles the conversation, task selection and review.

## The Real Workflow

1. Identify the exact site, pages and intended change.
2. Let the assistant read the current records and propose the affected items.
3. Review the scope and the effect of the proposed write.
4. Run the relevant WordPress operation and inspect the returned result.
5. Read the saved record and check the rendered page when appearance matters.

A useful first task is a single page correction. Once that works, the client can repeat the same narrow task across your selected pages. There is no fixed completion time or automatic quality guarantee.

## Automatic Update Confirmations

Under **Settings → General**, enable **Skip confirmation emails for successful automatic updates** to silence only successful plugin, theme and WordPress core update confirmations. The setting is off by default. Failed, mixed and unknown outcomes retain their existing notification decision. Automatic update choices, security alerts and other mail are unchanged. This setting works through WordPress even when no assistant is connected.

## Why This Feels Different

The assistant can act on WordPress records as well as explain what to do. You can stay with one task from finding the problem through a saved change, instead of transferring every instruction into the admin screen yourself.

Each operation has a name, an input definition and a permission check. Content, menus and media remain native WordPress records, so the ordinary admin interface remains available for review and further editing.

## Before vs After

| Task | With the connected assistant |
|---|---|
| Find an outdated detail across selected pages | Search, inspect matches and apply a specified correction |
| Improve media descriptions | Read attachment details and update selected titles, captions or alternative text |
| Shorten menu labels | Change the label while preserving the existing target and stored position |
| Understand a site's plugin state | List installed plugins and available updates before choosing an action |
| Check a content change | Read the stored result and use the native revision tools when appropriate |

## Who It Is For

- Agencies maintaining several WordPress sites.
- Editorial teams with repeated content corrections.
- Site owners who want help with media, menus and routine maintenance.
- Developers building MCP workflows around native WordPress data.

## Modular Architecture

| Plugin | Abilities | Role |
|---|---|---|
| **MCP Expose Abilities** (core) | 88 | Supplies the WordPress content, media, menu and administration operations listed below |

WordPress MCP Adapter carries requests from the client to WordPress. The Abilities API registers and executes the operations. This plugin provides the core WordPress tools. Add-ons supply operations for specific builders or plugins; their own documentation defines their current coverage.

## Requirements

- WordPress 6.9 or later, which includes the WordPress Abilities API.
- PHP 8.0 or later.
- The standalone [WordPress MCP Adapter](https://github.com/WordPress/mcp-adapter/).
- An MCP-compatible client with an authenticated connection to your WordPress site.
- Gutenberg block-content writes require [MCP Abilities Block Editor](https://devenia.com/plugins/mcp-abilities-block-editor/) for syntax checks. These checks do not replace validation in the native Gutenberg editor.

The standard WordPress MCP endpoint remains available when Elementor’s separate MCP server is disabled. Elementor’s server and saved switch are not enabled by this compatibility behavior. Other default-server policy filters still apply. Discovery includes all eligible installed WordPress abilities, not only one add-on.

MCP transport access defaults to the WordPress `manage_options` capability. Each requested operation also checks its own permissions. Changing the transport capability with `mcp_expose_mcp_transport_capability` does not grant the underlying WordPress permissions.

## Documentation

- [Plugin overview and connection guide](https://devenia.com/plugins/mcp-expose-abilities/)
- [Stable ZIP download](https://downloads.devenia.com/mcp-expose-abilities.zip)
- [WordPress Abilities API](https://developer.wordpress.org/apis/abilities-api/)
- [WordPress MCP Adapter documentation](https://github.com/WordPress/mcp-adapter/)

## Start Here

1. Confirm that WordPress and PHP meet the requirements.
2. Install and activate WordPress MCP Adapter and MCP Expose Abilities.
3. Configure your client's authenticated connection using the adapter's instructions.
4. Discover the available operations and read one named page with `content/get-page`.
5. For block-content editing, install the Block Editor add-on. Add builder-specific tools when the site uses that builder.
6. Review a small change, execute it and read the saved result before expanding the task.

If discovery fails, check authentication and the adapter connection first. If one operation fails, inspect its required input, permissions and dependencies. A working read proves that connection for that operation; it does not prove that every write or add-on is available.

## Core Plugin Abilities (88)

### Content Management (28)

| Ability | Description |
|---------|-------------|
| `content/list-posts` | List posts with filtering by status, category, author, search |
| `content/get-post` | Get single post by ID or slug |
| `content/get-next-post` | Find the next existing post after an ID, even when IDs have gaps |
| `content/create-post` | Create new post, including `featured_image_id` |
| `content/update-post` | Update an existing post, including guarded or explicit full-rebuild content replacement and `featured_image_id` |
| `content/delete-post` | Delete post (trash or permanent) |
| `content/restore-post` | Restore a post, page, or custom post type from trash |
| `content/patch-post` | Find/replace in post content |
| `content/list-pages` | List pages with filtering |
| `content/get-page` | Get single page by ID or slug |
| `content/create-page` | Create new page, including `featured_image_id` |
| `content/update-page` | Update an existing page, including guarded or explicit full-rebuild content replacement and `featured_image_id` |
| `content/get-discussion-status` | Check saved comment and ping settings, current WordPress decisions and defaults without saving content |
| `content/update-discussion-status` | Open or close comments and pings for posts/pages |
| `content/delete-page` | Delete page |
| `content/patch-page` | Find/replace in page content |
| `content/list-categories` | List all categories |
| `content/create-category` | Create new category |
| `content/update-category` | Update existing category |
| `content/list-tags` | List all tags |
| `content/create-tag` | Create new tag |
| `content/list-media` | List media items |
| `content/list-users` | List users |
| `content/search` | Search across posts, pages, media |
| `content/list-revisions` | List revisions for a post/page |
| `content/get-revision` | Get specific revision details |
| `content/restore-revision` | Restore one exact post or page revision |
| `content/update-tag` | Update an existing tag name, slug, or description |

### Cache Management (1)

| Ability | Description |
|---------|-------------|
| `cache/purge-proxy-urls` | Purge explicitly selected same-origin public URLs through the installed native proxy-cache provider |

### Menu Management (8)

| Ability | Description |
|---------|-------------|
| `menus/list` | List all menus and theme locations |
| `menus/get-items` | Get items from a menu |
| `menus/create` | Create new menu |
| `menus/add-item` | Add item to menu |
| `menus/update-item` | Update menu item |
| `menus/upsert-item` | Create or update an item by object identity or custom URL |
| `menus/delete-item` | Delete menu item |
| `menus/assign-location` | Assign menu to theme location |

### User Management (7)

| Ability | Description |
|---------|-------------|
| `users/list` | List users with roles |
| `users/get` | Get user by ID, login, or email |
| `users/create` | Create new user |
| `users/update` | Update user |
| `users/delete` | Delete user (can reassign content) |
| `users/create-restricted-application-password` | Create one sealed Application Password after explicit confirmation for an exact editable user without generic WordPress Core write authority |
| `users/revoke-current-application-password` | Revoke only the Application Password authenticating the current request after explicit confirmation and deletion readback |

### Media Library (5)

| Ability | Description |
|---------|-------------|
| `media/upload` | Upload media from URL |
| `media/upload-base64` | Upload JPEG, PNG, WebP, GIF, PDF or MP4 media from base64-encoded bytes |
| `media/get` | Get media item details and sizes |
| `media/update` | Update title, alt, caption |
| `media/delete` | Delete media item |

### Post Meta (3)

| Ability | Description |
|---------|-------------|
| `meta/get-post-meta` | Read one exact post meta key |
| `meta/update-post-meta` | Update one permitted post meta key |
| `meta/delete-post-meta` | Delete one permitted post meta key |

### Widget Management (3)

| Ability | Description |
|---------|-------------|
| `widgets/list-sidebars` | List all widget areas |
| `widgets/get-sidebar` | Get widgets in a sidebar |
| `widgets/list-available` | List available widget types |

### Plugin Management (13)

| Ability | Description |
|---------|-------------|
| `plugins/upload` | Upload plugin from URL |
| `plugins/upload-base64` | Upload plugin from local file (base64 or zip path) |
| `plugins/search-directory` | Search the official WordPress.org plugin directory |
| `plugins/install-directory` | Install plugin from the official WordPress.org plugin directory by slug |
| `plugins/verify-managed-installation` | Compare one managed installation with its trusted signed release member hashes without returning file contents |
| `plugins/list` | List installed plugins |
| `plugins/read-mu-plugins` | Read paginated must-use plugin PHP source, including nested loader code |
| `plugins/list-updates` | List available plugin updates |
| `plugins/update` | Update an installed plugin |
| `plugins/activate` | Activate installed plugin |
| `plugins/deactivate` | Deactivate active plugin |
| `plugins/switch` | Activate one plugin and deactivate one or more others |
| `plugins/delete` | Delete inactive plugin |

### Theme Management (1)

| Ability | Description |
|---------|-------------|
| `themes/update` | Update one installed theme from its exact official native offer while preserving the active theme |

### Comments (7)

| Ability | Description |
|---------|-------------|
| `comments/list` | List comments with filtering |
| `comments/get` | Get single comment details |
| `comments/update-author-url` | Update or clear one comment author URL |
| `comments/create` | Create top-level comment |
| `comments/reply` | Reply to existing comment |
| `comments/update-status` | Update comment status (approve, spam, trash) |
| `comments/delete` | Delete comment |

### Options (3)

| Ability | Description |
|---------|-------------|
| `options/get` | Get option value |
| `options/update` | Update option (protected options blocked) |
| `options/list` | List all options |

### System (8)

| Ability | Description |
|---------|-------------|
| `system/set-core-auto-update-policy` | Preview or enable only an existing literal WP_AUTO_UPDATE_CORE definition against a reviewed hash |
| `system/update-wordpress-core` | Install the selected currently offered official stable WordPress release with native checks and rollback |
| `system/get-maintenance-status` | Read native core/plugin/theme offers and forced policy without package URLs; use existing option reads for saved choices |
| `system/get-site-health` | Run fixed native tests with safe canonical labels, reasons and explicit execution/coverage outcomes |
| `system/get-transient` | Get transient value |
| `system/ability-timings` | Read recent slow or failed ability timings |
| `system/debug-log` | Read debug.log file |
| `system/toggle-debug` | Toggle WP_DEBUG, WP_DEBUG_LOG, WP_DEBUG_DISPLAY |

### Taxonomy Utilities (1)

| Ability | Description |
|---------|-------------|
| `taxonomy/associate-with-post-type` | Associate a taxonomy with a post type and persist the mapping |

## Add-on Plugin Abilities

Choose add-ons for the work and software on your site. Each one has its own requirements and operation inventory:

- [Block Editor](https://devenia.com/plugins/mcp-abilities-block-editor/) for Gutenberg parsing, validation and editing.
- [GeneratePress and GenerateBlocks](https://devenia.com/plugins/mcp-abilities-generatepress/) for the native theme and block design tools.
- [Elementor](https://devenia.com/plugins/mcp-abilities-elementor/) for Elementor documents.
- [WooCommerce](https://devenia.com/plugins/mcp-abilities-for-woocommerce/) for shop products, orders, stock and settings.
- [All public plugin pages](https://devenia.com/plugins/) for other integrations.

## Usage Examples

### Read one page

```json
{
  "ability": "content/get-page",
  "input": { "id": 123 }
}
```

### Update an attachment's alternative text

```json
{
  "ability": "media/update",
  "input": {
    "id": 456,
    "alt_text": "A blue ceramic mug beside its shipping box"
  }
}
```

Choose the real attachment ID from a prior read and describe what the image actually shows. Then read the attachment again to verify the saved text.

### Change a menu label

```json
{
  "ability": "menus/update-item",
  "input": {
    "menu_id": 12,
    "item_id": 34,
    "title": "Our services"
  }
}
```

Use `menus/list` to find the active theme location, then `menus/get-items` to identify the exact item. Omitting `position` preserves the stored order. Supplying a position requests a move in the menu's flat order; parent relationships remain separate.

### Native proxy cache

`cache/purge-proxy-urls` submits selected same-origin URLs through the active Proxy Cache Purge plugin. It requires `manage_options`, accepts at most 25 URLs, and rejects fragments, credentials and other origins. Queries are rejected by default. Explicit `allow_search_queries: true` permits only a nonempty bounded `s` search term and optional native `e_search_props` identifier. Unknown parameters, arrays, duplicate query keys and broad purge flags remain refused. It does not change cache settings or supply proxy credentials. Its receipt confirms submission and includes native provider HTTP status codes when available. Backend endpoints, headers and response bodies are not returned. Transport success does not prove freshness; fetch the public URLs to verify the cached output. For a global secondary-language change, explicit `secondary_language_prefix: "en"` with exactly its native WPML home URL delegates the existing provider’s prefix operation. Only an active non-default language with a same-origin literal directory home is allowed; the root/default language, arbitrary paths, patterns and extra URLs are refused. No provider setting is changed.

```json
{"urls": ["https://example.com/services/"]}
```

`content/get-post` includes the native `menu_order` value so an existing display order can be inspected before a targeted change.

`system/get-maintenance-status` reads cached core, plugin and theme offers by default. Set `refresh: true` to ask the registered native update providers for current offers. Missing update data remains unknown. Read saved plugin and theme automatic-update choices through `options/get`. This operation returns native forced policy, provider defaults and UI availability separately from the saved choices; no field claims that a future update will run. Core offer eligibility is evaluated by the native policy functions. Package URLs are excluded. Existing `plugins/update` confirmation and server policy still govern installation. `WP_AUTO_UPDATE_CORE` is reported as an enum and cannot be changed through this operation.

`system/set-core-auto-update-policy` accepts only `enabled: true`. First request a preview, then supply its `expected_config_hash` and exact `confirm_dangerous_action`. It changes only one existing unconditional literal definition of `WP_AUTO_UPDATE_CORE` to true. Comments, other settings and configuration bytes remain intact. Dynamic, duplicate or shadowed definitions are refused. Direct native filesystem access is required; no new filesystem credentials are requested. Verify the effective policy in a fresh request after a save.

`system/update-wordpress-core` accepts `target_version`, `expected_current_version` and its exact confirmation. The target must be the currently offered stable release from the official WordPress publisher. Native integrity checks and rollback stay enabled. `themes/update` additionally requires one installed `stylesheet` and binds its exact official offer to the requested version. It does not install or switch themes. Repeating a completed version change does not reinstall it. Native failures include readable stored changes; read uncertain outcomes before repeating a write. Both actions require the corresponding native update capability, administrator permission and allowed file modifications.

`system/get-site-health` exposes a fixed inventory of 28 native checks, including PHP configuration, update readiness, caches, registration, indexing and WordPress.org communication. Each row separates support, execution, native status and outcome, with a canonical safe label and reason code. Known native messages are recognized across site languages; substituted native text is omitted. Page-cache diagnostics separately project only rounded, bounded native median/threshold milliseconds and fixed cache/auth-context booleans. The native loopback may forward existing Basic authentication, so its median is distinct from an anonymous public measurement. Integration availability does not prove that server caching is enabled. No native descriptions or headers are returned. Unknown diagnostics remain explicitly unknown. Native descriptions, debug data, paths, credentials, registry callbacks and raw errors are never returned. The authorization-header test requires its native browser probe and is explicitly not run through MCP. Tests removed from the site registry or unavailable in the installed WordPress version are not run. Additional registered tests are counted but their callbacks are never executed. `execution_complete` covers attempted supported tests; `diagnostics_complete` requires recognized causes; `complete` also requires no unrun or additional tests. A critical result is a failed health test, not a transport error. Native checks can refresh caches, schedule health checks and make native loopback requests. Administrator and native health permissions remain required.

`plugins/verify-managed-installation` requires an exact installed plugin identifier and native administrator/update permission. Its existing signed updater must provide a trusted release identity. It compares only the listed release members inside that plugin directory and returns their hashes and match results. It accepts no path or package and returns no file contents. Additional files outside that signed member list are not scanned.

## Safety and Ownership Boundaries

WordPress remains the authority for authentication, records and permissions. The plugin does not include an AI model or decide whether a requested editorial change is good. The client and operator must review the task and result.

- Some operations require an exact `confirm_dangerous_action` value. Read the operation's input definition; not every write has this field.
- Gutenberg writes use the Block Editor validator. Explicit `full_rebuild` means intentional replacement, not permission to skip validation.
- Protected builder metadata must use its dedicated builder tools. Generic post metadata writes enforce their key policy and WordPress permissions.
- Plugin upload and deletion require the server-side `MCP_EXPOSE_ENABLE_PLUGIN_CODE_WRITES` opt-in. Confirmed WordPress.org directory installs use the native directory installer; plugin updates require the code-write opt-in or an approved update-policy adapter.
- Restricted Application Password creation accepts only an eligible user and returns the secret encrypted for the supplied recipient key. Revocation affects only the Application Password authenticating the current request.
- Site-owned content policies may reject a write or keep content as a draft. Inspect the actual returned status and saved record.

## Installation


For update notifications in WordPress, install [Devenia MCP Updater](https://downloads.devenia.com/devenia-mcp-updater.zip). The updater is optional. You choose which plugins update automatically through WordPress.

Download the stable ZIP. In WordPress, open **Plugins → Add New Plugin → Upload Plugin**, select the file and activate it. Complete the requirements and connection steps above.

With WP-CLI, after downloading the ZIP:

```bash
wp plugin install mcp-expose-abilities.zip --activate
```

## Recent Changes

### 3.0.118

Use `content/get-discussion-status` with `{"ids":[12,34]}` to inspect 1 to 100 distinct IDs. Each editable item returns its stored `comment_status` and `ping_status` alongside `comments_open` and `pings_open` for the current request. WordPress filters can change these decisions. Check the public page separately for what visitors see.

The response lists missing and inaccessible IDs together under `unavailable`. The `defaults` list covers viewable post types that support comments and that you can edit. This check leaves content and modification dates untouched.

### 3.0.117

- Regular page requests skip WordPress administration libraries until a tool needs the Abilities API. Plugin updates still load the native screen and installer functions outside the dashboard.

### 3.0.116

Preserves translated content and Elementor data when patching a post or page.

### 3.0.115

Adds an optional General Settings choice for successful automatic update confirmations. Preserves failure notifications, security alerts and automatic update choices.

### 3.0.114

Project exact native page-cache timing and fixed cache/auth-context flags without raw descriptions, headers, credentials or cache changes. Preserve native health outcomes and explicit coverage limits.

### 3.0.113

Expand fixed native Site Health coverage with safe canonical labels and reason codes. Distinguish passed, advisory, failed, execution-error and not-run results without exposing native variable data or executing registry callbacks.

### 3.0.112

Load the native PHP Site Health helper outside wp-admin. Verify one managed installation against its existing signed release members without returning file contents.

### 3.0.110

Read native WordPress, plugin and theme update offers and policy separately from update execution. Keep saved plugin/theme choices at the existing option Interface. Run selected native Site Health tests with only fixed test IDs and status enums returned. Add separate reviewed actions for the fixed core automatic-update constant and native official core/theme updates; preserve administrator permissions and reject arbitrary packages.

### 3.0.107

Preserve translated publication status and dates when restoring related posts after content or builder updates. Native WordPress field types apply to both complete snapshots and partial restores.

### 3.0.106

Delegate a bounded native secondary-language directory purge when explicitly selected, with native WPML home resolution and no caller-supplied pattern or provider setting change.

### 3.0.105

Report native proxy-provider HTTP status codes for selected URL submissions without exposing backend endpoints, headers or response bodies. Public freshness remains separately verified.

### 3.0.104

Allow explicitly selected exact native search-query cache purges with bounded `s`/`e_search_props` parameters. Preserve default query refusal and reject broad flags before any provider call.

### 3.0.103

Expose native post display order in content reads. Add bounded, administrator-only same-origin proxy-cache requests through the existing native provider, with explicit freshness verification after submission.

### 3.0.102

Allow `content/update-post` to set the native WordPress `menu_order` field independently of publication dates. Retain per-post permissions, dry-run validation and translation-sibling protection, and verify the saved order. Preserve existing draft dates and translated sibling dates during an order-only edit.

### 3.0.101

Keeps the standalone MCP Adapter transport classes together when another plugin bundles an older adapter, preserving session initialization and Invalid params responses for oversized requests.

### 3.0.99

Preserves the standalone MCP Adapter session manager when another plugin bundles an older copy, so installed session-storage fixes remain active.

### 3.0.98

- Read must-use plugin PHP source through the core plugin inspection tools, with bounded pagination and explicit read errors.

### 3.0.97

- Keep the standard WordPress MCP endpoint independent of Elementor’s separate MCP switch, with the existing administrator and per-operation permission checks. Preserve other server policies and Elementor settings.

### 3.0.96

- Successful content and builder updates preserve existing translations when automatic translation would otherwise start a later background job. Other posts keep their normal translation behavior.

### 3.0.95

- Preserve translated content and Elementor data after concurrent requests by checking fresh records before restoration.
- Preserve translated authors without undoing explicit author changes.

### 3.0.94

- Keep successful translated Content edits when mixed with native builder saves. Restore only protected fields while retaining later explicit target changes.


### 3.0.93

Upload MP4 videos through `media/upload-base64`, with native WordPress file validation and attachment metadata.

### 3.0.92

Add one dismissible Plugins-screen reminder when Devenia MCP Updater is missing or inactive, with persistent install or activate links. Automatic updates remain your choice in WordPress.

### 3.0.91

- Preserve exact WordPress option names, including dots and letter case, when reading or updating settings.
- Declare the supported option value types for WordPress schema validation.
- Keep protected settings and credential names blocked across punctuation-separated names.

### 3.0.89

- Use the Block Editor syntax checks without requiring a separate validation process.
- Preserve escaped block attributes and reject malformed block syntax before storage.

### 3.0.87

- Added syntax checks to generic block-content writes and preserved escaped block attributes through WordPress storage.
- Preserved menu targets and stored positions during label-only updates, including upserts.
- Made explicit menu-position changes move the surrounding items and corrected custom-link readback checks.
- Allowed MCP requests to use WordPress's admin memory allowance.
- Updated setup guidance, requirements and practical examples.

### 3.0.86

- Read back saved post and page status instead of reporting publication success when site policy retained a draft.

### 3.0.85

- Required page edit permission for ordinary page updates.

### 3.0.84

- Loaded the native Screen API for plugin updates initiated outside wp-admin.

## Contributing

Provide a reproducible case, the affected operation and the expected result. Keep changes within native WordPress behaviour and include a focused test for the corrected public operation.

## License

[GNU General Public License v2.0 or later](https://www.gnu.org/licenses/old-licenses/gpl-2.0.html).

## Author

[basicus](https://profiles.wordpress.org/basicus/)

## Links

- [Plugin page](https://devenia.com/plugins/mcp-expose-abilities/)
- [Stable download](https://downloads.devenia.com/mcp-expose-abilities.zip)
- [Source mirror](https://github.com/bjornfix/mcp-expose-abilities)
