<?php
include("../../config/db.php");
?>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold">Manage Users</h3>
            <small class="text-muted">Block / Unblock Jobseekers & Recruiters</small>
        </div>
    </div>

    <!-- FILTERS -->
    <div class="card shadow-sm mb-3">
        <div class="card-body">

            <div class="row g-2">

                <div class="col-md-6">
                    <input type="text" id="search" class="form-control" placeholder="Search name or email">
                </div>

                <div class="col-md-3">
                    <select id="role" class="form-select">
                        <option value="all">All Roles</option>
                        <option value="jobseeker">Jobseeker</option>
                        <option value="recruiter">Recruiter</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <select id="status" class="form-select">
                        <option value="all">All Status</option>
                        <option value="active">Active</option>
                        <option value="blocked">Blocked</option>
                    </select>
                </div>

            </div>

        </div>
    </div>

    <!-- TABLE CARD -->
    <div class="card shadow-sm">
        <div class="card-body p-0">

            <div class="p-3 border-bottom d-flex bg-light fw-bold">
                <div style="flex: 3;">Name</div>
                <div style="flex: 3;">Email</div>
                <div style="flex: 2;">Role</div>
                <div style="flex: 2;">Status</div>
                <div style="flex: 1;" class="text-end">Action</div>
            </div>

            <div id="userTable"></div>

        </div>
    </div>

    <!-- PAGINATION -->
    <div class="mt-3" id="pagination"></div>

</div>

<script>
    let currentPage = 1;
    let typingTimer;

    document.addEventListener("DOMContentLoaded", function () {

        loadUsers(1);

        // Live Search
        document.getElementById("search").addEventListener("keyup", function () {

            clearTimeout(typingTimer);

            typingTimer = setTimeout(() => {
                loadUsers(1);
            }, 400);

        });

        // Live Role Filter
        document.getElementById("role").addEventListener("change", function () {
            loadUsers(1);
        });

        // Live Status Filter
        document.getElementById("status").addEventListener("change", function () {
            loadUsers(1);
        });

    });

    function loadUsers(page = 1) {

        currentPage = page;

        let search = document.getElementById("search").value;
        let role = document.getElementById("role").value;
        let status = document.getElementById("status").value;

        let formData = new FormData();
        formData.append("page", page);
        formData.append("search", search);
        formData.append("role", role);
        formData.append("status", status);

        fetch("../../actions/admin/get_users.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {

                let html = "";

                if (data.users.length > 0) {

                    data.users.forEach(u => {

                        html += `
                            <div class="p-3 border-bottom d-flex align-items-center">

                                <div style="flex: 3;">
                                    <strong>${u.name}</strong>
                                </div>

                                <div style="flex: 3;">
                                    ${u.email}
                                </div>

                                <div style="flex: 2;">
                                    ${u.role == 'jobseeker'
                                ? '<span class="badge bg-primary">Jobseeker</span>'
                                : '<span class="badge bg-success">Recruiter</span>'
                            }
                                </div>

                                <div style="flex: 2;">
                                    ${u.is_blocked == 0
                                ? '<span class="badge bg-success">Active</span>'
                                : '<span class="badge bg-danger">Blocked</span>'
                            }
                                </div>

                                <div style="flex: 1;" class="text-end">
                                    ${u.is_blocked == 0
                                ? `<button class="btn btn-sm btn-outline-danger" onclick="toggleUser(${u.UserID},1)">Block</button>`
                                : `<button class="btn btn-sm btn-outline-success" onclick="toggleUser(${u.UserID},0)">Unblock</button>`
                            }
                                </div>

                            </div>
                            `;
                    });

                } else {
                    html = `
            <div class="text-center py-5 text-muted">
                <h5>No Users Found</h5>
            </div>`;
                }

                document.getElementById("userTable").innerHTML = html;

                renderPagination(data.total_pages, page);

            });

    }

    function renderPagination(totalPages, page) {

        if (totalPages <= 1) {
            document.getElementById("pagination").innerHTML = "";
            return;
        }

        let html = `<nav>
        <ul class="pagination justify-content-center">`;

        // Previous Button
        html += `
        <li class="page-item ${page <= 1 ? 'disabled' : ''}">
            <a class="page-link" href="javascript:void(0)"
               onclick="${page > 1 ? `loadUsers(${page - 1})` : ''}">
               Previous
            </a>
        </li>`;

        // Page Numbers
        for (let i = 1; i <= totalPages; i++) {

            html += `
        <li class="page-item ${page == i ? 'active' : ''}">
            <a class="page-link" href="javascript:void(0)"
               onclick="loadUsers(${i})">
                ${i}
            </a>
        </li>`;

        }

        // Next Button
        html += `
        <li class="page-item ${page >= totalPages ? 'disabled' : ''}">
            <a class="page-link" href="javascript:void(0)"
               onclick="${page < totalPages ? `loadUsers(${page + 1})` : ''}">
               Next
            </a>
        </li>`;

        html += `
        </ul>
    </nav>`;

        document.getElementById("pagination").innerHTML = html;
    }

    function toggleUser(id, status) {

        let formData = new FormData();
        formData.append("id", id);
        formData.append("status", status);

        fetch("../../actions/admin/toggle_user.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {

                showToast(data.message, data.status);

                if (data.status === "success") {
                    loadUsers(currentPage);
                }

            });

    }

    /* SAME STYLE TOAST AS MANAGE JOBS */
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

        setTimeout(() => {
            box.remove();
        }, 2000);
    }
</script>