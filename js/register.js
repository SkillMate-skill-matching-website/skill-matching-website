
const form = document.getElementById("registerForm");

// Validate and submit the registration form
form.addEventListener("submit", async function (e) {
    e.preventDefault();

    const password = document.getElementById("password").value;
    const confirm = document.getElementById("confirm").value;
    const teach = form.querySelector('input[name="teach"]').value;
    const learn = form.querySelector('input[name="learn"]').value;

    if (password !== confirm) {
        alert("Passwords do not match");
        return;
    }

    if (teach.trim() === "" || learn.trim() === "") {
        alert("Please add at least one skill you can teach and one you want to learn");
        return;
    }

    try {
        const response = await fetch("../api/register.php", {
            method: "POST",
            body: new FormData(form)
        });

        const data = await response.json();

        if (data.success) {
            alert("Registration successful! Please log in.");
            window.location.href = "login.html";
        } else {
            alert(data.message || "Registration failed.");
        }
    } catch (error) {
        console.error("Registration error:", error);
        alert("Could not connect to the server. Check the browser Console.");
    }
});
