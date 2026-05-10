<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications / Slumly</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/public/style.css">
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/feed.css">
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/public/header.css">
</head>

<body>
    <div class="feed-container">
        <?php include_once __DIR__ . '/public/header.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <h2>Notifications</h2>
            </div>

            <div class="notifications-content">
                <?php if (empty($notifications)): ?>
                    <div class="empty-state">
                        <p style="text-align: center; padding: 40px; color: var(--gray-text);">
                            No notifications yet. When someone interacts with your posts, you'll see them here!
                        </p>
                    </div>
                <?php else: ?>
                    <!-- Future: loop through notifications -->
                <?php endif; ?>
            </div>

        </main>

        <!-- Widgets -->
        <aside class="widgets">
        </aside>
    </div>

    <footer class="footer">
        <nav>
            <span>© 2026 Stack Underflow.</span>
        </nav>
    </footer>
</body>

</html>