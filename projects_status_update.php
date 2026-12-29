<?php
    session_start();
    header('Content-Type: application/json; charset=utf-8');

    include "include/dbconnect.php";

    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        exit('Not logged in');
    }

    $project_id = (int)$_POST['project_id'];


    $cancel_project = "UPDATE projects SET project_status='cancelled',finished_date=now() WHERE id=$project_id";
    $result = mysqli_query($db, $cancel_project) or die(mysqli_error($db));

    echo json_encode(["project_status"=>"cancelled"]);