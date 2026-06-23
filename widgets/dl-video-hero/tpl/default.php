<?php
if (!defined('ABSPATH')) {
    exit;
}

$media = !empty($instance['media_section']) ? $instance['media_section'] : [];
$content = !empty($instance['content_section']) ? $instance['content_section'] : [];
$buttons = !empty($instance['buttons_section']) ? $instance['buttons_section'] : [];
$menu = !empty($instance['menu_section']) ? $instance['menu_section'] : [];
$featured = !empty($instance['featured_section']) ? $instance['featured_section'] : [];
$style = !empty($instance['style_section']) ? $instance['style_section'] : [];
$typography = !empty($instance['typography_section']) ? $instance['typography_section'] : [];

$logo_url = !empty($media['logo']) ? wp_get_attachment_url($media['logo']) : '';
$video_url = !empty($media['video']) ? wp_get_attachment_url($media['video']) : '';
$poster_url = !empty($media['poster']) ? wp_get_attachment_url($media['poster']) : '';

$title = $content['title'] ?? '';
$subtitle = $content['subtitle'] ?? '';
$text = $content['text'] ?? '';

$primary_button_text = $buttons['primary_button_text'] ?? '';
$primary_button_url = $buttons['primary_button_url'] ?? '';
$secondary_button_text = $buttons['secondary_button_text'] ?? '';
$secondary_button_url = $buttons['secondary_button_url'] ?? '';

$menu_items = !empty($menu['menu_items']) && is_array($menu['menu_items']) ? $menu['menu_items'] : [];
if (empty($menu_items)) {
    $menu_items = [
        ['label' => 'Chi sono', 'url' => '#chi-sono'],
        ['label' => 'Cosa faccio', 'url' => '#cosa-faccio'],
        ['label' => 'Lavori', 'url' => '#lavori'],
        ['label' => 'Contatti', 'url' => '#contatti'],
    ];
}

$featured_label = $featured['featured_label'] ?? '';
$featured_title = $featured['featured_title'] ?? '';
$featured_text = $featured['featured_text'] ?? '';
$featured_url = $featured['featured_url'] ?? '';

$overlay_opacity = isset($style['overlay_opacity']) ? max(0, min(90, intval($style['overlay_opacity']))) : 55;
$overlay_alpha = $overlay_opacity / 100;
$primary_color = !empty($style['primary_color']) ? $style['primary_color'] : '#c8202f';
$scroll_target = !empty($style['scroll_target']) ? $style['scroll_target'] : '#cosa-faccio';

$dl_font_map = [
    'inherit' => 'inherit',
    'system' => '-apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
    'arial' => 'Arial, sans-serif',
    'helvetica' => 'Helvetica, Arial, sans-serif',
    'georgia' => 'Georgia, serif',
    'times' => '"Times New Roman", Times, serif',
    'montserrat' => 'Montserrat, sans-serif',
    'opensans' => '"Open Sans", sans-serif',
    'roboto' => 'Roboto, sans-serif',
    'lato' => 'Lato, sans-serif',
    'poppins' => 'Poppins, sans-serif',
    'merriweather' => 'Merriweather, serif',
    'playfair' => '"Playfair Display", serif',
];
$dl_font_value = function($key) use ($dl_font_map) {
    $key = is_string($key) ? $key : 'inherit';
    return $dl_font_map[$key] ?? 'inherit';
};
$dl_px_value = function($value, $default, $min, $max) {
    $number = is_numeric($value) ? intval($value) : intval($default);
    $number = max(intval($min), min(intval($max), $number));
    return $number . 'px';
};


