const form = document.querySelector(".login form"),
      continueBtn = form.querySelector(".button input"),
      errorText = form.querySelector(".error-txt");

// Prevent the page from refreshing when the form is submitted
form.onsubmit = (e) => {
    e.preventDefault();
};

continueBtn.onclick = () => {
    // Show loading state
    continueBtn.value = "Sending...";
    continueBtn.disabled = true;

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "../php/sendpass-reset.php", true);
    xhr.onload = () => {
        if (xhr.readyState === XMLHttpRequest.DONE) {
            if (xhr.status === 200) {
                let data = xhr.response.trim();
                
                if (data === "success") {
                    // Redirect to login with a success message
                    location.href = "LoginArea.php?status=emailsent";
                } else {
                    // Show error message on the same page
                    errorText.textContent = data;
                    errorText.style.display = "block";
                    continueBtn.value = "Forgot Password";
                    continueBtn.disabled = false;
                }
            }
        }
    };
    
    let formData = new FormData(form);
    xhr.send(formData);
};
