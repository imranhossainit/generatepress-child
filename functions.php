<?php
/**
 * GeneratePress Child Theme functions
 * Keep your custom PHP here; safe from parent theme updates.
 */

// Enqueue parent and child styles
add_action('wp_enqueue_scripts', function() {
    $parent_handle = 'generatepress';
    wp_enqueue_style($parent_handle, get_template_directory_uri() . '/style.css', [], wp_get_theme('generatepress')->get('Version'));
    wp_enqueue_style('generatepress-child', get_stylesheet_uri(), [$parent_handle], wp_get_theme()->get('Version'));
    wp_enqueue_script('gp-child-scripts', get_stylesheet_directory_uri() . '/js/scripts.js', ['jquery'], wp_get_theme()->get('Version'), true);
});

