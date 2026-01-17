<?php
    session_start();
	if(!isset($_SESSION['unique_id'])){
		header("location: LoginArea.php");
	}

   
?>

<?php include_once "../php/ulokohehe.php"?>
    <body>
        <?php
		  include_once "../php/config.php";
		   $user_id = mysqli_real_escape_string($conn, urlencode($_GET['user_id']));
		   $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$user_id}");
		   if(mysqli_num_rows($sql) > 0){
			   $row = mysqli_fetch_assoc($sql);
		   }
		?>
			<div class="info-main">
			<div class="left">
				<div class="pro">
					<img src="../images/<?php echo $row['img'] ?>" alt="../images/nodpsilatamgabroken.jpg">
					<div class="details">
							<span><?php echo $row['fname'] . " " . $row['lname'] ?></span>
							<p>@<?php echo $row['Nickname'] ?></p>
                            <span class="fo"><i class='fas fa-users'></i> <?php echo $row['follower_number']; ?> Follower</span>
					</div>
				</div>
			<div class="btn-pro">
		   		
                <button class="eedi" id="ufbtn"><i class="fas fa-user-plus"></i> Unfollow</button>
                <button class="eedi" id="folbtn"><i class="fas fa-user-plus"></i> follow</button>
				<button class="backk" onclick="window.history.back(); "><i class='fas fa-reply'></i> Back</button>
				<button class="chatme" onclick="location.replace('chatArea.php?user_id=<?php echo $row['unique_id'] ?>&name=<?php echo $row['fname'] ?>')"><i class='fas fa-comment'></i></button>
			</div>
			<div class="bio">
		   		<p class="text-bio"></p>
			</div>
			<p class="user-friend"><i class='fas fa-user-friends'></i> Friends</p>
			<div class="users-list friend-list">

			<a href="chatArea.php?user_id=' . $row['unique_id'] . '&name=' . $row['fname'] . '">
                   <div class="content">
                       <img src="../images/DefaultDP.jpg" alt="" loading="lazy">
                       <div class="details">
                           <span>Rod Adrian Villaflor</span>
						   <p>Hi, we are not friends</p>
                       </div>
                   </div>
                   <div class="status-dot ' . $offline . '"><i class="fas fa-circle"></i></div>
            </a>

			<a href="chatArea.php?user_id=' . $row['unique_id'] . '&name=' . $row['fname'] . '">
                   <div class="content">
                       <img src="../images/DefaultDP.jpg" alt="" loading="lazy">
                       <div class="details">
                           <span>Rod Adrian Villaflor</span>
						   <p>Hi, we are not friends</p>
                       </div>
                   </div>
                   <div class="status-dot ' . $offline . '"><i class="fas fa-circle"></i></div>
            </a>

			<a href="chatArea.php?user_id=' . $row['unique_id'] . '&name=' . $row['fname'] . '">
                   <div class="content">
                       <img src="../images/DefaultDP.jpg" alt="" loading="lazy">
                       <div class="details">
                           <span>Rod Adrian Villaflor</span>
						   <p>Hi, we are not friends</p>
                       </div>
                   </div>
                   <div class="status-dot ' . $offline . '"><i class="fas fa-circle"></i></div>
            </a>

			<a href="chatArea.php?user_id=' . $row['unique_id'] . '&name=' . $row['fname'] . '">
                   <div class="content">
                       <img src="../images/DefaultDP.jpg" alt="" loading="lazy">
                       <div class="details">
                           <span>Rod Adrian Villaflor</span>
						   <p>Hi, we are not friends</p>
                       </div>
                   </div>
                   <div class="status-dot ' . $offline . '"><i class="fas fa-circle"></i></div>
            </a>

			<a href="chatArea.php?user_id=' . $row['unique_id'] . '&name=' . $row['fname'] . '">
                   <div class="content">
                       <img src="../images/DefaultDP.jpg" alt="" loading="lazy">
                       <div class="details">
                           <span>Rod Adrian Villaflor</span>
						   <p>Hi, we are not friends</p>
                       </div>
                   </div>
                   <div class="status-dot ' . $offline . '"><i class="fas fa-circle"></i></div>
            </a>

			<a href="chatArea.php?user_id=' . $row['unique_id'] . '&name=' . $row['fname'] . '">
                   <div class="content">
                       <img src="../images/DefaultDP.jpg" alt="" loading="lazy">
                       <div class="details">
                           <span>Rod Adrian Villaflor</span>
						   <p>Hi, we are not friends</p>
                       </div>
                   </div>
                   <div class="status-dot ' . $offline . '"><i class="fas fa-circle"></i></div>
            </a>

			</div>
		   </div>
		   <div class="right">
		   		<div class="right-nav">

				</div>
		   </div>
	   </div>
       <script src="../JSfolder/info.js?v=<?php echo time(); ?>"></script>
       <script src="../JSfolder/sfr-controller.js?v=<?php echo time(); ?>"></script>
    </body>
</html>