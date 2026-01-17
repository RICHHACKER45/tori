<?php


while ($row = mysqli_fetch_assoc($sql)) {
    // Query to get the last message

            // Extract user data
            $nick = htmlspecialchars($row['Nickname']);
            $fname = htmlspecialchars($row['fname']);
            $lname = htmlspecialchars($row['lname']);
            $id = htmlspecialchars($row['user_id']);



            // Build the HTML for each user
            $sendusers .= '<div class="usersss-wrraper" id=' . $id . '>
                            <a href="info.php?user_id=' . $row['unique_id'] . '&name=' . $row['fname'] . '" class="usersss">
                                    <img src="../images/' . htmlspecialchars($row['img']) . '" alt="" loading="lazy">
                                    <div class="details">
                                        <span>' . $fname . " " . $lname . '</span>
                                        <p>' . "@" . $nick . '</p>
                                    </div>
                            </a>
                            <button>Add friend</button>
                        </div>';
        }
?>
