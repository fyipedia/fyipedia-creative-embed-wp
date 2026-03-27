<?php
/**
 * Plugin Name: FYIPedia Creative Embed
 * Plugin URI: https://github.com/fyipedia/fyipedia-creative-embed-wp
 * Description: Embed Creative FYI widgets — color converter, emoji encoder, font preview, symbol lookup, Unicode tools. Zero dependencies, Shadow DOM, 4 themes (light/dark/sepia/auto).
 * Version: 1.0.0
 * Author: FYIPedia
 * Author URI: https://fyipedia.com
 * License: MIT
 * License URI: https://opensource.org/licenses/MIT
 * Text Domain: fyipedia-creative-embed
 */

if (!defined('ABSPATH')) exit;

/**
 * Register oEmbed providers for all 5 Creative FYI sites.
 * Enables WordPress URL paste-to-embed for any colorfyi.com, fontfyi.com,
 * emojifyi.com, symbolfyi.com, and unicodefyi.com page.
 */
function creativefyi_register_oembed_providers() {
    $sites = array(
        'colorfyi.com',
        'fontfyi.com',
        'emojifyi.com',
        'symbolfyi.com',
        'unicodefyi.com',
    );
    foreach ($sites as $domain) {
        wp_oembed_add_provider(
            "https://{$domain}/*",
            "https://{$domain}/oembed",
            false
        );
    }
}
add_action('init', 'creativefyi_register_oembed_providers');

/**
 * Enqueue the embed script for the given site (once per page).
 *
 * @param string $site  e.g. 'colorfyi', 'emojifyi'
 */
function creativefyi_enqueue_script($site) {
    $handle = "creativefyi-{$site}";
    if (!wp_script_is($handle, 'enqueued')) {
        wp_enqueue_script(
            $handle,
            "https://cdn.jsdelivr.net/npm/{$site}-embed@1/dist/embed.min.js",
            array(),
            '1.0.0',
            true
        );
    }
}

// ---------------------------------------------------------------------------
// Shortcodes
// ---------------------------------------------------------------------------

/**
 * Generic entity card shortcode.
 *
 * Usage:
 *   [creativefyi-entity site="colorfyi" slug="crimson"]
 *   [creativefyi-entity site="emojifyi" codepoint="1F3A8"]
 *   [creativefyi-entity site="fontfyi" slug="inter"]
 *   [creativefyi-entity site="symbolfyi" slug="copyright-sign"]
 *   [creativefyi-entity site="unicodefyi" codepoint="2764"]
 */
function creativefyi_entity_shortcode($atts) {
    $atts = shortcode_atts(array(
        'site'       => 'colorfyi',
        'slug'       => '',
        'hex'        => '',
        'codepoint'  => '',
        'theme'      => 'auto',
        'style'      => 'modern',
        'size'       => 'default',
    ), $atts, 'creativefyi-entity');

    if (empty($atts['slug']) && empty($atts['hex']) && empty($atts['codepoint'])) {
        return '';
    }

    creativefyi_enqueue_script($atts['site']);

    // Build data identifier attribute
    if (!empty($atts['hex'])) {
        $data_id = 'data-hex="' . esc_attr($atts['hex']) . '"';
    } elseif (!empty($atts['codepoint'])) {
        $data_id = 'data-codepoint="' . esc_attr($atts['codepoint']) . '"';
    } else {
        $data_id = 'data-slug="' . esc_attr($atts['slug']) . '"';
    }

    return sprintf(
        '<div data-%s="entity" %s data-theme="%s" data-style="%s" data-size="%s"></div>',
        esc_attr($atts['site']),
        $data_id,
        esc_attr($atts['theme']),
        esc_attr($atts['style']),
        esc_attr($atts['size'])
    );
}
add_shortcode('creativefyi-entity', 'creativefyi_entity_shortcode');

/**
 * Color converter shortcode (ColorFYI).
 *
 * Usage:
 *   [creativefyi-converter hex="FF6B35"]
 *   [creativefyi-converter hex="8B5CF6" theme="dark"]
 */
