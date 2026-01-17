<?php
session_start();
include_once "config.php";

// Fetch new messages
$query = "SELECT * FROM messages WHERE status = 0";
$result = $conn->query($query);

$notifications = array();
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

// Update status of fetched messages to 'read'
$updateQuery = "UPDATE messages SET status = 1 WHERE status = 0";
$conn->query($updateQuery);

// Close the database connection
$conn->close();

// Return notifications as JSON
echo json_encode($notifications);
?>
