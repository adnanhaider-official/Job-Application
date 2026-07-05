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
$application_id = intval($_POST['ApplicationID'] ?? 0);
$new_status = trim($_POST['status'] ?? '');

// Whitelist allowed statuses
if (!in_array($new_status, ['pending', 'shortlisted', 'rejected'])) {
    echo json_encode(["status" => "error", "message" => "Invalid status"]);
    exit();
}

if ($application_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid application"]);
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

// Confirm ke ye application isi recruiter ki job se related hai
$stmt = $conn->prepare("
    SELECT applications.ApplicationID
    FROM applications
    JOIN jobs ON jobs.JobID = applications.job_id
    WHERE applications.ApplicationID = ? AND jobs.recruiter_id = ?
");
$stmt->bind_param("ii", $application_id, $recruiter_id);
$stmt->execute();
$ownCheck = $stmt->get_result();

if ($ownCheck->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Application not found or access denied"]);
    exit();
}
$stmt->close();

// Status update karo
$stmt = $conn->prepare("UPDATE applications SET status = ? WHERE ApplicationID = ?");
$stmt->bind_param("si", $new_status, $application_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Application " . $new_status . " successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to update status"]);
}

$stmt->close();
$conn->close();