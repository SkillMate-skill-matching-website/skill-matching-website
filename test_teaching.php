<!DOCTYPE html>
<html>
<head>
    <title>SkillMate Teaching Skill Test</title>
</head>
<body>

<h2>Add Teaching Skill</h2>

<form id="teachingForm">

    <input type="number" id="user_id" value="1" required>
    <br><br>

    <input type="number" id="skill_id" value="1" required>
    <br><br>

    <button type="submit">Add Teaching Skill</button>

</form>

<pre id="result"></pre>

<script>

document.getElementById("teachingForm").addEventListener("submit", async function(e) {

    e.preventDefault();

    const user_id = document.getElementById("user_id").value;
    const skill_id = document.getElementById("skill_id").value;

    const response = await fetch("api/teaching_skills.php", {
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