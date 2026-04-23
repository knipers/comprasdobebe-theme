<?php
/**
 * Title: Home – Top 3 + Comece por aqui
 * Slug: compras-do-bebe/home-top3
 * Categories: featured
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"34px"}}}} -->
<div class="wp-block-group alignwide" style="margin-bottom:34px">
  <!-- wp:columns {"style":{"spacing":{"blockGap":"24px"}}} -->
  <div class="wp-block-columns">
    <!-- wp:column {"width":"60%"} -->
    <div class="wp-block-column" style="flex-basis:60%">
      <!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"24px","fontWeight":"750"},"spacing":{"margin":{"bottom":"14px"}}}} -->
      <h2 class="wp-block-heading" style="margin-bottom:14px;font-size:24px;font-weight:750">Top 3 mais acessados</h2>
      <!-- /wp:heading -->

      <!-- wp:shortcode -->
[wpp limit="3" post_type="post" order_by="views" range="all" stats_views=0]
<!-- /wp:shortcode -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"width":"40%"} -->
    <div class="wp-block-column" style="flex-basis:40%">
      <!-- wp:group {"className":"cdb-card cdb-white","style":{"spacing":{"padding":{"top":"22px","right":"22px","bottom":"22px","left":"22px"}}}} -->
      <div class="wp-block-group cdb-card cdb-white" style="padding-top:22px;padding-right:22px;padding-bottom:22px;padding-left:22px">
        <!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"22px","fontWeight":"750"},"spacing":{"margin":{"bottom":"10px"}}}} -->
        <h2 class="wp-block-heading" style="margin-bottom:10px;font-size:22px;font-weight:750">Comece por aqui</h2>
        <!-- /wp:heading -->

        <!-- wp:cdb/featured-list {"categorySlug":"guias-de-compra","emptyText":"Sem guias em destaque. Marque posts em guias-de-compra.","count":3} /-->

        <!-- wp:buttons {"style":{"spacing":{"margin":{"top":"12px"}}}} -->
        <div class="wp-block-buttons" style="margin-top:12px">
          <!-- wp:button {"className":"cdb-btn-outline"} -->
          <div class="wp-block-button cdb-btn-outline"><a class="wp-block-button__link wp-element-button" href="/category/guias-de-compra/">Ver todos os guias</a></div>
          <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->
  </div>
  <!-- /wp:columns -->
</div>
<!-- /wp:group -->
