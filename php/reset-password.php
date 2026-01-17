<?php

// Ensure that the token parameter is present and not empty
if (!isset($_GET["token"]) || empty($_GET["token"])) {
    die("Token parameter is missing or empty");
}

$token = $_GET["token"];

// Use a secure cryptographic library for hashing (e.g., password_hash)
$token_hash = hash("sha256", $token);

require "config.php";

$sql = "SELECT * FROM users
        WHERE reset_token_hash = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s", $token_hash);

$stmt->execute();

// Bind the result to variables
$stmt->bind_result($id, $username, $reset_token_hash, $reset_token_expires_at);

// Fetch the first row
if ($stmt->fetch()) {
    // Check if the token has expired
    if (strtotime($reset_token_expires_at) <= time()) {
        die("Token has expired");
    }

    echo "Token is valid and hasn't expired";

    // Optionally, perform additional token usage tracking or user verification here

} else {
    die("Token not found");
}

$stmt->close();
$conn->close();
?>
