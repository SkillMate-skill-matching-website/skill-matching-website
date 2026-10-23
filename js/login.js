// TODO: replace with the real path of the PHP login file, e.g. "../api/login.php"
const LOGIN_API_URL = "YOUR_LOGIN_API_URL";

const form = document.getElementById("loginForm");
const errorBox = document.getElementById("loginError");
const submitBtn = document.getElementById("loginBtn");

function showError(message) {
    errorBox.textContent = message;
    errorBox.classList.remove("d-none");
}

form.addEventListener("submit", async function (e) {
    e.preventDefault();
    errorBox.classList.add("d-none");

    // Bootstrap validation (empty / invalid email)
    if (!form.checkValidity()) {
        form.classList.add("was-validated");
        return;
    }

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;

    submitBtn.disabled = true;
    submitBtn.textContent = "Logging in...";

    try {
        const response = await fetch(LOGIN_API_URL, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                email: email,
                password: password
            })
        });

        const data = await response.json();

        if (data.success) {
            sessionStorage.setItem("user_id", data.user.user_id);
            sessionStorage.setItem("user_name", data.user.name);
            sessionStorage.setItem("user_email", data.user.email);
            window.location.href = "matches.html";
        } else {
            showError(data.message || "Login failed. Please try again.");
        }
    } catch (err) {
        showError("Could not reach the server. Please try again.");
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = "Log in";
    }
});