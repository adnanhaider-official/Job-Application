<?php
session_start();
header("Content-Type: application/json");
require_once '../../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruiter') {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit();
}

$user_id = $_SESSION['user_id'];
$application_id = intval($_GET['id'] ?? 0);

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

// Confirm ke ye application isi recruiter ki job se related hai, 
// aur jobseeker ki detail + resume_snapshot bhi sath le lo
$stmt = $conn->prepare("
    SELECT
        jobseeker.JobSeekerID,
        jobseeker.first_name,
        jobseeker.last_name,
        jobseeker.email,
        jobseeker.phone,
        jobseeker.address,
        applications.resume_snapshot
    FROM applications
    JOIN jobseeker ON jobseeker.JobSeekerID = applications.jobseeker_id
    JOIN jobs ON jobs.JobID = applications.job_id
    WHERE applications.ApplicationID = ? AND jobs.recruiter_id = ?
");
$stmt->bind_param("ii", $application_id, $recruiter_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Application not found or access denied"]);
    exit();
}

$user = $result->fetch_assoc();
$jobseeker_id = $user['JobSeekerID'];
$stmt->close();

// Education
$stmt = $conn->prepare("SELECT degree, institute, marks, cgpa, edu_year FROM education WHERE jobseeker_id = ? ORDER BY edu_year DESC");
$stmt->bind_param("i", $jobseeker_id);
$stmt->execute();
$eduResult = $stmt->get_result();
$education = [];
while ($row = $eduResult->fetch_assoc()) {
    $education[] = $row;
}
$stmt->close();

// Experience
$stmt = $conn->prepare("SELECT company, role, from_date, to_date, job_description FROM experience WHERE jobseeker_id = ? ORDER BY from_date DESC");
$stmt->bind_param("i", $jobseeker_id);
$stmt->execute();
$expResult = $stmt->get_result();
$experience = [];
while ($row = $expResult->fetch_assoc()) {
    $experience[] = $row;
}
$stmt->close();

echo json_encode([
    "status" => "success",
    "user" => $user,
    "education" => $education,
    "experience" => $experience
]);

$conn->close();