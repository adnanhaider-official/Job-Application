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

$job_id = intval($_POST['JobID'] ?? 0);
$title = trim($_POST['title'] ?? '');
$company = trim($_POST['company'] ?? '');
$location = trim($_POST['location'] ?? '');
$job_type = trim($_POST['job_type'] ?? '');
$salary = trim($_POST['salary'] ?? '');
$description = trim($_POST['description'] ?? '');
$status = trim($_POST['status'] ?? 'Active');

// status ki value whitelist karo
if (!in_array($status, ['Active', 'Closed'])) {
    $status = 'Active';
}

if ($job_id <= 0 || $title === '' || $company === '' || $location === '' || $job_type === '' || $description === '') {
    echo json_encode(["status" => "error", "message" => "Please fill all required fields"]);
    exit();
}

// user_id se RecruiterID nikalo (prepared statement se, safe)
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

// Confirm karo ke ye job isi recruiter ki hai
$stmt = $conn->prepare("SELECT JobID FROM jobs WHERE JobID = ? AND recruiter_id = ?");
$stmt->bind_param("ii", $job_id, $recruiter_id);
$stmt->execute();
$ownCheck = $stmt->get_result();

if ($ownCheck->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Job not found or access denied"]);
    exit();
}
$stmt->close();

// Update karo. Content badla hai to admin_status wapas 'pending' (dobara admin review)
// status (Active/Closed) recruiter khud control karta hai, ye admin_status se alag hai
$stmt = $conn->prepare("UPDATE jobs 
                        SET title = ?, company = ?, location = ?, job_type = ?, salary = ?, description = ?, status = ?, admin_status = 'pending'
                        WHERE JobID = ? AND recruiter_id = ?");
$stmt->bind_param("sssssssii", $title, $company, $location, $job_type, $salary, $description, $status, $job_id, $recruiter_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Job updated successfully. Sent for re-approval."]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to update job"]);
}

$stmt->close();
$conn->close();