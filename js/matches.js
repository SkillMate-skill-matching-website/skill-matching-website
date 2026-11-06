
document.addEventListener("DOMContentLoaded", async function () {
    const matchesContainer = document.getElementById("matchesContainer");

    if (!matchesContainer) {
        console.error("Matches container not found.");
        return;
    }

    matchesContainer.innerHTML = "<p>Loading your matches...</p>";

    try {
        // Fetch matches using the PHP session
        const response = await fetch("../matching/matches.php", {
            credentials: "same-origin"
        });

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

            const actions = document.createElement("div");
            actions.className = "match-actions";

            // Create Send Request button
            const sendRequestBtn = document.createElement("button");
            sendRequestBtn.type = "button";
            sendRequestBtn.className = "send-request-btn";
            sendRequestBtn.textContent = "Send Request";

           // Send request to matched user
            sendRequestBtn.addEventListener("click", async function () {
                sendRequestBtn.disabled = true;
                sendRequestBtn.textContent = "Sending...";

                try {
                    const response = await fetch("../api/send-request.php", {
                        method: "POST",
                        credentials: "same-origin",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            receiver_id: match.user_id
                        })
                    });

                    const result = await response.json();

                    status.textContent = result.message;
                    status.style.color = result.success ? "green" : "red";

                } catch (error) {
                    status.textContent = "Could not send request. Please try again.";
                    status.style.color = "red";
                } finally {
                    sendRequestBtn.disabled = false;
                    sendRequestBtn.textContent = "Send Request";
                }
            });

            const acceptBtn = document.createElement("button");
            acceptBtn.type = "button";
            acceptBtn.className = "accept-btn";
            acceptBtn.textContent = "Accept";

            const rejectBtn = document.createElement("button");
            rejectBtn.type = "button";
            rejectBtn.className = "reject-btn";
            rejectBtn.textContent = "Reject";

            const status = document.createElement("p");
            status.className = "match-status";

            acceptBtn.addEventListener("click", function () {
                status.textContent = "You accepted this match!";
                status.style.color = "green";
                acceptBtn.disabled = true;
                rejectBtn.disabled = true;
            });

            rejectBtn.addEventListener("click", function () {
                status.textContent = "You rejected this match.";
                status.style.color = "red";
                acceptBtn.disabled = true;
                rejectBtn.disabled = true;
            });

            actions.append(sendRequestBtn, acceptBtn, rejectBtn);
            card.append(name, teaches, wants, actions, status);

            matchesContainer.appendChild(card);
        });

    } catch (error) {
        console.error("Error loading matches:", error);
        matchesContainer.innerHTML =
            "<p>Could not load matches. Please try again later.</p>";
    }
});
