<?php

// Edit excerpt length
function aprodigy_custom_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'aprodigy_custom_excerpt_length');

// Add featured image support
function aprodigy_featured_image() {
  add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'aprodigy_featured_image');

function aprodigy_theme_enqueue_scripts() {
  $assets_version = '1.0';

  // Enqueue Styles
  wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
  wp_enqueue_style('style-css', get_template_directory_uri() . '/style.min.css', [], $assets_version);

  // Enqueue Scripts
  wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], null, true);
  wp_enqueue_script('gsap-js', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js', [], null, true);
  wp_enqueue_script('gsapst-js', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js', ['gsap-js'], null, true);
  wp_enqueue_script('gsapss-js', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollSmoother.min.js', ['gsap-js'], null, true);
  wp_enqueue_script('script-js', get_template_directory_uri() . '/script.js', ['swiper-js', 'gsap-js', 'gsapst-js', 'gsapss-js'], $assets_version, true);
}
add_action('wp_enqueue_scripts', 'aprodigy_theme_enqueue_scripts');

function aprodigy_add_defer_attribute($tag, $handle) {
  // List of handles for scripts you want to add 'defer' to
  $scripts_to_defer = ['swiper-js', 'gsap-js', 'gsapst-js', 'gsapss-js', 'accordion-js', 'script-js'];

  // Check if the current script is in the list, and if so, add defer
  if (in_array($handle, $scripts_to_defer)) {
    return str_replace('<script ', '<script defer ', $tag);
  }

  return $tag;
}
add_filter('script_loader_tag', 'aprodigy_add_defer_attribute', 10, 2);