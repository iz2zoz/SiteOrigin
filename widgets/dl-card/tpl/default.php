<?php
if (!defined('ABSPATH')) {
    exit;
}

$image_url = !empty($instance['image']) ? wp_get_attachment_image_url($instance['image'], 'large') : '';
$image_alt = '';
if (!empty($instance['image'])) {
    $image_alt = get_post_meta($instance['image'], '_wp_attachment_image_alt', true);
}

$label = $instance['label'] ?? '';
$title = $instance['title'] ?? '';
$text = $instance['text'] ?? '';
$url = $instance['url'] ?? '';
$button_text = $instance['button_text'] ?? '';
$style = !empty($instance['style']) ? sanitize_html_class($instance['style']) : 'classic';
$accent_color = !empty($instance['accent_color']) ? $instance['accent_color'] : '#c8202f';
$open_new_tab = !empty($instance['open_new_tab']);
$show_button = !isset($instance['show_button']) || !empty($instance['show_button']);
$typography = !empty($instance['typography_section']) ? $instance['typography_section'] : [];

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


$target = $open_new_tab ? ' target="_blank" rel="noopener noreferrer"' : '';
$card_style = sprintf(
    '--dl-card-accent: %s; --dl-card-title-font: %s; --dl-card-title-size: %s; --dl-card-title-size-mobile: %s; --dl-card-text-font: %s; --dl-card-text-size: %s; --dl-card-label-font: %s; --dl-card-label-size: %s; --dl-card-button-font: %s; --dl-card-button-size: %s;',
    esc_attr($accent_color),
    esc_attr($dl_font_value($typography['title_font'] ?? 'inherit')),
    esc_attr($dl_px_value($typography['title_size'] ?? null, 20, 12, 54)),
    esc_attr($dl_px_value($typography['title_size_mobile'] ?? null, 18, 12, 42)),
    esc_attr($dl_font_value($typography['text_font'] ?? 'inherit')),
    esc_attr($dl_px_value($typography['text_size'] ?? null, 16, 10, 32)),
    esc_attr($dl_font_value($typography['label_font'] ?? 'inherit')),
    esc_attr($dl_px_value($typography['label_size'] ?? null, 12, 8, 24)),
    esc_attr($dl_font_value($typography['button_font'] ?? 'inherit')),
    esc_attr($dl_px_value($typography['button_size'] ?? null, 14, 10, 26))
);
$classes = 'dl-card dl-card--' . $style;
?>

<article class="<?php echo esc_attr($classes); ?>" style="<?php echo esc_attr($card_style); ?>">
    <?php if ($url): ?><a class="dl-card__full-link" href="<?php echo esc_url($url); ?>"<?php echo $target; ?> aria-label="<?php echo esc_attr($title ?: $button_text ?: 'Apri'); ?>"></a><?php endif; ?>

    <?php if ($image_url): ?>
        <div class="dl-card__image-wrap">
            <img class="dl-card__image" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt ?: $title); ?>">
            <?php if ($style === 'overlay'): ?>
                <div class="dl-card__overlay-content">
                    <?php if ($label): ?><span class="dl-card__label"><?php echo esc_html($label); ?></span><?php endif; ?>
                    <?php if ($title): ?><h3><?php echo esc_html($title); ?></h3><?php endif; ?>
                    <?php if ($text): ?><p><?php echo esc_html($text); ?></p><?php endif; ?>
                    <?php if ($show_button && $button_text): ?><span class="dl-card__button"><?php echo esc_html($button_text); ?></span><?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($style !== 'overlay'): ?>
        <?php if ($style === 'gradient-divider'): ?><div class="dl-card__gradient-divider"></div><?php endif; ?>
        <div class="dl-card__content">
            <?php if ($label): ?><span class="dl-card__label"><?php echo esc_html($label); ?></span><?php endif; ?>
            <?php if ($title): ?><h3><?php echo esc_html($title); ?></h3><?php endif; ?>
            <?php if ($text): ?><p><?php echo esc_html($text); ?></p><?php endif; ?>
            <?php if ($show_button && $button_text): ?><span class="dl-card__button"><?php echo esc_html($button_text); ?></span><?php endif; ?>
        </div>
    <?php endif; ?>
</article>
