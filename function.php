<?php

function theme_assets() {

wp_enqueue_style(
'main-style',
get_stylesheet_directory_uri() . '/css/style.css',
[],
'1.0'
);

wp_enqueue_script(
'main-js',
get_stylesheet_directory_uri() . '/js/main.js',
[],
'1.0',
true
);

}

add_action('wp_enqueue_scripts','theme_assets');


function register_menus(){

register_nav_menus([
'primary' => 'Menu principal'
]);

}

add_action('after_setup_theme','register_menus');