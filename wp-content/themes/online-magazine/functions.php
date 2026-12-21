<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup.
 */
function online_magazine_setup(): void
{
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');

    add_editor_style('assets/css/main.css');

    register_nav_menus([
        'primary' => __('Primary Menu', 'online-magazine'),
    ]);
}

add_action('after_setup_theme', 'online_magazine_setup');

/**
 * Enqueue theme assets.
 */
function online_magazine_enqueue_assets(): void
{
    $theme_version = wp_get_theme()->get('Version');

    wp_enqueue_style(
        'online-magazine-main',
        get_theme_file_uri('assets/css/main.css'),
        [],
        $theme_version
    );

    wp_enqueue_script(
        'online-magazine-main',
        get_theme_file_uri('assets/js/main.js'),
        [],
        $theme_version,
        true
    );
}

add_action('wp_enqueue_scripts', 'online_magazine_enqueue_assets');
