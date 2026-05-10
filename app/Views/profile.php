<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile / Slumly</title>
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
                <h2>Profile</h2>
            </div>

            <div class="profile-content">
                <?php if (isset($user)): ?>
                    <div class="profile-card">
                        <div class="profile-avatar">
                            <div style="width: 100px; height: 100px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white; font-size: 36px; font-weight: bold;">
                                <?= strtoupper(substr($user['username'], 0, 1)) ?>
                            </div>
                        </div>
                        <div class="profile-info">
                            <h3>@<?= htmlspecialchars($user['username']) ?></h3>
                            <p>Email: <?= htmlspecialchars($user['email']) ?></p>
                            <p>Joined: <?= date('F Y', strtotime($user['created_at'])) ?></p>
                            <p>Slum Notes: <?= count($notes) ?></p>
                        </div>
                    </div>

                    <div class="user-notes">
                        <h3>Your Slum Notes</h3>
                        <?php if (!empty($notes)): ?>
                            <?php foreach ($notes as $note): ?>
                                <div class="post">
                                    <div class="post-header">
                                        <div class="avatar" style="width: 30px; height: 30px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white; font-size: 14px; font-weight: bold;">
                                            <?= strtoupper(substr($user['username'], 0, 1)) ?>
                                        </div>
                                        <span class="username">@<?= htmlspecialchars($user['username']) ?></span>
                                        <span class="timestamp"><?= date('M j', strtotime($note['created_at'])) ?></span>
                                    </div>
                                    <img src="<?= $baseUrl ?>assets/images/slumnote.png" alt="Slum note">
                                    <div class="post-text"><?= htmlspecialchars($note['content']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="text-align: center; padding: 20px; color: var(--gray-text);">No slum notes yet. Create your first one!</p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <p>Profile not found.</p>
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