<?php
include("../../config/db.php");
session_start();

header('Content-Type: application/json');

try {

    /* ================= CHECK LOGIN ================= */
    if (!isset($_SESSION['user_id'])) {
        echo json_encode([
            "status" => "error",
            "message" => "Please login first"
        ]);
        exit;
    }

    $user_id = intval($_SESSION['user_id']);
    $job_id = intval($_POST['job_id'] ?? 0);

    if ($job_id <= 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid Job ID"
        ]);
        exit;
    }

    /* ================= GET JOBSEEKER ================= */
    $user = $conn->query("
        SELECT JobSeekerID, resume_file 
        FROM jobseeker 
        WHERE user_id = $user_id
        LIMIT 1
    ");

    if (!$user || $user->num_rows == 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Jobseeker profile not found"
        ]);
        exit;
    }

    $row = $user->fetch_assoc();

    $jobseeker_id = intval($row['JobSeekerID']);
    $resume = $row['resume_file'] ?? '';

    /* ================= DUPLICATE CHECK ================= */
    $check = $conn->query("
        SELECT ApplicationID  
        FROM applications 
        WHERE job_id = $job_id 
        AND jobseeker_id = $jobseeker_id
        LIMIT 1
    ");

    if ($check && $check->num_rows > 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Already Applied"
        ]);
        exit;
    }

    /* ================= INSERT APPLICATION ================= */
    $insert = $conn->query("
        INSERT INTO applications
        (job_id, jobseeker_id, resume_snapshot, status, applied_at)
        VALUES
        (
            $job_id,
            $jobseeker_id,
            '$resume',
            'Pending',
            NOW()
        )
    ");

    if (!$insert) {
        throw new Exception($conn->error);
    }

    echo json_encode([
        "status" => "success",
        "message" => "Application Submitted Successfully"
    ]);

} catch (Exception $e) {

    echo json_encode([
        "status" => "error",
        "message" => "Server Error: " . $e->getMessage()
    ]);
}