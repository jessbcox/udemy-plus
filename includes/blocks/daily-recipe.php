<?php

function up_daily_recipe_render_cb($atts) {
  $title = esc_html($atts['title']);
  $id = get_transient('up_daily_recipe_id');

  if (!$id) {
    $id = up_daily_recipe_get_id();
  }

  ob_start();
  ?>
  <div class="wp-block-udemy-plus-daily-recipe">
    <h6><?php echo $title; ?></h6>
    <a href="<?php echo get_permalink($id); ?>">
      <img src="<?php echo get_the_post_thumbnail_url($id, 'full'); ?>" />
      <h3><?php echo get_the_title($id); ?></h3>
    </a>
  </div>
  <?php

  $output = ob_get_contents();
  ob_end_clean();

  return $output;
}