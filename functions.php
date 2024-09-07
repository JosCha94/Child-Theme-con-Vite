<?php
function my_child_theme_enqueue_assets()
{
  // Encolar el estilo principal desde la carpeta src/css
  wp_enqueue_style('child-theme-style', get_stylesheet_directory_uri() . '/dist/css/main-style.css', [], wp_get_theme()->get('Version'));

  // Encolar el script principal desde la carpeta src/js
  wp_enqueue_script('child-theme-script', get_stylesheet_directory_uri() . '/dist/js/main-script.js', [], wp_get_theme()->get('Version'), true);
}
add_action('wp_enqueue_scripts', 'my_child_theme_enqueue_assets');

?>