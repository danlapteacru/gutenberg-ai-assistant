=== AI Editor Assistant ===
Contributors: danlapteacru
Tags: ai, editor, gutenberg, writing-assistant
Requires at least: 6.4
Tested up to: 6.7
Stable tag: 1.0.0
Requires PHP: 8.1
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

AI writing assistant sidebar for the Gutenberg editor with server-side API calls and usage logging.

== Description ==

AI Editor Assistant adds a sidebar panel to the WordPress block editor that lets you rewrite, summarize, expand, or shift the tone of selected content. All API calls run server-side so your Anthropic key stays on the server and is never sent to the browser.

The plugin includes per-user rate limiting, capability checks, and a usage log that records token counts without storing prompt content. These controls help keep costs predictable and usage auditable.

== Installation ==

1. Upload the `ai-editor-assistant` folder to `wp-content/plugins/`.
2. Run `composer install --no-dev` inside the plugin directory.
3. Run `npm install && npm run build` to compile JavaScript assets (requires Node 20+).
4. Activate the plugin through the **Plugins** screen in WordPress.
5. Add your Anthropic API key via `wp-config.php`, an environment variable, or the Settings page.

== Frequently Asked Questions ==

= How is the API key stored? =

The plugin resolves the key in order: a PHP constant (`AI_EDITOR_ASSISTANT_ANTHROPIC_KEY`), then an environment variable of the same name, then the value saved on the Settings page. The key is used server-side only and is never included in REST API responses or JavaScript output.

= What models are supported? =

The default model is `claude-sonnet-4-6`. You can override it with the `ai_editor_assistant_model` filter in your theme or a custom plugin.

= How do I control costs? =

Per-user rate limits cap how many requests each user can make. Maximum token counts are configurable. You can review usage data under **Tools > AI Usage Log** in the admin.

= Is prompt content logged? =

No. The usage log records only metadata: user ID, token counts, the model used, and a timestamp. Prompt and completion text is never written to the database.

== Changelog ==

= 1.0.0 =
* Initial release.
* Gutenberg sidebar with rewrite, summarize, expand, and tone-shift actions.
* Server-side Anthropic API integration.
* API key resolution chain: constant, environment variable, settings page.
* Per-user rate limiting.
* Usage logging under Tools > AI Usage Log.
* Capability checks requiring `edit_posts`.
