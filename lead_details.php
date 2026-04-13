<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$lead_id = $_GET['id'] ?? 0;

// Fetch Lead Details
$stmt = $db->prepare("SELECT l.*, u.name as added_by_name FROM leads l LEFT JOIN users u ON l.added_by = u.id WHERE l.id = ?");
$stmt->execute([$lead_id]);
$lead = $stmt->fetch();

if (!$lead) {
    header('Location: leads.php');
    exit;
}

// Fetch Activities
$activities = $db->prepare("SELECT * FROM activities WHERE lead_id = ? ORDER BY created_at DESC");
$activities->execute([$lead_id]);
$activity_list = $activities->fetchAll();

$page_title = $lead['name'] . " | isoftro";
include 'includes/header.php';
?>

<main style="padding-top: 2rem; margin-bottom: 6rem;">
    <header style="margin-bottom: 3rem;">
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
            <a href="leads.php" style="color: var(--text-high); text-decoration: none;">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <div class="font-label" style="color: var(--text-variant);">LEAD DETAILS</div>
        </div>
        
        <h1 class="hud-title" style="font-size: 3.5rem; margin-bottom: 1.5rem;"><?= htmlspecialchars($lead['name']) ?></h1>
        
        <div style="display: flex; gap: 0.75rem;">
            <span class="font-label" style="background: rgba(92, 224, 101, 0.1); color: var(--secondary); padding: 0.25rem 0.75rem; border-radius: 2rem;">HIGH INTENT</span>
            <div class="font-label" style="color: var(--text-variant); padding: 0.25rem 0;">Pipeline: Enterprise</div>
        </div>
    </header>

    <!-- Info Card -->
    <div class="bento-card" style="display: flex; flex-direction: column; gap: 1.5rem; margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            <span class="material-symbols-outlined" style="color: var(--primary);">mail</span>
            <div style="color: var(--text-high);"><?= htmlspecialchars($lead['email'] ?: 'No email recorded') ?></div>
        </div>
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            <span class="material-symbols-outlined" style="color: var(--primary);">call</span>
            <div style="color: var(--text-high);"><?= htmlspecialchars($lead['phone']) ?></div>
        </div>
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            <span class="material-symbols-outlined" style="color: var(--primary);">location_on</span>
            <div style="color: var(--text-high);"><?= htmlspecialchars($lead['location']) ?></div>
        </div>
    </div>

    <!-- Problem Note -->
    <div class="bento-card card-accent-border" style="margin-bottom: 4rem;">
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
            <span class="material-symbols-outlined" style="color: var(--primary-fixed);">description</span>
            <div class="font-headline" style="font-weight: 700; color: var(--text-high);">Problem Note</div>
        </div>
        <p style="color: var(--text-variant); font-style: italic; line-height: 1.8; font-size: 1.1rem;">
            "<?= htmlspecialchars($lead['problem_note']) ?>"
        </p>
    </div>

    <!-- Timeline -->
    <section>
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 3rem;">
            <span class="material-symbols-outlined" style="font-size: 2rem;">history</span>
            <h2 class="font-headline" style="font-size: 2rem; color: var(--text-high);">Activity Timeline</h2>
        </div>

        <div style="position: relative; padding-left: 2rem;">
            <div style="position: absolute; left: 0.5rem; top: 0; bottom: 0; width: 1px; background: var(--surface-container-highest);"></div>
            
            <?php foreach ($activity_list as $activity): ?>
            <div style="position: relative; margin-bottom: 3rem;">
                <!-- Dot -->
                <div style="position: absolute; left: -1.8rem; top: 0; width: 0.6rem; height: 0.6rem; border-radius: 50%; background: var(--primary); box-shadow: 0 0 10px var(--primary);"></div>
                
                <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 0.5rem;">
                    <div class="font-headline" style="font-weight: 700; color: var(--text-high); font-size: 1.1rem;"><?= htmlspecialchars($activity['activity_type']) ?></div>
                    <div style="font-size: 0.7rem; color: var(--text-variant);"><?= date('jS M, H:i', strtotime($activity['created_at'])) ?></div>
                </div>
                <div style="color: var(--text-variant); font-size: 0.9rem; line-height: 1.6;">
                    <?= htmlspecialchars($activity['note']) ?>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (empty($activity_list)): ?>
                <div style="color: var(--text-variant); font-style: italic; padding: 2rem; background: var(--surface-container-low); border-radius: 1rem; text-align: center;">
                    No activities recorded yet.
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Fixed Actions (Simulated) -->
    <div style="margin-top: 4rem; display: flex; flex-direction: column; gap: 1rem;">
        <button class="btn btn-secondary" style="width: 100%; justify-content: center; padding: 1.25rem;">
            <span class="material-symbols-outlined">person_add</span> ASSIGN
        </button>
        <button class="btn btn-secondary" style="width: 100%; justify-content: center; padding: 1.25rem;">
            <span class="material-symbols-outlined">verified</span> APPROVE
        </button>
        <button class="btn btn-primary" style="width: 100%; justify-content: center; background: var(--primary-fixed); color: var(--on-primary-fixed); padding: 1.5rem;">
            <span class="material-symbols-outlined">payments</span> CLOSE DEAL
        </button>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
