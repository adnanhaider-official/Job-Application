<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobFinds Navbar</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

    <header class="sticky top-0 z-50 border-b border-gray-200 bg-white/95 backdrop-blur">

        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-5 lg:px-8">

            <!-- Logo -->
            <a href="/job-portal" class="flex items-center gap-2">

                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-white">
                    <i data-lucide="briefcase" class="w-5 h-5"></i>
                </div>

                <h1 class="text-lg font-bold tracking-wide text-gray-900">
                    Job<span class="text-blue-600">Finds</span>
                </h1>

            </a>

            <!-- Desktop Menu -->
            <nav class="hidden items-center gap-8 md:flex">
                <a href="/job-portal" class="text-sm font-medium text-gray-600 hover:text-blue-600">Home</a>
                <a href="/job-portal/views/jobs.php"
                    class="text-sm font-medium text-gray-600 hover:text-blue-600">Jobs</a>
                <!-- <a href="/job-portal/views/contact.php"
                    class="text-sm font-medium text-gray-600 hover:text-blue-600">Contact</a> -->
            </nav>

            <!-- Desktop Buttons -->
            <div class="hidden items-center gap-6 md:flex">

                <a href="/job-portal/views/login.php"
                    class="flex items-center gap-1 text-sm font-medium text-gray-700 hover:text-blue-600">
                    Login
                </a>

                <a href="/job-portal/views/register.php"
                    class="rounded-md bg-blue-600 px-5 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Register
                </a>

            </div>

            <!-- Mobile Button -->
            <button id="menuBtn" class="md:hidden text-gray-700">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>

        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden border-t border-gray-200 bg-white md:hidden">
            <div class="space-y-1 px-5 py-5">

                <a href="/job-portal" class="block rounded-md px-3 py-2 hover:bg-gray-100">Home</a>
                <a href="/job-portal/views/jobs.php" class="block rounded-md px-3 py-2 hover:bg-gray-100">Jobs</a>
                <!-- <a href="/job-portal/views/contact.php" class="block rounded-md px-3 py-2 hover:bg-gray-100">Contact</a> -->

                <div class="mt-4 flex flex-col gap-3">

                    <a href="/job-portal/views/login.php"
                        class="flex items-center justify-center gap-2 rounded-md border border-gray-300 py-2 text-sm">
                        Login
                    </a>

                    <a href="/job-portal/views/register.php"
                        class="rounded-md bg-blue-600 py-2 text-center text-sm text-white">
                        Register
                    </a>

                </div>

            </div>
        </div>

    </header>

    <script>
        lucide.createIcons();

        const btn = document.getElementById("menuBtn");
        const menu = document.getElementById("mobileMenu");

        btn.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });
    </script>

</body>

</html>