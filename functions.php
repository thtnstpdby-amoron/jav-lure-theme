<?php

// 1. Inject CSS into the Visual Editor (Backend)
function jav_lures_editor_setup() {
    add_theme_support( 'editor-styles' );
    add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'jav_lures_editor_setup' );

// 2. Inject CSS into the Live Website (Frontend)
function jav_lures_frontend_styles() {

    wp_enqueue_style( 'jav-lures-main', '/wp-content/themes/jav-lures/style.css', array(), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'jav_lures_frontend_styles' );