<?php
include("../../config/db.php");

header("Content-Type: application/json");

$page = isset($_POST['page']) ? (int) $_POST['page'] : 1;
$page = max(1, $page);

$limit = 5;
$offset = ($page - 1) * $limit;

$search = $_POST['search'] ?? "";
$status = $_POST['status'] ?? "all";

$where = [];

/* SEARCH */
if ($search !== "") {
    $search = $conn->real_escape_string($search);
    $where[] = "(title LIKE '%$search%' OR company LIKE '%$search%')";
}

/* STATUS */
if ($status !== "all") {
    $status = $conn->real_escape_string($status);
    $where[] = "admin_status = '$status'";
}

$whereSQL = "";
if (!empty($where)) {
    $whereSQL = "WHERE " . implode(" AND ", $where);
}

/* DATA */
$query = "
SELECT 
    JobID,
    title,
    company,
    admin_status,
    created_at
FROM jobs
$whereSQL
ORDER BY JobID DESC
LIMIT $limit OFFSET $offset
";

$result = $conn->query($query);

$jobs = [];

while ($row = $result->fetch_assoc()) {
    $jobs[] = $row;
}

/* COUNT */
$countQuery = "
SELECT COUNT(*) as total 
FROM jobs
$whereSQL
";

$total = $conn->query($countQuery)->fetch_assoc()['total'];

/* RESPONSE */
echo json_encode([
    "jobs" => $jobs,
    "total_pages" => ceil($total / $limit),
    "current_page" => $page
]);