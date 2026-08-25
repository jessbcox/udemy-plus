<?php

function up_rest_api_add_rating_handler($request) {
  $response = ['status' => 1];
  $params = $request->get_json_params();

  if (!isset($params['rating'], $params['postID'])
    || empty($params['rating']) || empty($params['postID'])) {
  return $response;
  }

  $rating = round(floatval($params['rating']), 1);
  $postID = absint($params['postID']);
  $userID = get_current_user_id();

  global $wpdb;
  $tableName = $wpdb->prefix . 'recipe_ratings';

  $wpdb->get_results($wpdb->prepare(
  "SELECT * FROM {$tableName}
  WHERE post_id=%d AND user_id=%d"
  ), $postID, $userID);

  if ($wpdb->num_row > 0) {
    return $response;
  }

  $wpdb->insert(
    $tableName,
    [
      'post_id'=> $postID,
      'user_id'=> $userID,
      'rating'=> $rating
    ],
    ['%d', '%f', '%d']
  );

  $avgRating = round($wpdb->get_var($wpdb->prepare(
    "SELECT AVG(`rating`) FROM {$tableName}
    WHERE post_id=%d", $postID
  )), 1);

  update_post_meta($postID, 'recipe_ratings', $avgRating);

  do_action('recipe-rated', [
    'postID'=> $postID,
    'userID'=> $userID,
    'rating'=> $rating
  ]);

  $response['status'] = 2;
  $response['rating'] = $avgRating;
  return $response;
}