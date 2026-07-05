<?php
include("../../config/db.php");
session_start();

header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? 0;
$status = $_GET['status'] ?? 'all';

if ($user_id == 0) {
    echo json_encode(["html" => "Login required"]);
    exit;
}

/* GET JOBSEEKER ID */
$user = $conn->query("
    SELECT JobSeekerID 
    FROM jobseeker 
    WHERE user_id = $user_id
");

if (!$user || $user->num_rows == 0) {
    echo json_encode(["html" => "Profile not found"]);
    exit;
}

$row = $user->fetch_assoc();
$jobseeker_id = $row['JobSeekerID'];

/* QUERY */
$where = "WHERE a.jobseeker_id = $jobseeker_id";

if ($status != "all") {
    $where .= " AND a.status = '$status'";
}

$sql = "
SELECT a.*, j.title, j.location, j.company
FROM applications a
JOIN jobs j ON a.job_id = j.JobID
$where
ORDER BY a.applied_at DESC
";

$res = $conn->query($sql);

$html = "";

if ($res && $res->num_rows > 0) {

    while ($row = $res->fetch_assoc()) {

        $html .= '
        <div class="col-md-6 app-card">

            <div class="card shadow-sm p-3">

                <h5>' . $row['title'] . '</h5>
                <small class="text-muted">' . $row['company'] . ' • ' . $row['location'] . '</small>

                <div class="mt-2">
                    <span class=" ' . $row['status'] . '">
                        ' . $row['status'] . '
                    </span>
                </div>

                <small class="text-muted d-block mt-2">
                    Applied: ' . $row['applied_at'] . '
                </small>

            </div>

        </div>';
    }

} else {
    $html = '<div class="text-center text-muted">No Applications Found</div>';
}

echo json_encode(["html" => $html]);