function creativefyi_converter_shortcode($atts) {
    $atts = shortcode_atts(array(
        'hex'   => '8B5CF6',
        'theme' => 'auto',
        'style' => 'modern',
        'size'  => 'default',
    ), $atts, 'creativefyi-converter');

    creativefyi_enqueue_script('colorfyi');

    return sprintf(
        '<div data-colorfyi="converter" data-hex="%s" data-theme="%s" data-style="%s" data-size="%s"></div>',
        esc_attr($atts['hex']),
        esc_attr($atts['theme']),
        esc_attr($atts['style']),
        esc_attr($atts['size'])
    );
}
add_shortcode('creativefyi-converter', 'creativefyi_converter_shortcode');

/**
 * Color contrast checker shortcode (ColorFYI).
 *
 * Usage:
 *   [creativefyi-contrast fg="1e293b" bg="ffffff"]
 */
function creativefyi_contrast_shortcode($atts) {
    $atts = shortcode_atts(array(
        'fg'    => '1e293b',
        'bg'    => 'ffffff',
        'theme' => 'auto',
        'style' => 'modern',
    ), $atts, 'creativefyi-contrast');

    creativefyi_enqueue_script('colorfyi');

    return sprintf(
        '<div data-colorfyi="contrast" data-fg="%s" data-bg="%s" data-theme="%s" data-style="%s"></div>',
        esc_attr($atts['fg']),
        esc_attr($atts['bg']),
        esc_attr($atts['theme']),
        esc_attr($atts['style'])
    );
}
add_shortcode('creativefyi-contrast', 'creativefyi_contrast_shortcode');

/**
 * Color harmony shortcode (ColorFYI).
 *
 * Usage:
 *   [creativefyi-harmony hex="FF6B35" type="complementary"]
 */
function creativefyi_harmony_shortcode($atts) {
    $atts = shortcode_atts(array(
        'hex'   => '8B5CF6',
        'type'  => 'complementary',
        'theme' => 'auto',
        'style' => 'modern',
    ), $atts, 'creativefyi-harmony');

    creativefyi_enqueue_script('colorfyi');

    return sprintf(
        '<div data-colorfyi="harmony" data-hex="%s" data-type="%s" data-theme="%s" data-style="%s"></div>',
        esc_attr($atts['hex']),
        esc_attr($atts['type']),
        esc_attr($atts['theme']),
        esc_attr($atts['style'])
    );
}
add_shortcode('creativefyi-harmony', 'creativefyi_harmony_shortcode');

/**
 * Emoji encoder shortcode (EmojiFYI).
 *
 * Usage:
 *   [creativefyi-emoji emoji="🎨"]
 *   [creativefyi-emoji codepoint="1F3A8" theme="dark"]
 */
function creativefyi_emoji_shortcode($atts) {
    $atts = shortcode_atts(array(
        'emoji'      => '',
        'codepoint'  => '',
        'theme'      => 'auto',
        'style'      => 'modern',
        'size'       => 'default',
    ), $atts, 'creativefyi-emoji');

    if (empty($atts['emoji']) && empty($atts['codepoint'])) {
        return '';
    }

    creativefyi_enqueue_script('emojifyi');

    $data_id = !empty($atts['codepoint'])
        ? 'data-codepoint="' . esc_attr($atts['codepoint']) . '"'
        : 'data-emoji="' . esc_attr($atts['emoji']) . '"';

    return sprintf(
        '<div data-emojifyi="encoder" %s data-theme="%s" data-style="%s" data-size="%s"></div>',
        $data_id,
        esc_attr($atts['theme']),
        esc_attr($atts['style']),
        esc_attr($atts['size'])
    );
}
add_shortcode('creativefyi-emoji', 'creativefyi_emoji_shortcode');

/**
 * Font preview shortcode (FontFYI).
 *
 * Usage:
 *   [creativefyi-font slug="inter"]
 *   [creativefyi-font slug="playfair-display" theme="dark"]
 */
function creativefyi_font_shortcode($atts) {
    $atts = shortcode_atts(array(
        'slug'  => '',
        'theme' => 'auto',
        'style' => 'modern',
        'size'  => 'default',
    ), $atts, 'creativefyi-font');

    if (empty($atts['slug'])) return '';

    creativefyi_enqueue_script('fontfyi');

    return sprintf(
        '<div data-fontfyi="entity" data-slug="%s" data-theme="%s" data-style="%s" data-size="%s"></div>',
        esc_attr($atts['slug']),
        esc_attr($atts['theme']),
        esc_attr($atts['style']),
        esc_attr($atts['size'])
    );
}
add_shortcode('creativefyi-font', 'creativefyi_font_shortcode');

