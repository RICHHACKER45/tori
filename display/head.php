<div class="top">
         <div class="logo"><span class="ti">T</span><span class="ow">O</span><span class="ar">R</span><span class="ay">I</span></div>
         <button class="menu-hamburger">
			<div class="ham"></div>
			<div class="ham"></div>
			<div class="ham"></div>
		 </button>
		 <div class="nav-links">
			<ul class="top-con">
				 <li></li>
				 <li><button onclick="location.replace('usersArea.php')" class="bbt Home"><i class="fa fa-home"></i></button></li>
				 <li><button onclick="location.replace('notification.php')" class="bbt report"><i class="fa fa-exclamation-circle"></i></button></li>
				 <li><button onclick="location.replace('request.php')" class="bbt request"><i class='fas fa-user-friends'></i></button></li>
                 <li><button onclick="location.replace('notification.php')" class="bbt notif"><i class="fa fa-bell"></i></button></li>
				 <li><button onclick="location.replace('notification.php')" class="bbt notif"><i class="fa fa-bell"></i></button></li>
				 <li><a href="../php/logout.php?logout_id=<?php echo $row['unique_id'] ?>" class="logout">Logout</a></li>
			</ul>
		</div>
</div>