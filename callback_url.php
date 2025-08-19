<?php
// callback_url.php
header("Content-Type: application/json");

// Get JSON input from Safaricom
$data = file_get_contents("php://input");
$logFile = "Mpesacallback.json";

// Save response for debugging
file_put_contents($logFile, $data, FILE_APPEND);

echo json_encode(["ResultCode" => 0, "ResultDesc" => "Callback received successfully"]);
?>
