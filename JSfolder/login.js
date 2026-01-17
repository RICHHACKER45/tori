const form = document.querySelector(".login form"),
      continueBtn = form.querySelector(".button input"),
      errorText = form.querySelector(".error-txt");

form.addEventListener("submit", (e) => {
    e.preventDefault(); // Prevents the page from refreshing when the form is submitted
});

continueBtn.addEventListener("click", () => {
    const formData = new FormData(form);

    fetch("../php/login.php", {
        method: "POST",
        body: formData,
    })
    .then(response => response.text())
    .then(data => {
        // FIX 1: Correct the logical comparison
        // Trim whitespace to handle hidden characters from PHP (like extra spaces/newlines)
        if (data.trim() === "success") {
            // FIX 2: Correct redirect method
            window.location.href = "usersArea.php";
        } else {
            // Display the error message from PHP if login fails
            errorText.textContent = data;
            errorText.style.display = "block";
        }
    })
    .catch(error => {
        console.error("An error occurred:", error);
    });
});
