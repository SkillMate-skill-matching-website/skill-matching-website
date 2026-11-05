
document.addEventListener("DOMContentLoaded", async function () {
    const matchesContainer = document.getElementById("matchesContainer");

    if (!matchesContainer) {
        console.error("Matches container not found.");
        return;
    }

    matchesContainer.innerHTML = "<p>Loading your matches...</p>";

    try {
        // Get the logged-in user's ID
        const userId = sessionStorage.getItem("user_id");

        if (!userId) {
            window.location.href = "login.html";
            return;
        }

        // Fetch matched users from PHP
        const response = await fetch(
            `../matching/matches.php?user_id=${encodeURIComponent(userId)}`
        );

        const data = await response.json();

        // Check whether matches are available
        if (!data.success || !data.matches || data.matches.length === 0) {
            matchesContainer.innerHTML = "<p>No matches found yet.</p>";
            return;
        }

        matchesContainer.innerHTML = "";

        // Display each matched user
        data.matches.forEach(function (match) {
            const card = document.createElement("div");
            card.className = "match-card";

            // User's name
            const name = document.createElement("h3");
            name.textContent = match.name;

            // Skills the user can teach
            const teaches = document.createElement("p");
            teaches.textContent = "Can teach you: " + match.they_teach;

            // Skills the user wants to learn
            const wants = document.createElement("p");
            wants.textContent = "Wants to learn: " + match.they_want;

            // Create buttons container
            const actions = document.createElement("div");
            actions.className = "match-actions";

            // Create Accept button
            const acceptBtn = document.createElement("button");
            acceptBtn.type = "button";
            acceptBtn.className = "accept-btn";
            acceptBtn.textContent = "Accept";

            // Create Reject button
            const rejectBtn = document.createElement("button");
            rejectBtn.type = "button";
            rejectBtn.className = "reject-btn";
            rejectBtn.textContent = "Reject";

            // Create status message
            const status = document.createElement("p");
            status.className = "match-status";

            // Accept button functionality
            acceptBtn.addEventListener("click", function () {
                status.textContent = "You accepted this match!";
                status.style.color = "green";

                acceptBtn.disabled = true;
                rejectBtn.disabled = true;
            });

            // Reject button functionality
            rejectBtn.addEventListener("click", function () {
                status.textContent = "You rejected this match.";
                status.style.color = "red";

                acceptBtn.disabled = true;
                rejectBtn.disabled = true;
            });

            // Add buttons to the container
            actions.append(acceptBtn, rejectBtn);

            // Add all elements to the match card
            card.append(name, teaches, wants, actions, status);

            // Display the match card
            matchesContainer.appendChild(card);
        });

    } catch (error) {
        console.error("Error loading matches:", error);

        matchesContainer.innerHTML =
            "<p>Could not load matches. Please try again later.</p>";
    }
});
