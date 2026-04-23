<?php
/**
 * Server-side render for cdb/featured-list
 *
 * IMPORTANT:
 * When using block.json "render": "file:./render.php", WordPress captures OUTPUT.
 * So this file must ECHO markup (not return).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$slug  = isset($attributes['categorySlug']) ? sanitize_title($attributes['categorySlug']) : '';
$count = isset($attributes['count']) ? max(1, (int)$attributes['count']) : 3;
$empty = isset($attributes['emptyText']) ? wp_kses_post($attributes['emptyText']) : 'Sem dados.';

if ( empty($slug) ) {
  echo '<div class="cdb-empty">'. $empty .'</div>';
  return;
}

$q = new WP_Query(array(
  'post_type' => 'post',
  'posts_per_page' => $count,
  'ignore_sticky_posts' => true,
  'tax_query' => array(
    array(
      'taxonomy' => 'category',
      'field'    => 'slug',
      'terms'    => array($slug),
    ),
  ),
));

if ( ! $q->have_posts() ) {
  echo '<div class="cdb-empty">'. $empty .'</div>';
  return;
}

echo '<ul class="cdb-featured-ul">';
while ( $q->have_posts() ) { $q->the_post();
  echo '<li class="cdb-featured-li"><a href="'. esc_url(get_permalink()) .'">'. esc_html(get_the_title()) .'</a></li>';
}
wp_reset_postdata();
echo '</ul>';
