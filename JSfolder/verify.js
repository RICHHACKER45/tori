const otp = document.querySelectorAll(".otp_field");

// Initially focus first input
otp[0].focus();

otp.forEach((field, index) => {
  field.addEventListener("keydown", (e) => {
    if (e.key >= 0 && e.key <= 9) {
      otp[index].value = "";
      setTimeout(() => {
        otp[index + 1].focus();
      }, 4);
    } else if (e.key === "Backspace") {
      setTimeout(() => {
        otp[index - 1].focus();
      }, 4);
    }
  });
});

const form = document.querySelector(".vform form"),
  submitbtn = form.querySelector(".vsub .vbutton"),
  errortxt = form.querySelector(".v-error");

form.onsubmit = (e) => {
  e.preventDefault(); //stops the default action
};
submitbtn.onclick = () => {
  let xhr = new XMLHttpRequest();
  xhr.open("POST", "../php/otp.php", true);
  xhr.onload = () => {
    if (xhr.readyState == XMLHttpRequest.DONE) {
      if (xhr.status == 200) {
        let data = xhr.response.trim(); // .trim() removes hidden spaces/newlines

        // FIX 1: Change the logic to check if it IS success
        if (data === "success") {
          // FIX 2: Standard redirect
          window.location.href = "usersArea.php";
        } else {
          // Display the error message if OTP is wrong
          errortxt.textContent = data;
          errortxt.style.display = "block";
        }
      }
    }
  };
  let formData = new FormData(form);
  xhr.send(formData);
};

