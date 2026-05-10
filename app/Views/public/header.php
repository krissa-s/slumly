<aside class="sidebar">
    <div class="logo-container">
        <a href="<?= $baseUrl ?>newsfeed">
            <img src="<?= $baseUrl ?>assets/images/logo.png" alt="Slumly Logo">
        </a>
    </div>
    <nav class="nav-links">
        <a href="<?= $baseUrl ?>feed" class="nav-item" id="nav-feed">
            <span>⇝ Feed</span>
        </a>
        <a href="<?= $baseUrl ?>notifications" class="nav-item" id="nav-notifications">
            <span>⇝ Notifications</span>
        </a>
        <a href="<?= $baseUrl ?>messages" class="nav-item" id="nav-messages">
            <span>⇝ Messages</span>
        </a>
        <a href="<?= $baseUrl ?>profile" class="nav-item" id="nav-profile">
            <span>⇝ Profile</span>
        </a>
        <a href="<?= $baseUrl ?>logout" class="nav-item">
            <span>⇝ Logout</span>
        </a>
    </nav>
    <script>
        const path = window.location.pathname;
        if (path.endsWith('/feed')) {
            document.getElementById('nav-feed').classList.add('active');
        } else if (path.endsWith('/notifications')) {
            document.getElementById('nav-notifications').classList.add('active');
        } else if (path.endsWith('/messages')) {
            document.getElementById('nav-messages').classList.add('active');
        } else if (path.endsWith('/profile')) {
            document.getElementById('nav-profile').classList.add('active');
        }
    </script>
    <button class="btn post-btn" id="createNoteBtn"><span>Create a Slum note</span></button>
</aside>
