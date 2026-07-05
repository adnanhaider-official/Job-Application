<?php
session_start();
header("Content-Type: application/json");
require_once '../../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruiter') {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit();
}

$user_id = $_SESSION['user_id'];
$job_id  = intval($_POST['JobID'] ?? 0);

if ($job_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid job"]);
    exit();
}

// user_id se RecruiterID nikalo
$stmt = $conn->prepare("SELECT RecruiterID FROM recruiters WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Recruiter profile not found"]);
    exit();
}

$recruiter_id = $result->fetch_assoc()['RecruiterID'];
$stmt->close();

// Sirf apni hi job delete kar sake
$stmt = $conn->prepare("DELETE FROM jobs WHERE JobID = ? AND recruiter_id = ?");
$stmt->bind_param("ii", $job_id, $recruiter_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(["status" => "success", "message" => "Job deleted successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Job not found or access denied"]);
}

$stmt->close();
$conn->close();