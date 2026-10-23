<!DOCTYPE html>
<html>
<head>
    <title>SkillMate Login Test</title>
</head>
<body>

<h2>SkillMate Login Test</h2>

<form id="loginForm">

    <input type="email" id="email" placeholder="Email" required>
    <br><br>

    <input type="password" id="password" placeholder="Password" required>
    <br><br>

    <button type="submit">Login</button>

</form>

<p id="result"></p>

<script>

document.getElementById("loginForm").addEventListener("submit", async function(e) {

    e.preventDefault();

    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;

    const response = await fetch("api/login.php", {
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

    document.getElementById("result").innerText =
        JSON.stringify(data, null, 2);

});

</script>

</body>
</html>