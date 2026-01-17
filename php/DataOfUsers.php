<?php
while ($row = mysqli_fetch_assoc($sql)) {
    $statement = mysqli_prepare($conn, "SELECT * FROM messages WHERE (incoming_msg_id = ? OR outgoing_msg_id = ?) AND (outgoing_msg_id = ? OR incoming_msg_id = ?) ORDER BY msg_id DESC LIMIT 1");
    mysqli_stmt_bind_param($statement, "iiii", $row['unique_id'], $row['unique_id'], $outgoing_id, $outgoing_id);
    mysqli_stmt_execute($statement);
    $query2 = mysqli_stmt_get_result($statement);
    $row2 = mysqli_fetch_assoc($query2);

    if (mysqli_num_rows($query2) > 0) {
        $extension = substr($row2['msg'], -4);
        $extension = strtolower($extension);
        $validExtensions = array(".jpg", ".jpeg", ".png", ".gif");
        $result = (in_array($extension, $validExtensions)) ? "Sent a photo" : htmlspecialchars($row2['msg']);
    } else {
        $result = "No message available";
    }

    $msg = (strlen($result) > 28) ? substr($result, 0, 28).'...' : $result;

    if (isset($row2['outgoing_msg_id'])) {
        if ($outgoing_id == $row2['outgoing_msg_id']) {
            $you = "You: " . $msg;
        } else {
            $you = " " . $msg;
        }
    } else {
        $you = $msg;
    }

    $offline = ($row['status'] == "Offline now") ? "offline" : " ";

    $fname = htmlspecialchars($row['fname']);
    $lname = htmlspecialchars($row['lname']);

    $output .= '<a href="chatArea.php?user_id=' . $row['unique_id'] . '&name=' . $row['fname'] . '">
                   <div class="content">
                       <img src="../images/' . htmlspecialchars($row['img']) . '" alt="" loading="lazy">
                       <div class="details">
                           <span>' . $fname . " " . $lname . '</span>
                           <p>' . $you . '</p>
                       </div>
                   </div>
                   <div class="status-dot ' . $offline . '"><i class="fas fa-circle"></i></div>
               </a>';
}
?>
