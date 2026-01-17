const form = document.querySelector(".update-inner");
const errorText = form.querySelector(".cperr");
const continueBtn = form.querySelector(".change-btn input");
const button = document.getElementById("fbtn");


$(".updatep").hide(10);

$(document).ready(function(){
    $(".eed").click(function(){
        $(".updatep").show(10);
        $(".info-update-hide").hide();
        
    });

    $(".change-back").click(function(){
        $(".updatep").hide();
        $(".info-update-hide").show();
       
    });

    function resetFormState() {
        errorText.style.display = "none";
    }
});





let isSubmitting = false;

form.addEventListener("submit", (e) => { 
    e.preventDefault();
     if (!isSubmitting) {
        isSubmitting = true;
        continueBtn.disabled = true;
        const formData = new FormData(form);
        sendData(formData);
    }
});

continueBtn.addEventListener("click", () => {
    if (!isSubmitting) {
        isSubmitting = true;
        continueBtn.disabled = true;
        sendData(new FormData(form));
    }
});



async function sendData(formData) {
    try {
        const response = await fetch("../php/myupdate.php", {
            method: "POST",
            body: formData,
        });

        if (response.ok) {
            const data = await response.json();
            console.log(data);

            if (data.success) {
                errorText.textContent = "Profile updated";
                errorText.style.display = "block";
                location.reload();
            }else if(data.success == false){
                errorText.textContent = "you can edit your profile";
                errorText.style.color = "green";
                errorText.style.display = "block";
            }else {
                errorText.textContent = data.errors;
                errorText.style.display = "block";
            }
        } else {
            console.error("Error:", response.statusText);
        }
    } catch (error) {
        console.error("Error:", error);
    } finally {
        isSubmitting = false;
        continueBtn.disabled = false;
    }
}
















