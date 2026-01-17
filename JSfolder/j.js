$(document).ready(function() {
    const $sendBtn = $("#send-btn");
    const $data = $("#data");
    const $form = $(".form");
    const $userss = $(".users");
    const $usersearch = $(".users .search");
    const $bogart = $("#bogart");
    const $back = $("#back");
    const $bBtn = $("#bBtn");

    $sendBtn.on("click", function() {
        const value = $data.val().trim(); // Remove leading and trailing whitespace
        if (value.length > 0) {
            const userMsg = '<div class="user-inbox inbox"><div class="msg-header"><p>' + value + '</p></div></div>';
            $form.append(userMsg);
            $data.val('');

            // Use the Fetch API for AJAX requests, and encode data using URLSearchParams
            const formData = new URLSearchParams();
            formData.append('text', value);

            fetch('../php/labyuBogart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(result => {
                const botReply = '<div class="bot-inbox inbox"><img src="../images/bogart.jpg" alt=""><div class="msg-header"><p>' + result + '</p></div></div>';
                $form.append(botReply);
                $form.scrollTop($form[0].scrollHeight);
            })
            .catch(error => {
                console.error('An error occurred:', error);
            });
        }
    });

    $bBtn.click(function() {
        $bogart.show();
        $userss.addClass("show");
        $usersearch.addClass("show");
        $back.show();
        $bBtn.hide();
        alert("You are now talking to Bogart");
    });

    $back.click(function() {
        $bBtn.show();
        $bogart.hide();
        $userss.removeClass("show");
        $usersearch.removeClass("show");
        $bogart.hide();
        $back.hide();
        alert("Bogart will now go back to heaven");
    });
});
