<?php

// Creates an application in BugBuster through its API.
// Returns 'created', 'exists' or 'failed'.
function CreateBugBusterApp($app_name, $app_short_name, $app_descr) {
	$api_host = ($_SERVER['SERVER_NAME'] === 'localhost') ? 'http://localhost/bugbuster' : 'https://bugbuster.tmisura.sk';

	$curl = curl_init();
	curl_setopt_array($curl, [
		CURLOPT_URL => $api_host . '/api/api.php?endpoint=apps',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_TIMEOUT => 5,
		CURLOPT_POST => true,
		CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
		CURLOPT_POSTFIELDS => json_encode([
			'app_name' => $app_name,
			'app_short_name' => $app_short_name,
			'app_descr' => $app_descr,
		]),
	]);
	$response = curl_exec($curl);
	$http_code = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$error = curl_error($curl);
	curl_close($curl);

	$data = json_decode((string) $response, true);
	if (empty($data['success'])) {
		error_log("BugBuster app was not created: HTTP $http_code $error");
		return 'failed';
	}
	return $data['created'] ? 'created' : 'exists';
}
