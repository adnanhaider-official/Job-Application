<?php
session_start();
require_once "../config/db.php";

$fieldErrors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get Form Data
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    // Validation
    if (empty($email)) {
        $fieldErrors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fieldErrors["email"] = "Invalid email address.";
    }

    if (empty($password)) {
        $fieldErrors["password"] = "Password is required.";
    }

    // Login
    if (empty($fieldErrors)) {

        $stmt = $conn->prepare("
            SELECT UserID, FullName, Email, Password, Role, is_blocked
            FROM users
            WHERE Email = ?
            LIMIT 1
        ");

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            // Check blocked user
            if ($user["is_blocked"] == 1) {

                $fieldErrors["general"] = "Your account has been blocked.";

            }
            // Verify Password
            elseif (!password_verify($password, $user["Password"])) {

                $fieldErrors["password"] = "Incorrect password.";

            }
            // Login Success
            else {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["UserID"];
                $_SESSION["name"] = $user["FullName"];
                $_SESSION["email"] = $user["Email"];
                $_SESSION["role"] = $user["Role"];

                $success = true;

                switch ($user["Role"]) {

                    case "admin":
                        $redirect = "../views/dashboards/admin.php";
                        break;

                    case "recruiter":
                        $redirect = "../views/dashboards/recruiter.php";
                        break;

                    default:
                        $redirect = "../views/dashboards/jobseeker.php";
                        break;
                }
            }

        } else {

            $fieldErrors["email"] = "Email not found.";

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
    <title>Sign In</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
</head>

<body class="bg-slate-50">

    <section class="flex min-h-screen items-center justify-center px-4 py-10">

        <div class="w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">

            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold text-blue-600">
                    Sign In
                </h1>
            </div>

            <?php if (isset($fieldErrors["general"])): ?>
                <div class="mb-4 rounded-lg bg-red-100 p-3 text-sm text-red-600">
                    <?php echo $fieldErrors["general"]; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">

                <div>
                    <label class="mb-1 block text-sm font-medium">
                        Email
                    </label>

                    <input type="email" name="email" placeholder="john@example.com" required
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        class="h-10 w-full rounded-lg border px-3 outline-none focus:border-blue-600">
                    <?php if (isset($fieldErrors['email'])): ?>
                        <p class="mt-1 text-xs text-red-600">
                            <?= $fieldErrors['email']; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">
                        Password
                    </label>

                    <input type="password" name="password" placeholder="********" required
                        class="h-10 w-full rounded-lg border px-3 outline-none focus:border-blue-600">
                    <?php if (isset($fieldErrors['password'])): ?>
                        <p class="mt-1 text-xs text-red-600">
                            <?= $fieldErrors['password']; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="h-10 w-full rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                    Sign In
                </button>

            </form>

            <!-- <div class="mt-2 flex justify-end">
                <a href="forgot-password.php" class="text-sm text-blue-600 hover:underline">
                    Forgot Password?
                </a>
            </div> -->

            <p class="mt-6 text-center text-sm">
                Don't have an account?
                <a href="register.php" class="font-semibold text-blue-600 hover:underline">
                    Sign Up
                </a>
            </p>

            <p class="mt-2 text-center text-sm">
                <a href="/job-portal" class="font-semibold text-blue-600 hover:underline">
                    Back to Home
                </a>
            </p>

        </div>

    </section>


    <?php if (isset($success) && $success): ?>

        <script>

            Toastify({
                text: "Login Successful",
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
                window.location.href = "<?= $redirect ?>";
            }, 2000);

        </script>

    <?php endif; ?>
</body>

</html>