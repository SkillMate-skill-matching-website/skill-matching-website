
document.addEventListener("DOMContentLoaded", async function () {
    const matchesContainer = document.getElementById("matchesContainer");

    if (!matchesContainer) {
        console.error("Matches container not found.");
        return;
    }

    matchesContainer.innerHTML = "<p>Loading your matches...</p>";

    try {
        // Temporary test: replace 1 with the logged-in user's actual ID later.
        const userId = sessionStorage.getItem("user_id");

        if (!userId) {
            window.location.href = "login.html";
            return;
        }

        const response = await fetch(
            `../matching/matches.php?user_id=${encodeURIComponent(userId)}`
        );
        const data = await response.json();

        if (!data.success || !data.matches || data.matches.length === 0) {
            matchesContainer.innerHTML = "<p>No matches found yet.</p>";
            return;
        }

        matchesContainer.innerHTML = "";

        data.matches.forEach(function (match) {
            const card = document.createElement("div");
            card.className = "match-card";

            const name = document.createElement("h3");
            name.textContent = match.name;

            const teaches = document.createElement("p");
            teaches.textContent = "Can teach you: " + match.they_teach;

            const wants = document.createElement("p");
            wants.textContent = "Wants to learn: " + match.they_want;

            card.append(name, teaches, wants);
            matchesContainer.appendChild(card);
        });
    } catch (error) {
        console.error("Error loading matches:", error);
        matchesContainer.innerHTML =
            "<p>Could not load matches. Please try again later.</p>";
    }
});
