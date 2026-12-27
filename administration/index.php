<?php
      session_start();

      include "../include/dbconnect.php";
      include "../include/functions.php";

      $currAddress = $_SERVER['SERVER_NAME'];
      if ($currAddress == 'localhost') {
          $api_host = "http://localhost/bugbuster";
      } else {
          $api_host = "https://bugbuster.tmisura.sk";
      }

      // vrati pocet zaznamov z BugBuster API pre aplikaciu miniwrike, pri chybe null
      function getApiCount(string $api_host, string $endpoint): ?int {
          $ch = curl_init();
          curl_setopt_array($ch, [
              CURLOPT_URL => $api_host . '/api/api.php?endpoint=' . $endpoint . '&app_name=miniwrike',
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_TIMEOUT => 10,
              CURLOPT_HTTPGET => true,
          ]);
          $response = curl_exec($ch);
          $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
          curl_close($ch);

          if ($response === false || $httpCode !== 200) {
              return null;
          }
          $data = json_decode($response, true);
          return isset($data['count']) ? (int)$data['count'] : null;
      }

      $bugs_count  = getApiCount($api_host, 'bugs_count');
      $ideas_count = getApiCount($api_host, 'ideas_count');

  ?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>miniwrike</title>
    <!--<link href='https://fonts.googleapis.com/css?family=Roboto:400,300,300italic,700,700italic,400italic' rel='stylesheet' type='text/css'>-->
    <link rel="stylesheet" href="../css/style.css?<?php echo time(); ?>">
    <link rel="stylesheet" href="../css/dashboard.css?<?php echo time(); ?>">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.1/css/all.css">
    <link href='https://fonts.googleapis.com/css?family=Noto+Sans:400,700,400italic,700italic' rel='stylesheet' type='text/css'>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script src="../js/admin_dashboard.js?<?php echo time(); ?>" defer></script>
    <script src="../js/timer.js" defer></script>
    <!--<script defer src="../js/app_event_tracker.js?<?php echo time() ?>"></script> -->
    <link rel="icon" type="image/png" sizes="32x32" href="../padlock.png">
  </head>

  <body>
  <?php
      include("../include/header.php") ?>
         <div id="layout">
              <div class="dashboard_wrap">
                  <div class="dashboard">
                     <div class="tile_list">

                     <div class="tile" tile-id="bugs">
                        <div class="tile_title">Bugs</div>
                        <div class="tile_info"><span><?= $bugs_count ?? '?' ?> bugs</span></div>
                        <button type="button" name="add_new_bug" class="btn-small"><i class="fa fa-plus"></i></i></button>
                      </div>

                     <div class="tile" tile-id="ideas">
                        <div class="tile_title">Ideas</div>
                        <div class="tile_info"><span><?= $ideas_count ?? '?' ?> ideas</span></div>
                        <button type="button" name="add_new_idea" class="btn-small"><i class="fa fa-plus"></i></i></button>
                      </div>


                    </div>
                </div><!--wrap-->
          </div><!-- layout-->
          <dialog id="add-bug-dialog">
      <form method="post" action="">
        <input type="text" name="bug_title" placeholder="bug title here" id="bug_title" autocomplete="off">
          <textarea name="bug_text" placeholder="Put a bug / error text here" id="markdown-input"></textarea>

          <div class="bug_priority_status_wrap">

            <select name="bug_priority" required>
            <option value="">--- choose priority --- </option>
            <option value = "low">low</option>
            <option value = "medium">medium</option>
            <option value = "high">high</option>
            <option value = "critical">critical</option>
            </select>

            <select name="bug_status" required>
                <option value="">--- choose status --- </option>
                <option value = "new">new</option>
                <option value = "in progress">in progress</option>
                <option value = "pending">pending</option>
                <option value = "fixed">fixed</option>
                <option value = "reopened">reopened</option>
            </select>
          </div>
          <div class="new_bug_action">
              <button type="submit" name="save_bug" class="btn-small"><i class="fa fa-plus"></i></button>
              <button type="button" name="cancel_bug" class="btn-small"><i class="fa fa-times"></i></button>
          </div>
      </form>
    </dialog>


    <dialog id="add-idea-dialog">
      <form method="post" action="">
          <h2>Add Idea</h2>
          <input type="text" name="idea_title" placeholder="idea title here" id="idea_title" autocomplete="off">
          <textarea name="idea_text" placeholder="Put a your idea(s) here..." id="idea_text"></textarea>

          <div class="idea_priority_status_wrap">

            <select name="idea_priority" required>
            <option value="">--- choose priority --- </option>
            <option value = "low">low</option>
            <option value = "medium">medium</option>
            <option value = "high">high</option>
            <option value = "critical">critical</option>
            </select>

            <select name="idea_status" required>
                <option value="">--- choose status --- </option>
                <option value = "new">new</option>
                <option value = "in progress">in progress</option>
                <option value = "pending">pending</option>
                <option value = "fixed">fixed</option>
                <option value = "reopened">reopened</option>
            </select>

          </div>
          <div class="new_idea_action">
              <button type="submit" name="save_idea" class="btn-small"><i class="fa fa-plus"></i></button>
              <button type="button" name="cancel_idea" class="btn-small"><i class="fa fa-times"></i></button>
          </div>
      </form>
    </dialog>
  </body>
