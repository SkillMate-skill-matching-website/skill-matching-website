// Checks the register form before it is sent
var form = document.getElementById("registerForm");

form.addEventListener("submit", function (e) {
  var password = document.getElementById("password").value;
  var confirm = document.getElementById("confirm").value;
  var teach = form.querySelector("input[name=teach]").value;
  var learn = form.querySelector("input[name=learn]").value;

  if (password !== confirm) {
    alert("Passwords do not match");
    e.preventDefault();
  } else if (teach === "" || learn === "") {
    alert("Please add at least one skill you can teach and one you want to learn");
    e.preventDefault();
  }
});