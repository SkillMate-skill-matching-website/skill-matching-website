
<?php

header("Content-Type: application/json");

require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Only POST requests are allowed"
    ]);
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$teach = trim($_POST["teach"] ?? "");
$learn = trim($_POST["learn"] ?? "");

if (
    empty($name) ||
    empty($email) ||
    empty($password) ||
    empty($teach) ||
    empty($learn)
) {
    echo json_encode([
        "success" => false,
        "message" => "Please fill in all fields and add both skills"
    ]);
    exit;
}

$conn->begin_transaction();

try {
    // Create the user account
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $name, $email, $hashedPassword);
    $stmt->execute();

    $userId = $conn->insert_id;
    $stmt->close();

    // Save teaching and learning skills
    $skillTypes = [
        ["name" => $teach, "type" => "teaching"],
        ["name" => $learn, "type" => "learning"]
    ];

    foreach ($skillTypes as $item) {
        $skillName = $item["name"];
        $skillType = $item["type"];

        // Reuse the skill if it already exists
        $stmt = $conn->prepare(
            "INSERT INTO skills (skill_name)
             VALUES (?)
             ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)"
        );
        $stmt->bind_param("s", $skillName);
        $stmt->execute();
        $skillId = $conn->insert_id;
        $stmt->close();

        // Link the skill to this user
        $stmt = $conn->prepare(
            "INSERT INTO user_skills (user_id, skill_id, skill_type)
             VALUES (?, ?, ?)"
        );
        $stmt->bind_param("iis", $userId, $skillId, $skillType);
        $stmt->execute();
        $stmt->close();
    }

    $conn->commit();

    echo json_encode([
        "success" => true,
        "message" => "Registration successful",
        "user_id" => $userId
    ]);

} catch (Throwable $e) {
    $conn->rollback();

    echo json_encode([
        "success" => false,
        "message" => "Registration failed. Please check your details and try again."
    ]);
}

$conn->close();

?>
