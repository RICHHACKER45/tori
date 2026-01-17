<?php
session_start();
include_once "config.php";

$response = array('success' => false, 'message' => '');



// Sending the response as JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
