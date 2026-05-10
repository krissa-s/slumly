<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up for Slumly / Slumly</title>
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
                <h1>Sign up for Slumly</h1>

                <?php if (isset($error)): ?>
                    <div class="error-message"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="<?= $baseUrl ?>register" method="POST" class="signin-form">
                    <div class="form-group">
                        <input type="text" name="username" placeholder="Username" required>
                    </div>

                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email" required>
                    </div>

                    <div class="form-group">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>

                    <div class="form-group">
                        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                    </div>

                    <button type="submit" class="btn btn-dark">Sign up</button>
                </form>

                <div class="signup-prompt">
                    <p>Already have an account? <a href="<?= $baseUrl ?>signin">Sign in</a></p>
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