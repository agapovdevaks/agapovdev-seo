# AGAPOVDEV SEO

Privacy-friendly, independent SEO toolkit for WordPress. Version **1.1.0**. [Русская документация](README.ru.md).

## Features

- SEO titles, meta descriptions, multiple focus keyphrases and local content analysis.
- Canonical URLs, robots directives, Open Graph and Twitter/X metadata.
- JSON-LD schema, breadcrumb shortcode and cornerstone content flag.
- Redirects (301, 302, 307, 308, 410), optional regex, local 404 monitoring.
- Internal-link insights, orphaned content discovery and bulk metadata editing.
- JSON settings and redirects import/export; local SEO Safety Audit for missing or duplicate metadata, noindex, off-domain canonicals and missing inbound internal links.
- Native WordPress XML sitemap integration (no second sitemap).

## Installation

Requires WordPress 6.0+ and PHP 7.4+. Download the plugin ZIP from [the official website](https://agapov.dev/product/agapovdev-seo/) or a release when available. In WordPress, open **Plugins → Add New → Upload Plugin**, select the ZIP, install and activate. Open **AGAPOVDEV SEO** in the administration menu and configure settings. Edit public content to access its SEO panel. Open **SEO Audit** to review potential issues. To display breadcrumbs, use `[agdseo_breadcrumbs]`.

Avoid enabling overlapping metadata and schema output from multiple SEO plugins. Test on staging before replacing your existing SEO plugin.

## Privacy

The plugin's core features are local; no telemetry or external API calls. The optional 404 monitor stores URL, referrer (when available) and timestamp in the WordPress database, capped at 200 entries, and supports clearing the log.

## License and support

GPL-2.0-or-later. See [LICENSE](LICENSE) and [readme.txt](readme.txt) for the original release documentation and changelog.

Website: https://agapov.dev/ · Support: https://t.me/AgapovDevSupportBot · Bug reports: GitHub Issues.
