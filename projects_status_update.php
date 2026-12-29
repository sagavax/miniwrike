<?php
    header('Content-Type: application/json; charset=utf-8');

    $project_id = (int)$_POST['project_id'];


    $cancel_project = "UPDATE project SET project_status='cancelled',finished_date=now()";
    $result = mysqli_query($db, $cancel_projects) or die(mysqli_error($db));

    echo json_encode(["project_status"=>"cancelled"]);