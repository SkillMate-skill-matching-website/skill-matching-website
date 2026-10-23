<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/db.php";

$method = $_SERVER["REQUEST_METHOD"];


/* =========================
   GET PROFILE
   ========================= */

if ($method === "GET") {

    $user_id = $_GET["user_id"] ?? "";

    if ($user_id === "") {
        echo json_encode([
            "success" => false,
            "message" => "User ID is required"
        ]);
        exit;
    }

    $stmt = $conn->prepare(
        "SELECT 
            p.profile_id,
            p.user_id,
            u.name,
            u.email,
            p.bio,
            p.profile_pic,
            p.created_at
         FROM profiles p
         JOIN users u ON p.user_id = u.user_id
         WHERE p.user_id = ?"
    );

    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 0) {

        echo json_encode([
            "success" => false,
            "message" => "Profile not found"
        ]);

        $stmt->close();
        $conn->close();
        exit;
    }

    $profile = $result->fetch_assoc();

    echo json_encode([
        "success" => true,
        "profile" => $profile
    ]);

    $stmt->close();
    $conn->close();
    exit;
}


/* =========================
   CREATE / UPDATE PROFILE
   ========================= */

if ($method === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        echo json_encode([
            "success" => false,
            "message" => "Invalid request data"
        ]);
        exit;
    }

    $user_id = $data["user_id"] ?? "";
    $bio = trim($data["bio"] ?? "");
    $profile_pic = trim($data["profile_pic"] ?? "");

    if ($user_id === "") {

        echo json_encode([
            "success" => false,
            "message" => "User ID is required"
        ]);

        exit;
    }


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


    /* Check whether profile already exists */

    $check = $conn->prepare(
        "SELECT profile_id FROM profiles WHERE user_id = ?"
    );

    $check->bind_param("i", $user_id);
    $check->execute();

    $result = $check->get_result();


    /* UPDATE existing profile */

    if ($result->num_rows > 0) {

        $profile = $result->fetch_assoc();
        $profile_id = $profile["profile_id"];

        $stmt = $conn->prepare(
            "UPDATE profiles
             SET bio = ?, profile_pic = ?
             WHERE user_id = ?"
        );

        $stmt->bind_param(
            "ssi",
            $bio,
            $profile_pic,
            $user_id
        );

        if ($stmt->execute()) {

            echo json_encode([
                "success" => true,
                "message" => "Profile updated successfully",
                "profile_id" => $profile_id
            ]);

        } else {

            echo json_encode([
                "success" => false,
                "message" => "Failed to update profile"
            ]);
        }

        $stmt->close();
        $check->close();
        $conn->close();
        exit;
    }


    /* CREATE new profile */

    $stmt = $conn->prepare(
        "INSERT INTO profiles
        (user_id, bio, profile_pic)
        VALUES (?, ?, ?)"
    );

    $stmt->bind_param(
        "iss",
        $user_id,
        $bio,
        $profile_pic
    );

    if ($stmt->execute()) {

        echo json_encode([
            "success" => true,
            "message" => "Profile created successfully",
            "profile_id" => $stmt->insert_id
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Failed to create profile"
        ]);
    }

    $stmt->close();
    $check->close();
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