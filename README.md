# CF Purge on Avada Update

A WordPress must-use plugin that automatically purges the entire Cloudflare cache whenever a plugin, theme, or WordPress core update completes.

## The Problem

Cloudflare APO (Automatic Platform Optimization) aggressively caches WordPress pages but doesn't reliably purge when plugins or themes are updated. The official Cloudflare WordPress plugin hooks into post saves and theme switches, but **not** into `upgrader_process_complete` — the hook that fires after plugin, theme, and core updates. This can leave your site serving stale cached pages for days or weeks after an update.

This was observed specifically with the Avada theme, where theme and plugin updates changed compiled CSS/JS filenames, but Cloudflare continued serving the old cached HTML referencing the old assets.

## How It Works

The plugin hooks into WordPress's `upgrader_process_complete` action and:

1. Reads your Cloudflare API key, email, and domain from the `wp_options` table (set by the official Cloudflare plugin)
2. Looks up the Cloudflare Zone ID via the API
3. Sends a purge-everything request to the Cloudflare API

No hardcoded credentials — it pulls everything from the existing Cloudflare plugin configuration.

## Installation

1. Copy `cf-purge-on-avada-update.php` to `wp-content/mu-plugins/`
2. That's it. Must-use plugins load automatically.

```bash
# From your WordPress root:
mkdir -p wp-content/mu-plugins
curl -o wp-content/mu-plugins/cf-purge-on-avada-update.php \
  https://raw.githubusercontent.com/SnakeO/cf-purge-on-avada-update/main/cf-purge-on-avada-update.php
```

## Requirements

- The [official Cloudflare WordPress plugin](https://wordpress.org/plugins/cloudflare/) must be installed and configured (API key, email, and domain stored in `wp_options`)
- Cloudflare APO or any Cloudflare caching setup

## License

MIT
