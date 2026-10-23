<!DOCTYPE html>
<html>
<head>
    <title>SkillMate Learning Skill Test</title>
</head>
<body>

<h2>Add Learning Skill</h2>

<form id="learningForm">

    <input type="number" id="user_id" value="1" placeholder="User ID" required>
    <br><br>

    <input type="number" id="skill_id" value="1" placeholder="Skill ID" required>
    <br><br>

    <button type="submit">Add Learning Skill</button>

</form>

<pre id="result"></pre>

<script>

document.getElementById("learningForm").addEventListener("submit", async function(e) {

    e.preventDefault();

    const user_id = document.getElementById("user_id").value;
    const skill_id = document.getElementById("skill_id").value;

    const response = await fetch("api/learning_skills.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            user_id: Number(user_id),
            skill_id: Number(skill_id)
        })
    });

    const data = await response.json();

    document.getElementById("result").textContent =
        JSON.stringify(data, null, 2);

});

</script>

</body>
</html>