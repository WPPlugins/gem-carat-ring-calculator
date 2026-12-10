=== Gemstone Carat & Ring Size Calculator ===
Contributors: storesso
Tags: gemstone, carat calculator, ring size converter, jewelry, diamond
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight, mobile-responsive Gemstone Carat Weight Estimator and International Ring Size Converter via shortcode or Gutenberg block.

== Description ==

**Gemstone Carat & Ring Size Calculator** adds a clean, fast, zero-dependency jewelry utility widget to your WordPress site. Ideal for jewelers, gemologists, custom ring designers, and jewelry blogs.

= Key Features =

* **Gemstone Carat Weight Estimator**
  * Preloaded Specific Gravity (SG) presets: Diamond (3.52), Sapphire / Ruby (4.00), Emerald (2.72), Moissanite (3.22), and Quartz / Amethyst / Citrine (2.65).
  * Standard gemological cut shape factors: Round Brilliant, Oval, Cushion, Emerald / Octagon, Pear, and Princess / Square.
  * Millimeter dimension inputs (Length, Width, Depth) with automatic Width-to-Diameter syncing for Round stones.
  * Optional Bulge / Pavilion Weight Adjustment slider (0% to +15%).
  * Instant live calculation in both **Carats (ct)** and **Grams (g)**.

* **International Ring Size Converter**
  * Accurate half-step conversion chart from **US 3 to US 13.5**.
  * Converts seamlessly across **US / Canada**, **UK / Australia**, **EU / ISO**, **Japan**, **India**, **Inner Diameter (mm)**, and **Inner Circumference (mm)**.

* **Built for Performance & Theme Compatibility**
  * Conditional asset loading: CSS and JavaScript only load on pages containing the shortcode or Gutenberg block.
  * 100% Vanilla JavaScript (zero jQuery on the frontend, zero external CDNs, zero remote API calls).
  * Strictly scoped CSS under `.gcrc-app` with customizable accent color.
  * Developer-friendly filter and action hooks (`gcrc_gemstones`, `gcrc_cut_shapes`, `gcrc_ring_sizes`, `gcrc_before_calculator`, `gcrc_after_tabs`, `gcrc_after_results`).

= Shortcode Usage =

Embed the calculator anywhere using:

`[gem_carat_ring_calc]`

Optional shortcode attributes to override your global plugin settings on a specific page:

`[gem_carat_ring_calc tab="ring" system="uk"]`

* `tab`: `carat` or `ring`
* `system`: `us`, `uk`, `eu`, `jp`, `in`, or `mm`

== Installation ==

1. Upload the `gem-carat-ring-calculator` folder to `/wp-content/plugins/` or install the zip file via **Plugins -> Add New -> Upload Plugin**.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Visit **Settings -> Carat & Ring Calc** to set your Accent Color, Default Active Tab, and Default Ring Size Standard.
4. Add the `[gem_carat_ring_calc]` shortcode to any page/post, or insert the **Gemstone Carat & Ring Size Calculator** Gutenberg block.

== Frequently Asked Questions ==

= Does this plugin load scripts on every page of my site? =
No. Styles and scripts are enqueued conditionally only when the `[gem_carat_ring_calc]` shortcode or the Gutenberg block is present on the page.

= How accurate is the carat weight calculation? =
The estimator uses standard gemological volume-to-weight shape factors adjusted by each gemstone's Specific Gravity relative to diamond (SG 3.52). Because real stones vary in girdle thickness, pavilion bulge, and symmetry, results are presented as close gemological estimates.

= Can developers add more gemstones, cut shapes, or custom hooks? =
Yes. Use the `gcrc_gemstones`, `gcrc_cut_shapes`, and `gcrc_ring_sizes` filters, along with the `gcrc_before_calculator`, `gcrc_after_tabs`, and `gcrc_after_results` action hooks.

= Does this plugin make any external requests or load Google Fonts? =
No. Everything runs locally in your browser using system UI fonts and vanilla JavaScript.

== Changelog ==

= 1.0.0 =
* Initial release featuring the Gemstone Carat Weight Estimator, International Ring Size Converter, Gutenberg block, shortcode, and Settings API admin page.
