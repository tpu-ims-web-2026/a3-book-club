
<?php
$message = "";
$messageType = "";

if (isset($_GET['error'])) {
    $messageType = "error";

    $errors = [
        "empty" => "Please fill in all fields.",
        "password" => "Passwords do not match!",
        "short" => "Password must contain at least 8 characters.",
        "terms" => "Please accept the Terms and Conditions.",
        "exists" => "This email is already registered."
    ];

    $message = $errors[$_GET['error']] ?? "Something went wrong.";
}

if (isset($_GET['success'])) {
    $messageType = "success";
    $message = "Your account has been created successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | BookNest</title>
    <link rel="stylesheet" href="css/register.css">
</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main>
    <section class="register-section">
        <div class="register-container">

            <div class="register-intro">
                <p class="section-label">JOIN OUR COMMUNITY</p>

                <h1>Create Your BookNest Account</h1>

                <p>
                    Become a member of BookNest.
                    Discover new books, share your reviews
                    and connect with passionate readers.
                </p>
            </div>

            <div class="register-form-container">

                <h2>Create Account</h2>

                <p class="form-description">
                    Fill in the information below to get started.
                </p>

                <?php if (!empty($message)): ?>
                    <div class="<?php echo $messageType; ?>-message"
                         role="<?php echo $messageType === 'error' ? 'alert' : 'status'; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form action="includes/auth.php" method="POST" id="register-form">

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name"
                               placeholder="Enter your full name"
                               autocomplete="name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email"
                               placeholder="Enter your email"
                               autocomplete="email" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>

                        <div class="password-wrapper">
                            <input type="password" id="password" name="password"
                                   placeholder="Create a password"
                                   autocomplete="new-password"
                                   minlength="8" required>

                            <button type="button" class="toggle-password"
                                    data-target="password"
                                    aria-label="Show password"
                                    aria-pressed="false">
                                Show
                            </button>
                        </div>

                        <small>
                            Password must contain at least 8 characters.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="confirm-password">Confirm Password</label>

                        <div class="password-wrapper">
                            <input type="password" id="confirm-password"
                                   name="confirm_password"
                                   placeholder="Enter your password again"
                                   autocomplete="new-password"
                                   minlength="8" required>

                            <button type="button" class="toggle-password"
                                    data-target="confirm-password"
                                    aria-label="Show password"
                                    aria-pressed="false">
                                Show
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="terms-label">
                            <input type="checkbox" name="terms"
                                   value="accepted" required>
                            I agree to the Terms and Conditions.
                        </label>
                    </div>

                    <button type="submit" name="register"
                            class="register-submit-btn">
                        Create Account
                    </button>

                </form>

                <div class="login-link">
                    <p>
                        Already have an account?
                        <a href="login.php">Login</a>
                    </p>
                </div>

            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script>
const toggleButtons = document.querySelectorAll(".toggle-password");

toggleButtons.forEach(button => {
    button.addEventListener("click", function () {
        const targetId = this.getAttribute("data-target");
        const passwordField = document.getElementById(targetId);

        if (passwordField.type === "password") {
            passwordField.type = "text";
            this.textContent = "Hide";
            this.setAttribute("aria-label", "Hide password");
            this.setAttribute("aria-pressed", "true");
        } else {
            passwordField.type = "password";
            this.textContent = "Show";
            this.setAttribute("aria-label", "Show password");
            this.setAttribute("aria-pressed", "false");
        }
    });
});
</script>

</body>
</html>
