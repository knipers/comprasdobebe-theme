<?php
/**
 * Title: Home – Últimos conteúdos
 * Slug: compras-do-bebe/home-latest
 * Categories: featured
 */
?>
<!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide">
  <!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center"},"style":{"spacing":{"margin":{"bottom":"14px"}}}} -->
  <div class="wp-block-group" style="margin-bottom:14px">
    <!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"24px","fontWeight":"750"}}} -->
    <h2 class="wp-block-heading" style="font-size:24px;font-weight:750">Últimos conteúdos</h2>
    <!-- /wp:heading -->
    <!-- wp:paragraph {"style":{"typography":{"fontSize":"14px"}},"className":"cdb-muted"} -->
    <p class="cdb-muted" style="font-size:14px"><a href="/category/guias-de-compra/">Ver todos os guias</a></p>
    <!-- /wp:paragraph -->
  </div>
  <!-- /wp:group -->

  <!-- wp:query {"queryId":5,"query":{"perPage":3,"postType":"post","order":"desc","orderBy":"date"},"layout":{"type":"constrained"}} -->
  <div class="wp-block-query">
    <!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
      <!-- wp:group {"className":"cdb-card","style":{"spacing":{"padding":{"top":"16px","right":"16px","bottom":"16px","left":"16px"}}}} -->
      <div class="wp-block-group cdb-card" style="padding-top:16px;padding-right:16px;padding-bottom:16px;padding-left:16px">
        <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10","style":{"border":{"radius":"18px"}}} /-->
        <!-- wp:post-title {"isLink":true,"style":{"typography":{"fontSize":"16px","fontWeight":"650"},"spacing":{"margin":{"top":"12px","bottom":"12px"}}}} /-->
        <!-- wp:read-more {"content":"Ver lista","className":"cdb-read-more"} /-->
      </div>
      <!-- /wp:group -->
    <!-- /wp:post-template -->
  </div>
  <!-- /wp:query -->
</div>
<!-- /wp:group -->