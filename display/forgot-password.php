<?php
    session_start();
    // Redirect if already logged in
    if(isset($_SESSION['unique_id'])){
        header("location: usersArea.php");
        exit();
    }
?>

<?php include_once "../php/ulokohehe.php"?>
 <body>
   <div class="slcon">
    <div class="wrapper">
      <section class="form login">
        <header>Tori</header>
        <!-- Form action set to # so JavaScript can intercept it -->
        <form action="#" autocomplete="off">
          <div class="error-txt"></div>
          
            <div class="field input">
              <label>Email Address</label>
              <input type="email" placeholder="Enter your email" name="Email" required>
              <span class="fa fa-envelope"></span>
            </div>
            
            <div class="field button">
              <input type="submit" value="Send Reset Link">
            </div>
        </form>
        <div class="link">Remembered your password? <a href="LoginArea.php">Login now</a></div>
      </section>
    </div>
   </div>
    
    <!-- JavaScript Files -->
    <script src="../JSfolder/SHpass.js"></script>
    <script src="../JSfolder/forgotMe.js"></script>
 </body>
</html>
