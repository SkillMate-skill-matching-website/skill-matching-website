
document.addEventListener("DOMContentLoaded", async function () {

    const discoverMatches = document.getElementById("discoverMatches");
    const incomingRequests = document.getElementById("incomingRequests");

    if (!discoverMatches || !incomingRequests) {
        console.error("My Matches dropdown containers not found.");
        return;
    }

    // Get logged-in user's ID
    const userId = sessionStorage.getItem("user_id");

    if (!userId) {
        window.location.href = "login.html";
        return;
    }

    // Initially show empty incoming requests
    incomingRequests.innerHTML =
        '<p class="dropdown-item-text text-muted">No requests yet.</p>';

    // Temporary demonstration data.
    // Replace this with real incoming requests when backend is ready.
    const demoIncomingRequests = [];

    function displayIncomingRequests(requests) {

        incomingRequests.innerHTML = "";

        if (!requests || requests.length === 0) {
            incomingRequests.innerHTML =
                '<p class="dropdown-item-text text-muted">No requests yet.</p>';
            return;
        }

        requests.forEach(function (request) {

            const card = document.createElement("div");
            card.className = "match-dropdown-card";

            const name = document.createElement("h6");
            name.textContent = request.name;

            const message = document.createElement("p");
            message.textContent = "Wants to connect with you.";

            const acceptBtn = document.createElement("button");
            acceptBtn.type = "button";
            acceptBtn.className = "accept-btn";
            acceptBtn.textContent = "Accept";

            const rejectBtn = document.createElement("button");
            rejectBtn.type = "button";
            rejectBtn.className = "reject-btn";
            rejectBtn.textContent = "Reject";

            const status = document.createElement("p");
            status.className = "request-status";

            acceptBtn.addEventListener("click", function () {
                status.textContent = "You accepted the request!";
                status.style.color = "green";

                acceptBtn.disabled = true;
                rejectBtn.disabled = true;
            });

            rejectBtn.addEventListener("click", function () {
                status.textContent = "You rejected the request.";
                status.style.color = "red";

                acceptBtn.disabled = true;
                rejectBtn.disabled = true;
            });

            const actions = document.createElement("div");
            actions.className = "d-flex gap-2 mt-2";

            actions.append(acceptBtn, rejectBtn);
            card.append(name, message, actions, status);

            incomingRequests.appendChild(card);
        });
    }

    displayIncomingRequests(demoIncomingRequests);

    // Fetch compatible users from existing PHP file
    try {

        discoverMatches.innerHTML =
            '<p class="dropdown-item-text text-muted">Loading matches...</p>';

        const response = await fetch(
            `../matching/matches.php?user_id=${encodeURIComponent(userId)}`
        );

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

            // Both users initially get Send Request
            const requestBtn = document.createElement("button");
            requestBtn.type = "button";
            requestBtn.className = "request-btn";
            requestBtn.textContent = "Send Request";

            const status = document.createElement("p");
            status.className = "request-status";

            requestBtn.addEventListener("click", function () {

                status.textContent = "Request sent! (Demo only)";
                status.style.color = "green";

                requestBtn.textContent = "Pending";
                requestBtn.disabled = true;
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
