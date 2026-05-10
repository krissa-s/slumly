<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slumly</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/public/style.css">
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/account_module/home.css">
</head>

<body>
    <div class="container">
        <section class="logo-section">
            <img src="<?= $baseUrl ?>assets/images/logo.png" alt="Slumly Logo">
        </section>
        <main class="content-section">
            <h1>Join Today.</h1>

            <?php if (isset($_SESSION['username'])): ?>
                <div class="welcome-section">
                    <h3>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h3>
                    <a href="<?= $baseUrl ?>logout" class="btn btn-outline">Log out</a>
                </div>
            <?php else: ?>
                <div class="auth-buttons">
                    <a href="#" class="btn btn-google">
                        <!-- Simple Google SVG Placeholder -->
                        <svg width="18" height="18" viewBox="0 0 18 18" style="margin-right: 8px;">
                            <path fill="#4285F4"
                                d="M17.64 9.2c0-.63-.06-1.25-.16-1.84H9v3.49h4.84c-.21 1.12-.84 2.07-1.79 2.7l2.85 2.22c1.67-1.53 2.63-3.79 2.63-6.57Z" />
                            <path fill="#34A853"
                                d="M9 18c2.43 0 4.47-.8 5.96-2.18l-2.85-2.22c-.79.53-1.8.85-3.11.85-2.39 0-4.41-1.61-5.14-3.78H.9v2.33C2.39 15.99 5.46 18 9 18Z" />
                            <path fill="#FBBC05"
                                d="M3.86 10.67c-.19-.53-.3-1.1-.3-1.67s.11-1.14.3-1.67V5.01H.9c-.64 1.28-1 2.72-1 4.24s.36 2.96 1 4.24l2.96-2.82Z" />
                            <path fill="#EA4335"
                                d="M9 3.58c1.32 0 2.51.45 3.44 1.35l2.58-2.58C13.47.89 11.43 0 9 0 5.46 0 2.39 2.01.9 5.01l2.96 2.32C4.59 5.19 6.61 3.58 9 3.58Z" />
                        </svg>
                        Sign up with Google
                    </a>

                    <div class="divider">or</div>

                    <a href="<?= $baseUrl ?>signup" class="btn btn-primary">Create account</a>

                    <p class="terms">
                        By signing up, you agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>,
                        including <a href="#">Cookie Use</a>.
                    </p>
                </div>

                <section class="signin-section">
                    <h3>Already have an account?</h3>
                    <a href="<?= $baseUrl ?>signin" class="btn btn-outline btn-signin">Sign in</a>
                </section>
            <?php endif; ?>
        </main>
    </div>

    <footer class="footer">
        <nav>
            <span>© 2026 Stack Underflow.</span>
        </nav>
    </footer>
</body>

</html>
