// Module 3: DOM manipulation and events

function greet() {
  var name = document.getElementById("nameInput").value;

  if (name == "") {
    document.getElementById("greeting").textContent = "Please enter your name!";
  } else {
    document.getElementById("greeting").textContent = "Hello, " + name + "! Welcome to my site.";
  }
}
