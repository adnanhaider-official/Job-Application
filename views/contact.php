<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

    <?php include("../includes/navbar.php"); ?>

    <section>
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-16">

            <!-- Header -->
            <div class="mb-10 text-center">
                <h1 class="text-3xl font-bold text-gray-900">
                    Contact <span class="text-blue-600">Us</span>
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    We usually respond within 24 hours
                </p>
            </div>

            <div class="grid gap-10 md:grid-cols-2">

                <!-- Left -->
                <div class="space-y-6">

                    <div class="rounded-xl border border-gray-100 bg-white p-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Contact Information
                        </h3>

                        <p class="mt-3 text-sm text-gray-500">
                            Feel free to reach out for any job, hiring or technical support.
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-white p-5">
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="font-medium text-gray-900">
                            adnan@gmail.com
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-white p-5">
                        <p class="text-sm text-gray-500">Phone</p>
                        <p class="font-medium text-gray-900">
                            +92 307 1848324
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-white p-5">
                        <p class="text-sm text-gray-500">Location</p>
                        <p class="font-medium text-gray-900">
                            Sadiqabad, Pakistan
                        </p>
                    </div>

                </div>

                <!-- Right -->
                <div class="rounded-2xl border border-gray-100 bg-white p-8 shadow-sm">

                    <h2 class="mb-6 text-xl font-semibold text-gray-900">
                        Send Message
                    </h2>

                    <form method="POST" class="space-y-5">

                        <input type="text" name="name" required placeholder="Your name"
                            class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-600">

                        <input type="email" name="email" required placeholder="Your email"
                            class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-600">

                        <textarea name="message" rows="5" required placeholder="Your message"
                            class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-600"></textarea>

                        <button type="submit"
                            class="w-full rounded-lg bg-blue-600 py-3 text-sm font-medium text-white hover:bg-blue-700">
                            Send Message
                        </button>

                    </form>

                </div>

            </div>

        </div>
    </section>

    <?php include("../includes/footer.php"); ?>

</body>

</html>