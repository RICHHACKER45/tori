<?php
session_start();


if (empty($_SESSION['unique_id'])) {
    header("Location: LoginArea.php");
    exit();
}

include_once "../php/config.php";


$stmt = $conn->prepare("SELECT verification_status FROM users WHERE unique_id = ?");
$stmt->bind_param("s", $_SESSION['unique_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    if ($row['verification_status'] !== 'Verified') {
        header("Location: verifyArea.php");
		exit();
	}
}

$stmt->close();
?>




<?php include_once "../php/ulokohehe.php"?>
 <body>
   <div class="mcon">
     <?php
		   include_once "../php/config.php";
		   $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
		   if(mysqli_num_rows($sql) > 0){
			   $row = mysqli_fetch_assoc($sql);
		   }
	?>
    <?php include_once "head.php"?>
        <div class="sfcon">
            <div class="search">
                <span class="text"> Select an user </span>
                <input type="text" placeholder="Enter a name to search...">
                <button id="sbtn"><i class="fas fa-search"></i></button>
            </div>
            <div class="all-users-list" id="container">
                
            
                
            </div>
        </div>
    
  
   <footer class="paa" style="text-align: center; padding: 17px 0; background-color: #212121;">
    <p style="margin: 0; font-size: 0.9rem; color: #ffffff;">&copy; 2023 Tori Chat. All rights reserved.</p>
  </footer>
</div>
	<script src="../JSfolder/search-friend.js?v=<?php echo time(); ?>"></script>
	<script src="../JSfolder/pgrmbogart.js?v=<?php echo time(); ?>"></script>
	<script src="../JSfolder/notif.js?v=<?php echo time(); ?>"></script>
 </body>
</html>