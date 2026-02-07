<?php

// Edit excerpt length
function aprodigy_custom_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'aprodigy_custom_excerpt_length');

// Add featured image support
function aprodigy_featured_image() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'aprodigy_featured_image');

function aprodigy_theme_enqueue_scripts() {
  $assets_version = '1.4';
  $t = get_template_directory_uri();

  // Enqueue Styles
  // wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
  wp_register_style('theme-fonts', false);
  wp_enqueue_style('theme-fonts');
  $font_base = $t . '/webfonts/primary/';
  $font_files = [
    ['file' => 'built titling el.otf', 'weight' => 200, 'style' => 'normal'],
    ['file' => 'built titling el it.otf', 'weight' => 200, 'style' => 'italic'],
    ['file' => 'built titling lt.otf', 'weight' => 300, 'style' => 'normal'],
    ['file' => 'built titling lt it.otf', 'weight' => 300, 'style' => 'italic'],
    ['file' => 'built titling rg.otf', 'weight' => 400, 'style' => 'normal'],
    ['file' => 'built titling rg it.otf', 'weight' => 400, 'style' => 'italic'],
    ['file' => 'built titling sb.otf', 'weight' => 600, 'style' => 'normal'],
    ['file' => 'built titling sb it.otf', 'weight' => 600, 'style' => 'italic'],
    ['file' => 'built titling bd.otf', 'weight' => 700, 'style' => 'normal'],
    ['file' => 'built titling bd it.otf', 'weight' => 700, 'style' => 'italic'],
  ];
  $font_css = '';
  foreach ($font_files as $font) {
    $encoded_file = rawurlencode($font['file']);
    $font_css .= "@font-face{font-family:'Built Titling';src:url('{$font_base}{$encoded_file}') format('opentype');font-weight:{$font['weight']};font-style:{$font['style']};font-display:swap;}";
  }
  $secondary_base = $t . '/webfonts/secondary/';
  $secondary_files = [
    ['file' => 'Nacelle-Thin.otf', 'weight' => 100, 'style' => 'normal'],
    ['file' => 'Nacelle-ThinItalic.otf', 'weight' => 100, 'style' => 'italic'],
    ['file' => 'Nacelle-UltraLight.otf', 'weight' => 200, 'style' => 'normal'],
    ['file' => 'Nacelle-UltraLightItalic.otf', 'weight' => 200, 'style' => 'italic'],
    ['file' => 'Nacelle-Light.otf', 'weight' => 300, 'style' => 'normal'],
    ['file' => 'Nacelle-LightItalic.otf', 'weight' => 300, 'style' => 'italic'],
    ['file' => 'Nacelle-Regular.otf', 'weight' => 400, 'style' => 'normal'],
    ['file' => 'Nacelle-Italic.otf', 'weight' => 400, 'style' => 'italic'],
    ['file' => 'Nacelle-SemiBold.otf', 'weight' => 600, 'style' => 'normal'],
    ['file' => 'Nacelle-SemiBoldItalic.otf', 'weight' => 600, 'style' => 'italic'],
    ['file' => 'Nacelle-Bold.otf', 'weight' => 700, 'style' => 'normal'],
    ['file' => 'Nacelle-BoldItalic.otf', 'weight' => 700, 'style' => 'italic'],
    ['file' => 'Nacelle-Heavy.otf', 'weight' => 800, 'style' => 'normal'],
    ['file' => 'Nacelle-HeavyItalic.otf', 'weight' => 800, 'style' => 'italic'],
    ['file' => 'Nacelle-Black.otf', 'weight' => 900, 'style' => 'normal'],
    ['file' => 'Nacelle-BlackItalic.otf', 'weight' => 900, 'style' => 'italic'],
  ];
  foreach ($secondary_files as $font) {
    $encoded_file = rawurlencode($font['file']);
    $font_css .= "@font-face{font-family:'Nacelle';src:url('{$secondary_base}{$encoded_file}') format('opentype');font-weight:{$font['weight']};font-style:{$font['style']};font-display:swap;}";
  }
  $font_css .= ":root{--primary-font:'Built Titling','Helvetica Neue',Arial,sans-serif;--secondary-font:'Nacelle','Helvetica Neue',Arial,sans-serif;}";
  $font_css .= "h1,h2,h3,h4,h5,h6{font-family:var(--primary-font) !important;}";
  $font_css .= "body,p,a,li,button,input,select,textarea,label,span{font-family:var(--secondary-font) !important;}";
  wp_add_inline_style('theme-fonts', $font_css);
  wp_enqueue_style('theme-style', $t . '/css/style.css', [], $assets_version);

  // Enqueue Styles — /css/
  wp_enqueue_style('font-icons-css', $t . '/css/font-icons.css', [], $assets_version);
  wp_enqueue_style('plugins-css', $t . '/css/plugins.css', [], $assets_version);
  wp_enqueue_style('app-style-css', $t . '/css/style.css', ['plugins-css', 'theme-fonts'], $assets_version);
  wp_enqueue_style('custom-css', $t . '/css/custom.css', ['app-style-css'], $assets_version);
  wp_enqueue_style('responsive-css', $t . '/css/responsive.css', ['app-style-css'], $assets_version);

  // Enqueue Scripts
  wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], null, true);
  wp_enqueue_script('gsap-js', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js', [], null, true);
  wp_enqueue_script('gsapst-js', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js', ['gsap-js'], null, true);
  wp_enqueue_script('gsapss-js', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollSmoother.min.js', ['gsap-js'], null, true);
  wp_enqueue_script('script-js', $t . '/script.js', ['swiper-js', 'gsap-js', 'gsapst-js', 'gsapss-js'], $assets_version, true);
  wp_enqueue_script('script-js', $t . '/script.js', ['swiper-js', 'gsap-js', 'gsapst-js', 'gsapss-js'], $assets_version, true);
  // SASS: /sass/style.scss compiles to /css/style.css (enqueued as 'app-style-css' above).
  // Rebuild: npx sass app/sass/style.scss app/css/style.css

  // Enqueue Scripts — /js/
  wp_enqueue_script('plugins-js', $t . '/js/plugins.js', ['jquery'], $assets_version, true);
  wp_enqueue_script('main-js', $t . '/js/main.js', ['jquery', 'plugins-js'], $assets_version, true);

  // Expose /img/, /media/, /css/, /js/, /webfonts/ for use in JS (e.g. themeAssets.img + 'banner/1.jpg')
  // Note: /sass/ is source-only; it compiles to /css/style.css
  wp_localize_script('main-js', 'themeAssets', [
    'img'      => $t . '/img/',
    'media'    => $t . '/media/',
    'css'      => $t . '/css/',
    'js'       => $t . '/js/',
    'sass'     => $t . '/sass/',
    'webfonts' => $t . '/webfonts/',
  ]);
}
add_action('wp_enqueue_scripts', 'aprodigy_theme_enqueue_scripts');

function aprodigy_add_defer_attribute($tag, $handle) {
  // List of handles for scripts you want to add 'defer' to
  $scripts_to_defer = ['swiper-js', 'gsap-js', 'gsapst-js', 'gsapss-js', 'accordion-js', 'script-js', 'plugins-js', 'main-js'];

  // Check if the current script is in the list, and if so, add defer
  if (in_array($handle, $scripts_to_defer)) {
    return str_replace('<script ', '<script defer ', $tag);
  }

  return $tag;
}
add_filter('script_loader_tag', 'aprodigy_add_defer_attribute', 10, 2);