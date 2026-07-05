<?php
session_start();
require_once "../config/db.php";

$fieldErrors = [];


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get Form Data
    $fullname = trim($_POST["name"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $role = trim($_POST["role"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    // Validation
    if (empty($fullname)) {
        $fieldErrors["name"] = "Full name is required.";
    }

    if (empty($email)) {
        $fieldErrors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fieldErrors["email"] = "Invalid email address.";
    }

    $allowedRoles = ["jobseeker", "recruiter"];

    if (!in_array($role, $allowedRoles)) {
        $fieldErrors["role"] = "Invalid role selected.";
    }

    if (strlen($password) < 6) {
        $fieldErrors["password"] = "Password must be at least 6 characters.";
    }

    if ($password !== $confirmPassword) {
        $fieldErrors["confirmPassword"] = "Passwords do not match.";
    }

    // Check Email Already Exists
    if (empty($fieldErrors)) {

        $stmt = $conn->prepare("SELECT UserID FROM users WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $fieldErrors["email"] = "Email already exists.";
        }

        $stmt->close();
    }

    // Insert User
    if (empty($fieldErrors)) {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("
            INSERT INTO users (FullName, Email, Password, Role)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssss",
            $fullname,
            $email,
            $hashedPassword,
            $role
        );

        if ($stmt->execute()) {

            $success = true;

        } else {

            $fieldErrors["general"] = "Something went wrong. Please try again.";

        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
</head>

<body class="bg-slate-50">

    <section class="flex min-h-screen items-center justify-center px-4 py-10">

        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">

            <!-- Heading -->
            <div class="mb-5 text-center">
                <h1 class="text-2xl font-bold text-blue-600">Sign Up</h1>
            </div>


            <!-- Form -->
            <form method="POST" class="space-y-4">

                <!-- Name -->
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Full Name</label>
                    <input type="text" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                        class="h-10 w-full rounded-lg border border-slate-300 bg-slate-50 px-3 text-sm focus:border-blue-600 outline-none"
                        placeholder="John Doe">
                    <?php if (isset($fieldErrors['name'])): ?>
                        <p class="mt-1 text-xs text-red-600">
                            <?= $fieldErrors['name']; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Email -->
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        class="h-10 w-full rounded-lg border border-slate-300 bg-slate-50 px-3 text-sm focus:border-blue-600 outline-none"
                        placeholder="john@example.com">
                    <?php if (isset($fieldErrors['email'])): ?>
                        <p class="mt-1 text-xs text-red-600">
                            <?= $fieldErrors['email']; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Role -->
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Role</label>
                    <select name="role"
                        class="h-10 w-full rounded-lg border border-slate-300 bg-slate-50 px-3 text-sm focus:border-blue-600 outline-none">
                        <option value="jobseeker" <?= (($_POST['role'] ?? 'jobseeker') == "jobseeker") ? "selected" : "" ?>>
                            Job Seeker
                        </option>

                        <option value="recruiter" <?= (($_POST['role'] ?? '') == "recruiter") ? "selected" : "" ?>>
                            Recruiter
                        </option>
                    </select>
                    <?php if (isset($fieldErrors['role'])): ?>
                        <p class="mt-1 text-xs text-red-600">
                            <?= $fieldErrors['role']; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Password -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Password</label>
                        <input type="password" name="password" required
                            class="h-10 w-full rounded-lg border border-slate-300 bg-slate-50 px-3 text-sm focus:border-blue-600 outline-none"
                            placeholder="******">
                        <?php if (isset($fieldErrors['password'])): ?>
                            <p class="mt-1 text-xs text-red-600">
                                <?= $fieldErrors['password']; ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Confirm</label>
                        <input type="password" name="confirmPassword" required
                            class="h-10 w-full rounded-lg border border-slate-300 bg-slate-50 px-3 text-sm focus:border-blue-600 outline-none"
                            placeholder="******">
                        <?php if (isset($fieldErrors['confirmPassword'])): ?>
                            <p class="mt-1 text-xs text-red-600">
                                <?= $fieldErrors['confirmPassword']; ?>
                            </p>
                        <?php endif; ?>
                    </div>

                </div>

                <!-- Button -->
                <button type="submit"
                    class="h-10 w-full rounded-lg bg-blue-600 text-sm font-semibold text-white hover:bg-blue-700">
                    Sign Up
                </button>

            </form>

            <!-- Footer -->
            <p class="mt-4 text-center text-sm text-slate-600">
                Already have an account?
                <a href="login.php" class="font-semibold text-blue-600 hover:underline">
                    Sign In
                </a>
            </p>

            <p class="mt-2 text-center text-sm text-slate-600">
                <a href="/job-portal" class="font-semibold text-blue-600 hover:underline">
                    Back to Home
                </a>
            </p>

        </div>

    </section>

    <?php if (isset($success) && $success): ?>

        <script>

            Toastify({
                text: "Registration Successful",
                duration: 2000,
                gravity: "top",
                position: "right",
                close: true,
                stopOnFocus: true,
                style: {
                    background: "#22c55e",
                    color: "#fff",
                    borderRadius: "10px",
                    fontWeight: "500",
                    padding: "14px 18px",
                    boxShadow: "0 10px 25px rgba(0,0,0,.15)"
                }
            }).showToast();

            setTimeout(function () {
                window.location.href = "login.php";
            }, 2000);

        </script>

    <?php endif; ?>

</body>

</html>