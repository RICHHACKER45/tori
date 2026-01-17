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
     <div class="top">
         <div class="logo"><span class="ti">T</span><span class="ow">O</span><span class="ar">R</span><span class="ay">I</span></div>
         <button class="menu-hamburger">
			<div class="ham"></div>
			<div class="ham"></div>
			<div class="ham"></div>
		 </button>
		 <div class="nav-links">
			<ul class="top-con">
				 <li><button class="bbt back"><i class="fa fa-angle-double-left"></i></button></li>
				 <li><button class="bbt bBtn"><i class="fas fa-crow"></i></button></li>
				 <li><button onclick="location.replace('notification.php')" class="bbt notif"><i class="fa fa-bell"></i></button></li>
				 <li><button onclick="location.replace('chatAreaG.php')" id="home" class="bbt"><i class="fas fa-globe"></i></button></li>
				 <li><button onclick="location.replace('settings.php')" class="bbt"><i class="fas fa-cog"></i></button></li>
				 <li><a href="../php/logout.php?logout_id=<?php echo $row['unique_id'] ?>" class="logout">Logout</a></li>
			</ul>
		 </div>
		 
		  
		 
    </div>
	
    <div class="userscon">
	  <section class="users">
	    <header>
		
		  <div class="content">
		    <a href="my-info.php?user_id=<?php echo $row['unique_id'] ?>"><img src="../images/<?php echo htmlspecialchars($row['img']); ?>" alt="" loading="lazy"></a>
			<div class="details">
			  <span><?php echo $row['fname'] . " " . $row['lname'] ?></span>
			  <p><?php echo $row['status'] ?></p>
			</div>
		  </div>
		</header>
		
		<div class="search">
		  <span class="text">   Select an user to start chat</span>
		  <input type="text" placeholder="Enter a name to search...">
		  <button id="sbtn"><i class="fas fa-search"></i></button>
		</div>
		<div class="users-list">
		                 
		  
		   
		</div>
	  </section>
	  
	 <div class="mbogart" id="bogart">
	     <div class="hbogart">
	       <img src="../images/bogart.JPG" alt="" loading="lazy">
	       <div class="details">
	         <span>Bogart</span>
		     <p>Active now</p>
	       </div>
	    </div>
		<div class="form">
	   
			
			
		</div>
		<div class="typing-field">
		  <div class="input-data">
		    <input id="data" type="text" placeholder="Type something here..">
			<button id="send-btn"><i class="fab fa-telegram-plane"></i></button>
		  </div>
		</div>
		
	  </div>
	  
	 
	 
   </div>
   <div class="menu-cp">
		<ul class="top-con-cp">
			<li><button  onclick="location.replace('settings.php')" class="bbt"><i class="fas fa-cog"></i>  SETTINGS</button></li>
			<li><button onclick="location.replace('chatAreaG.php')" id="home" class="bbt"><i class="fas fa-globe"></i>  GLOBAL CHAT</button></li>
			<li><button class="bbt bBtn-cp"><i class="fas fa-crow"></i>  BOGART</button></li>
			<li><button class="bbt back-cp"><i class="fa fa-angle-double-left"></i>  BACK</button></li>
			<li><button class="bbt notif-cp"><i class="fa fa-bell"></i>  NOTIFICATION</button></li>
			<li><button onclick="location.replace('info.php?user_id=<?php echo $row['unique_id'] ?>')" class="bbt info"><i class="far fa-user-circle"></i>  ACCOUNT</button></li>
			<li><i class="fa fa-sign-out"></i><a href="../php/logout.php?logout_id=<?php echo $row['unique_id'] ?>" class="logout"> Logout</a></li>
		</ul>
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