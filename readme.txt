=== Fluxcams — USA Optimized Cams (Affiliate) ===
Contributors: fluxcams
Requires at least: 6.0
Tested up to: 6.6
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPLv2 or later

Ultra-fast, SEO-focused affiliate cams plugin targeted at US traffic. Home → Women by default, gender hubs, server-side pagination, rich non-thin rooms, search with facets, schema, GA4 events, Cloudflare/Redis-ready caching, and a sponsor CTA button under the iframe.

== Installation ==
1. Upload the `fluxcams` folder to `/wp-content/plugins/` (or upload the ZIP).
2. Activate the plugin via **Plugins**.
3. Go to **Settings → Fluxcams** and check WM ID (defaults to 6spLY), Cache TTL (45s), Cards per page (24), Default sort (Trending), and Offline behavior.
4. Make sure Cloudflare: Brotli ON, Rocket Loader OFF. Add Cache Rules for `/women|/men|/couples|/trans|/tag|/search` (Cache Everything, Bypass on WP cookies).

== Usage ==
- Your homepage will redirect to `/women/` (logged-out users) by default.
- Gender hubs: `/women/`, `/men/`, `/couples/`, `/trans/`.
- Room page: `/room/{username}/`.
- Tags: `/tag/{tag}/`.
- Search: `/search/?q=...` (+ optional filters gender/hd/show/lang/country).

== Notes ==
- No legal gates/banners included (per owner’s request).
- For offline models: SEO-friendly offline template is recommended. If you prefer 302 redirects, choose the option in settings.
- Sitemaps: Yoast only. Index in waves: categories + top 200–500 rooms first; move others from `noindex` to `index` once enriched.
