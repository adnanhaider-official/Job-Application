<?php

require_once "../../includes/auth_check.php";

$page = $_GET['page'] ?? 'overview';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Recruiter Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="dashboard-page bg-light">

<?php include '../../partials/dashboard_header.php'; ?>

<div class="container-fluid">

    <div class="row">

        <?php include '../../partials/dashboard_sidebar_recruiter.php'; ?>

        <div class="col-md-9 col-lg-10 p-4 main-content">

            <?php

            switch ($page) {


                case 'company_info':
                    include '../recruiter/company_info.php';
                    break;

                case 'post_jobs':
                    include '../recruiter/post_jobs.php';
                    break;

                case 'manage_jobs':
                    include '../recruiter/manage_jobs.php';
                    break;

                case 'view_applications':
                    include '../recruiter/view_applications.php';
                    break;

                case 'shortlisted':
                    include '../recruiter/shortlisted.php';
                    break;

                case 'contacts':
                    include '../recruiter/contacts.php';
                    break;

                default:
                    include '../recruiter/overview.php';
            }

            ?>

        </div>

    </div>

</div>

</body>
</html>