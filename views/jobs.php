<?php
session_start();
include("../config/db.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jobs</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        #toastBox {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 99999;
        }

        .toast {
            padding: 10px 15px;
            margin-bottom: 10px;
            color: #fff;
            border-radius: 6px;
            font-size: 14px;
        }

        .toast.error {
            background: #ef4444;
        }

        .toast.success {
            background: #22c55e;
        }
    </style>
</head>

<body class="bg-white">

    <?php include("../includes/navbar.php"); ?>

    <section>
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-14">

            <!-- Header -->
            <div class="mb-10">
                <h1 class="text-3xl font-bold text-gray-900">
                    All <span class="text-blue-600">Jobs</span>
                </h1>
                <p class="mt-2 text-sm text-gray-500">
                    Browse latest opportunities from top companies
                </p>
            </div>

            <!-- Filters (AJAX) -->
            <div class="mb-8 grid gap-3 md:grid-cols-6">

                <div class="md:col-span-2">
                    <input type="text" id="keyword" placeholder="Search job title..."
                        class="w-full rounded-md border border-gray-200 px-4 py-3 text-sm">
                </div>

                <div class="md:col-span-2">
                    <input type="text" id="location" placeholder="Location"
                        class="w-full rounded-md border border-gray-200 px-4 py-3 text-sm">
                </div>

                <div class="md:col-span-1">
                    <select id="type" class="w-full rounded-md border border-gray-200 px-4 py-3 text-sm">

                        <option value="">All Types</option>
                        <option value="Full Time">Full-time</option>
                        <option value="Remote">Remote</option>
                        <option value="Part Time">Part-time</option>

                    </select>
                </div>

                <div class="md:col-span-1">
                    <button onclick="loadJobs(1)"
                        class="w-full bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700">
                        Search
                    </button>
                </div>

            </div>

            <!-- Jobs Container -->
            <div id="jobsContainer" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <!-- AJAX LOAD HERE -->
            </div>

            <!-- Pagination -->
            <div id="pagination" class="mt-10 flex justify-center gap-2"></div>

        </div>
    </section>

    <div id="toastBox"></div>

    <script>
        let isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            loadJobs(1);
        });

        /* MAIN AJAX FUNCTION */
        function loadJobs(page = 1) {

            let keyword = document.getElementById("keyword").value;
            let location = document.getElementById("location").value;
            let type = document.getElementById("type").value;

            fetch(`./fetch_jobs.php?page=${page}&keyword=${keyword}&location=${location}&type=${type}`)
                .then(response => response.json())
                .then(data => {

                    document.getElementById("jobsContainer").innerHTML = data.jobs;
                    document.getElementById("pagination").innerHTML = data.pagination;

                })
                .catch(error => {
                    console.log("Error:", error);
                });
        }

        /* SEARCH ON ENTER KEY */
        document.addEventListener("keydown", function (e) {
            if (e.key === "Enter") {
                loadJobs(1);
            }
        });

        /* LOGIN CHECK TOAST */
        function checkLogin() {

            let isLoggedIn = window.isLoggedIn;

            if (!isLoggedIn) {
                showToast("Please login to view job details", "error");
                return;
            }

            // future: open job details modal/page
        }

        /* TOAST */
        function showToast(message, type = "success") {

            let box = document.getElementById("toastBox");

            let toast = document.createElement("div");
            toast.className = "toast " + (type === "success" ? "success" : "error");
            toast.innerText = message;

            box.appendChild(toast);

            setTimeout(() => {
                toast.remove();
            }, 2500);
        }
    </script>
    
    <?php include("../includes/footer.php"); ?>

</body>

</html>