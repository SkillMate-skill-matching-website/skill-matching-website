
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

require_once "../includes/db.php";

// Get the user ID
session_start();

// Get logged-in user ID from PHP session
$user_id = intval($_SESSION["user_id"] ?? 0);

if ($user_id <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "A valid user_id is required"
    ]);
    exit;
}

// Find reciprocal skill matches
$sql = "
    SELECT DISTINCT
        u.id AS user_id,
        u.name,

        my_teaching.skill_id AS my_teaching_skill_id,
        my_learning.skill_id AS my_learning_skill_id,

        their_teaching.skill_id AS their_teaching_skill_id,
        their_learning.skill_id AS their_learning_skill_id,

        offered.skill_name AS they_teach,
        wanted.skill_name AS they_want

    FROM user_skills my_teaching

    JOIN user_skills my_learning
        ON my_teaching.user_id = my_learning.user_id

    JOIN user_skills their_teaching
        ON their_teaching.skill_id = my_learning.skill_id
        AND their_teaching.skill_type = 'teaching'

    JOIN user_skills their_learning
        ON their_learning.user_id = their_teaching.user_id
        AND their_learning.skill_id = my_teaching.skill_id
        AND their_learning.skill_type = 'learning'

    JOIN users u
        ON u.id = their_teaching.user_id

    JOIN skills offered
        ON offered.id = their_teaching.skill_id

    JOIN skills wanted
        ON wanted.id = their_learning.skill_id

    WHERE my_teaching.user_id = ?
      AND my_teaching.skill_type = 'teaching'
      AND my_learning.skill_type = 'learning'
      AND u.id != ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();

$result = $stmt->get_result();

$matches = [];

while ($row = $result->fetch_assoc()) {
    $matches[] = $row;
}

echo json_encode([
    "success" => true,
    "matches" => $matches
]);

$stmt->close();
$conn->close();
?>
