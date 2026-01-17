<?php
    session_start();
	if(!isset($_SESSION['unique_id'])){
		header("location: LoginArea.php");
	}
?>

<?php include_once "../php/ulokohehe.php"?>
 <body>
   <div class="picon">
        <button><i class="fa fa-close" onclick="window.history.back(); "></i></button>
        <img src="../php/imagesimg/<?php echo urlencode($_GET['image']); ?>">
   </div>
	
	<script src="../JSfolder/Chat.js?v=<?php echo time(); ?>"></script>
 </body>
</html>