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
			<div class="info-main info-update-hide">
			<div class="left">
				<div class="pro">
					<img src="../images/<?php echo htmlspecialchars($row['img']);  ?>" alt="">
					<div class="details">
							<span><?php echo $row['fname'] . " " . $row['lname'] ?></span>
							<p>@<?php echo $row['Nickname'] ?></p>
							<span class="fo"><i class='fas fa-users'></i> <?php echo $row['follower_number']; ?> Follower</span>
					</div>
				</div>
			<div class="btn-pro">
		   		<button class="eed"><i class='fas fa-user-edit'></i> Edit Profile</button>
				<button class="backk" onclick="window.history.back(); "><i class='fas fa-reply'></i> Back</button>
			</div>
			<div class="bio">
		   		<p class="text-bio"><?php echo $row['bio'] ?></p>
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
		   		hi
			</div>
		   </div>
	   </div>
       
	   <div class="updatep">
		
		   <form class="update-inner" id="updatena" action="#">
		   		<div class="img-con">
				   <div class="image-container">
						<img src="../images/<?php echo $row['img'] ?>" alt="">
						<input type="hidden" value="<?php echo $row['unique_id'] ?>" name="user" >
						<input type="hidden" value="<?php echo $row['img'] ?>" name="old" >
						<input type="hidden" value="<?php echo $row['lname'] ?>" name="usernem" >
						<input type="hidden" value="<?php echo $row['bio'] ?>" name="ebio" >
						<input type="file" class="file-input" id="picu" name="image" value="defaultDP.jpg">
				   </div>
				</div>
				<div class="input">
				    <p class="cperr">This is error message</p>
					<div class="update-input">
						<label>Change Bio</label>
						<input type="text" value="<?php echo $row['bio'] ?>" name="bio-update" >	
					</div>
					
					<div class="change-btn">
		   				<input type="submit" value="Update" name="submit-change" class="subtn">
						<button class="change-back">Back</button>
					</div>
				</div>
		   </form>
	   </div>
	   

	   <script src="../JSfolder/my-info.js?v=<?php echo time(); ?>"></script>
    </body>
</html>