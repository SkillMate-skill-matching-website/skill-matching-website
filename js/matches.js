
document.addEventListener("DOMContentLoaded", async function () {

    const discoverMatches = document.getElementById("discoverMatches");
    const incomingRequests = document.getElementById("incomingRequests");

    if (!discoverMatches || !incomingRequests) {
        console.error("My Matches dropdown containers not found.");
        return;
    }

    // Display incoming requests placeholder
    incomingRequests.innerHTML =
        '<p class="dropdown-item-text text-muted">No requests yet.</p>';

    // Fetch incoming requests (backend integration will come later)

    // Fetch compatible users using PHP session
    try {

        discoverMatches.innerHTML =
            '<p class="dropdown-item-text text-muted">Loading matches...</p>';

        const response = await fetch("../matching/matches.php", {
            credentials: "same-origin"
        });

        if (!response.ok) {
            throw new Error("Could not fetch matches.");
        }

        const data = await response.json();

        if (!data.success || !Array.isArray(data.matches) ||
            data.matches.length === 0) {

            discoverMatches.innerHTML =
                '<p class="dropdown-item-text text-muted">No matches found yet.</p>';
            return;
        }

        discoverMatches.innerHTML = "";

        // Display every compatible user
        data.matches.forEach(function (match) {

            const card = document.createElement("div");
            card.className = "match-dropdown-card";

            const name = document.createElement("h6");
            name.textContent = match.name;

            const teaches = document.createElement("p");
            teaches.textContent = "Can teach you: " + match.they_teach;

            const wants = document.createElement("p");
            wants.textContent = "Wants to learn: " + match.they_want;

            const requestBtn = document.createElement("button");
            requestBtn.type = "button";
            requestBtn.className = "request-btn";
            requestBtn.textContent = "Send Request";

            const status = document.createElement("p");
            status.className = "request-status";

            // Send a real exchange request
            requestBtn.addEventListener("click", async function () {

                requestBtn.disabled = true;
                requestBtn.textContent = "Sending...";

                try {

                    const requestResponse = await fetch("../api/send-request.php", {
                        method: "POST",
                        credentials: "same-origin",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            receiver_id: match.user_id
                        })
                    });

                    const result = await requestResponse.json();

                    status.textContent = result.message;
                    status.style.color = result.success ? "green" : "red";

                    if (result.success) {
                        requestBtn.textContent = "Pending";
                    } else {
                        requestBtn.disabled = false;
                        requestBtn.textContent = "Send Request";
                    }

                } catch (error) {

                    console.error("Request error:", error);

                    status.textContent =
                        "Could not send request. Please try again.";

                    status.style.color = "red";

                    requestBtn.disabled = false;
                    requestBtn.textContent = "Send Request";
                }
            });

            card.append(name, teaches, wants, requestBtn, status);

            discoverMatches.appendChild(card);
        });

    } catch (error) {

        console.error("Error loading matches:", error);

        discoverMatches.innerHTML =
            '<p class="dropdown-item-text text-danger">Could not load matches.</p>';
    }

});
