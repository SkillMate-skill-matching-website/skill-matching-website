<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/db.php";

$method = $_SERVER["REQUEST_METHOD"];


/* =========================
   GET USER CONNECTIONS
   ========================= */

if ($method === "GET") {

    $user_id = $_GET["user_id"] ?? "";

    /* Validate User ID */

    if (
        $user_id === "" ||
        !is_numeric($user_id) ||
        (int)$user_id <= 0
    ) {
        echo json_encode([
            "success" => false,
            "message" => "Valid user ID is required"
        ]);
        exit;
    }

    $user_id = (int)$user_id;


    /* Check whether user exists */

    $userCheck = $conn->prepare(
        "SELECT user_id FROM users WHERE user_id = ?"
    );

    if (!$userCheck) {
        echo json_encode([
            "success" => false,
            "message" => "Failed to prepare user query"
        ]);
        $conn->close();
        exit;
    }

    $userCheck->bind_param("i", $user_id);
    $userCheck->execute();

    $userResult = $userCheck->get_result();

    if ($userResult->num_rows === 0) {
        echo json_encode([
            "success" => false,
            "message" => "User not found"
        ]);

        $userCheck->close();
        $conn->close();
        exit;
    }

    $userCheck->close();


    /* Get connections */

    $stmt = $conn->prepare(
        "SELECT 
            uc.id,
            uc.follower_id,
            uc.following_id,
            uc.created_at,
            u.name,
            u.email
         FROM user_connections uc
         JOIN users u ON uc.following_id = u.user_id
         WHERE uc.follower_id = ?"
    );

    if (!$stmt) {
        echo json_encode([
            "success" => false,
            "message" => "Failed to prepare connection query"
        ]);

        $conn->close();
        exit;
    }

    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $result = $stmt->get_result();

    $connections = [];

    while ($row = $result->fetch_assoc()) {
        $connections[] = $row;
    }

    echo json_encode([
        "success" => true,
        "connections" => $connections
    ]);

    $stmt->close();
    $conn->close();
    exit;
}


/* =========================
   FOLLOW / CONNECT USER
   ========================= */

if ($method === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    /* Check JSON data */

    if (!is_array($data)) {
        echo json_encode([
            "success" => false,
            "message" => "Invalid request data"
        ]);
        exit;
    }

    $follower_id = $data["follower_id"] ?? "";
    $following_id = $data["following_id"] ?? "";


    /* Validate IDs */

    if (
        $follower_id === "" ||
        $following_id === "" ||
        !is_numeric($follower_id) ||
        !is_numeric($following_id) ||
        (int)$follower_id <= 0 ||
        (int)$following_id <= 0
    ) {
        echo json_encode([
            "success" => false,
            "message" => "Valid follower ID and following ID are required"
        ]);
        exit;
    }

    $follower_id = (int)$follower_id;
    $following_id = (int)$following_id;


    /* Prevent following yourself */

    if ($follower_id === $following_id) {

        echo json_encode([
            "success" => false,
            "message" => "You cannot connect with yourself"
        ]);

        exit;
    }


    /* Check follower exists */

    $followerCheck = $conn->prepare(
        "SELECT user_id FROM users WHERE user_id = ?"
    );

    if (!$followerCheck) {
        echo json_encode([
            "success" => false,
            "message" => "Failed to prepare follower query"
        ]);

        $conn->close();
        exit;
    }

    $followerCheck->bind_param("i", $follower_id);
    $followerCheck->execute();

    $followerResult = $followerCheck->get_result();

    if ($followerResult->num_rows === 0) {

        echo json_encode([
            "success" => false,
            "message" => "Follower user not found"
        ]);

        $followerCheck->close();
        $conn->close();
        exit;
    }

    $followerCheck->close();


    /* Check following user exists */

    $followingCheck = $conn->prepare(
        "SELECT user_id FROM users WHERE user_id = ?"
    );

    if (!$followingCheck) {
        echo json_encode([
            "success" => false,
            "message" => "Failed to prepare following user query"
        ]);

        $conn->close();
        exit;
    }

    $followingCheck->bind_param("i", $following_id);
    $followingCheck->execute();

    $followingResult = $followingCheck->get_result();

    if ($followingResult->num_rows === 0) {

        echo json_encode([
            "success" => false,
            "message" => "Following user not found"
        ]);

        $followingCheck->close();
        $conn->close();
        exit;
    }

    $followingCheck->close();


    /* Check whether connection already exists */

    $check = $conn->prepare(
        "SELECT id
         FROM user_connections
         WHERE follower_id = ? AND following_id = ?"
    );

    if (!$check) {
        echo json_encode([
            "success" => false,
            "message" => "Failed to prepare connection check"
        ]);

        $conn->close();
        exit;
    }

    $check->bind_param(
        "ii",
        $follower_id,
        $following_id
    );

    $check->execute();

    $result = $check->get_result();

    if ($result->num_rows > 0) {

        echo json_encode([
            "success" => false,
            "message" => "Connection already exists"
        ]);

        $check->close();
        $conn->close();
        exit;
    }

    $check->close();


    /* Insert connection */

    $stmt = $conn->prepare(
        "INSERT INTO user_connections
        (follower_id, following_id)
        VALUES (?, ?)"
    );

    if (!$stmt) {
        echo json_encode([
            "success" => false,
            "message" => "Failed to prepare insert query"
        ]);

        $conn->close();
        exit;
    }

    $stmt->bind_param(
        "ii",
        $follower_id,
        $following_id
    );


    if ($stmt->execute()) {

        echo json_encode([
            "success" => true,
            "message" => "Connection added successfully",
            "connection_id" => $stmt->insert_id
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Failed to add connection"
        ]);
    }

    $stmt->close();
    $conn->close();
    exit;
}


/* =========================
   INVALID METHOD
   ========================= */

echo json_encode([
    "success" => false,
    "message" => "Invalid request method"
]);

$conn->close();

?>