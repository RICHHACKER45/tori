<?php
session_start();
if (isset($_SESSION['unique_id']) && isset($_POST['outgoing_id']) && isset($_POST['incoming_id'])) {
    include_once "config.php";
    $outgoing_id = mysqli_real_escape_string($conn, $_POST['outgoing_id']);
    $incoming_id = mysqli_real_escape_string($conn, $_POST['incoming_id']);
    $output = "";

    $sql = "SELECT * FROM messages
            LEFT JOIN users ON users.unique_id = messages.outgoing_msg_id
            WHERE (outgoing_msg_id = {$outgoing_id} AND incoming_msg_id = {$incoming_id})
            OR (outgoing_msg_id = {$incoming_id} AND incoming_msg_id = {$outgoing_id}) ORDER BY msg_id";
    $query = mysqli_query($conn, $sql);

    if(mysqli_num_rows($query) > 0){
        while($row = mysqli_fetch_assoc($query)){
            // Escape user-generated content before output
            $msg = htmlspecialchars($row['msg']);
            $img = htmlspecialchars($row['img']);

            if($row['outgoing_msg_id'] === $outgoing_id){//sender
                $directory = '../php/imagesimg';
                $fileNames = scandir($directory);

                if (in_array($row['msg'], $fileNames)) {
                    $output .= '<div class="chat outgoing">
                                <div class="details">
                                    <a href="image.php?image='. urlencode($row['msg']) .'"><img src="../php/imagesimg/' .urlencode($row['msg']) .'" alt="../php/imagesimg/nodp.jpg" loading="lazy"></a>
                                </div>
                            </div>';
                } else {
                    $output .= '<div class="chat outgoing">
                                <div class="details">
                                    <p>'. $msg .'</p>
                                </div>
                            </div>';
                }
            }else{//receiver
                $directory = '../php/imagesimg';
                $fileNames = scandir($directory);

                if (in_array($row['msg'], $fileNames)) {
                    $output .= '<div class="chat incoming">
                                    <img src="../images/'. $img .'" alt="" class="smsg" loading="lazy">
                                    <div class="details">
                                        <a href="image.php?image='. urlencode($row['msg']) .'"><img src="../php/imagesimg/' .urlencode($row['msg']) .'" alt="../php/imagesimg/nodp.jpg" loading="lazy"></a>
                                    </div>
                                </div>';
                } else {
                    $output .= '<div class="chat incoming">
                                    <img src="../images/'. $img .'" alt="" class="smsg" loading="lazy">
                                    <div class="details">
                                        <p>'. $msg .'</p>
                                    </div>
                                </div>';
                }
            }
        }
        echo $output;
    }
}else{
    header("Location: ../LoginArea.php");
}
?>
