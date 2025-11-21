<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['theme_colors'] = [
    'primary' => '#DC4405', // Naranja oscuro
    'secondary' => '#ffffff', // Blanco
    'gray' => '#aaa',
    'soft_white' => '#f0f5f9',
    'border' => '#d8d6de'
];

$config['theme_options'] = [
    'primary_color' => [
        'label' => 'Color Principal',
        'default' => '#DC4405',
        'description' => 'Color principal del tema'
    ],
    'secondary_color' => [
        'label' => 'Color Secundario',
        'default' => '#ffffff',
        'description' => 'Color secundario del tema'
    ],
    'gray_color' => [
        'label' => 'Color Gris',
        'default' => '#aaa',
        'description' => 'Color gris para elementos secundarios'
    ],
    'soft_white_color' => [
        'label' => 'Color Blanco Suave',
        'default' => '#f0f5f9',
        'description' => 'Color blanco suave para fondos'
    ],
    'border_color' => [
        'label' => 'Color de Bordes',
        'default' => '#d8d6de',
        'description' => 'Color para bordes y separadores'
    ]
];
