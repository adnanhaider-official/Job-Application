<?php
session_start();
include("../../config/db.php");

header("Content-Type: application/json");
error_reporting(E_ALL);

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
   FILE CHECK
========================= */
if (!isset($_FILES['resume']) || $_FILES['resume']['error'] === UPLOAD_ERR_NO_FILE) {
    echo json_encode([
        "status" => "error",
        "message" => "Please choose a file to upload."
    ]);
    exit;
}

$file = $_FILES['resume'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    echo json_encode([
        "status" => "error",
        "message" => "Upload failed (error code: " . $file['error'] . ")."
    ]);
    exit;
}

/* =========================
   VALIDATE FILE TYPE
========================= */
$allowedExtensions = ['pdf', 'doc', 'docx'];
$originalName = $file['name'];
$ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

if (!in_array($ext, $allowedExtensions)) {
    echo json_encode([
        "status" => "error",
        "message" => "Only PDF, DOC, or DOCX files are allowed."
    ]);
    exit;
}

// Extra safety: check actual MIME type, not just extension
$allowedMimes = [
    'pdf' => ['application/pdf'],
    'doc' => ['application/msword'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
];

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mimeType, $allowedMimes[$ext])) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid file content for a ." . $ext . " file."
    ]);
    exit;
}

/* =========================
   VALIDATE FILE SIZE (max 5MB)
========================= */
$maxSize = 5 * 1024 * 1024;

if ($file['size'] > $maxSize) {
    echo json_encode([
        "status" => "error",
        "message" => "File size must be under 5MB."
    ]);
    exit;
}

/* =========================
   GET JOBSEEKER RECORD
========================= */
$stmt = $conn->prepare("SELECT JobSeekerID, resume_file FROM jobseeker WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    echo json_encode([
        "status" => "error",
        "message" => "Please complete your profile before uploading a resume."
    ]);
    exit;
}

$jobseeker_id = (int) $row['JobSeekerID'];
$oldResume = $row['resume_file'] ?? '';

/* =========================
   BUILD SAFE FILENAME
========================= */
// e.g. resume_15_665f1c9b2a41e.pdf  (jobseeker id + unique token, original name discarded)
$newFileName = "resume_" . $jobseeker_id . "_" . bin2hex(random_bytes(8)) . "." . $ext;

$uploadDir = "../../uploads/resumes/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$destination = $uploadDir . $newFileName;

/* =========================
   MOVE FILE
========================= */
if (!move_uploaded_file($file['tmp_name'], $destination)) {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to save the uploaded file."
    ]);
    exit;
}

/* =========================
   UPDATE DB
========================= */
$stmt = $conn->prepare("UPDATE jobseeker SET resume_file = ? WHERE JobSeekerID = ?");
$stmt->bind_param("si", $newFileName, $jobseeker_id);

if (!$stmt->execute()) {
    // rollback: remove the file we just saved since DB update failed
    @unlink($destination);

    echo json_encode([
        "status" => "error",
        "message" => "Database update failed: " . $stmt->error
    ]);
    exit;
}

/* =========================
   DELETE OLD RESUME FILE (if any)
========================= */
if (!empty($oldResume)) {
    $oldPath = $uploadDir . $oldResume;
    if (file_exists($oldPath)) {
        @unlink($oldPath);
    }
}

/* =========================
   RESPONSE
========================= */
echo json_encode([
    "status" => "success",
    "message" => "Resume uploaded successfully.",
    "file" => $newFileName
]);
exit;