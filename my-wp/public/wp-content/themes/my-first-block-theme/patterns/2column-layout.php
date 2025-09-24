<?php
/**
 * Title: Two Column Layout
 * Slug: my-first-block-theme/two-column-layout
 * Categories: layout
 */
?>
<!-- wp:columns {"style":{"spacing":{"padding":{"top":"var(--wp--preset--spacing--40)","bottom":"var(--wp--preset--spacing--40)"}}}} -->
<div class="wp-block-columns" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
  <!-- wp:column -->
  <div class="wp-block-column">
    <!-- wp:group {"style":{"typography":{"fontSize":"var(--wp--preset--font-size--medium)"}}} -->
    <div class="wp-block-group">
      <!-- wp:heading {"level":2} -->
      <h2>1</h2>
      <!-- /wp:heading -->
      <!-- wp:paragraph -->
      <p>One</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:column -->
  <!-- wp:column -->
  <div class="wp-block-column">
    <!-- wp:group {"style":{"typography":{"fontSize":"var(--wp--preset--font-size--medium)"}}} -->
    <div class="wp-block-group">
      <!-- wp:

heading {"level":2} -->
      <h2>2</h2>
      <!-- /wp:heading -->
      <!-- wp:paragraph -->
      <p>Two</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:column -->
</div>
<!-- /wp:columns -->