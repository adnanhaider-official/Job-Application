<?php
session_start();
include("../../config/db.php");

header("Content-Type: application/json");
error_reporting(E_ALL);

/* =========================
   LOGIN CHECK
========================= */
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Please login first."
    ]);
    exit;
}

$user_id = (int) $_SESSION['user_id'];

/* =========================
   INPUT DATA (personal info)
========================= */
$first_name = trim($_POST['first_name'] ?? "");
$last_name = trim($_POST['last_name'] ?? "");
$email = trim($_POST['email'] ?? "");
$phone = trim($_POST['phone'] ?? "");
$city = trim($_POST['city'] ?? "");
$address = trim($_POST['address'] ?? "");
$skills = trim($_POST['skills'] ?? "");

/* =========================
   VALIDATION
========================= */
if ($first_name === "" || $last_name === "" || $email === "") {
    echo json_encode([
        "status" => "error",
        "message" => "Required fields missing"
    ]);
    exit;
}

/* =========================
   GET / CREATE JOBSEEKER RECORD
========================= */
$stmt = $conn->prepare("SELECT JobSeekerID FROM jobseeker WHERE user_id = ?");
if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Prepare failed (select jobseeker): " . $conn->error]);
    exit;
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$jobseeker_id = null;

if ($row = $result->fetch_assoc()) {

    // ---- UPDATE existing jobseeker ----
    $jobseeker_id = (int) $row['JobSeekerID'];

    $stmt = $conn->prepare("
        UPDATE jobseeker SET
            first_name = ?,
            last_name  = ?,
            email      = ?,
            phone      = ?,
            city       = ?,
            address    = ?,
            skills     = ?
        WHERE JobSeekerID = ?
    ");
    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "Prepare failed (update jobseeker): " . $conn->error]);
        exit;
    }

    $stmt->bind_param(
        "sssssssi",
        $first_name,
        $last_name,
        $email,
        $phone,
        $city,
        $address,
        $skills,
        $jobseeker_id
    );

    if (!$stmt->execute()) {
        echo json_encode(["status" => "error", "message" => "Update failed: " . $stmt->error]);
        exit;
    }

} else {

    // ---- INSERT new jobseeker ----
    $stmt = $conn->prepare("
        INSERT INTO jobseeker (user_id, first_name, last_name, email, phone, city, address, skills)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "Prepare failed (insert jobseeker): " . $conn->error]);
        exit;
    }

    $stmt->bind_param(
        "isssssss",
        $user_id,
        $first_name,
        $last_name,
        $email,
        $phone,
        $city,
        $address,
        $skills
    );

    if (!$stmt->execute()) {
        echo json_encode(["status" => "error", "message" => "Insert failed: " . $stmt->error]);
        exit;
    }

    $jobseeker_id = $conn->insert_id;
}

if (!$jobseeker_id) {
    echo json_encode(["status" => "error", "message" => "Invalid jobseeker ID"]);
    exit;
}

/* =========================
   EDUCATION: reset then re-insert
========================= */
$stmt = $conn->prepare("DELETE FROM education WHERE jobseeker_id = ?");
if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Prepare failed (delete education): " . $conn->error]);
    exit;
}
$stmt->bind_param("i", $jobseeker_id);
$stmt->execute();

if (!empty($_POST['degree']) && is_array($_POST['degree'])) {

    $stmt = $conn->prepare("
        INSERT INTO education (jobseeker_id, degree, institute, marks, cgpa, edu_year)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "Prepare failed (insert education): " . $conn->error]);
        exit;
    }

    $count = count($_POST['degree']);

    for ($i = 0; $i < $count; $i++) {

        $degree = trim($_POST['degree'][$i] ?? "");
        $institute = trim($_POST['institute'][$i] ?? "");
        $marks = trim($_POST['marks'][$i] ?? "");
        $cgpa = trim($_POST['cgpa'][$i] ?? "");
        $year = trim($_POST['edu_year'][$i] ?? "");

        if ($degree === "" || $institute === "") {
            continue;
        }

        // edu_year column type is YEAR - empty string is invalid, use NULL
        $yearValue = $year === "" ? null : $year;

        $stmt->bind_param(
            "isssss",
            $jobseeker_id,
            $degree,
            $institute,
            $marks,
            $cgpa,
            $yearValue
        );

        if (!$stmt->execute()) {
            echo json_encode(["status" => "error", "message" => "Education insert failed: " . $stmt->error]);
            exit;
        }
    }
}

/* =========================
   EXPERIENCE: reset then re-insert
========================= */
$stmt = $conn->prepare("DELETE FROM experience WHERE jobseeker_id = ?");
if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Prepare failed (delete experience): " . $conn->error]);
    exit;
}
$stmt->bind_param("i", $jobseeker_id);
$stmt->execute();

if (!empty($_POST['company']) && is_array($_POST['company'])) {

    // `role` is backticked because ROLE is a reserved keyword in MySQL 8.0.13+
    $stmt = $conn->prepare("
        INSERT INTO experience (jobseeker_id, company, `role`, from_date, to_date, job_description)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "Prepare failed (insert experience): " . $conn->error]);
        exit;
    }

    $count = count($_POST['company']);

    for ($i = 0; $i < $count; $i++) {

        $company = trim($_POST['company'][$i] ?? "");
        $role = trim($_POST['role'][$i] ?? "");
        $from = trim($_POST['from_date'][$i] ?? "");
        $to = trim($_POST['to_date'][$i] ?? "");
        $desc = trim($_POST['job_description'][$i] ?? "");

        if ($company === "" || $role === "" || $from === "") {
            continue;
        }

        // to_date column type is DATE - empty string (ongoing job) is invalid, use NULL
        $toValue = $to === "" ? null : $to;

        $stmt->bind_param(
            "isssss",
            $jobseeker_id,
            $company,
            $role,
            $from,
            $toValue,
            $desc
        );

        if (!$stmt->execute()) {
            echo json_encode(["status" => "error", "message" => "Experience insert failed: " . $stmt->error]);
            exit;
        }
    }
}

/* =========================
   RESPONSE
========================= */
echo json_encode([
    "status" => "success",
    "message" => "Profile saved successfully",
    "jobseeker_id" => $jobseeker_id
]);
exit;