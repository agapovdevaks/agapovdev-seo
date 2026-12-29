=== AGAPOVDEV SEO ===
Contributors: agapovdev
Tags: seo, schema, redirects, internal links, open graph
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A privacy-friendly SEO toolkit with metadata, social previews, schema, redirects, 404 monitoring and a local SEO Safety Audit.

== Description ==

[Telegram support](https://t.me/AgapovDevSupportBot)

AGAPOVDEV SEO is an independent, privacy-friendly SEO toolkit for WordPress. Its core tools run locally on your WordPress site: no telemetry, licence checks, cloud account or remote executable code.

= Highlights =
* SEO title and meta description for public content types.
* Multiple focus keyphrases with lightweight local analysis.
* Canonical URL and robots controls.
* Open Graph and Twitter/X metadata with per-content overrides.
* JSON-LD graph for WebSite, Organization/Person and page/article types.
* 301, 302, 307, 308 and 410 redirects with optional regex matching.
* 404 monitoring with a capped local log.
* Internal-link overview and orphaned-content discovery.
* Cornerstone content flag.
* Breadcrumb shortcode: `[agdseo_breadcrumbs]` plus BreadcrumbList schema.
* Bulk SEO title and description editor.
* Settings and redirects export/import in JSON.
* SEO Safety Audit: finds missing metadata, duplicate SEO titles/descriptions, noindex content, off-domain canonicals and pages with no detected inbound internal links.
* Uses the native WordPress XML sitemap rather than creating a second sitemap system.

= Privacy =
AGAPOVDEV SEO does not send site content, analytics or settings to AGAPOVDEV or another external service. The optional 404 monitor stores the requested URL, referrer (when supplied by the browser) and timestamp in the local WordPress database. The log is capped at 200 entries and can be cleared from the plugin screen.

= Compatibility note =
Running two full SEO plugins at the same time can produce duplicate metadata or schema. If you migrate from another SEO plugin, disable overlapping output before evaluating the front end.

== Installation ==
1. Upload the plugin ZIP in Plugins > Add New > Upload Plugin, or install it from the WordPress.org Plugin Directory when available.
2. Activate AGAPOVDEV SEO.
3. Open AGAPOVDEV SEO in the WordPress admin menu and configure the site settings.
4. Edit any public post type to use the AGAPOVDEV SEO panel.
5. Open AGAPOVDEV SEO > SEO Audit to review common on-page risks.

== Frequently Asked Questions ==
= Does the plugin send site data to external services? =
No. Version 1.1.0 has no telemetry and no external API calls.

= Does it replace the WordPress XML sitemap? =
No. It works with the native WordPress sitemap instead of generating a duplicate sitemap.

= How do I display breadcrumbs? =
Place `[agdseo_breadcrumbs]` in content or in a template area that supports shortcodes.

= What does SEO Safety Audit do? =
It performs a local review of published content and highlights common risks such as missing SEO metadata, duplicate titles/descriptions, noindex directives, off-domain canonicals and content with no detected inbound internal links. It does not contact an external crawler or SEO service.

== Changelog ==
= 1.1.0 =
* Added SEO Safety Audit with duplicate metadata and indexability checks.
* Added checks for off-domain canonical URLs and missing inbound internal links.
* Fixed redirect regex checkbox row alignment.
* Sanitized redirects imported from JSON before storage.
* Integrated robots directives with the native WordPress robots API.
* Avoided duplicate core canonical output on singular content.
* Updated WordPress.org metadata and privacy documentation.

= 1.0.0 =
* Added homepage SEO metadata.
* Added social title, description and image overrides.
* Added Schema graph and Organization/Person settings.
* Added BreadcrumbList schema and breadcrumb shortcode.
* Added bulk SEO editor.
* Added JSON settings/redirect import and export.
* Added redirects, 404 monitoring and internal-link insights.

== Upgrade Notice ==
= 1.1.0 =
Adds the local SEO Safety Audit and improves redirect, robots and canonical handling.
