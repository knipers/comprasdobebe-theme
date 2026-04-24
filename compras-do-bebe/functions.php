<?php
/**
 * Compras do Bebê – theme functions
 */
add_filter('wp_is_application_passwords_available', '__return_true');
add_filter('wp_is_application_passwords_available_for_user', '__return_true');


if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style(
    'compras-do-bebe-main',
    get_theme_file_uri('assets/css/main.css'),
    array(),
    wp_get_theme()->get('Version')
  );
});

/**
 * Register a "Comparativos" custom post type (optional).
 * Note: best practice is a plugin, but this keeps the theme self-contained.
 */
add_action('init', function () {
  $labels = array(
    'name' => 'Comparativos',
    'singular_name' => 'Comparativo',
    'add_new_item' => 'Adicionar novo comparativo',
    'edit_item' => 'Editar comparativo',
    'new_item' => 'Novo comparativo',
    'view_item' => 'Ver comparativo',
    'search_items' => 'Buscar comparativos'
  );

  register_post_type('comparativo', array(
    'labels' => $labels,
    'public' => true,
    'show_in_rest' => true,
    'menu_icon' => 'dashicons-analytics',
    'supports' => array('title','editor','thumbnail','excerpt','revisions'),
    'has_archive' => true,
    'rewrite' => array('slug' => 'comparativos'),
  ));

  register_taxonomy('comparativo_categoria', array('comparativo'), array(
    'label' => 'Categorias de Comparativo',
    'public' => true,
    'show_in_rest' => true,
    'rewrite' => array('slug' => 'categoria-comparativo'),
  ));
});

/**
 * Create baseline categories on theme switch (optional).
 */
/**
 * Baseline categories / terms for the theme (optional).
 *
 * Use these to control which posts appear on the Home cards:
 * - home-sono, home-alimentacao, home-higiene-organizacao (assign 3 posts to each)
 * - comece-por-aqui (posts to show in "Comece por aqui")
 *
 * Comparativos "Decidir rápido" uses the taxonomy term:
 * - comparativo_categoria: decidir-rapido
 */
add_action('after_switch_theme', function () {

  // Ensure parent categories exist (these are used in the main menu).
  $parents = array(
    array('name' => 'Sono', 'slug' => 'sono'),
    array('name' => 'Alimentação', 'slug' => 'alimentacao'),
    array('name' => 'Higiene & Organização', 'slug' => 'higiene-organizacao'),
    array('name' => 'Guias de Compra', 'slug' => 'guias-de-compra'),
    array('name' => 'Guia', 'slug' => 'guia'),
    array('name' => 'Top 3', 'slug' => 'top-3'),
    array('name' => 'Comece por aqui', 'slug' => 'comece-por-aqui'),
  );

  foreach ($parents as $c) {
    if ( ! term_exists($c['slug'], 'category') ) {
      wp_insert_term($c['name'], 'category', array('slug' => $c['slug']));
    }
  }

  // Create "Home – *" child categories to let you pick which 3 posts appear in each Home card.
  $home_children = array(
    array('name' => 'Home – Sono', 'slug' => 'home-sono', 'parent_slug' => 'sono'),
    array('name' => 'Home – Alimentação', 'slug' => 'home-alimentacao', 'parent_slug' => 'alimentacao'),
    array('name' => 'Home – Higiene & Organização', 'slug' => 'home-higiene-organizacao', 'parent_slug' => 'higiene-organizacao'),
  );

  foreach ($home_children as $c) {
    $parent = get_term_by('slug', $c['parent_slug'], 'category');
    $parent_id = $parent ? (int) $parent->term_id : 0;

    if ( ! term_exists($c['slug'], 'category') ) {
      wp_insert_term($c['name'], 'category', array(
        'slug'   => $c['slug'],
        'parent' => $parent_id,
      ));
    }
  }

  // Ensure Comparativos taxonomy term exists for the Home section.
  if ( ! term_exists('decidir-rapido', 'comparativo_categoria') ) {
    wp_insert_term('Decidir rápido', 'comparativo_categoria', array('slug' => 'decidir-rapido'));
  }
});

/**
 * View counter — AJAX-based so no Set-Cookie header appears on the HTML response.
 * LiteSpeed Cache can cache the page normally; sessionStorage prevents same-session re-counting.
 */
