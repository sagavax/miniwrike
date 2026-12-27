<?php

// Saves a new status or priority of a task and logs the change into the
// project stream and the task timeline. Prints nothing on success.
function ChangeTaskField($field, $new_value) {
	global $db;

	$allowed_values = [
		'status' => ['new', 'in progress', 'pending', 'complete', 'cancelled'],
		'priority' => ['low', 'normal', 'high', 'critical'],
	];

	$user_id = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
	if (!$user_id) {
		http_response_code(401);
		exit('Not logged in');
	}

	$task_id = filter_var($_POST['task_id'] ?? null, FILTER_VALIDATE_INT);
	if (!$task_id || !in_array($new_value, $allowed_values[$field], true)) {
		http_response_code(400);
		exit('Invalid data');
	}

	$column = "task_" . $field;

	$stmt = mysqli_prepare($db, "SELECT project_id, $column AS old_value FROM project_tasks WHERE task_id = ?") or die("MySQL ERROR: " . mysqli_error($db));
	mysqli_stmt_bind_param($stmt, "i", $task_id);
	mysqli_stmt_execute($stmt) or die("MySQL ERROR: " . mysqli_error($db));
	$task = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

	if (!$task) {
		http_response_code(404);
		exit('Task not found');
	}
	if ($task['old_value'] === $new_value) {
		return; // nothing changed, nothing to log
	}

	$stmt = mysqli_prepare($db, "UPDATE project_tasks SET $column = ? WHERE task_id = ?") or die("MySQL ERROR: " . mysqli_error($db));
	mysqli_stmt_bind_param($stmt, "si", $new_value, $task_id);
	mysqli_stmt_execute($stmt) or die("MySQL ERROR: " . mysqli_error($db));

	$stream_text = "The $field of the task id <a href='project_task.php?task_id=$task_id'>$task_id</a> has been changed to <b>$new_value</b>";
	$stmt = mysqli_prepare($db, "INSERT INTO project_stream (stream_group, project_id, user_id, text_of_stream, date_added) VALUES ('task', ?, ?, ?, NOW())") or die("MySQL ERROR: " . mysqli_error($db));
	mysqli_stmt_bind_param($stmt, "iis", $task['project_id'], $user_id, $stream_text);
	mysqli_stmt_execute($stmt) or die("MySQL ERROR: " . mysqli_error($db));

	$timeline_text = "$field has been changed to <b>$new_value</b>";
	$stmt = mysqli_prepare($db, "INSERT INTO project_tasks_timeline (task_id, timeline_text, date_added) VALUES (?, ?, NOW())") or die("MySQL ERROR: " . mysqli_error($db));
	mysqli_stmt_bind_param($stmt, "is", $task_id, $timeline_text);
	mysqli_stmt_execute($stmt) or die("MySQL ERROR: " . mysqli_error($db));
}
