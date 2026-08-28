<?php

function up_enqueue_block_editor_assets() {
  $current_screen = get_current_screen();

  if ($current_screen->base == "site-editor") {
    return;
  }

  wp_enqueue_script('up_editor');
  wp_enqueue_style('up_editor');
}