add_action('wp_footer', function () {
  if ( ! is_singular(array('post', 'comparativo')) ) { return; }
  $post_id = get_queried_object_id();
  if ( ! $post_id ) { return; }
  $pid      = (int) $post_id;
  $ajax_url = esc_url(admin_url('admin-ajax.php'));
  echo '<script>(function(){var k="cdb_v_' . $pid . '";if(sessionStorage.getItem(k))return;sessionStorage.setItem(k,"1");var d=new FormData();d.append("action","cdb_view");d.append("pid",' . $pid . ');fetch("' . $ajax_url . '",{method:"POST",body:d,credentials:"omit"}).catch(function(){});})();</script>' . "\n";
}, 20);

add_action('wp_ajax_nopriv_cdb_view', 'cdb_handle_view');
add_action('wp_ajax_cdb_view', 'cdb_handle_view');
function cdb_handle_view() {
  $post_id = isset($_POST['pid']) ? (int) $_POST['pid'] : 0;
  if ( ! $post_id ) { wp_die('', '', array('response' => 400)); }
  $post = get_post($post_id);
  if ( ! $post || $post->post_status !== 'publish' || ! in_array($post->post_type, array('post', 'comparativo'), true) ) {
    wp_die('', '', array('response' => 400));
  }
  update_post_meta($post_id, 'cdb_views', (int) get_post_meta($post_id, 'cdb_views', true) + 1);
  wp_die('ok');
}

/**
 * Make Home sections dynamic by overriding Query Loop block variables.
 * This avoids hardcoding category IDs inside templates/patterns.
 */
add_filter('query_loop_block_query_vars', function ($query_vars, $block) {

  $attrs = isset($block->parsed_block['attrs']) ? $block->parsed_block['attrs'] : array();
  $qid = isset($attrs['queryId']) ? (int) $attrs['queryId'] : 0;

  $class = isset($attrs['className']) ? (string) $attrs['className'] : '';



  // Home cards: also detect by className (works even if queryId is removed by the editor).
  if ( strpos($class, 'cdb-home-sono') !== false ) {
    $query_vars['post_type'] = 'post';
    $query_vars['posts_per_page'] = 3;
    $query_vars['tax_query'] = array(
      array('taxonomy' => 'category', 'field' => 'slug', 'terms' => array('home-sono')),
    );
    return $query_vars;
  }

  if ( strpos($class, 'cdb-home-alimentacao') !== false ) {
    $query_vars['post_type'] = 'post';
    $query_vars['posts_per_page'] = 3;
    $query_vars['tax_query'] = array(
      array('taxonomy' => 'category', 'field' => 'slug', 'terms' => array('home-alimentacao')),
    );
    return $query_vars;
  }

  if ( strpos($class, 'cdb-home-higiene') !== false ) {
    $query_vars['post_type'] = 'post';
    $query_vars['posts_per_page'] = 3;
    $query_vars['tax_query'] = array(
      array('taxonomy' => 'category', 'field' => 'slug', 'terms' => array('home-higiene-organizacao')),
    );
    return $query_vars;
  }

  // "Comece por aqui" section: category guias-de-compra (detect by queryId 104).

  // Home cards (pick 3 posts by assigning these categories).
  if ( $qid === 101 ) { // Sono
    $query_vars['post_type'] = 'post';
    $query_vars['posts_per_page'] = 3;
    $query_vars['tax_query'] = array(
      array('taxonomy' => 'category', 'field' => 'slug', 'terms' => array('home-sono')),
    );
    return $query_vars;
  }

  if ( $qid === 102 ) { // Alimentação
    $query_vars['post_type'] = 'post';
    $query_vars['posts_per_page'] = 3;
    $query_vars['tax_query'] = array(
      array('taxonomy' => 'category', 'field' => 'slug', 'terms' => array('home-alimentacao')),
    );
    return $query_vars;
  }

  if ( $qid === 103 ) { // Higiene & Organização
    $query_vars['post_type'] = 'post';
    $query_vars['posts_per_page'] = 3;
    $query_vars['tax_query'] = array(
      array('taxonomy' => 'category', 'field' => 'slug', 'terms' => array('home-higiene-organizacao')),
    );
    return $query_vars;
  }

  // "Comece por aqui" category.
  if ( $qid === 104 ) {
    $query_vars['post_type'] = 'post';
    $query_vars['posts_per_page'] = 3;
    $query_vars['tax_query'] = array(
      array('taxonomy' => 'category', 'field' => 'slug', 'terms' => array('guias-de-compra')),
    );
    return $query_vars;
  }

  // Top 3 most accessed (posts + comparativos), based on cdb_views meta.
  if ( $qid === 200 ) {
    $query_vars['post_type'] = array('post', 'comparativo');
    $query_vars['posts_per_page'] = 3;
    // Include posts without the meta key (treat as 0 views) so the section is never empty.
    $query_vars['meta_query'] = array(
      'relation' => 'OR',
      array(
        'key'     => 'cdb_views',
        'compare' => 'EXISTS',
      ),
      array(
        'key'     => 'cdb_views',
        'compare' => 'NOT EXISTS',
      ),
    );
    $query_vars['meta_key'] = 'cdb_views';
    $query_vars['orderby'] = array('meta_value_num' => 'DESC', 'date' => 'DESC');
    return $query_vars;
  }

  // Comparativos "Decidir rápido" (CPT + taxonomy term).
  if ( $qid === 201 ) {
    $query_vars['post_type'] = 'comparativo';
    $query_vars['posts_per_page'] = 2;
    $query_vars['tax_query'] = array(
      array('taxonomy' => 'comparativo_categoria', 'field' => 'slug', 'terms' => array('decidir-rapido')),
    );
    return $query_vars;
  }

  return $query_vars;
}, 10, 2);