$hero_style = sprintf(
    '--dl-hero-overlay: %.2f; --dl-hero-accent: %s; --dl-hero-content-font: %s; --dl-hero-title-size: %s; --dl-hero-title-size-mobile: %s; --dl-hero-subtitle-size: %s; --dl-hero-subtitle-size-mobile: %s; --dl-hero-text-size: %s; --dl-hero-text-size-mobile: %s; --dl-hero-menu-font: %s; --dl-hero-menu-size: %s; --dl-hero-button-font: %s; --dl-hero-button-size: %s; --dl-hero-featured-font: %s; --dl-hero-featured-title-size: %s;',
    $overlay_alpha,
    esc_attr($primary_color),
    esc_attr($dl_font_value($typography['content_font'] ?? 'inherit')),
    esc_attr($dl_px_value($typography['title_size'] ?? null, 70, 28, 120)),
    esc_attr($dl_px_value($typography['title_size_mobile'] ?? null, 46, 24, 80)),
    esc_attr($dl_px_value($typography['subtitle_size'] ?? null, 34, 18, 80)),
    esc_attr($dl_px_value($typography['subtitle_size_mobile'] ?? null, 26, 16, 56)),
    esc_attr($dl_px_value($typography['text_size'] ?? null, 19, 12, 36)),
    esc_attr($dl_px_value($typography['text_size_mobile'] ?? null, 17, 12, 30)),
    esc_attr($dl_font_value($typography['menu_font'] ?? 'inherit')),
    esc_attr($dl_px_value($typography['menu_size'] ?? null, 14, 10, 28)),
    esc_attr($dl_font_value($typography['button_font'] ?? 'inherit')),
    esc_attr($dl_px_value($typography['button_size'] ?? null, 14, 10, 28)),
    esc_attr($dl_font_value($typography['featured_font'] ?? 'inherit')),
    esc_attr($dl_px_value($typography['featured_title_size'] ?? null, 19, 12, 40))
);
?>

<section class="dl-video-hero" style="<?php echo esc_attr($hero_style); ?>">

    <?php if ($video_url): ?>
        <video class="dl-video-hero__video" autoplay muted loop playsinline <?php if ($poster_url): ?>poster="<?php echo esc_url($poster_url); ?>"<?php endif; ?>>
            <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
        </video>
    <?php elseif ($poster_url): ?>
        <div class="dl-video-hero__poster" style="background-image:url('<?php echo esc_url($poster_url); ?>');"></div>
    <?php endif; ?>

    <div class="dl-video-hero__overlay"></div>

    <header class="dl-custom-header js-dl-custom-header">
        <div class="dl-custom-header__inner">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="dl-custom-header__logo">
                <?php if ($logo_url): ?>
                    <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                <?php else: ?>
                    <span><?php echo esc_html(get_bloginfo('name')); ?></span>
                <?php endif; ?>
            </a>

            <nav class="dl-custom-header__nav" aria-label="Menu principale">
                <?php foreach ($menu_items as $item):
                    $label = $item['label'] ?? '';
                    $url = $item['url'] ?? '';
                    if (!$label || !$url) {
                        continue;
                    }
                    ?>
                    <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>

    <div class="dl-video-hero__main">
        <?php if ($title): ?><h1><?php echo esc_html($title); ?></h1><?php endif; ?>
        <?php if ($subtitle): ?><h2><?php echo esc_html($subtitle); ?></h2><?php endif; ?>
        <?php if ($text): ?><p><?php echo esc_html($text); ?></p><?php endif; ?>

        <div class="dl-video-hero__buttons">
            <?php if ($primary_button_text && $primary_button_url): ?>
                <a href="<?php echo esc_url($primary_button_url); ?>" class="dl-hero-btn dl-hero-btn--primary"><?php echo esc_html($primary_button_text); ?></a>
            <?php endif; ?>
            <?php if ($secondary_button_text && $secondary_button_url): ?>
                <a href="<?php echo esc_url($secondary_button_url); ?>" class="dl-hero-btn dl-hero-btn--secondary"><?php echo esc_html($secondary_button_text); ?></a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($featured_title): ?>
        <a href="<?php echo esc_url($featured_url); ?>" class="dl-hero-card">
            <?php if ($featured_label): ?><span class="dl-hero-card__label"><?php echo esc_html($featured_label); ?></span><?php endif; ?>
            <strong><?php echo esc_html($featured_title); ?></strong>
            <?php if ($featured_text): ?><small><?php echo esc_html($featured_text); ?></small><?php endif; ?>
        </a>
    <?php endif; ?>

    <a href="<?php echo esc_url($scroll_target); ?>" class="dl-scroll-down" aria-label="Scorri">↓</a>

</section>
