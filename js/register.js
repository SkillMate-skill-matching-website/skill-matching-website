// Validate and submit the registration form
var form = document.getElementById("registerForm");

form.addEventListener("submit", async function (e) {
  e.preventDefault();

  var password = document.getElementById("password").value;
  var confirm = document.getElementById("confirm").value;
  var teach = form.querySelector("input[name=teach]").value;
  var learn = form.querySelector("input[name=learn]").value;

  if (password !== confirm) {
    alert("Passwords do not match");
    return;
  }

  if (teach === "" || learn === "") {
    alert("Please add at least one skill you can teach and one you want to learn");
    return;
  }

  try {
    var response = await fetch("../api/register.php", {
      method: "POST",
      body: new FormData(form)
    });

    var data = await response.json();

    if (data.success) {
      alert("Registration successful!");
      window.location.href = "login.html";
    } else {
      alert(data.message || "Registration failed");
    }
  } catch (error) {
    alert("Could not connect to the server. Check that XAMPP is running.");
    console.error(error);
  }
});