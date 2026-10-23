<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/db.php";


/* =========================
   GET USER MATCHES
   ========================= */

if ($_SERVER["REQUEST_METHOD"] === "GET") {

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


    /*
       Find users who TEACH skills
       that the current user WANTS TO LEARN.
    */

    $stmt = $conn->prepare(
        "SELECT DISTINCT
            u.user_id,
            u.name,
            u.email,
            s.skill_id,
            s.skill_name,
            s.category,
            s.description
         FROM user_learning_skills ul
         JOIN skills s
            ON ul.skill_id = s.skill_id
         JOIN user_teaching_skills ut
            ON ut.skill_id = s.skill_id
         JOIN users u
            ON ut.user_id = u.user_id
         WHERE ul.user_id = ?
         AND ut.user_id != ?
         ORDER BY u.name ASC"
    );


    /* Check if query preparation failed */

    if (!$stmt) {

        echo json_encode([
            "success" => false,
            "message" => "Failed to prepare database query"
        ]);

        $conn->close();
        exit;
    }


    $stmt->bind_param(
        "ii",
        $user_id,
        $user_id
    );


    /* Execute query */

    if (!$stmt->execute()) {

        echo json_encode([
            "success" => false,
            "message" => "Failed to fetch matches"
        ]);

        $stmt->close();
        $conn->close();
        exit;
    }


    $result = $stmt->get_result();

    $matches = [];


    while ($row = $result->fetch_assoc()) {

        $matches[] = $row;
    }


    /* Return matches */

    echo json_encode([
        "success" => true,
        "matches" => $matches
    ]);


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