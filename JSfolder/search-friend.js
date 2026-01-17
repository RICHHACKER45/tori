const searchBar = document.querySelector(".sfcon .search input"),
      searchBtn = document.querySelector(".sfcon .search button"),
	  userList = document.querySelector(".sfcon .all-users-list");

	  
	  
 searchBtn.onclick = ()=>{
	 searchBar.classList.toggle("active");
	 searchBar.focus();
	 searchBtn.classList.toggle("active");
	 searchBar.value = "";
 }
 
 searchBar.onkeyup = ()=>{
	 let searchTerm = searchBar.value
	 //ito yung code para mapigilan sa pagtago yung DataOfUsers
	 if(searchTerm != " "){
		 searchBar.classList.add("active");
		
	 }else{
		 searchBar.classList.remove("active");
		 
	 }
	 //---hakdog---
	

	 let xhr = new XMLHttpRequest();
		 xhr.open("POST", "../php/search-list.php", true);
		 xhr.onload = ()=>{
			 if(xhr.readyState === XMLHttpRequest.DONE){
				 if(xhr.status === 200){
					 let data = xhr.response;
					 userList.innerHTML = data;
			     }
			 }
		 }
		 xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
		 xhr.send("searchTerm=" + searchTerm); //sesend sa users.php 
 }
 
 
	 let xhr = new XMLHttpRequest();
		 xhr.open("GET", "../php/users-list.php", true);
		 xhr.onload = ()=>{
			 if(xhr.readyState === XMLHttpRequest.DONE){
				 if(xhr.status === 200){
					 let data = xhr.response;
					 if(!searchBar.classList.contains("active")){//condition para di magtago ang DataOfUsers
					 userList.innerHTML = data;
					 }
				 }
			 }
		 }
		 xhr.send(); //sesend sa users.php 
 


  // Function to shuffle div elements within .maincintainer by their IDs
  function shuffleDivs() {
	const container = document.querySelector('.all-users-list');
	const divs = Array.from(container.querySelectorAll('.usersss-wrraper'));

	for (let i = divs.length - 1; i > 0; i--) {
		const j = Math.floor(Math.random() * (i + 1));
		[divs[i], divs[j]] = [divs[j], divs[i]];
	}

	// Remove all divs from the container
	divs.forEach(div => container.removeChild(div));
	
	// Append the shuffled divs back to the container
	divs.forEach(div => container.appendChild(div));
}

// Call the shuffleDivs function after the document is fully loaded
document.addEventListener('DOMContentLoaded', function () {
	shuffleDivs();
});
