<?php
    session_start();
	if(!isset($_SESSION['unique_id'])){
		header("location: LoginArea.php");
	}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background-color: #f0f0f0;
      font-family: Arial, sans-serif;
    }

    .loading-container {
      text-align: center;
    }

    .loading-message {
      font-size: 24px;
      margin-bottom: 20px;
    }

    .loader {
      border: 8px solid #f3f3f3;
      border-top: 8px solid #3498db;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      animation: spin 2s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
  <title>Loading Page</title>
</head>
<body>
  <div class="loading-container">
    <div class="loading-message">Di pa ito done gawin(please speaking on english)</div>
    <div class="loader"></div>
  </div>
  <script>
    // You can add any JavaScript logic here if needed
  </script>
</body>
</html>
