
<?php

header("Content-Type: application/json");

session_start();

require_once "../includes/db.php";

// Check whether the user is logged in
$sender_id = intval($_SESSION["user_id"] ?? 0);

if ($sender_id <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Please log in first."
    ]);
    exit;
}

// Allow only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Only POST requests are allowed."
    ]);
    exit;
}

// Get the receiver's ID
$data = json_decode(file_get_contents("php://input"), true);
$receiver_id = intval($data["receiver_id"] ?? 0);

if ($receiver_id <= 0 || $receiver_id === $sender_id) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid receiver."
    ]);
    exit;
}

// Verify that the two users have a reciprocal skill match
$sql = "
    SELECT DISTINCT
        my_teaching.skill_id AS offered_skill_id,
        my_learning.skill_id AS wanted_skill_id

    FROM user_skills my_teaching

    JOIN user_skills my_learning
        ON my_teaching.user_id = my_learning.user_id

    JOIN user_skills their_teaching
        ON their_teaching.user_id = ?
        AND their_teaching.skill_id = my_learning.skill_id
        AND their_teaching.skill_type = 'teaching'

    JOIN user_skills their_learning
        ON their_learning.user_id = ?
        AND their_learning.skill_id = my_teaching.skill_id
        AND their_learning.skill_type = 'learning'

    WHERE my_teaching.user_id = ?
      AND my_teaching.skill_type = 'teaching'
      AND my_learning.skill_type = 'learning'
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $receiver_id, $receiver_id, $sender_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "This user is not a valid skill match."
    ]);
    exit;
}

$match = $result->fetch_assoc();

$offered_skill_id = $match["offered_skill_id"];
$wanted_skill_id = $match["wanted_skill_id"];

$stmt->close();

// Prevent duplicate pending requests
$check = $conn->prepare("
    SELECT id
    FROM exchange_requests
    WHERE sender_id = ?
      AND receiver_id = ?
      AND status = 'pending'
");

$check->bind_param("ii", $sender_id, $receiver_id);
$check->execute();

$existing = $check->get_result();

if ($existing->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "message" => "You have already sent a pending request to this user."
    ]);
    exit;
}

$check->close();

// Save the exchange request
$insert = $conn->prepare("
    INSERT INTO exchange_requests
    (sender_id, receiver_id, offered_skill_id, wanted_skill_id)
    VALUES (?, ?, ?, ?)
");

$insert->bind_param(
    "iiii",
    $sender_id,
    $receiver_id,
    $offered_skill_id,
    $wanted_skill_id
);

if ($insert->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Exchange request sent successfully."
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Could not send the exchange request."
    ]);
}

$insert->close();
$conn->close();

?>
