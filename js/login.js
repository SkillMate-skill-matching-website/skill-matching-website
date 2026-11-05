
const LOGIN_API_URL = "../api/login.php";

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
            credentials: "same-origin",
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