/**
 * Shortcode: [cdb_top3]
 *
 * Renders the "Top 3 mais acessados" section in a stable way.
 * - If WordPress Popular Posts is installed (shortcode [wpp] exists), it uses it.
 * - Otherwise it falls back to the internal cdb_views meta counter.
 *
 * Usage:
 *   [cdb_top3 limit="3"]
 */
add_shortcode('cdb_top3', function ($atts = array()) {
  $atts = shortcode_atts(array(
    'limit' => 3,
  ), $atts, 'cdb_top3');

  $limit = (int) $atts['limit'];
  if ( $limit < 1 ) { $limit = 3; }
  if ( $limit > 12 ) { $limit = 12; }

  // 1) Use WordPress Popular Posts if available.
  if ( shortcode_exists('wpp') ) {
    // Note: WPP starts counting after activation, so it may show "Nenhum dado..." initially.
    $shortcode = '[wpp limit="' . $limit . '" post_type="post" order_by="views" range="all" stats_views=0 thumbnail_width=640 thumbnail_height=400]';
    $html = do_shortcode($shortcode);
    return '<div class="cdb-wpp cdb-top3">' . $html . '</div>';
  }

  // 2) Fallback: internal view counter meta (posts + comparativos).
  $q = new WP_Query(array(
    'post_type'      => array('post', 'comparativo'),
    'posts_per_page' => $limit,
    'meta_query'     => array(
      'relation' => 'OR',
      array('key' => 'cdb_views', 'compare' => 'EXISTS'),
      array('key' => 'cdb_views', 'compare' => 'NOT EXISTS'),
    ),
    'meta_key'       => 'cdb_views',
    'orderby'        => array('meta_value_num' => 'DESC', 'date' => 'DESC'),
    'order'          => 'DESC',
    'no_found_rows'  => true,
  ));

  if ( ! $q->have_posts() ) {
    return '<p class="cdb-muted" style="margin:0">Nenhum dado até agora.</p>';
  }

  ob_start();
  echo '<div class="cdb-top3-grid">';

  while ( $q->have_posts() ) {
    $q->the_post();
    $permalink = esc_url(get_permalink());
    $title = esc_html(get_the_title());

    echo '<article class="cdb-card cdb-top3-item">';

    if ( has_post_thumbnail() ) {
      echo '<a class="cdb-top3-thumb" href="' . $permalink . '">' . get_the_post_thumbnail(get_the_ID(), 'large', array('loading' => 'lazy')) . '</a>';
    }

    echo '<h3 class="cdb-top3-title"><a href="' . $permalink . '">' . $title . '</a></h3>';
    echo '<a class="wp-block-read-more cdb-read-more" href="' . $permalink . '">Ver lista</a>';
    echo '</article>';
  }

  echo '</div>';
  wp_reset_postdata();

  return ob_get_clean();
});


/**
 * Register custom blocks shipped with the theme.
 *
 * These blocks are rendered server-side, but they also need an editor script
 * so Gutenberg recognizes them (avoids "unsupported block" placeholders in the Site Editor).
 */
add_action('init', function () {
  if ( ! function_exists('register_block_type') ) { return; }

  $ver = wp_get_theme()->get('Version');

  // Editor scripts (no build step required)
  wp_register_script(
    'cdb-top3-editor',
    get_theme_file_uri('blocks/top3/index.js'),
    array('wp-blocks','wp-element','wp-block-editor','wp-components','wp-server-side-render'),
    $ver,
    true
  );

  wp_register_script(
    'cdb-featured-list-editor',
    get_theme_file_uri('blocks/featured-list/index.js'),
    array('wp-blocks','wp-element','wp-block-editor','wp-components','wp-server-side-render'),
    $ver,
    true
  );

  $top3 = __DIR__ . '/blocks/top3';
  if ( file_exists($top3 . '/block.json') ) {
    register_block_type($top3);
  }

  $featured = __DIR__ . '/blocks/featured-list';
  if ( file_exists($featured . '/block.json') ) {
    register_block_type($featured);
  }
});


