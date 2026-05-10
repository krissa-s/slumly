<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in to Slumly / Slumly</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/public/style.css">
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/account_module/signin.css">
</head>

<body>
    <div class="container">
        <main class="signin-box">
            <div class="signin-header">
                <img src="<?= $baseUrl ?>assets/images/logo.png" alt="Slumly Logo" class="mini-logo">
            </div>

            <div class="signin-content">
                <h1>Sign in to Slumly</h1>

                <?php if (isset($error)): ?>
                    <div class="error-message"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="<?= $baseUrl ?>login" method="POST" class="signin-form">
                    <div class="form-group">
                        <input type="text" name="identifier" placeholder="Phone, email, or username" required>
                    </div>

                    <div class="form-group">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>

                    <button type="submit" class="btn btn-dark">Next</button>
                    <a href="#" class="btn btn-outline">Forgot password?</a>
                </form>

                <div class="signup-prompt">
                    <p>Don't have an account? <a href="<?= $baseUrl ?>">Sign up</a></p>
                </div>
            </div>
        </main>
    </div>

    <footer class="footer">
        <nav>
            <span>© 2026 Stack Underflow.</span>
        </nav>
    </footer>
</body>

</html>
