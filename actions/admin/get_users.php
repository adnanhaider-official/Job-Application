<?php
include("../../config/db.php");

header("Content-Type: application/json");

$page = isset($_POST['page']) ? (int) $_POST['page'] : 1;
$page = max(1, $page);

$limit = 5;
$offset = ($page - 1) * $limit;

$search = $_POST['search'] ?? "";
$role = $_POST['role'] ?? "all";
$status = $_POST['status'] ?? "all";

$where = [];

/* SEARCH */
if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $where[] = "(name LIKE '%$search%' OR email LIKE '%$search%')";
}

/* ROLE FILTER */
if ($role != "all") {
    $where[] = "role = '$role'";
}

/* STATUS FILTER */
if ($status != "all") {
    if ($status == "active") {
        $where[] = "is_blocked = 0";
    } else {
        $where[] = "is_blocked = 1";
    }
}

$whereSQL = "";
if (!empty($where)) {
    $whereSQL = " WHERE " . implode(" AND ", $where);
}

/* MAIN QUERY (UNION JOBSEEKER + RECRUITER) */
$dataQuery = "
SELECT * FROM (
    
    SELECT 
        u.UserID,
        CONCAT(j.first_name) AS name,
        u.Email AS email,
        'jobseeker' AS role,
        u.is_blocked

    FROM users u
    JOIN jobseeker j ON u.UserID = j.user_id

    UNION ALL

    SELECT 
        u.UserID,
        r.company_name AS name,
        u.Email AS email,
        'recruiter' AS role,
        u.is_blocked

    FROM users u
    JOIN recruiters r ON u.UserID = r.user_id

) users
$whereSQL
ORDER BY UserID DESC
LIMIT $limit OFFSET $offset
";

$result = $conn->query($dataQuery);

$users = [];

while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

/* COUNT QUERY */
$countQuery = "
SELECT COUNT(*) as total FROM (

    SELECT 
        u.UserID,
        j.first_name AS name,
        u.Email,
        'jobseeker' AS role,
        u.is_blocked

    FROM users u
    JOIN jobseeker j ON u.UserID = j.user_id

    UNION ALL

    SELECT 
        u.UserID,
        r.company_name,
        u.Email,
        'recruiter',
        u.is_blocked

    FROM users u
    JOIN recruiters r ON u.UserID = r.user_id

) users
$whereSQL
";

$totalResult = $conn->query($countQuery);
$totalRow = $totalResult->fetch_assoc();
$total = $totalRow['total'];

$totalPages = ceil($total / $limit);

/* RESPONSE */
echo json_encode([
    "status" => "success",
    "users" => $users,
    "total_pages" => $totalPages,
    "current_page" => $page
]);