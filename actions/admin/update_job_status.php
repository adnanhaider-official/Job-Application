<?php
include("../../config/db.php");

header("Content-Type: application/json");

$id = $_POST['id'];
$status = $_POST['status'];

$stmt = $conn->prepare("
    UPDATE jobs 
    SET admin_status = ? 
    WHERE JobID = ?
");

$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {

    echo json_encode([
        "status" => "success",
        "message" => "Job " . $status . " updated successfully"
    ]);

} else {

    echo json_encode([
        "status" => "error",
        "message" => "Update failed"
    ]);
}