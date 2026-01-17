const form = document.querySelector(".typing-area"),
      inputField = form.querySelector(".input-field"),
      picin = form.querySelector(".imgs"),
      sendBtn = form.querySelector(".tbtnt"),
      sendBtni = form.querySelector(".tbtntimg"),
      like = form.querySelector(".like"),
      fileInput = document.getElementById('custom-file-input'),
      fileNameDisplay = document.getElementById('fileNameDisplay'),
      chatBox = document.querySelector(".chat-box");

$(".ih").hide();
$(".th").hide();
$("#mb").hide();
      


form.onsubmit = (e) => {
   e.preventDefault();
};


function scrollToBottom() {
   chatBox.scrollTop = chatBox.scrollHeight;
}


document.addEventListener("DOMContentLoaded", function() {
   scrollToBottom();
});


sendBtni.onclick = () => {
   const xhr = new XMLHttpRequest();
   xhr.open("POST", "../php/senimg.php", true);
   xhr.onload = () => {
      if (xhr.readyState === XMLHttpRequest.DONE) {
         if (xhr.status === 200) {
            fileInput.value = '';
            fileNameDisplay.textContent = '';
            $(".ih").hide();
            scrollToBottom();
         }
      }
   };
   const formData = new FormData(form);
   xhr.send(formData);
};


sendBtn.onclick = () => {
   const xhr = new XMLHttpRequest();
   xhr.open("POST", "../php/insertChat.php", true);
   xhr.onload = () => {
      if (xhr.readyState === XMLHttpRequest.DONE) {
         if (xhr.status === 200) {
            $(".th").hide();
            inputField.value = "";
            scrollToBottom();
         }
      }
   };
   const formData = new FormData(form);
   xhr.send(formData);
};


like.onclick = () => {
   const xhr = new XMLHttpRequest();
   xhr.open("POST", "../php/insertlike.php", true);
   xhr.onload = () => {
      if (xhr.readyState === XMLHttpRequest.DONE) {
         if (xhr.status === 200) {
            inputField.value = "";
            $("#mb").hide();
            $("#gb").show();
            scrollToBottom();
         }
      }
   };
   const formData = new FormData(form);
   xhr.send(formData);
};


function onPageLoad() {
   console.log("Page was loaded or reloaded.");
   chatBox.classList.add("active");
  
}


window.onload = onPageLoad;


setInterval(() => {
   const xhr = new XMLHttpRequest();
   xhr.open("POST", "../php/GetChat.php", true);
   xhr.onload = () => {
      if (xhr.readyState === XMLHttpRequest.DONE) {
         if (xhr.status === 200) {
            chatBox.innerHTML = xhr.response;
            if (!chatBox.classList.contains("active")) {
               scrollToBottom();
            }
         }
      }
   };
   const formData = new FormData(form);
   xhr.send(formData);
}, 500);




fileInput.addEventListener('change', function(event) {
   event.preventDefault();
   const selectedFile = event.target.files[0];

   if (selectedFile) {
      fileNameDisplay.textContent = selectedFile.name;
      $(".ih").show();
      $(".th").hide();
      $("#mb").hide();
      $("#gb").show();
   } else {
      console.log('No file selected');
   }
});


inputField.addEventListener('input', function() {
   const inputValue = inputField.value;
   const cleanedValue = inputValue.trim();

   if (cleanedValue.length === 0) {
      console.log("Text is empty or contains only whitespace.");
      $(".th").hide();
   } else {
      console.log("Text has meaningful content.");
      $(".th").show();
      $("#mb").hide();
      $("#gb").show();
   }
});




$(document).ready(function(){
   $(".ddd").click(function(){
      $("#mb").show();
      $("#gb").hide();
   });

   $("#bbm").click(function(){
      $("#mb").hide();
      $("#gb").show();
   });

});
