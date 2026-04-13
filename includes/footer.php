    </div> <!-- Close app-container -->

    <nav class="bottom-nav">
        <a href="dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? '1' : '0' ?>;">home</span>
            <label>HOME</label>
        </a>
        <a href="leads.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'leads.php' ? 'active' : '' ?>">
            <span class="material-symbols-outlined">filter_list</span>
            <label>LEADS</label>
        </a>
        <div class="nav-link" id="quick-action-trigger" style="transform: translateY(-10px); cursor: pointer;">
            <span class="material-symbols-outlined" style="font-size: 3rem; color: var(--primary);">add_circle</span>
        </div>
        <a href="ranks.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'ranks.php' ? 'active' : '' ?>">
            <span class="material-symbols-outlined">leaderboard</span>
            <label>RANKS</label>
        </a>
        <a href="admin.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'admin.php' ? 'active' : '' ?>">
            <span class="material-symbols-outlined">group</span>
            <label>ADMIN</label>
        </a>
    </nav>

    <!-- Quick Action Modal -->
    <div id="quick-action-modal" style="display: none; position: fixed; inset: 0; background: var(--glass-bg); backdrop-filter: blur(32px); -webkit-backdrop-filter: blur(32px); z-index: 1000; align-items: center; justify-content: center; padding: 2rem;">
        <div style="width: 100%; max-width: 400px; text-align: center;">
            <h2 class="font-headline" style="color: var(--text-high); font-size: 2.5rem; margin-bottom: 3rem;">Quick Actions</h2>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <a href="leads.php" class="bento-card" style="display: flex; align-items: center; gap: 1.5rem; text-decoration: none; padding: 1.5rem; text-align: left;">
                    <span class="material-symbols-outlined" style="color: var(--primary); font-size: 2rem;">person_add</span>
                    <div>
                        <div style="color: var(--text-high); font-weight: 700;">New Lead</div>
                        <div style="font-size: 0.75rem; color: var(--text-variant);">Pipeline Entry</div>
                    </div>
                </a>
                <a href="admin.php" class="bento-card" style="display: flex; align-items: center; gap: 1.5rem; text-decoration: none; padding: 1.5rem; text-align: left;">
                    <span class="material-symbols-outlined" style="color: var(--secondary); font-size: 2rem;">group_add</span>
                    <div>
                        <div style="color: var(--text-high); font-weight: 700;">Add Member</div>
                        <div style="font-size: 0.75rem; color: var(--text-variant);">Team Onboarding</div>
                    </div>
                </a>
                <a href="tasks.php" class="bento-card" style="display: flex; align-items: center; gap: 1.5rem; text-decoration: none; padding: 1.5rem; text-align: left;">
                    <span class="material-symbols-outlined" style="color: #ffb4ab; font-size: 2rem;">assignment</span>
                    <div>
                        <div style="color: var(--text-high); font-weight: 700;">Create Task</div>
                        <div style="font-size: 0.75rem; color: var(--text-variant);">Follow-up Agenda</div>
                    </div>
                </a>
            </div>

            <button onclick="toggleModal()" class="btn btn-secondary" style="width: 100%; margin-top: 3rem; justify-content: center; padding: 1.25rem; font-family: 'Space Grotesk';">CLOSE</button>
        </div>
    </div>

    <script>
        function toggleModal() {
            const modal = document.getElementById('quick-action-modal');
            modal.style.display = (modal.style.display === 'none' || modal.style.display === '') ? 'flex' : 'none';
        }
        document.getElementById('quick-action-trigger').addEventListener('click', toggleModal);
    </script>
</body>
</html>