// --- CDB Dynamic Blocks (server-rendered) ---
function cdb_render_featured_list( $attributes ) {
  $slug = isset($attributes['categorySlug']) ? sanitize_title($attributes['categorySlug']) : '';
  $count = isset($attributes['count']) ? max(1, (int)$attributes['count']) : 3;
  $empty = isset($attributes['emptyText']) ? wp_kses_post($attributes['emptyText']) : 'Sem dados.';
  if ( empty($slug) ) {
    return '<div class="cdb-empty">'. $empty .'</div>';
  }

  $q = new WP_Query(array(
    'post_type' => 'post',
    'posts_per_page' => $count,
    'ignore_sticky_posts' => true,
    'tax_query' => array(
      array('taxonomy' => 'category', 'field' => 'slug', 'terms' => array($slug)),
    ),
  ));

  if ( ! $q->have_posts() ) {
    return '<div class="cdb-empty">'. $empty .'</div>';
  }

  $out = '<ul class="cdb-featured-ul">';
  while ( $q->have_posts() ) { $q->the_post();
    $out .= '<li class="cdb-featured-li"><a href="'. esc_url(get_permalink()) .'">'. esc_html(get_the_title()) .'</a></li>';
  }
  wp_reset_postdata();
  $out .= '</ul>';
  return $out;
}

function cdb_render_top3( $attributes ) {
  $count = isset($attributes['count']) ? max(1, (int)$attributes['count']) : 3;
  $empty = isset($attributes['emptyText']) ? wp_kses_post($attributes['emptyText']) : 'Nenhum dado até agora.';

  if ( shortcode_exists('wpp') ) {
    return do_shortcode('[wpp limit="'. $count .'" post_type="post" order_by="views" range="all" stats_views=0]');
  }

  $q = new WP_Query(array(
    'post_type' => 'post',
    'posts_per_page' => $count,
    'meta_key' => 'cdb_views',
    'orderby' => 'meta_value_num',
    'order' => 'DESC',
    'ignore_sticky_posts' => true,
    'no_found_rows' => true,
  ));
  if ( ! $q->have_posts() ) {
    return '<div class="cdb-empty">'. $empty .'</div>';
  }
  $out = '<div class="cdb-top3-grid">';
  while ( $q->have_posts() ) { $q->the_post();
    $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
    $out .= '<a class="cdb-top3-card" href="'. esc_url(get_permalink()) .'">';
    if ( $thumb ) $out .= '<img class="cdb-top3-img" src="'. esc_url($thumb) .'" alt="'. esc_attr(get_the_title()) .'"/>';
    $out .= '<div class="cdb-top3-title">'. esc_html(get_the_title()) .'</div></a>';
  }
  wp_reset_postdata();
  $out .= '</div>';
  return $out;
}

// Duplicate block registrations removed — cdb/featured-list is registered via block.json above.

/**
 * Register meta to pinterest
 */
add_action('wp_head', function () {
  echo '<meta name="p:domain_verify" content="253abef55635e5afc54d525953b7df02"/>' . "\n";
}, 1);

/**
 * Automatically add rel="nofollow sponsored noopener" and target="_blank" to Amazon affiliate links.
 * Google Search Central requires rel="sponsored" on all affiliate links.
 */
add_filter('the_content', function ($content) {
  return preg_replace_callback(
    '/<a\s([^>]*href=["\']https?:\/\/(?:www\.)?amazon\.com\.br[^"\']*["\'][^>]*)>/iU',
    function ($m) {
      $attrs = $m[1];
      if ( strpos($attrs, 'rel=') === false ) {
        $attrs .= ' rel="nofollow sponsored noopener"';
      }
      if ( strpos($attrs, 'target=') === false ) {
        $attrs .= ' target="_blank"';
      }
      return '<a ' . $attrs . '>';
    },
    $content
  );
}, 20);

/**
 * Add fetchpriority="high" and remove lazy-loading from the post thumbnail on singular pages.
 * The featured image is typically the LCP element on post pages.
 */
add_filter('wp_get_attachment_image_attributes', function ($attr, $attachment, $size) {
  if ( is_singular() && get_post_thumbnail_id() === (int) $attachment->ID ) {
    $attr['fetchpriority'] = 'high';
    $attr['loading']       = false;
    $attr['decoding']      = 'sync';
  }
  return $attr;
}, 10, 3);
