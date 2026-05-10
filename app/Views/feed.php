<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home / Slumly</title>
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
                <h2>Feed</h2>
            </div>

            <div class="feed-posts">
                <?php if (!empty($notes)): ?>
                    <?php $postCount = 0; ?>
                    <?php foreach ($notes as $note): ?>
                        <div class="post">
                            <div class="post-header">
                                <div class="avatar" style="width: 30px; height: 30px; border-radius: 50%; background: #ccc;">
                                </div>
                                <span class="username">@<?= htmlspecialchars($note['username'] ?? 'user') ?></span>
                            </div>
                            <img src="<?= $baseUrl ?>assets/images/slumnote.png" alt="Slum note">
                            <div class="post-text"><?= htmlspecialchars($note['content']) ?></div>
                            <div class="post-footer">
                                <button class="btn-action heart">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path
                                            d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                    </svg>
                                    <span>0</span>
                                </button>
                                <button class="btn-action comment">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z" />
                                    </svg>
                                    <span>0</span>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align:center; padding: 20px; color: var(--gray-text);">No slum notes yet. Be the first to
                        create one!</p>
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

    <!-- Create Note Modal -->
    <div id="createNoteModal"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:100; justify-content:center; align-items:center;">
        <div style="background:white; padding:20px; border-radius:16px; width:500px; max-width:90%;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                <h3 style="margin:0; font-family:'Nanum Pen Script', cursive; font-size:28px;">Create a Slum note</h3>
                <button id="closeModalBtn"
                    style="background:none; border:none; font-size:20px; cursor:pointer;">&times;</button>
            </div>
            <form action="<?= $baseUrl ?>create-note" method="POST">
                <textarea name="content" id="noteContent" placeholder="What's on your mind?"
                    style="width:100%; height:100px; border:1px solid #ccc; border-radius:8px; padding:10px; font-size:16px; resize:none; margin-bottom:15px; outline:none;"
                    maxlength="250" required></textarea>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                    <span id="charCount" style="font-size:12px; color:#666;">0/250</span>
                    <button type="submit" class="btn post-btn"
                        style="background:var(--primary-color); color:white; border:none; padding:10px 20px; border-radius:9999px; cursor:pointer; font-weight:bold;">Post</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const createBtn = document.getElementById('createNoteBtn');
            const modal = document.getElementById('createNoteModal');
            const closeBtn = document.getElementById('closeModalBtn');
            const textarea = document.getElementById('noteContent');
            const charCount = document.getElementById('charCount');

            if (createBtn) {
                createBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    modal.style.display = 'flex';
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    modal.style.display = 'none';
                });
            }

            window.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.style.display = 'none';
                }
            });

            if (textarea && charCount) {
                textarea.addEventListener('input', () => {
                    const count = textarea.value.length;
                    charCount.textContent = count + '/250';
                    if (count > 240) {
                        charCount.style.color = '#e74c3c';
                    } else {
                        charCount.style.color = '#666';
                    }
                });
            }
        });
    </script>

    <!-- Portal Line -->
    <div style="position: fixed; bottom: 0; left: 0; width: 100%; pointer-events: none; z-index: 10; display: flex; justify-content: center;">
        <div style="width: 100%; max-width: 1200px; display: flex;">
            <div style="flex: 1; max-width: 800px; margin-left: 300px; display: flex; justify-content: center;">
                <div class="scroll-line" style="width: 600px; background: var(--bg-color); pointer-events: auto; padding: 15px 0 20px 0; margin-bottom: -5px; text-align: center; color: var(--gray-text); font-size: 24px;">﹋﹋﹋﹋﹋﹋﹋﹋﹋﹋﹋﹋﹋﹋﹋﹋</div>
            </div>
        </div>
    </div>
</body>

</html>
