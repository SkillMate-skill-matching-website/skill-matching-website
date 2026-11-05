
<?php

// Start PHP session
session_start();

header("Content-Type: application/json");

require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$email = trim($data["email"] ?? "");
$password = $data["password"] ?? "";

if ($email === "" || $password === "") {
    echo json_encode([
        "success" => false,
        "message" => "Email and password are required"
    ]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT id AS user_id, name, email, password
     FROM users
     WHERE email = ?"
);

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid email or password"
    ]);
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user["password"])) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid email or password"
    ]);
    exit;
}

// Regenerate session ID after successful login
session_regenerate_id(true);

// Store logged-in user's details in PHP session
$_SESSION["user_id"] = $user["user_id"];
$_SESSION["user_name"] = $user["name"];
$_SESSION["user_email"] = $user["email"];

echo json_encode([
    "success" => true,
    "message" => "Login successful",
    "user" => [
        "user_id" => $user["user_id"],
        "name" => $user["name"],
        "email" => $user["email"]
    ]
]);

$stmt->close();
$conn->close();

?>
