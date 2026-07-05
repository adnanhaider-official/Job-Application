<?php include("../../config/db.php"); ?>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="mb-3">
        <h3 class="fw-bold">My Applications</h3>
        <p class="text-muted">Track your job applications</p>
    </div>

    <!-- FILTER -->
    <div class="d-flex gap-2 mb-3 flex-wrap">

        <button class="btn btn-dark btn-sm" onclick="loadApplications('all')">All</button>
        <button class="btn btn-outline-warning btn-sm" onclick="loadApplications('Pending')">Pending</button>
        <button class="btn btn-outline-success btn-sm" onclick="loadApplications('Shortlisted')">Shortlisted</button>
        <button class="btn btn-outline-danger btn-sm" onclick="loadApplications('Rejected')">Rejected</button>

    </div>

    <!-- DATA -->
    <div class="row g-3" id="appContainer">
        <div class="text-center text-muted">Loading...</div>
    </div>

</div>



<script>

    document.addEventListener("DOMContentLoaded", function () {
        loadApplications('all');
    });

    function loadApplications(status) {

        fetch("../../actions/jobseeker/get_applications.php?status=" + status)
            .then(res => res.json())
            .then(data => {

                if (!data.html) {
                    document.getElementById("appContainer").innerHTML =
                        "<div class='text-center text-muted'>No Applications Found</div>";
                    return;
                }

                document.getElementById("appContainer").innerHTML = data.html;
            })
            .catch(err => {
                document.getElementById("appContainer").innerHTML =
                    "<div class='text-danger text-center'>Failed to load data</div>";
            });
    }

</script>