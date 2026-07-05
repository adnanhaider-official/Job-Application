<?php
include("../../config/db.php");

header("Content-Type: application/json");

$userId = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$status = isset($_POST['status']) ? (int) $_POST['status'] : -1;

if (!$userId || $status == -1) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request"
    ]);
    exit;
}

/* UPDATE USER BLOCK STATUS */
$stmt = $conn->prepare("
    UPDATE users 
    SET is_blocked = ? 
    WHERE UserID = ?
");

$stmt->bind_param("ii", $status, $userId);

if ($stmt->execute()) {

    echo json_encode([
        "status" => "success",
        "message" => ($status == 1)
            ? "User blocked successfully"
            : "User unblocked successfully"
    ]);

} else {

    echo json_encode([
        "status" => "error",
        "message" => "Failed to update user status"
    ]);
}