/**
 * Symbol lookup shortcode (SymbolFYI).
 *
 * Usage:
 *   [creativefyi-symbol slug="copyright-sign"]
 *   [creativefyi-symbol codepoint="00A9" theme="dark"]
 */
function creativefyi_symbol_shortcode($atts) {
    $atts = shortcode_atts(array(
        'slug'       => '',
        'codepoint'  => '',
        'theme'      => 'auto',
        'style'      => 'modern',
    ), $atts, 'creativefyi-symbol');

    if (empty($atts['slug']) && empty($atts['codepoint'])) return '';

    creativefyi_enqueue_script('symbolfyi');

    $data_id = !empty($atts['codepoint'])
        ? 'data-codepoint="' . esc_attr($atts['codepoint']) . '"'
        : 'data-slug="' . esc_attr($atts['slug']) . '"';

    return sprintf(
        '<div data-symbolfyi="entity" %s data-theme="%s" data-style="%s"></div>',
        $data_id,
        esc_attr($atts['theme']),
        esc_attr($atts['style'])
    );
}
add_shortcode('creativefyi-symbol', 'creativefyi_symbol_shortcode');

/**
 * Unicode character lookup shortcode (UnicodeFYI).
 *
 * Usage:
 *   [creativefyi-unicode codepoint="2764"]
 *   [creativefyi-unicode codepoint="1F600" theme="dark"]
 */
function creativefyi_unicode_shortcode($atts) {
    $atts = shortcode_atts(array(
        'codepoint' => '',
        'slug'      => '',
        'theme'     => 'auto',
        'style'     => 'modern',
    ), $atts, 'creativefyi-unicode');

    if (empty($atts['codepoint']) && empty($atts['slug'])) return '';

    creativefyi_enqueue_script('unicodefyi');

    $data_id = !empty($atts['codepoint'])
        ? 'data-codepoint="' . esc_attr($atts['codepoint']) . '"'
        : 'data-slug="' . esc_attr($atts['slug']) . '"';

    return sprintf(
        '<div data-unicodefyi="entity" %s data-theme="%s" data-style="%s"></div>',
        $data_id,
        esc_attr($atts['theme']),
        esc_attr($atts['style'])
    );
}
add_shortcode('creativefyi-unicode', 'creativefyi_unicode_shortcode');

/**
 * Glossary term shortcode (any Creative FYI site).
 *
 * Usage:
 *   [creativefyi-glossary site="colorfyi" slug="hue"]
 *   [creativefyi-glossary site="emojifyi" slug="zwj-sequence" theme="dark"]
 */
function creativefyi_glossary_shortcode($atts) {
    $atts = shortcode_atts(array(
        'site'  => 'colorfyi',
        'slug'  => '',
        'theme' => 'auto',
        'style' => 'modern',
    ), $atts, 'creativefyi-glossary');

    if (empty($atts['slug'])) return '';

    creativefyi_enqueue_script($atts['site']);

    return sprintf(
        '<div data-%s="glossary" data-slug="%s" data-theme="%s" data-style="%s"></div>',
        esc_attr($atts['site']),
        esc_attr($atts['slug']),
        esc_attr($atts['theme']),
        esc_attr($atts['style'])
    );
}
add_shortcode('creativefyi-glossary', 'creativefyi_glossary_shortcode');

/**
 * Search widget shortcode (any Creative FYI site).
 *
 * Usage:
 *   [creativefyi-search site="colorfyi"]
 *   [creativefyi-search site="fontfyi" theme="dark"]
 */
function creativefyi_search_shortcode($atts) {
    $atts = shortcode_atts(array(
        'site'  => 'colorfyi',
        'theme' => 'auto',
        'style' => 'modern',
    ), $atts, 'creativefyi-search');

    creativefyi_enqueue_script($atts['site']);

    return sprintf(
        '<div data-%s="search" data-theme="%s" data-style="%s"></div>',
        esc_attr($atts['site']),
        esc_attr($atts['theme']),
        esc_attr($atts['style'])
    );
}
add_shortcode('creativefyi-search', 'creativefyi_search_shortcode');
