<?php
    session_start();
	if(!isset($_SESSION['unique_id'])){
		session_destroy();
		header("location: LoginArea.php");
	}

	if($_GET['user_id'] == $_SESSION['unique_id']){
		session_destroy();
		header("location: LoginArea.php");
	}
?>

<?php include_once "../php/ulokohehe.php"?>
 <body>
   <div class="Mconchat">
    <div class="chatWrapper">
	  <section class="chat-area">
	    <header>
		<?php
		  include_once "../php/config.php";
		   $user_id = mysqli_real_escape_string($conn, $_GET['user_id']);
		   $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$user_id}");
		   if(mysqli_num_rows($sql) > 0){
			   $row = mysqli_fetch_assoc($sql);
		   }
		?>
		<div class="left">
		  <a href="usersArea.php" class="back-icon"><i class="fas fa-arrow-left"></i></a>
		  <a href="info.php?user_id=<?php echo $row['unique_id'] ?>"><img src="../images/<?php echo $row['img'] ?>" alt=""></a>
			   <div class="details">
			      <span><?php echo $row['fname'] . " " . $row['lname'] ?></span>
			      <p><?php echo $row['status'] ?></p>
			   </div>
		</div>
		<div class="right">
			<button class="ddd"><i class="fa fa-ellipsis-v"></i></button>
		</div>
		
		  
		</header>
		<div class="menubtn" id="mb">
			<div class="in">
				<button onclick="location.replace('info.php?user_id=<?php echo $row['unique_id'] ?>')">PROFILE</button>
				<button>DELETE CONVERSATION</button>
				<button id="bbm">CANCEL</button>
		   </div>
	     </div>
		<div class="chat-box" id="gb">
		

		</div>
		
			<form action="#" class="typing-area" autocomplete="off">
			<input type="text" name="outgoing_id" value="<?php echo $_SESSION['unique_id']; ?>"  hidden>
			<input type="text" name="incoming_id" value="<?php echo $user_id; ?>" hidden>
		
			<p id="fileNameDisplay"></p> 
			<div class="tpi">
			    
		    	<label for="custom-file-input" class="custom-file-label"><i class="	fas fa-images"></i></label>
                <input type="file" id="custom-file-input" class="hidden-file-input" name="imgs">
				<input type="text" name="message" class="input-field" placeholder="Type a message here...">
				<button class="tbtnt th"><i class="fab fa-telegram-plane"></i></button>
				<button class="tbtntimg ih"><i class="material-icons">&#xe432;</i></button>
				<input type="text" name="like" value="👍" hidden>
				<button class="like"><i class="fa fa-thumbs-up"></i></button>
		    </div>
			</form>
		
	  </section>
	</div>
   </div>
   
	
	<script src="../JSfolder/Chat.js?v=<?php echo time(); ?>"></script>
 </body>
</html>


