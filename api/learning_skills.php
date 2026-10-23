<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/db.php";

$method = $_SERVER["REQUEST_METHOD"];


/* =========================
   GET USER'S LEARNING SKILLS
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


    /* Get learning skills */

    $stmt = $conn->prepare(
        "SELECT
            uls.user_id,
            s.skill_id,
            s.skill_name,
            s.category,
            s.description
         FROM user_learning_skills uls
         JOIN skills s
            ON uls.skill_id = s.skill_id
         WHERE uls.user_id = ?"
    );

    if (!$stmt) {
        echo json_encode([
            "success" => false,
            "message" => "Failed to prepare skills query"
        ]);

        $conn->close();
        exit;
    }

    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $result = $stmt->get_result();

    $skills = [];

    while ($row = $result->fetch_assoc()) {
        $skills[] = $row;
    }

    echo json_encode([
        "success" => true,
        "skills" => $skills
    ]);

    $stmt->close();
    $conn->close();
    exit;
}


/* =========================
   ADD LEARNING SKILL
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


    $user_id = $data["user_id"] ?? "";
    $skill_id = $data["skill_id"] ?? "";


    /* Validate IDs */

    if (
        $user_id === "" ||
        $skill_id === "" ||
        !is_numeric($user_id) ||
        !is_numeric($skill_id) ||
        (int)$user_id <= 0 ||
        (int)$skill_id <= 0
    ) {
        echo json_encode([
            "success" => false,
            "message" => "Valid user ID and skill ID are required"
        ]);
        exit;
    }

    $user_id = (int)$user_id;
    $skill_id = (int)$skill_id;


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


    /* Check whether skill exists */

    $skillCheck = $conn->prepare(
        "SELECT skill_id FROM skills WHERE skill_id = ?"
    );

    if (!$skillCheck) {
        echo json_encode([
            "success" => false,
            "message" => "Failed to prepare skill query"
        ]);
        $conn->close();
        exit;
    }

    $skillCheck->bind_param("i", $skill_id);
    $skillCheck->execute();

    $skillResult = $skillCheck->get_result();

    if ($skillResult->num_rows === 0) {
        echo json_encode([
            "success" => false,
            "message" => "Skill not found"
        ]);

        $skillCheck->close();
        $conn->close();
        exit;
    }

    $skillCheck->close();


    /* Check duplicate learning skill */

    $duplicateCheck = $conn->prepare(
        "SELECT user_id
         FROM user_learning_skills
         WHERE user_id = ? AND skill_id = ?"
    );

    if (!$duplicateCheck) {
        echo json_encode([
            "success" => false,
            "message" => "Failed to prepare duplicate check"
        ]);
        $conn->close();
        exit;
    }

    $duplicateCheck->bind_param(
        "ii",
        $user_id,
        $skill_id
    );

    $duplicateCheck->execute();

    $duplicateResult = $duplicateCheck->get_result();

    if ($duplicateResult->num_rows > 0) {
        echo json_encode([
            "success" => false,
            "message" => "Learning skill already exists"
        ]);

        $duplicateCheck->close();
        $conn->close();
        exit;
    }

    $duplicateCheck->close();


    /* Insert learning skill */

    $stmt = $conn->prepare(
        "INSERT INTO user_learning_skills
        (user_id, skill_id)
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
        $user_id,
        $skill_id
    );

    if ($stmt->execute()) {

        echo json_encode([
            "success" => true,
            "message" => "Learning skill added successfully"
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Failed to add learning skill"
        ]);
    }

    $stmt->close();
    $conn->close();
    exit;
}


/* =========================
   DELETE LEARNING SKILL
   ========================= */

if ($method === "DELETE") {

    $data = json_decode(file_get_contents("php://input"), true);


    /* Check JSON data */

    if (!is_array($data)) {
        echo json_encode([
            "success" => false,
            "message" => "Invalid request data"
        ]);
        exit;
    }


    $user_id = $data["user_id"] ?? "";
    $skill_id = $data["skill_id"] ?? "";


    /* Validate IDs */

    if (
        $user_id === "" ||
        $skill_id === "" ||
        !is_numeric($user_id) ||
        !is_numeric($skill_id) ||
        (int)$user_id <= 0 ||
        (int)$skill_id <= 0
    ) {
        echo json_encode([
            "success" => false,
            "message" => "Valid user ID and skill ID are required"
        ]);
        exit;
    }

    $user_id = (int)$user_id;
    $skill_id = (int)$skill_id;


    /* Delete learning skill */

    $stmt = $conn->prepare(
        "DELETE FROM user_learning_skills
         WHERE user_id = ? AND skill_id = ?"
    );

    if (!$stmt) {
        echo json_encode([
            "success" => false,
            "message" => "Failed to prepare delete query"
        ]);
        $conn->close();
        exit;
    }

    $stmt->bind_param(
        "ii",
        $user_id,
        $skill_id
    );

    if ($stmt->execute()) {

        if ($stmt->affected_rows > 0) {

            echo json_encode([
                "success" => true,
                "message" => "Learning skill removed successfully"
            ]);

        } else {

            echo json_encode([
                "success" => false,
                "message" => "Learning skill not found"
            ]);
        }

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Failed to remove learning skill"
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