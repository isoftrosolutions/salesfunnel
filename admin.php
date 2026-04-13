<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

$db = getDB();

// Handle Approvals
if (isset($_GET['approve_id'])) {
    $db->prepare("UPDATE leads SET status = 'approved' WHERE id = ?")->execute([$_GET['approve_id']]);
    header('Location: admin.php?tab=approvals');
    exit;
}

// Handle Assignments
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_lead_id'])) {
    $db->prepare("UPDATE leads SET assigned_to = ?, assigned_at = NOW(), status = 'contacted' WHERE id = ?")
       ->execute([$_POST['member_id'], $_POST['assign_lead_id']]);
    header('Location: admin.php?tab=assignments');
    exit;
}

$tab = $_GET['tab'] ?? 'approvals';

// Data Fetching
$pending_leads = $db->query("SELECT l.*, u.name as added_by_name FROM leads l LEFT JOIN users u ON l.added_by = u.id WHERE l.status = 'pending'")->fetchAll();
$unassigned_leads = $db->query("SELECT * FROM leads WHERE status = 'approved' AND assigned_to IS NULL")->fetchAll();
$members = $db->query("SELECT * FROM users WHERE role = 'member'")->fetchAll();

$page_title = "Admin Protocol | isoftro";
include 'includes/header.php';
?>

<main style="padding-top: 2rem;">
    <header style="margin-bottom: 3rem;">
        <div class="font-label" style="color: var(--primary); margin-bottom: 1rem;">SECURITY PROTOCOL</div>
        <h1 class="hud-title" style="font-size: 3rem;">System<br><span style="color: var(--primary);">Governance.</span></h1>
    </header>

    <!-- Tabs Navigation -->
    <div style="display: flex; gap: 2rem; border-bottom: 1px solid var(--surface-container-highest); margin-bottom: 3rem; padding-bottom: 1rem;">
        <a href="?tab=approvals" class="font-headline" style="text-decoration: none; font-size: 0.9rem; color: <?= $tab == 'approvals' ? 'var(--primary)' : 'var(--text-variant)' ?>; border-bottom: 2px solid <?= $tab == 'approvals' ? 'var(--primary)' : 'transparent' ?>; padding-bottom: 1rem;">LEAD APPROVALS</a>
        <a href="?tab=assignments" class="font-headline" style="text-decoration: none; font-size: 0.9rem; color: <?= $tab == 'assignments' ? 'var(--primary)' : 'var(--text-variant)' ?>; border-bottom: 2px solid <?= $tab == 'assignments' ? 'var(--primary)' : 'transparent' ?>; padding-bottom: 1rem;">DEPLOYMENT (ASSIGN)</a>
        <a href="?tab=team" class="font-headline" style="text-decoration: none; font-size: 0.9rem; color: <?= $tab == 'team' ? 'var(--primary)' : 'var(--text-variant)' ?>; border-bottom: 2px solid <?= $tab == 'team' ? 'var(--primary)' : 'transparent' ?>; padding-bottom: 1rem;">OPERATOR LIST</a>
    </div>

    <?php if ($tab == 'approvals'): ?>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php if (empty($pending_leads)): ?>
                <div class="bento-card" style="text-align: center; color: var(--text-variant);">NO PENDING ACTIVATIONS FOUND.</div>
            <?php endif; ?>
            
            <?php foreach ($pending_leads as $lead): ?>
            <div class="bento-card" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-weight: 700; color: var(--text-high); font-size: 1.25rem;"><?= htmlspecialchars($lead['name']) ?></div>
                    <div class="font-label" style="color: var(--text-variant); margin-top: 0.25rem;">SOURCE: <?= htmlspecialchars($lead['added_by_name']) ?></div>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <button class="btn btn-secondary" style="background: var(--surface-container-highest);">REVIEW</button>
                    <a href="?approve_id=<?= $lead['id'] ?>" class="btn btn-primary" style="background: var(--secondary); color: var(--on-secondary); text-decoration: none;">APPROVE</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php elseif ($tab == 'assignments'): ?>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php foreach ($unassigned_leads as $lead): ?>
            <div class="bento-card" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-weight: 700; color: var(--text-high); font-size: 1.1rem;"><?= htmlspecialchars($lead['name']) ?></div>
                    <div style="font-size: 0.75rem; color: var(--text-variant);"><?= htmlspecialchars($lead['business_type']) ?></div>
                </div>
                <form method="POST" style="display: flex; gap: 1rem; align-items: center;">
                    <input type="hidden" name="assign_lead_id" value="<?= $lead['id'] ?>">
                    <select name="member_id" class="form-input" style="padding: 0.5rem; width: 200px; border-bottom: 1px solid var(--primary);">
                        <?php foreach ($members as $member): ?>
                        <option value="<?= $member['id'] ?>"><?= htmlspecialchars($member['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary" style="padding: 0.6rem 1rem;">DEPLOY</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    <?php elseif ($tab == 'team'): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
            <?php foreach ($members as $member): ?>
            <div class="bento-card" style="display: flex; align-items: center; gap: 1.5rem;">
                <img src="https://i.pravatar.cc/100?u=<?= $member['id'] ?>" style="width: 3.5rem; height: 3.5rem; border-radius: 50%;">
                <div>
                    <div style="font-weight: 700; color: var(--text-high);"><?= htmlspecialchars($member['name']) ?></div>
                    <div class="font-label" style="font-size: 0.6rem; color: var(--text-variant);"><?= strtoupper($member['role']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
