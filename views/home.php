<?php
include("config/db.php");

$jobs = [];

$result = $conn->query("
    SELECT
        JobID,
        title,
        company,
        location,
        job_type
    FROM jobs
    WHERE admin_status='approved'
    AND status='Active'
    ORDER BY created_at DESC
    LIMIT 3
");

while ($row = $result->fetch_assoc()) {
    $jobs[] = $row;
}
?>

<?php include "includes/navbar.php"; ?>

<main>
    <!-- hero section    -->
    <section class="bg-white">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-16">

            <div class="grid items-center gap-10 md:grid-cols-2">

                <!-- LEFT SIDE -->
                <div>

                    <p class="mb-3 text-sm font-medium text-blue-600">
                        1000+ New Jobs Available
                    </p>

                    <h1 class="text-4xl font-bold leading-tight text-gray-900 md:text-5xl">
                        Find Your <span class="text-blue-600">Dream Job</span> Today
                    </h1>

                    <p class="mt-4 text-base text-gray-600">
                        Search thousands of jobs from top companies and apply easily with one click.
                    </p>

                    <!-- SEARCH BOX -->
                    <form class="mt-6 flex flex-col gap-3 sm:flex-row" method="GET" action="views/jobs.php">

                        <input type="text" name="keyword" placeholder="Job title..."
                            class="w-full rounded-md border border-gray-300 px-4 py-3 text-sm outline-none focus:border-blue-600" />

                        <input type="text" name="location" placeholder="Location..."
                            class="w-full rounded-md border border-gray-300 px-4 py-3 text-sm outline-none focus:border-blue-600" />

                        <button type="submit"
                            class="rounded-md bg-blue-600 px-6 py-3 text-sm font-medium text-white hover:bg-blue-700">
                            Search
                        </button>

                    </form>

                    <!-- STATS -->
                    <div class="mt-8 flex gap-6">

                        <div>
                            <h3 class="text-xl font-bold text-gray-900">1000+</h3>
                            <p class="text-sm text-gray-500">Jobs</p>
                        </div>

                        <div>
                            <h3 class="text-xl font-bold text-gray-900">500+</h3>
                            <p class="text-sm text-gray-500">Companies</p>
                        </div>

                        <div>
                            <h3 class="text-xl font-bold text-gray-900">2000+</h3>
                            <p class="text-sm text-gray-500">Users</p>
                        </div>

                    </div>

                </div>

                <!-- RIGHT SIDE -->
                <div class="hidden md:flex justify-center md:justify-end">

                    <div class="relative w-full max-w-md">

                        <img src="assets/images/hero.jfif" alt="Hero Image" class="rounded-xl w-full h-auto" />

                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Featured Jobs -->
    <section class="border-t border-gray-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-16">

            <!-- Heading -->
            <div class="mb-10 text-center">
                <h2 class="text-3xl font-bold text-gray-900">
                    Featured <span class="text-blue-600">Jobs</span>
                </h2>
                <p class="mt-2 text-sm text-gray-500">
                    Latest opportunities from top companies
                </p>
            </div>

            <!-- Cards -->
            <div class="grid gap-6 md:grid-cols-3">

                <?php foreach ($jobs as $job): ?>

                    <div class="rounded-xl border border-gray-200 bg-white p-6 text-center transition hover:shadow-sm">

                        <!-- Title -->
                        <h3 class="text-lg font-semibold text-gray-900">
                            <?php echo htmlspecialchars($job['title']); ?>
                        </h3>

                        <!-- Company -->
                        <p class="mt-1 text-sm text-gray-500">
                            <?php echo htmlspecialchars($job['company']); ?>
                        </p>

                        <!-- Location -->
                        <p class="mt-2 text-xs text-gray-500">
                            <?php echo htmlspecialchars($job['location']); ?>
                        </p>

                        <!-- Badge -->
                        <div class="mt-4">
                            <span class="inline-block rounded-full bg-blue-50 px-3 py-1 text-xs text-blue-600">
                                <?php echo htmlspecialchars($job['job_type']); ?>
                            </span>
                        </div>

                        <!-- Button -->
                        <a href="job-details.php?id=<?php echo htmlspecialchars($job['JobID']); ?>"
                            class="mt-5 inline-block w-full rounded-md bg-blue-600 py-2 text-sm font-medium text-white hover:bg-blue-700">
                            View Details
                        </a>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

        <div class="mb-16 text-center">
            <a href="views/jobs.php" class="text-lg font-semibold text-blue-600 hover:underline">
                View All Jobs →
            </a>
        </div>
    </section>


    <!-- How It Works -->
    <?php
    // how-it-work.php
    ?>

    <section class="border-t border-gray-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-16">

            <!-- Heading -->
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">
                    How It <span class="text-blue-600">Works</span>
                </h2>
                <p class="mt-2 text-sm text-gray-500">
                    3 simple steps to get your dream job
                </p>
            </div>

            <!-- Steps -->
            <div class="grid gap-8 md:grid-cols-3">

                <!-- Step 1 -->
                <div class="rounded-xl border border-gray-200 p-6 text-center hover:shadow-md transition">

                    <div
                        class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-blue-600 font-bold">
                        1
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900">
                        Create Account
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Sign up as job seeker or recruiter in seconds.
                    </p>

                </div>

                <!-- Step 2 -->
                <div class="rounded-xl border border-gray-200 p-6 text-center hover:shadow-md transition">

                    <div
                        class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-blue-600 font-bold">
                        2
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900">
                        Find Jobs
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Search jobs based on skills, location and category.
                    </p>

                </div>

                <!-- Step 3 -->
                <div class="rounded-xl border border-gray-200 p-6 text-center hover:shadow-md transition">

                    <div
                        class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-blue-600 font-bold">
                        3
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900">
                        Get Hired
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Apply and start your professional career easily.
                    </p>

                </div>

            </div>

        </div>
    </section>
</main>

<?php include "includes/footer.php"; ?>