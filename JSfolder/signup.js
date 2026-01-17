const form = document.querySelector(".signup form");
const continueBtn = form.querySelector(".button input");
const errorText = form.querySelector(".error-txt");

let isSubmitting = false;

form.addEventListener("submit", (e) => { 
    e.preventDefault();
    handleSignup();
});

continueBtn.addEventListener("click", () => {
    handleSignup();
});

function handleSignup() {
    if (!isSubmitting) {
        isSubmitting = true;
        continueBtn.disabled = true;
        const formData = new FormData(form);
        sendData(formData);
    }
}

async function sendData(formData) {
    try {
        const response = await fetch("../php/Signup.php", {
            method: "POST",
            body: formData,
        });

        if (response.ok) {
            // Use .text() if your PHP echoes a string like "success"
            const data = await response.text();
            console.log("Server Response:", data);

            // FIX: Redirect if data is exactly "success"
            if (data.trim() === "success") {
                window.location.href = "verifyArea.php";
            } else {
                // Display PHP error message (e.g., "Email already exists")
                errorText.textContent = data;
                errorText.style.display = "block";
            }
        } else {
            console.error("Server Error:", response.statusText);
        }
    } catch (error) {
        console.error("Network Error:", error);
    } finally {
        isSubmitting = false;
        continueBtn.disabled = false;
    }
}
