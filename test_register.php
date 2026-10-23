<!DOCTYPE html>
<html>
<head>
    <title>SkillMate Registration Test</title>
</head>
<body>

<h2>SkillMate Registration Test</h2>

<form method="POST" action="api/register.php">

    <input type="text" name="name" placeholder="Name" required>
    <br><br>

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <button type="submit">Register</button>

</form>

</body>
</html>