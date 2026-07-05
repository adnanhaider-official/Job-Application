<?php

require_once "../../includes/auth_check.php";

$page = $_GET['page'] ?? 'overview';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="dashboard-page bg-light">

<?php include '../../partials/dashboard_header.php'; ?>

<div class="container-fluid">

    <div class="row">

        <?php include '../../partials/dashboard_sidebar_admin.php'; ?>

        <div class="col-md-9 col-lg-10 p-4 main-content">

            <?php

            switch ($page) {

                case 'manage_users':
                    include '../admin/manage_users.php';
                    break;

                case 'manage_jobs':
                    include '../admin/manage_jobs.php';
                    break;

                // case 'monitor_system':
                //     include '../admin/monitor_system.php';
                //     break;

                default:
                    include '../admin/overview.php';
            }

            ?>

        </div>

    </div>

</div>

</body>
</html>