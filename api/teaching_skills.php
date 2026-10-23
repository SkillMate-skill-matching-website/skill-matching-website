<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/db.php";

$method = $_SERVER["REQUEST_METHOD"];


/* =========================
   GET USER'S TEACHING SKILLS
   ========================= */

if ($method === "GET") {

    $user_id = $_GET["user_id"] ?? "";

    if ($user_id === "" || !is_numeric($user_id)) {
        echo json_encode([
            "success" => false,
            "message" => "Valid user ID is required"
        ]);
        exit;
    }

    $user_id = (int)$user_id;

    $stmt = $conn->prepare(
        "SELECT 
            uts.user_id,
            s.skill_id,
            s.skill_name,
            s.category,
            s.description
         FROM user_teaching_skills uts
         JOIN skills s 
            ON uts.skill_id = s.skill_id
         WHERE uts.user_id = ?
         ORDER BY s.skill_name ASC"
    );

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
   ADD TEACHING SKILL
   ========================= */

if ($method === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    $user_id = $data["user_id"] ?? "";
    $skill_id = $data["skill_id"] ?? "";

    if ($user_id === "" || $skill_id === "" ||
        !is_numeric($user_id) || !is_numeric($skill_id)) {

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


    /* Check duplicate */

    $duplicateCheck = $conn->prepare(
        "SELECT id
         FROM user_teaching_skills
         WHERE user_id = ? AND skill_id = ?"
    );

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
            "message" => "Teaching skill already exists"
        ]);

        $duplicateCheck->close();
        $conn->close();
        exit;
    }

    $duplicateCheck->close();


    /* Insert teaching skill */

    $stmt = $conn->prepare(
        "INSERT INTO user_teaching_skills
        (user_id, skill_id)
        VALUES (?, ?)"
    );

    $stmt->bind_param(
        "ii",
        $user_id,
        $skill_id
    );

    if ($stmt->execute()) {

        echo json_encode([
            "success" => true,
            "message" => "Teaching skill added successfully",
            "id" => $stmt->insert_id
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Failed to add teaching skill"
        ]);
    }

    $stmt->close();
    $conn->close();
    exit;
}


/* =========================
   DELETE TEACHING SKILL
   ========================= */

if ($method === "DELETE") {

    $data = json_decode(file_get_contents("php://input"), true);

    $user_id = $data["user_id"] ?? "";
    $skill_id = $data["skill_id"] ?? "";

    if ($user_id === "" || $skill_id === "" ||
        !is_numeric($user_id) || !is_numeric($skill_id)) {

        echo json_encode([
            "success" => false,
            "message" => "Valid user ID and skill ID are required"
        ]);

        exit;
    }

    $user_id = (int)$user_id;
    $skill_id = (int)$skill_id;


    $stmt = $conn->prepare(
        "DELETE FROM user_teaching_skills
         WHERE user_id = ? AND skill_id = ?"
    );

    $stmt->bind_param(
        "ii",
        $user_id,
        $skill_id
    );

    $stmt->execute();

    if ($stmt->affected_rows > 0) {

        echo json_encode([
            "success" => true,
            "message" => "Teaching skill removed successfully"
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Teaching skill not found"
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