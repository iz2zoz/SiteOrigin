<?php
/**
 * Widget Name: DL - Card
 * Description: Card personalizzata con immagine, label, titolo, testo, bottone e varianti grafiche.
 * Author: don Luca Fossati
 */

if (!defined('ABSPATH')) {
    exit;
}

class DL_Card_Widget extends SiteOrigin_Widget {

    public function __construct() {
        parent::__construct(
            'dl-card',
            __('DL - Card', 'donluca-siteorigin-widgets'),
            [
                'description' => __('Card personalizzata con immagine, label, titolo, testo, bottone e varianti grafiche.', 'donluca-siteorigin-widgets'),
            ],
            [],
            [
                'image' => [
                    'type' => 'media',
                    'label' => __('Immagine', 'donluca-siteorigin-widgets'),
                    'library' => 'image',
                    'fallback' => true,
                ],
                'label' => [
                    'type' => 'text',
                    'label' => __('Etichetta / categoria', 'donluca-siteorigin-widgets'),
                    'default' => 'In evidenza',
                ],
                'title' => [
                    'type' => 'text',
                    'label' => __('Titolo', 'donluca-siteorigin-widgets'),
                    'default' => 'Titolo della card',
                ],
                'text' => [
                    'type' => 'textarea',
                    'label' => __('Testo descrittivo', 'donluca-siteorigin-widgets'),
                    'default' => 'Breve descrizione del progetto, evento o contenuto collegato.',
                ],
                'url' => [
                    'type' => 'link',
                    'label' => __('Link', 'donluca-siteorigin-widgets'),
                    'default' => '#',
                ],
                'button_text' => [
                    'type' => 'text',
                    'label' => __('Testo bottone', 'donluca-siteorigin-widgets'),
                    'default' => 'Scopri di più',
                ],
                'style' => [
                    'type' => 'select',
                    'label' => __('Stile card', 'donluca-siteorigin-widgets'),
                    'default' => 'classic',
                    'options' => [
                        'classic' => __('Classica', 'donluca-siteorigin-widgets'),
                        'gradient-divider' => __('Con riga sfumata', 'donluca-siteorigin-widgets'),
                        'overlay' => __('Overlay su immagine', 'donluca-siteorigin-widgets'),
                        'minimal' => __('Minimal', 'donluca-siteorigin-widgets'),
                    ],
                ],
                'accent_color' => [
                    'type' => 'color',
                    'label' => __('Colore accent', 'donluca-siteorigin-widgets'),
                    'default' => '#c8202f',
                ],
                'open_new_tab' => [
                    'type' => 'checkbox',
                    'label' => __('Apri link in nuova scheda', 'donluca-siteorigin-widgets'),
                    'default' => false,
                ],
                'show_button' => [
                    'type' => 'checkbox',
                    'label' => __('Mostra bottone', 'donluca-siteorigin-widgets'),
                    'default' => true,
                ],
                'typography_section' => [
                    'type' => 'section',
                    'label' => __('Tipografia', 'donluca-siteorigin-widgets'),
                    'hide' => true,
                    'fields' => [
                        'title_font' => [
                            'type' => 'select',
                            'label' => __('Font titolo', 'donluca-siteorigin-widgets'),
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
                            'default' => 20,
                            'min' => 12,
                            'max' => 54,
                            'integer' => true,
                        ],
                        'title_size_mobile' => [
                            'type' => 'slider',
                            'label' => __('Dimensione titolo mobile px', 'donluca-siteorigin-widgets'),
                            'default' => 18,
                            'min' => 12,
                            'max' => 42,
                            'integer' => true,
                        ],
                        'text_font' => [
                            'type' => 'select',
                            'label' => __('Font testo descrittivo', 'donluca-siteorigin-widgets'),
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
                        'text_size' => [
                            'type' => 'slider',
                            'label' => __('Dimensione testo px', 'donluca-siteorigin-widgets'),
                            'default' => 16,
                            'min' => 10,
                            'max' => 32,
                            'integer' => true,
                        ],
                        'label_font' => [
                            'type' => 'select',
                            'label' => __('Font etichetta', 'donluca-siteorigin-widgets'),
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
                        'label_size' => [
                            'type' => 'slider',
                            'label' => __('Dimensione etichetta px', 'donluca-siteorigin-widgets'),
                            'default' => 12,
                            'min' => 8,
                            'max' => 24,
                            'integer' => true,
                        ],
                        'button_font' => [
                            'type' => 'select',
                            'label' => __('Font bottone', 'donluca-siteorigin-widgets'),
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
                            'label' => __('Dimensione bottone px', 'donluca-siteorigin-widgets'),
                            'default' => 14,
                            'min' => 10,
                            'max' => 26,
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
}

siteorigin_widget_register('dl-card', __FILE__, 'DL_Card_Widget');
