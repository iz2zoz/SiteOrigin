<?php
/**
 * Widget Name: DL - Video Hero
 * Description: Hero fullscreen con video, header fisso, overlay, testi, bottoni e box evidenza.
 * Author: don Luca Fossati
 */

if (!defined('ABSPATH')) {
    exit;
}

class DL_Video_Hero_Widget extends SiteOrigin_Widget {

    public function __construct() {
        parent::__construct(
            'dl-video-hero',
            __('DL - Video Hero', 'donluca-siteorigin-widgets'),
            [
                'description' => __('Hero fullscreen con video, header fisso, overlay, testi, bottoni e box evidenza.', 'donluca-siteorigin-widgets'),
            ],
            [],
            [
                'media_section' => [
                    'type' => 'section',
                    'label' => __('Media', 'donluca-siteorigin-widgets'),
                    'hide' => false,
                    'fields' => [
                        'logo' => [
                            'type' => 'media',
                            'label' => __('Logo header', 'donluca-siteorigin-widgets'),
                            'library' => 'image',
                            'fallback' => true,
                        ],
                        'video' => [
                            'type' => 'media',
                            'label' => __('Video MP4 di sfondo', 'donluca-siteorigin-widgets'),
                            'library' => 'video',
                            'fallback' => true,
                        ],
                        'poster' => [
                            'type' => 'media',
                            'label' => __('Immagine fallback/poster', 'donluca-siteorigin-widgets'),
                            'library' => 'image',
                            'fallback' => true,
                        ],
                    ],
                ],
                'content_section' => [
                    'type' => 'section',
                    'label' => __('Contenuto principale', 'donluca-siteorigin-widgets'),
                    'hide' => false,
                    'fields' => [
                        'title' => [
                            'type' => 'text',
                            'label' => __('Titolo principale', 'donluca-siteorigin-widgets'),
                            'default' => 'don Luca Fossati',
                        ],
                        'subtitle' => [
                            'type' => 'text',
                            'label' => __('Sottotitolo', 'donluca-siteorigin-widgets'),
                            'default' => 'Comunicazione, radio, video e pastorale digitale',
                        ],
                        'text' => [
                            'type' => 'textarea',
                            'label' => __('Testo descrittivo', 'donluca-siteorigin-widgets'),
                            'default' => 'Mi occupo di comunicazione, formazione, produzione video, web, tecnologia e cultura digitale.',
                        ],
                    ],
                ],
                'buttons_section' => [
                    'type' => 'section',
                    'label' => __('Bottoni', 'donluca-siteorigin-widgets'),
                    'hide' => true,
                    'fields' => [
                        'primary_button_text' => [
                            'type' => 'text',
                            'label' => __('Testo bottone primario', 'donluca-siteorigin-widgets'),
                            'default' => 'Scopri cosa faccio',
                        ],
                        'primary_button_url' => [
                            'type' => 'link',
                            'label' => __('Link bottone primario', 'donluca-siteorigin-widgets'),
                            'default' => '#cosa-faccio',
                        ],
                        'secondary_button_text' => [
                            'type' => 'text',
                            'label' => __('Testo bottone secondario', 'donluca-siteorigin-widgets'),
                            'default' => 'YouTube',
                        ],
                        'secondary_button_url' => [
                            'type' => 'link',
                            'label' => __('Link bottone secondario', 'donluca-siteorigin-widgets'),
                            'default' => 'https://www.youtube.com/@donlucafox',
                        ],
                    ],
                ],
                'menu_section' => [
                    'type' => 'section',
                    'label' => __('Menu header', 'donluca-siteorigin-widgets'),
                    'hide' => true,
                    'fields' => [
                        'menu_items' => [
                            'type' => 'repeater',
                            'label' => __('Voci menu', 'donluca-siteorigin-widgets'),
                            'item_name' => __('Voce menu', 'donluca-siteorigin-widgets'),
                            'fields' => [
                                'label' => [
                                    'type' => 'text',
                                    'label' => __('Etichetta', 'donluca-siteorigin-widgets'),
                                ],
                                'url' => [
                                    'type' => 'link',
                                    'label' => __('Link', 'donluca-siteorigin-widgets'),
                                ],
                            ],
                        ],
                    ],
                ],
                'featured_section' => [
                    'type' => 'section',
                    'label' => __('Box evidenza', 'donluca-siteorigin-widgets'),
                    'hide' => true,
                    'fields' => [
                        'featured_label' => [
                            'type' => 'text',
                            'label' => __('Label box evidenza', 'donluca-siteorigin-widgets'),
                            'default' => 'In evidenza',
                        ],
                        'featured_title' => [
                            'type' => 'text',
                            'label' => __('Titolo box evidenza', 'donluca-siteorigin-widgets'),
                            'default' => 'Guarda gli ultimi lavori',
                        ],
                        'featured_text' => [
                            'type' => 'text',
                            'label' => __('Testo box evidenza', 'donluca-siteorigin-widgets'),
                            'default' => 'Video, progetti, radio e comunicazione',
                        ],
                        'featured_url' => [
                            'type' => 'link',
                            'label' => __('Link box evidenza', 'donluca-siteorigin-widgets'),
                            'default' => '#lavori',
                        ],
                    ],
                ],
                'style_section' => [
                    'type' => 'section',
                    'label' => __('Stile', 'donluca-siteorigin-widgets'),
                    'hide' => true,
                    'fields' => [
                        'overlay_opacity' => [
                            'type' => 'slider',
                            'label' => __('Intensità overlay', 'donluca-siteorigin-widgets'),
                            'default' => 55,
                            'min' => 0,
                            'max' => 90,
                            'integer' => true,
                        ],
                        'primary_color' => [
                            'type' => 'color',
                            'label' => __('Colore bottone primario/accent', 'donluca-siteorigin-widgets'),
                            'default' => '#c8202f',
                        ],
                        'scroll_target' => [
                            'type' => 'text',
                            'label' => __('Target freccia scroll', 'donluca-siteorigin-widgets'),
                            'default' => '#cosa-faccio',
                        ],
                    ],
                ],
                'typography_section' => [
                    'type' => 'section',
                    'label' => __('Tipografia', 'donluca-siteorigin-widgets'),
                    'hide' => true,
                    'fields' => [
                        'content_font' => [
                            'type' => 'select',
                            'label' => __('Font contenuti hero', 'donluca-siteorigin-widgets'),
                            'default' => 'inherit',
                            'options' => [
                                'inherit' => __('Eredita dal tema', 'donluca-siteorigin-widgets'),
                                'system' => __('Sistema / sans-serif', 'donluca-siteorigin-widgets'),
                                'arial' => __('Arial', 'donluca-siteorigin-widgets'),
                                'helvetica' => __('Helvetica', 'donluca-siteorigin-widgets'),
                                'georgia' => __('Georgia', 'donluca-siteorigin-widgets'),
                                'times' => __('Times New Roman', 'donluca-siteorigin-widgets'),
                                'montserrat' => __('Montserrat', 'donluca-siteorigin-widgets'),
                                'opensans' => __('Open Sans', 'donluca-siteorigin-widgets'),
                                'roboto' => __('Roboto', 'donluca-siteorigin-widgets'),
                                'lato' => __('Lato', 'donluca-siteorigin-widgets'),
                                'poppins' => __('Poppins', 'donluca-siteorigin-widgets'),
                                'merriweather' => __('Merriweather', 'donluca-siteorigin-widgets'),
                                'playfair' => __('Playfair Display', 'donluca-siteorigin-widgets'),
                            ],
                        ],
                        'title_size' => [
                            'type' => 'slider',
                            'label' => __('Dimensione titolo desktop px', 'donluca-siteorigin-widgets'),
                            'default' => 70,
                            'min' => 28,
                            'max' => 120,
                            'integer' => true,
                        ],
                        'title_size_mobile' => [
                            'type' => 'slider',
                            'label' => __('Dimensione titolo mobile px', 'donluca-siteorigin-widgets'),
                            'default' => 46,
                            'min' => 24,
                            'max' => 80,
                            'integer' => true,
                        ],
                        'subtitle_size' => [
                            'type' => 'slider',
                            'label' => __('Dimensione sottotitolo desktop px', 'donluca-siteorigin-widgets'),
                            'default' => 34,
                            'min' => 18,
                            'max' => 80,
                            'integer' => true,
                        ],
                        'subtitle_size_mobile' => [
                            'type' => 'slider',
                            'label' => __('Dimensione sottotitolo mobile px', 'donluca-siteorigin-widgets'),
                            'default' => 26,
                            'min' => 16,
                            'max' => 56,
                            'integer' => true,
                        ],
                        'text_size' => [
                            'type' => 'slider',
                            'label' => __('Dimensione testo desktop px', 'donluca-siteorigin-widgets'),
                            'default' => 19,
                            'min' => 12,
                            'max' => 36,
                            'integer' => true,
                        ],
                        'text_size_mobile' => [
                            'type' => 'slider',
                            'label' => __('Dimensione testo mobile px', 'donluca-siteorigin-widgets'),
                            'default' => 17,
                            'min' => 12,
                            'max' => 30,
                            'integer' => true,
                        ],
                        'menu_font' => [
                            'type' => 'select',
                            'label' => __('Font menu/header', 'donluca-siteorigin-widgets'),
                            'default' => 'inherit',
                            'options' => [
                                'inherit' => __('Eredita dal tema', 'donluca-siteorigin-widgets'),
                                'system' => __('Sistema / sans-serif', 'donluca-siteorigin-widgets'),
                                'arial' => __('Arial', 'donluca-siteorigin-widgets'),
                                'helvetica' => __('Helvetica', 'donluca-siteorigin-widgets'),
                                'georgia' => __('Georgia', 'donluca-siteorigin-widgets'),
                                'times' => __('Times New Roman', 'donluca-siteorigin-widgets'),
                                'montserrat' => __('Montserrat', 'donluca-siteorigin-widgets'),
                                'opensans' => __('Open Sans', 'donluca-siteorigin-widgets'),
                                'roboto' => __('Roboto', 'donluca-siteorigin-widgets'),
                                'lato' => __('Lato', 'donluca-siteorigin-widgets'),
                                'poppins' => __('Poppins', 'donluca-siteorigin-widgets'),
                                'merriweather' => __('Merriweather', 'donluca-siteorigin-widgets'),
                                'playfair' => __('Playfair Display', 'donluca-siteorigin-widgets'),
                            ],
                        ],
                        'menu_size' => [
                            'type' => 'slider',
                            'label' => __('Dimensione menu px', 'donluca-siteorigin-widgets'),
                            'default' => 14,
                            'min' => 10,
                            'max' => 28,
                            'integer' => true,
                        ],
                        'button_font' => [
                            'type' => 'select',
                            'label' => __('Font bottoni', 'donluca-siteorigin-widgets'),
                            'default' => 'inherit',
                            'options' => [
                                'inherit' => __('Eredita dal tema', 'donluca-siteorigin-widgets'),
                                'system' => __('Sistema / sans-serif', 'donluca-siteorigin-widgets'),
                                'arial' => __('Arial', 'donluca-siteorigin-widgets'),
                                'helvetica' => __('Helvetica', 'donluca-siteorigin-widgets'),
                                'georgia' => __('Georgia', 'donluca-siteorigin-widgets'),
                                'times' => __('Times New Roman', 'donluca-siteorigin-widgets'),
                                'montserrat' => __('Montserrat', 'donluca-siteorigin-widgets'),
                                'opensans' => __('Open Sans', 'donluca-siteorigin-widgets'),
                                'roboto' => __('Roboto', 'donluca-siteorigin-widgets'),
                                'lato' => __('Lato', 'donluca-siteorigin-widgets'),
                                'poppins' => __('Poppins', 'donluca-siteorigin-widgets'),
                                'merriweather' => __('Merriweather', 'donluca-siteorigin-widgets'),
                                'playfair' => __('Playfair Display', 'donluca-siteorigin-widgets'),
                            ],
                        ],
                        'button_size' => [
                            'type' => 'slider',
                            'label' => __('Dimensione bottoni px', 'donluca-siteorigin-widgets'),
                            'default' => 14,
                            'min' => 10,
                            'max' => 28,
                            'integer' => true,
                        ],
                        'featured_font' => [
                            'type' => 'select',
                            'label' => __('Font box evidenza', 'donluca-siteorigin-widgets'),
                            'default' => 'inherit',
                            'options' => [
                                'inherit' => __('Eredita dal tema', 'donluca-siteorigin-widgets'),
                                'system' => __('Sistema / sans-serif', 'donluca-siteorigin-widgets'),
                                'arial' => __('Arial', 'donluca-siteorigin-widgets'),
                                'helvetica' => __('Helvetica', 'donluca-siteorigin-widgets'),
                                'georgia' => __('Georgia', 'donluca-siteorigin-widgets'),
                                'times' => __('Times New Roman', 'donluca-siteorigin-widgets'),
                                'montserrat' => __('Montserrat', 'donluca-siteorigin-widgets'),
                                'opensans' => __('Open Sans', 'donluca-siteorigin-widgets'),
                                'roboto' => __('Roboto', 'donluca-siteorigin-widgets'),
                                'lato' => __('Lato', 'donluca-siteorigin-widgets'),
                                'poppins' => __('Poppins', 'donluca-siteorigin-widgets'),
                                'merriweather' => __('Merriweather', 'donluca-siteorigin-widgets'),
                                'playfair' => __('Playfair Display', 'donluca-siteorigin-widgets'),
                            ],
                        ],
                        'featured_title_size' => [
                            'type' => 'slider',
                            'label' => __('Dimensione titolo box px', 'donluca-siteorigin-widgets'),
                            'default' => 19,
                            'min' => 12,
                            'max' => 40,
                            'integer' => true,
                        ],
                    ],
                ],
            ],
            plugin_dir_path(__FILE__)
        );
    }

    public function get_template_name($instance) {
        return 'default';
    }

    public function get_style_name($instance) {
        return 'style';
    }

    public function initialize() {
        $this->register_frontend_scripts([
            [
                'dl-video-hero-script',
                plugin_dir_url(__FILE__) . 'js/script.js',
                [],
                DL_SOW_VERSION,
                true,
            ],
        ]);
    }
}

siteorigin_widget_register('dl-video-hero', __FILE__, 'DL_Video_Hero_Widget');
