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
    <div class="reqcon">
           <div class="title-con">
                <h2 class="title">Friend Request</h2>
                <button onclick="location.replace('search_friend.php')" class="bbt find_friend"><i class="fa fa-search-plus"></i></button>
           </div>
           <div class="listofrequest">
                  <div class="usersss-wrraper">
                      <a href="info.php?user_id=' . $row['unique_id'] . '&name=' . $row['fname'] . '" class="usersss">
                              <img src="../images/defaultDP.jpg" alt="" loading="lazy">
                              <div class="details">
                                  <span>Rod adrian villaflor</span>
                                  <p>@arreii</p>
                              </div>
                      </a>
                      <div class="w-btn-fr">
                         <button class="Accept">Accept</button>
                         <button class="Declined">Declined</button>
                      </div>
                  </div>
           </div>
    </div>

   
  
   <footer class="paa" style="text-align: center; padding: 17px 0; background-color: #212121;">
    <p style="margin: 0; font-size: 0.9rem; color: #ffffff;">&copy; 2023 Tori Chat. All rights reserved.</p>
  </footer>
</div>
	<script src="../JSfolder/users.js?v=<?php echo time(); ?>"></script>
	<script src="../JSfolder/pgrmbogart.js?v=<?php echo time(); ?>"></script>
	<script src="../JSfolder/notif.js?v=<?php echo time(); ?>"></script>
 </body>
</html>