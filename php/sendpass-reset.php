<?php
    require "config.php";

    // 1. Get and Validate Email
    $email = $_POST["Email"] ?? '';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Please enter a valid email address.";
        exit();
    }

    // 2. Generate Token and Expiry (30 mins from now)
    // Cryptographically secure token for 2026 standards
    $token = bin2hex(random_bytes(16));
    $token_hash = hash("sha256", $token);
    $expiry = date("Y-m-d H:i:s", time() + 60 * 30);

    // 3. Update Database using Prepared Statements
    // Ensure your table 'users' has 'reset_token_hash' and 'reset_token_expires_at' columns
    $sql = "UPDATE users 
            SET reset_token_hash = ?,
                reset_token_expires_at = ?
            WHERE email = ?";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $token_hash, $expiry, $email);
    $stmt->execute();

    // 4. Check if the email actually exists and was updated
    if ($stmt->affected_rows > 0) {
        $mail = require __DIR__ . "/mailer.php";
        
        $mail->setFrom('tori.team.message@gmail.com', 'Tori');
        $mail->addAddress($email);
        $mail->Subject = 'Password Reset Request';
        $mail->isHTML(true); // Must be true for the <a> tag link to work
        
        // Use full URL with http:// for local testing
        $reset_link = "http://localhost/Tori/display/reset-password.php?token=$token";
        
        $mail->Body = "Click the link below to reset your password. This link expires in 30 minutes:<br><br>
                       <a href='$reset_link'>$reset_link</a>";
        
        try {
            if($mail->send()) {
                // SUCCESS: JS expects exactly this string
                echo "success"; 
            } else {
                echo "Mailer error: " . $mail->ErrorInfo;
            }
        } catch (Exception $e) {
            echo "Message could not be sent. Error: {$e->getMessage()}";
        }
    } else {
        // SECURITY TIP: In production, you might want to echo "success" here too
        // to prevent hackers from knowing which emails are registered.
        echo "No account found with that email address.";
    }
    
    // Always exit to prevent extra whitespace or text from being sent
    exit();
?>
