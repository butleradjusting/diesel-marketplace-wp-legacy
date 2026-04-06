<?php
/**
 * Homepage Raw HTML Output
 * Migrated from WPCode Snippet #1138
 * Serves homepage directly from Elementor HTML widget data
 */
if (!defined('ABSPATH')) exit;

// Bypass Elementor rendering for homepage - serve raw HTML from _elementor_data
add_action('template_redirect', function() {
  if (!is_page(29)) return;

  $elementor_data = get_post_meta(29, '_elementor_data', true);
  if (!$elementor_data) return;

  $data = json_decode($elementor_data, true);
  if (!isset($data[0]['elements'][0]['settings']['html'])) return;

  $html = $data[0]['elements'][0]['settings']['html'];

  echo '<!DOCTYPE html>';
  echo '<html ' . get_language_attributes() . '>';
  echo '<head>';
  echo '<meta charset="' . get_bloginfo('charset') . '">';
  echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
  echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
  echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
  echo '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap" rel="stylesheet">';
  wp_head();
  echo '</head>';
  echo '<body class="' . implode(' ', get_body_class()) . '">';
  wp_body_open();
  echo $html;
  wp_footer();
  echo '</body>';
  echo '</html>';
  exit;
}, 5);

