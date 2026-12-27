<?php
session_start();

include "include/dbconnect.php";
include "include/functions.php";
include "include/bugbuster.php";

$user_id = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
if (!$user_id) {
	http_response_code(401);
	exit('Not logged in');
}

$project_name = trim($_POST['project_name'] ?? '');
$project_code = trim($_POST['project_code'] ?? '');
$project_customer = $_POST['project_customer'] ?? '';
$project_category = $_POST['project_category'] ?? '';
$project_description = trim($_POST['project_description'] ?? '');

// limits come from the columns of the projects table
if ($project_name === '' || mb_strlen($project_name) > 30 || mb_strlen($project_code) > 20
	|| !in_array($project_category, ['application', 'other'], true)) {
	http_response_code(400);
	exit('Invalid data');
}

try {
	$stmt = mysqli_prepare($db, "INSERT INTO projects (project_name, project_code, project_customer, project_category, project_descr, established_date, project_status) VALUES (?, ?, ?, ?, ?, NOW(), 'new')");
	mysqli_stmt_bind_param($stmt, "sssss", $project_name, $project_code, $project_customer, $project_category, $project_description);
	mysqli_stmt_execute($stmt);
	$project_id = mysqli_insert_id($db);
} catch (mysqli_sql_exception $e) {
	error_log($e->getMessage());
	http_response_code(500);
	exit('Project could not be created');
}

//pridat do streamu, the project is saved already so an error here must not stop the script
try {
	$text_streamu = "User <a href='project_user_profile.php?id=$user_id'>" . GetUserNameById($user_id) . "</a> has created a new project id <a href='project_details.php?project_id=$project_id'>" . htmlspecialchars($project_name) . "</a>";
	$stmt = mysqli_prepare($db, "INSERT INTO project_stream (project_id, user_id, text_of_stream, date_added) VALUES (?, ?, ?, NOW())");
	mysqli_stmt_bind_param($stmt, "iis", $project_id, $user_id, $text_streamu);
	mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {
	error_log($e->getMessage());
}

// the project already exists at this point, so a BugBuster failure is only reported
$bugbuster = null;
if ($project_category === 'application') {
	$app_short_name = strtolower(str_replace(['_', ' '], '-', $project_code !== '' ? $project_code : $project_name));
	$bugbuster = CreateBugBusterApp($project_name, $app_short_name, $project_description);
}

echo json_encode(['project_id' => $project_id, 'bugbuster' => $bugbuster]);
