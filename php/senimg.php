<?php
session_start();
	if(isset($_SESSION['unique_id'])){
		include_once "config.php";
		$outgoing_id = mysqli_real_escape_string($conn, $_POST['outgoing_id']);
		$incoming_id = mysqli_real_escape_string($conn, $_POST['incoming_id']);
                    
        if(!empty($_FILES['imgs'])){
            
                $img_name = $_FILES['imgs']['name'];
                $img_type = $_FILES['imgs']['type'];
                $tmp_name = $_FILES['imgs']['tmp_name'];
                
                $img_explode = explode('.', $img_name);
                $img_ext = end($img_explode);
                
                $extensions = ['png', 'jpeg', 'jpg'];
                if(in_array($img_ext, $extensions) === true){
                    $time = time();
                    $new_img_name = urlencode($time.$img_name);
                    
                    if(move_uploaded_file($tmp_name, "../php/imagesimg/".$new_img_name)){
                        
                        
                        $sql = mysqli_query($conn, "INSERT INTO messages (incoming_msg_id, outgoing_msg_id, msg)
                                    VALUES ({$incoming_id}, {$outgoing_id}, '{$new_img_name}')") or die();
                        
                        
                    }
                }
                
            
        }                
                    
        }else{
            header("../LoginArea.php");
        }          
                    
                   


?>