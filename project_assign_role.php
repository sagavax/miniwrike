<?php
	include("include/dbconnect.php");
	include("include/functions.php");
	session_start();

	header("Content-Type: application/json");

	$project_id = filter_input(INPUT_POST, "project_id", FILTER_VALIDATE_INT);
	$role_id = filter_input(INPUT_POST, "role_id", FILTER_VALIDATE_INT);
	$user_id = filter_var($_SESSION["user_id"] ?? null, FILTER_VALIDATE_INT);

	if ($project_id === false || $project_id === null || $role_id === false || $role_id === null) {
		http_response_code(400);
		echo json_encode(["status" => "error", "message" => "Invalid project or role"]);
		exit;
	}

	if ($user_id === false || $user_id === null) {
		http_response_code(401);
		echo json_encode(["status" => "error", "message" => "User is not logged in"]);
		exit;
	}

	$check_role = mysqli_prepare($db, "SELECT 1 FROM project_assigned_roles WHERE project_id = ? AND role_id = ? LIMIT 1");
	if ($check_role === false) {
		http_response_code(500);
		echo json_encode(["status" => "error", "message" => "Unable to check assigned role"]);
		exit;
	}

	mysqli_stmt_bind_param($check_role, "ii", $project_id, $role_id);
	if (!mysqli_stmt_execute($check_role) || !mysqli_stmt_store_result($check_role)) {
		mysqli_stmt_close($check_role);
		http_response_code(500);
		echo json_encode(["status" => "error", "message" => "Unable to check assigned role"]);
		exit;
	}

	if (mysqli_stmt_num_rows($check_role) > 0) {
		mysqli_stmt_close($check_role);
		echo json_encode(["status" => "already_assigned"]);
		exit;
	}

	mysqli_stmt_close($check_role);

	$assign_role_to_project = mysqli_prepare($db, "INSERT INTO project_assigned_roles (role_id, project_id, added_date) VALUES (?, ?, NOW())");
	if ($assign_role_to_project === false) {
		http_response_code(500);
		echo json_encode(["status" => "error", "message" => "Unable to assign role"]);
		exit;
	}

	mysqli_stmt_bind_param($assign_role_to_project, "ii", $role_id, $project_id);

	if (!mysqli_stmt_execute($assign_role_to_project)) {
		mysqli_stmt_close($assign_role_to_project);
		http_response_code(500);
		echo json_encode(["status" => "error", "message" => "Unable to assign role"]);
		exit;
	}

	mysqli_stmt_close($assign_role_to_project);

	$role_name = GetRoleName($role_id);

	$text_streamu = "The role <b>$role_name</b> has been added for the project <a href='project.php?project_id=$project_id'>$project_id</a>";
	$text_streamu = mysqli_real_escape_string($db, $text_streamu);
	$add_stream = mysqli_prepare($db, "INSERT INTO project_stream (project_id, user_id, text_of_stream, date_added) VALUES (?, ?, ?, NOW())");
	if ($add_stream === false) {
		http_response_code(500);
		echo json_encode(["status" => "error", "message" => "Role assigned but stream update failed"]);
		exit;
	}

	mysqli_stmt_bind_param($add_stream, "iis", $project_id, $user_id, $text_streamu);
	if (!mysqli_stmt_execute($add_stream)) {
		mysqli_stmt_close($add_stream);
		http_response_code(500);
		echo json_encode(["status" => "error", "message" => "Role assigned but stream update failed"]);
		exit;
	}

	mysqli_stmt_close($add_stream);
	echo json_encode(["status" => "success"]);
