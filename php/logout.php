<?php
session_start();

// titignan kung naka login
if (isset($_SESSION['unique_id'])) {
    include_once "config.php";
    
    // Sanitize yung logout id para makaiwas sa sql injection
    if (isset($_GET['logout_id'])) {
        $logout_id = mysqli_real_escape_string($conn, $_GET['logout_id']);
        
        // Update yung user status sa "Offline now" sa database
        $status = "Offline now";
        $updateQuery = "UPDATE users SET status = '$status' WHERE unique_id = $logout_id";
        $updateResult = mysqli_query($conn, $updateQuery);
        
        if ($updateResult) {
            // Clear yung session at destroy 
            session_unset();
            session_destroy();
            header("location: ../display/LoginArea.php");
            exit(); 
        }
    }

    
    header("location: ../display/usersArea.php");
    exit();
} else {
   
    header("location: ../display/loginArea.php");
    exit();
}
?>
