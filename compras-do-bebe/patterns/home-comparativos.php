<?php
/**
 * Title: Home – Comparativos
 * Slug: compras-do-bebe/home-comparativos
 * Categories: featured
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"34px"}}}} -->
<div class="wp-block-group alignwide" style="margin-bottom:34px">
  <!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"24px","fontWeight":"750"},"spacing":{"margin":{"bottom":"14px"}}}} -->
  <h2 class="wp-block-heading" style="margin-bottom:14px;font-size:24px;font-weight:750">Comparativos para decidir rápido</h2>
  <!-- /wp:heading -->

  <!-- wp:query {"queryId":201,"query":{"perPage":2,"pages":0,"offset":0,"postType":"comparativo","order":"desc","orderBy":"date","inherit":false},"layout":{"type":"constrained"}} -->
  <div class="wp-block-query">
    <!-- wp:post-template {"layout":{"type":"grid","columnCount":2}} -->
      <!-- wp:group {"className":"cdb-card cdb-soft","style":{"spacing":{"padding":{"top":"16px","right":"16px","bottom":"16px","left":"16px"}}}} -->
      <div class="wp-block-group cdb-card cdb-soft" style="padding-top:16px;padding-right:16px;padding-bottom:16px;padding-left:16px">
        <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":"16px"}}} -->
        <div class="wp-block-columns are-vertically-aligned-center">
          <!-- wp:column {"verticalAlignment":"center","width":"62%"} -->
          <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:62%">
            <!-- wp:post-title {"isLink":true,"level":3,"style":{"typography":{"fontSize":"16px","fontWeight":"650"},"spacing":{"margin":{"top":"0px","bottom":"6px"}}}} /-->
            <!-- wp:read-more {"content":"Ver comparação","className":"cdb-read-more"} /-->
          </div>
          <!-- /wp:column -->

          <!-- wp:column {"verticalAlignment":"center","width":"38%"} -->
          <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:38%">
            <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1/1","style":{"border":{"radius":"16px"}}} /-->
          </div>
          <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->
      </div>
      <!-- /wp:group -->
    <!-- /wp:post-template -->
  </div>
  <!-- /wp:query -->
</div>
<!-- /wp:group -->
