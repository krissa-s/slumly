<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard / Slumly</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/public/style.css">
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/feed.css">
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/public/header.css">
    <style>
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        .stat-label {
            color: var(--gray-text);
            font-size: 0.9em;
        }
        .recent-section {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .recent-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .recent-item:last-child {
            border-bottom: none;
        }
    </style>
</head>

<body>
    <div class="feed-container">
        <?php include_once __DIR__ . '/../public/header.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <h2>Admin Dashboard</h2>
            </div>

            <div class="admin-stats">
                <div class="stat-card">
                    <div class="stat-number"><?= $stats['totalUsers'] ?></div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $stats['totalNotes'] ?></div>
                    <div class="stat-label">Total Slum Notes</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $stats['usersToday'] ?></div>
                    <div class="stat-label">Users Joined Today</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $stats['notesToday'] ?></div>
                    <div class="stat-label">Notes Created Today</div>
                </div>
            </div>

            <div class="recent-section">
                <h3>Recent Slum Notes</h3>
                <?php if (!empty($stats['recentNotes'])): ?>
                    <?php foreach ($stats['recentNotes'] as $note): ?>
                        <div class="recent-item">
                            <strong>@<?= htmlspecialchars($note['username']) ?></strong>
                            <span style="color: var(--gray-text); font-size: 0.9em; margin-left: 10px;">
                                <?= date('M j, H:i', strtotime($note['created_at'])) ?>
                            </span>
                            <p style="margin: 5px 0;"><?= htmlspecialchars(substr($note['content'], 0, 100)) ?><?php if (strlen($note['content']) > 100) echo '...'; ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No notes yet.</p>
                <?php endif; ?>
            </div>

            <div class="recent-section">
                <h3>Recent Users</h3>
                <?php if (!empty($stats['recentUsers'])): ?>
                    <?php foreach ($stats['recentUsers'] as $user): ?>
                        <div class="recent-item">
                            <strong>@<?= htmlspecialchars($user['username']) ?></strong>
                            <span style="color: var(--gray-text); font-size: 0.9em; margin-left: 10px;">
                                Joined <?= date('M j, Y', strtotime($user['created_at'])) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No users yet.</p>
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