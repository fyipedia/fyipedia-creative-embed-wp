=== FYIPedia Creative Embed ===
Contributors: fyipedia
Tags: color, emoji, font, symbol, unicode, embed, widget, creative
Requires at least: 5.8
Tested up to: 6.7
Stable tag: 1.0.0
Requires PHP: 7.4
License: MIT
License URI: https://opensource.org/licenses/MIT

Embed Creative FYI widgets — color converter, emoji encoder, font preview, symbol lookup, Unicode tools — with shortcodes and automatic oEmbed.

== Description ==

**FYIPedia Creative Embed** lets you embed interactive Creative FYI widgets anywhere in WordPress using simple shortcodes or by pasting Creative FYI URLs directly into the editor.

= Creative FYI Family =

| Site | Domain | Focus |
|------|--------|-------|
| ColorFYI | colorfyi.com | 16.7M hex colors, WCAG contrast, color spaces, harmonies |
| EmojiFYI | emojifyi.com | 3,953 emojis, Unicode 16.0, 8 encoding formats |
| FontFYI | fontfyi.com | Google Fonts metadata, CSS generation, pairings |
| SymbolFYI | symbolfyi.com | Symbol encoding in 11 formats, Unicode properties |
| UnicodeFYI | unicodefyi.com | Unicode characters, 17 encodings, HTML entities |

= Features =

* **Zero dependencies** — pure JavaScript, no jQuery, no React
* **Shadow DOM isolation** — no CSS conflicts with your theme
* **4 themes** — light, dark, sepia, and auto (follows system preference)
* **3 sizes** — compact, default, large
* **oEmbed support** — paste any Creative FYI URL to auto-embed
* **10 shortcodes** — full control over widget type and options

= Available Shortcodes =

**Generic entity card** (works for all 5 sites):

    [creativefyi-entity site="colorfyi" slug="crimson"]
    [creativefyi-entity site="emojifyi" codepoint="1F3A8"]
    [creativefyi-entity site="fontfyi" slug="inter"]
    [creativefyi-entity site="symbolfyi" slug="copyright-sign"]
    [creativefyi-entity site="unicodefyi" codepoint="2764"]

**Site-specific shortcodes**:

    [creativefyi-converter hex="FF6B35"]
    [creativefyi-contrast fg="1e293b" bg="ffffff"]
    [creativefyi-harmony hex="8B5CF6" type="complementary"]
    [creativefyi-emoji emoji="🎨"]
    [creativefyi-font slug="inter"]
    [creativefyi-symbol slug="copyright-sign"]
    [creativefyi-unicode codepoint="2764"]
    [creativefyi-glossary site="colorfyi" slug="hue"]
    [creativefyi-search site="colorfyi"]

= Shortcode Parameters =

**Common parameters** (all shortcodes):

* `theme` — `auto` (default), `light`, `dark`, `sepia`
* `style` — `modern` (default), `minimal`
* `size` — `compact`, `default` (default), `large`

**[creativefyi-converter]**:

* `hex` — hex color code without `#`, e.g. `FF6B35`

**[creativefyi-contrast]**:

* `fg` — foreground hex color code, e.g. `1e293b`
* `bg` — background hex color code, e.g. `ffffff`

**[creativefyi-harmony]**:

* `hex` — base hex color code
* `type` — harmony type: `complementary`, `triadic`, `analogous`, `split-complementary`

**[creativefyi-emoji]** / **[creativefyi-unicode]** / **[creativefyi-symbol]**:

* `emoji` — emoji character, e.g. `🎨`
* `codepoint` — Unicode codepoint without `U+`, e.g. `1F3A8`

**[creativefyi-entity]**:

* `site` — `colorfyi`, `emojifyi`, `fontfyi`, `symbolfyi`, `unicodefyi`
* `slug` — entity slug from the site
* `hex` — hex color (ColorFYI only)
* `codepoint` — Unicode codepoint (EmojiFYI, SymbolFYI, UnicodeFYI)

= oEmbed =

Paste any Creative FYI page URL on its own line in the block editor to auto-embed the widget:

    https://colorfyi.com/colors/crimson/
    https://emojifyi.com/emojis/artist-palette/
    https://fontfyi.com/fonts/inter/
    https://symbolfyi.com/symbols/copyright-sign/
    https://unicodefyi.com/characters/red-heart/

= Technical Details =

Widgets are loaded from jsDelivr CDN (`cdn.jsdelivr.net/npm/{site}-embed@1/dist/embed.min.js`). Each script is only enqueued once per page regardless of how many shortcodes are used. Widgets render into a Shadow DOM to prevent CSS conflicts.

Part of the [FYIPedia](https://fyipedia.com) open-source developer tools ecosystem.

== Installation ==

1. Upload the `fyipedia-creative-embed` directory to `/wp-content/plugins/`
2. Activate **FYIPedia Creative Embed** in WordPress admin
3. Use shortcodes in posts/pages or paste Creative FYI URLs to auto-embed

== Frequently Asked Questions ==

= Do I need an API key? =

No. All Creative FYI widgets are free and require no authentication.

= Will this slow down my site? =

Scripts are loaded lazily — only when a shortcode is used on the page. Each script is ~12KB gzipped.

= Can I use multiple widgets on the same page? =

Yes. The script for each site is only loaded once regardless of how many shortcodes are used.

= Does this work with the Gutenberg block editor? =

Yes. Paste a Creative FYI URL on its own line for auto-embedding, or use the shortcode block with any of the shortcodes listed above.

= Can I change the theme? =

Yes. Add `theme="dark"` (or `sepia`) to any shortcode, or use `theme="auto"` (the default) to follow the user's system preference.

== Screenshots ==

1. Color converter widget with WCAG contrast checking
2. Emoji encoder widget with 8 encoding formats
3. Font preview widget with CSS generation
4. Symbol lookup with Unicode properties
5. Unicode character detail widget

== Changelog ==

= 1.0.0 =
* Initial release
* Support for ColorFYI, EmojiFYI, FontFYI, SymbolFYI, UnicodeFYI
* 10 shortcodes: entity, converter, contrast, harmony, emoji, font, symbol, unicode, glossary, search
* oEmbed support for all 5 Creative FYI domains
* 4 themes: light, dark, sepia, auto
* 3 sizes: compact, default, large

== Upgrade Notice ==

= 1.0.0 =
Initial release.
