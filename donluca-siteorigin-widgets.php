<?php
/**
 * Plugin Name: DonLuca SiteOrigin Widgets
 * Plugin URI: https://www.donluca.it/
 * Description: Widget personalizzati per SiteOrigin Page Builder: Video Hero e Card.
 * Version: 0.2.3
 * Author: don Luca Fossati
 * Text Domain: donluca-siteorigin-widgets
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (!defined('ABSPATH')) {
    exit;
}

define('DL_SOW_VERSION', '0.2.3');
define('DL_SOW_PATH', plugin_dir_path(__FILE__));
define('DL_SOW_URL', plugin_dir_url(__FILE__));

/**
 * Registra la cartella dei widget custom presso SiteOrigin Widgets Bundle.
 */
function dl_sow_register_widget_folder($folders) {
    $folders[] = DL_SOW_PATH . 'widgets/';
    return $folders;
}
add_filter('siteorigin_widgets_widget_folders', 'dl_sow_register_widget_folder');

/**
 * Mantiene attivi di default i widget custom nella schermata SiteOrigin Widgets.
 */
function dl_sow_active_widgets($active) {
    $active['dl-video-hero'] = true;
    $active['dl-card'] = true;
    return $active;
}
add_filter('siteorigin_widgets_active_widgets', 'dl_sow_active_widgets');

/**
 * Avviso se SiteOrigin Widgets Bundle non è attivo.
 */
function dl_sow_admin_notice_missing_siteorigin_widgets_bundle() {
    if (!is_admin()) {
        return;
    }

    if (!class_exists('SiteOrigin_Widget')) {
        echo '<div class="notice notice-warning"><p>';
        echo esc_html__('DonLuca SiteOrigin Widgets richiede il plugin “SiteOrigin Widgets Bundle” attivo.', 'donluca-siteorigin-widgets');
        echo '</p></div>';
    }
}
add_action('admin_notices', 'dl_sow_admin_notice_missing_siteorigin_widgets_bundle');

/**
 * Carica esplicitamente gli asset.
 * In alcune installazioni SiteOrigin/Hestia il CSS automatico dei widget non viene agganciato
 * in modo affidabile: qui lo carichiamo direttamente dal plugin.
 */
function dl_sow_enqueue_assets() {
    wp_enqueue_style(
        'dl-sow-video-hero-style',
        DL_SOW_URL . 'widgets/dl-video-hero/css/style.css',
        [],
        DL_SOW_VERSION
    );

    wp_enqueue_style(
        'dl-sow-card-style',
        DL_SOW_URL . 'widgets/dl-card/css/style.css',
        [],
        DL_SOW_VERSION
    );

    wp_enqueue_script(
        'dl-sow-video-hero-script',
        DL_SOW_URL . 'widgets/dl-video-hero/js/script.js',
        [],
        DL_SOW_VERSION,
        true
    );

    // Patch universale: funziona anche quando il contenuto SiteOrigin non è rilevabile lato PHP.
    $universal_css = <<<CSS
body.dl-sow-has-video-hero {
    margin-top: 0 !important;
    padding-top: 0 !important;
}
body.dl-sow-has-video-hero header.header,
body.dl-sow-has-video-hero .navbar,
body.dl-sow-has-video-hero .hestia-top-bar {
    display: none !important;
}
body.dl-sow-has-video-hero .wrapper,
body.dl-sow-has-video-hero .main,
body.dl-sow-has-video-hero .main-raised,
body.dl-sow-has-video-hero .content,
body.dl-sow-has-video-hero .blog-post,
body.dl-sow-has-video-hero .page-header,
body.dl-sow-has-video-hero .panel-layout,
body.dl-sow-has-video-hero .siteorigin-panels-stretch {
    margin-top: 0 !important;
    padding-top: 0 !important;
}
body.dl-sow-has-video-hero .dl-video-hero-row,
body.dl-sow-has-video-hero .dl-video-hero-row .panel-grid-cell,
body.dl-sow-has-video-hero .dl-video-hero-row .so-panel,
body.dl-sow-has-video-hero .dl-video-hero-row .widget {
    margin-top: 0 !important;
    padding-top: 0 !important;
}
body:has(.dl-video-hero) {
    margin-top: 0 !important;
    padding-top: 0 !important;
}
body:has(.dl-video-hero) header.header,
body:has(.dl-video-hero) .navbar,
body:has(.dl-video-hero) .hestia-top-bar {
    display: none !important;
}
body:has(.dl-video-hero) .wrapper,
body:has(.dl-video-hero) .main,
body:has(.dl-video-hero) .main-raised,
body:has(.dl-video-hero) .content,
body:has(.dl-video-hero) .blog-post,
body:has(.dl-video-hero) .page-header,
body:has(.dl-video-hero) .panel-layout,
body:has(.dl-video-hero) .siteorigin-panels-stretch {
    margin-top: 0 !important;
    padding-top: 0 !important;
}
body:has(.dl-video-hero) .dl-video-hero-row,
body:has(.dl-video-hero) .dl-video-hero-row .panel-grid-cell,
body:has(.dl-video-hero) .dl-video-hero-row .so-panel,
body:has(.dl-video-hero) .dl-video-hero-row .widget {
    margin-top: 0 !important;
    padding-top: 0 !important;
}

@media (max-width: 768px) {
    body.dl-sow-has-video-hero .dl-video-hero,
    body:has(.dl-video-hero) .dl-video-hero {
        margin-top: calc(-1 * var(--dl-hero-mobile-offset, 120px)) !important;
        padding-top: var(--dl-hero-mobile-offset, 120px) !important;
        min-height: calc(100vh + var(--dl-hero-mobile-offset, 120px)) !important;
        min-height: calc(100svh + var(--dl-hero-mobile-offset, 120px)) !important;
        min-height: calc(100dvh + var(--dl-hero-mobile-offset, 120px)) !important;
    }
    body.dl-sow-has-video-hero .dl-custom-header,
    body:has(.dl-video-hero) .dl-custom-header {
        background: transparent !important;
        box-shadow: none !important;
    }
    body.dl-sow-has-video-hero .dl-custom-header--scrolled,
    body:has(.dl-video-hero) .dl-custom-header--scrolled {
        background: rgba(255,255,255,0.96) !important;
        box-shadow: 0 2px 18px rgba(0,0,0,0.16) !important;
    }
}
CSS;
    wp_add_inline_style('dl-sow-video-hero-style', $universal_css);
}
add_action('wp_enqueue_scripts', 'dl_sow_enqueue_assets', 99);

