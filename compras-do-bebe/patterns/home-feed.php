<?php
/**
 * Title: Home – Feed (Todos os posts)
 * Slug: compras-do-bebe/home-feed
 * Categories: featured
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"34px"}}}} -->
<div class="wp-block-group alignwide" style="margin-top:34px">

  <!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"24px","fontWeight":"750"},"spacing":{"margin":{"bottom":"14px"}}}} -->
  <h2 class="wp-block-heading" style="margin-bottom:14px;font-size:24px;font-weight:750">Todos os posts</h2>
  <!-- /wp:heading -->

  <!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false}} -->
  <div class="wp-block-query">

    <!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
      <!-- wp:group {"className":"cdb-card","style":{"spacing":{"padding":{"top":"16px","right":"16px","bottom":"16px","left":"16px"}}}} -->
      <div class="wp-block-group cdb-card" style="padding-top:16px;padding-right:16px;padding-bottom:16px;padding-left:16px">
        <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10","style":{"border":{"radius":"18px"}}} /-->
        <!-- wp:post-title {"isLink":true,"level":3,"style":{"typography":{"fontSize":"16px","fontWeight":"650"},"spacing":{"margin":{"top":"12px","bottom":"8px"}}}} /-->
        <!-- wp:post-excerpt {"excerptLength":18} /-->
      </div>
      <!-- /wp:group -->
    <!-- /wp:post-template -->

    <!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"18px"}}}} -->
      <!-- wp:query-pagination-previous /-->
      <!-- wp:query-pagination-numbers /-->
      <!-- wp:query-pagination-next /-->
    <!-- /wp:query-pagination -->

  </div>
  <!-- /wp:query -->

</div>
<!-- /wp:group -->