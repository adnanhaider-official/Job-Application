<?php
session_start();
header("Content-Type: application/json");
require_once '../../config/db.php';

// Sirf logged-in recruiter allow
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruiter') {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit();
}

$user_id = $_SESSION['user_id'];

$title = trim($_POST['title'] ?? '');
$company = trim($_POST['company'] ?? '');
$location = trim($_POST['location'] ?? '');
$job_type = trim($_POST['job_type'] ?? '');
$salary = trim($_POST['salary'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($title === '' || $company === '' || $location === '' || $job_type === '' || $description === '') {
    echo json_encode(["status" => "error", "message" => "Please fill all required fields"]);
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

// Job insert karo, admin_status default 'pending' rahega
$stmt = $conn->prepare("INSERT INTO jobs (recruiter_id, title, company, location, job_type, salary, description) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssss", $recruiter_id, $title, $company, $location, $job_type, $salary, $description);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Job posted successfully. Waiting for admin approval."]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to post job"]);
}

$stmt->close();
$conn->close();