<?php
include("../../config/db.php");
?>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="mb-3">
        <h3 class="fw-bold">Manage Jobs </h3>
        <small class="text-muted">Approve or Reject jobs</small>
    </div>

    <!-- FILTERS -->
    <div class="card shadow-sm mb-3">
        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-7">
                    <input type="text" id="search" class="form-control" placeholder="Search job title or company...">
                </div>

                <div class="col-md-5">
                    <select id="status" class="form-select">
                        <option value="all" selected>All Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>

            </div>

        </div>
    </div>

    <!-- TABLE -->
    <div class="card shadow-sm">
        <div class="card-body p-0">

            <div class="p-3 border-bottom d-flex bg-light fw-bold">
                <div style="flex:3;">Job Title</div>
                <div style="flex:3;">Company</div>
                <div style="flex:2;">Status</div>
                <div style="flex:2;">Date</div>
                <div style="flex:2;" class="text-end">Action</div>
            </div>

            <div id="jobTable"></div>

        </div>
    </div>

    <!-- PAGINATION -->
    <div class="mt-3" id="pagination"></div>

</div>

<script>

    let currentPage = 1;
    let typingTimer;

    document.addEventListener("DOMContentLoaded", function () {

        loadJobs(1);

        document.getElementById("search").addEventListener("keyup", function () {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => loadJobs(1), 400);
        });

        document.getElementById("status").addEventListener("change", function () {
            loadJobs(1);
        });
    });

    function loadJobs(page = 1) {

        currentPage = page;

        let search = document.getElementById("search").value;
        let status = document.getElementById("status").value;

        let formData = new FormData();
        formData.append("page", page);
        formData.append("search", search);
        formData.append("status", status);

        fetch("../../actions/admin/get_jobs.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {

                let html = "";

                if (data.jobs.length > 0) {

                    data.jobs.forEach(job => {

                        html += `
                <div class="p-3 border-bottom d-flex align-items-center">

                    <div style="flex:3;">
                        <strong>${job.title}</strong>
                    </div>

                    <div style="flex:3;">
                        ${job.company}
                    </div>

                    <div style="flex:2;">
                        ${job.admin_status === 'pending'
                                ? '<span class="badge bg-warning">Pending</span>'
                                : job.admin_status === 'approved'
                                    ? '<span class="badge bg-success">Approved</span>'
                                    : '<span class="badge bg-danger">Rejected</span>'
                            }
                    </div>

                    <div style="flex:2;">
                        ${job.created_at}
                    </div>

                    <div style="flex:2; display:flex; justify-content:flex-end; gap:6px;">

                        <button class="btn btn-sm btn-success"
                            onclick="updateStatus(${job.JobID}, 'approved')">
                            Approve
                        </button>

                        <button class="btn btn-sm btn-danger"
                            onclick="updateStatus(${job.JobID}, 'rejected')">
                            Reject
                        </button>

                    </div>
                    
                </div>
                `;
                    });

                } else {
                    html = `
            <div class="text-center py-5 text-muted">
                <h5>No Jobs Found</h5>
            </div>`;
                }

                document.getElementById("jobTable").innerHTML = html;

                renderPagination(data.total_pages, page);

            });
    }

    function renderPagination(totalPages, page) {

        if (totalPages <= 1) {
            document.getElementById("pagination").innerHTML = "";
            return;
        }

        let html = `
        <nav>
        <ul class="pagination justify-content-center">
    `;

        // Previous
        html += `
        <li class="page-item ${page <= 1 ? 'disabled' : ''}">
            <a class="page-link"
               href="javascript:void(0)"
               onclick="${page > 1 ? `loadJobs(${page - 1})` : ''}">
                Previous
            </a>
        </li>
    `;

        // Page Numbers
        for (let i = 1; i <= totalPages; i++) {

            html += `
        <li class="page-item ${page == i ? 'active' : ''}">
            <a class="page-link"
               href="javascript:void(0)"
               onclick="loadJobs(${i})">
                ${i}
            </a>
        </li>
        `;
        }

        // Next
        html += `
        <li class="page-item ${page >= totalPages ? 'disabled' : ''}">
            <a class="page-link"
               href="javascript:void(0)"
               onclick="${page < totalPages ? `loadJobs(${page + 1})` : ''}">
                Next
            </a>
        </li>
    `;

        html += `
        </ul>
    </nav>
    `;

        document.getElementById("pagination").innerHTML = html;
    }

    /* UPDATE STATUS */
    function updateStatus(id, status) {

        let formData = new FormData();
        formData.append("id", id);
        formData.append("status", status);

        fetch("../../actions/admin/update_job_status.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {

                showToast(data.message, data.status);

                if (data.status === "success") {
                    loadJobs(currentPage);
                }

            });
    }

    /* TOAST */
    function showToast(msg, type) {

        let box = document.createElement("div");

        box.innerHTML = msg;

        box.style.position = "fixed";
        box.style.top = "20px";
        box.style.right = "20px";
        box.style.padding = "12px 18px";
        box.style.color = "#fff";
        box.style.borderRadius = "8px";
        box.style.zIndex = "9999";
        box.style.background = (type == "success") ? "#198754" : "#dc3545";

        document.body.appendChild(box);

        setTimeout(() => box.remove(), 2000);
    }

</script>