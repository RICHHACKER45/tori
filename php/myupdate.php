<?php
session_start();
include_once "config.php";

$response = array('success' => false, 'errors' => array());

$id = $_POST['user'];
$name = $_POST['usernem']; 

function validateTextLength($text, $max_length) {
    return strlen($text) <= $max_length;
}

$max_bio_length = 100;
$max_file_size = 1200000;

$bio = $_POST['bio-update'];

if ($_POST['ebio'] !== $bio) {
    if (validateTextLength($bio, $max_bio_length)) {
        $bio = mysqli_real_escape_string($conn, $bio); 
        $sql = "UPDATE users SET bio = '$bio' WHERE unique_id = $id";
    } else {
        $response['errors'][] = "Input exceeds the maximum allowed length of $max_bio_length characters.";
    }
}

if (isset($_FILES['image']['name'])) {
    $img_name = $_FILES['image']['name'];
    $img_size = $_FILES['image']['size'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $img_explode = explode('.', $img_name);
    $img_ext = strtolower(end($img_explode));
    $allowed_extensions = array('png', 'jpeg', 'jpg');
    
    if (in_array($img_ext, $allowed_extensions) ) {
        if ($img_size <= $max_file_size) {
            $time = time();
            $new_img_name = htmlspecialchars($time . $img_name);
            $old = "../images/" . $_POST['old'];

            if(file_exists($old) && unlink($old)){
                if (move_uploaded_file($tmp_name, "../images/" . $new_img_name)) {
                    $sql = "UPDATE users SET img = '$new_img_name' WHERE unique_id = $id";
               } else {
                    $response['errors'][] = "Failed to move uploaded file";
                }
            }
        } else {
            $response['errors'][] = "Image size is too large (" . $img_size . " bytes)";
        }
    }
}

if (!empty($sql) && mysqli_query($conn, $sql)) {
    $response['success'] = true;
    $response['message'] = "Successfully updated";
}

// Sending the response as JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
