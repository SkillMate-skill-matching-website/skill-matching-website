<!DOCTYPE html>
<html>
<head>
    <title>SkillMate Skills Test</title>
</head>
<body>

<h2>Add Skill</h2>

<form id="skillForm">

    <input type="text" id="skill_name" placeholder="Skill Name" required>
    <br><br>

    <input type="text" id="category" placeholder="Category" required>
    <br><br>

    <textarea id="description" placeholder="Description"></textarea>
    <br><br>

    <button type="submit">Add Skill</button>

</form>

<pre id="result"></pre>

<script>

document.getElementById("skillForm").addEventListener("submit", async function(e) {

    e.preventDefault();

    const skill_name = document.getElementById("skill_name").value;
    const category = document.getElementById("category").value;
    const description = document.getElementById("description").value;

    const response = await fetch("api/skills.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            skill_name: skill_name,
            category: category,
            description: description
        })
    });

    const data = await response.json();

    document.getElementById("result").textContent =
        JSON.stringify(data, null, 2);

});

</script>

</body>
</html>