<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/db.php";

$method = $_SERVER["REQUEST_METHOD"];

/* =========================
   GET ALL SKILLS
   ========================= */

if ($method === "GET") {

    $result = $conn->query(
        "SELECT skill_id, skill_name, category, description
         FROM skills
         ORDER BY skill_name ASC"
    );

    if (!$result) {
        echo json_encode([
            "success" => false,
            "message" => "Failed to fetch skills"
        ]);
        exit;
    }

    $skills = [];

    while ($row = $result->fetch_assoc()) {
        $skills[] = $row;
    }

    echo json_encode([
        "success" => true,
        "skills" => $skills
    ]);

    $conn->close();
    exit;
}


/* =========================
   ADD NEW SKILL
   ========================= */

if ($method === "POST") {

    $data = json_decode(
        file_get_contents("php://input"),
        true
    );

    if (!$data) {
        echo json_encode([
            "success" => false,
            "message" => "Invalid request data"
        ]);
        exit;
    }

    $skill_name = trim($data["skill_name"] ?? "");
    $category = trim($data["category"] ?? "");
    $description = trim($data["description"] ?? "");

    if ($skill_name === "" || $category === "") {

        echo json_encode([
            "success" => false,
            "message" => "Skill name and category are required"
        ]);

        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO skills (skill_name, category, description)
         VALUES (?, ?, ?)"
    );

    if (!$stmt) {
        echo json_encode([
            "success" => false,
            "message" => "Failed to prepare query"
        ]);
        exit;
    }

    $stmt->bind_param(
        "sss",
        $skill_name,
        $category,
        $description
    );

    if ($stmt->execute()) {

        echo json_encode([
            "success" => true,
            "message" => "Skill added successfully",
            "skill_id" => $stmt->insert_id
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Failed to add skill"
        ]);
    }

    $stmt->close();
    $conn->close();
    exit;
}


/* =========================
   INVALID REQUEST METHOD
   ========================= */

echo json_encode([
    "success" => false,
    "message" => "Invalid request method"
]);

$conn->close();

?>