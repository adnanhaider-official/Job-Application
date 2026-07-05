<?php
session_start();
include("../../config/db.php");

header("Content-Type: application/json");

/* =========================
   LOGIN CHECK
========================= */
$user_id = (int) ($_SESSION['user_id'] ?? 0);

if (!$user_id) {
    echo json_encode([
        "status" => "error",
        "message" => "Please login first."
    ]);
    exit;
}

/* =========================
   INPUT DATA
========================= */
$company_name = trim($_POST['company_name'] ?? "");
$email = trim($_POST['email'] ?? "");
$phone = trim($_POST['phone'] ?? "");
$website = trim($_POST['website'] ?? "");
$company_address = trim($_POST['company_address'] ?? "");
$about_company = trim($_POST['about_company'] ?? "");

/* =========================
   VALIDATION
========================= */
if ($company_name === "" || $email === "") {
    echo json_encode([
        "status" => "error",
        "message" => "Company name and email are required."
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "status" => "error",
        "message" => "Please enter a valid email address."
    ]);
    exit;
}

if ($website !== "" && !preg_match('/^https?:\/\//i', $website)) {
    // normalize website to include a scheme so it renders as a clickable link elsewhere
    $website = "https://" . $website;
}

/* =========================
   CHECK EXISTING RECRUITER RECORD
========================= */
$stmt = $conn->prepare("SELECT RecruiterID FROM recruiters WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if ($row) {

    /* ---- UPDATE ---- */
    $recruiter_id = (int) $row['RecruiterID'];

    $stmt = $conn->prepare("
        UPDATE recruiters SET
            company_name    = ?,
            email            = ?,
            phone            = ?,
            website          = ?,
            company_address  = ?,
            about_company    = ?
        WHERE RecruiterID = ?
    ");

    $stmt->bind_param(
        "ssssssi",
        $company_name,
        $email,
        $phone,
        $website,
        $company_address,
        $about_company,
        $recruiter_id
    );

    if (!$stmt->execute()) {
        echo json_encode([
            "status" => "error",
            "message" => "Update failed: " . $stmt->error
        ]);
        exit;
    }

} else {

    /* ---- INSERT ---- */
    $stmt = $conn->prepare("
        INSERT INTO recruiters
            (user_id, company_name, email, phone, company_address, website, about_company)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "issssss",
        $user_id,
        $company_name,
        $email,
        $phone,
        $company_address,
        $website,
        $about_company
    );

    if (!$stmt->execute()) {
        echo json_encode([
            "status" => "error",
            "message" => "Insert failed: " . $stmt->error
        ]);
        exit;
    }
}

/* =========================
   RESPONSE
========================= */
echo json_encode([
    "status" => "success",
    "message" => "Company profile saved successfully."
]);
exit;