/**
 * CSS di compatibilità per Hestia e SiteOrigin.
 * Nota: NON usiamo solo :has(), perché può essere inaffidabile in alcune combinazioni
 * tema/cache/minifier. La regola condizionale lato PHP è più stabile.
 */
function dl_sow_video_hero_hestia_compat_css() {
    if (!is_singular()) {
        return;
    }

    global $post;
    if (!$post) {
        return;
    }

    $content = (string) $post->post_content;
    $has_hero = (
        strpos($content, 'dl-video-hero') !== false ||
        strpos($content, 'DL_Video_Hero_Widget') !== false ||
        strpos($content, 'dl_video_hero') !== false ||
        strpos($content, '"dl-video-hero"') !== false
    );

    if (!$has_hero) {
        return;
    }
    ?>
    <style id="dl-sow-hestia-compat-css">
        /* Nasconde l'header del tema sulla pagina che contiene DL - Video Hero */
        body header.header,
        body .navbar,
        body .hestia-top-bar {
            display: none !important;
        }

        body {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }

        body .wrapper,
        body .main,
        body .main-raised,
        body .content,
        body .blog-post,
        body .page-header {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }

        body .main-raised {
            margin: 0 !important;
            border-radius: 0 !important;
        }

        .dl-video-hero-row,
        .dl-video-hero-row .panel-grid-cell,
        .dl-video-hero-row .so-panel,
        .dl-video-hero-row .widget,
        .dl-video-hero-row .widget_sow-editor,
        .dl-video-hero-row .siteorigin-widget-tinymce {
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Patch di sicurezza: tiene sempre video e overlay sotto ai contenuti */
        .dl-video-hero {
            position: relative !important;
            min-height: 100vh !important;
            min-height: 100svh !important;
            min-height: 100dvh !important;
            overflow: hidden !important;
            isolation: isolate !important;
        }

        .dl-video-hero__main {
            min-height: 100vh !important;
            min-height: 100svh !important;
            min-height: 100dvh !important;
        }

        .dl-video-hero__video,
        .dl-video-hero__poster {
            position: absolute !important;
            inset: 0 !important;
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            z-index: 1 !important;
        }

        .dl-video-hero__overlay {
            position: absolute !important;
            inset: 0 !important;
            z-index: 2 !important;
            pointer-events: none !important;
        }

        .dl-video-hero__main,
        .dl-hero-card,
        .dl-scroll-down {
            position: relative !important;
            z-index: 3 !important;
        }

        .dl-hero-card,
        .dl-scroll-down {
            position: absolute !important;
            z-index: 4 !important;
        }

        .dl-custom-header {
            z-index: 99999 !important;
        }
    </style>
    <?php
}
add_action('wp_head', 'dl_sow_video_hero_hestia_compat_css', 50);
