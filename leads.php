<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$user_id = $_SESSION['user_id'];
$role = $_SESSION['user_role'];

// Fetch Leads logic
$leads = $db->query("SELECT * FROM leads ORDER BY created_at DESC")->fetchAll();

$page_title = "Leads | isoftro";
include 'includes/header.php';
?>

<main style="padding-top: 2rem;">
    <header style="margin-bottom: 3rem;">
        <div class="font-label" style="color: var(--primary); margin-bottom: 1rem;">PIPELINE HEALTH: 84% EFFICIENCY</div>
        <h1 class="hud-title" style="font-size: 3.5rem;">Leads</h1>
    </header>

    <div style="background: var(--surface-container-low); padding: 2rem; border-radius: 1.25rem; margin-bottom: 3rem;">
        <div style="display: flex; align-items: center; gap: 1rem; background: var(--surface-container); padding: 1rem; border-radius: 0.75rem;">
            <span class="material-symbols-outlined" style="color: var(--surface-container-highest);">search</span>
            <input type="text" placeholder="Search by name, company, or owner" style="background: none; border: none; color: var(--text-high); width: 100%; outline: none; font-family: 'Inter';">
        </div>
        <button class="btn btn-secondary" style="width: 100%; margin-top: 1rem; justify-content: center;">
            <span class="material-symbols-outlined">filter_list</span> FILTERS
        </button>
    </div>

    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <?php foreach ($leads as $lead): ?>
        <div class="bento-card" style="background: var(--surface-container-low); border-left: 3px solid <?= $lead['status'] == 'closed' ? 'var(--secondary)' : 'var(--primary)' ?>;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem;">
                <div>
                    <h2 class="font-headline" style="font-size: 1.5rem; color: var(--text-high);"><?= htmlspecialchars($lead['name']) ?></h2>
                    <div style="color: var(--text-variant); font-size: 0.9rem;"><?= htmlspecialchars($lead['business_type']) ?></div>
                </div>
                <span class="font-label" style="background: <?= $lead['status'] == 'closed' ? 'rgba(92, 224, 101, 0.1)' : 'rgba(205, 205, 0, 0.1)' ?>; color: <?= $lead['status'] == 'closed' ? 'var(--secondary)' : 'var(--primary)' ?>; padding: 0.25rem 0.75rem; border-radius: 1rem;">
                    <?= strtoupper($lead['status']) ?>
                </span>
            </div>

            <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 2rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem; font-size: 0.8rem; color: var(--text-variant);">
                    <span class="material-symbols-outlined" style="font-size: 1.2rem;">person</span> Assigned: Alex Rivera
                </div>
                <div style="display: flex; align-items: center; gap: 0.75rem; font-size: 0.8rem; color: var(--text-variant);">
                    <span class="material-symbols-outlined" style="font-size: 1.2rem;">schedule</span> Created: <?= date('jS M', strtotime($lead['created_at'])) ?>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <button class="btn btn-secondary" style="justify-content: center;">VIEW</button>
                <button class="btn btn-primary" style="justify-content: center; background: var(--primary);">CONTACT</button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
