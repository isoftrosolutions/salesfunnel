<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();

// Fetch real performers from DB
$query = "SELECT u.id, u.name, u.role, 
          COALESCE(SUM(p.value), 0) as revenue, 
          COUNT(p.id) as deals,
          (COUNT(p.id) * 100.0 / NULLIF((SELECT COUNT(*) FROM leads l2 WHERE l2.assigned_to = u.id), 0)) as win_rate
          FROM users u
          LEFT JOIN projects p ON u.id = p.closed_by
          GROUP BY u.id
          ORDER BY revenue DESC";
$performers = $db->query($query)->fetchAll();

// If no data exists, provide empty state or placeholder logic
if (empty($performers)) {
    // Basic fallback for first-time run
    $performers = []; 
}

$page_title = "The Elite Board | isoftro";
include 'includes/header.php';
?>

<main style="padding-top: 2rem;">
    <header style="margin-bottom: 4rem;">
        <div class="font-label" style="color: var(--primary); margin-bottom: 1rem;">PERFORMANCE HUD</div>
        <h1 class="hud-title" style="font-size: 3rem;">The Elite<br><span style="color: var(--primary);">Board.</span></h1>
        <p style="color: var(--text-variant); max-width: 450px; font-size: 0.9rem; margin-top: 1.5rem;">
            Closing the gap between ambition and results. Tracking live revenue and high-value deal velocity.
        </p>
    </header>

    <!-- Top Performer Hero Card -->
    <?php if (!empty($performers)): 
        $leader = $performers[0]; ?>
    <div class="bento-card" style="padding: 3rem; background: var(--surface-container-low); border-left: 4px solid var(--primary); margin-bottom: 3rem; position: relative;">
        <div style="position: absolute; top: 1.5rem; right: 1.5rem;">
            <span class="font-label" style="background: var(--secondary); color: var(--on-secondary); padding: 0.5rem 1rem; border-radius: 2rem; display: flex; align-items: center; gap: 0.5rem;">
                <span class="material-symbols-outlined" style="font-size: 1rem;">star</span> TOP ALPHA
            </span>
        </div>

        <div style="display: flex; gap: 2rem; align-items: center; margin-bottom: 3rem;">
            <img src="https://i.pravatar.cc/150?u=<?= $leader['id'] ?>" style="width: 6rem; height: 6rem; border-radius: 1rem; object-fit: cover;">
            <div>
                <h2 class="font-headline" style="font-size: 2rem; color: var(--text-high);"><?= htmlspecialchars($leader['name']) ?></h2>
                <div class="font-label" style="color: var(--text-variant);"><?= strtoupper($leader['role']) ?></div>
            </div>
            <div style="margin-left: auto; text-align: right;">
                <div class="font-headline" style="font-size: 3rem; color: var(--primary);">Rs. <?= number_format($leader['revenue']) ?></div>
                <div style="color: var(--secondary); font-size: 0.75rem; font-weight: 700; display: flex; align-items: center; justify-content: flex-end;">
                    <span class="material-symbols-outlined" style="font-size: 1rem;">trending_up</span> LIVE TELEMETRY
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 2rem; border-top: 1px solid var(--surface-container-highest); padding-top: 2rem;">
            <div>
                <div class="font-label" style="font-size: 0.6rem; margin-bottom: 0.5rem;">DEALS CLOSED</div>
                <div class="font-headline" style="font-size: 1.75rem; color: var(--text-high);"><?= $leader['deals'] ?></div>
            </div>
            <div>
                <div class="font-label" style="font-size: 0.6rem; margin-bottom: 0.5rem;">WIN RATE</div>
                <div class="font-headline" style="font-size: 1.75rem; color: var(--text-high);"><?= round($leader['win_rate'] ?? 0) ?>%</div>
            </div>
            <div>
                <div class="font-label" style="font-size: 0.6rem; margin-bottom: 0.5rem;">LEAD RANK</div>
                <div class="font-headline" style="font-size: 1.75rem; color: var(--primary);">#1</div>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="bento-card" style="padding: 3rem; text-align: center; color: var(--text-variant);">
        NO PERFORMANCE DATA RECORDED YET.
    </div>
    <?php endif; ?>

    <!-- Switcher -->
    <div style="display: flex; gap: 1rem; margin-bottom: 2.5rem;">
        <button class="btn btn-primary" style="background: var(--primary); color: var(--on-primary-fixed); border-radius: 0.5rem; padding: 0.6rem 1.5rem;">Revenue</button>
        <button class="btn btn-secondary" style="background: var(--surface-container-high); border-radius: 0.5rem; padding: 0.6rem 1.5rem;">Deals</button>
        <button class="btn btn-secondary" style="background: var(--surface-container-high); border-radius: 0.5rem; padding: 0.6rem 1.5rem;">Quota %</button>
    </div>

    <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 6rem;">
        <?php foreach (array_slice($performers, 1) as $idx => $performer): ?>
        <div class="bento-card" style="display: flex; align-items: center; gap: 2rem; padding: 1.25rem 2rem;">
            <div class="font-headline" style="font-size: 1.5rem; color: var(--surface-container-highest); font-weight: 900;">0<?= $idx + 2 ?></div>
            <div style="width: 3.5rem; height: 3.5rem; background: var(--surface-container-highest); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 900; color: var(--primary);">
                <?= $idx + 2 ?>
            </div>
            <div>
                <div style="font-weight: 700; color: var(--text-high);"><?= htmlspecialchars($performer['name']) ?></div>
                <div style="font-size: 0.75rem; color: var(--text-variant);"><?= $performer['deals'] ?> DEALS • Rs. <?= number_format($performer['revenue']) ?></div>
            </div>
            <div style="margin-left: auto; width: 120px;">
                <?php 
                $target_percent = $leader['revenue'] > 0 ? ($performer['revenue'] / $leader['revenue']) * 100 : 0;
                ?>
                <div style="width: 100%; height: 4px; background: var(--surface-container-highest); border-radius: 10px; overflow: hidden; margin-bottom: 0.5rem;">
                    <div style="width: <?= $target_percent ?>%; height: 100%; background: var(--primary);"></div>
                </div>
                <div class="font-label" style="font-size: 0.5rem; text-align: right;"><?= round($target_percent) ?>% OF LEAD</div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Next Tier Promo -->
    <div style="background: var(--surface-container-low); padding: 3rem; border-radius: 1.25rem; text-align: center; margin-bottom: 6rem;">
        <h3 class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-bottom: 1rem;">Next Tier: Platinum</h3>
        <p style="color: var(--text-variant); font-size: 0.9rem; margin-bottom: 2.5rem; max-width: 400px; margin-left: auto; margin-right: auto;">
            You're $8K away from the next reward tier and a spot in the Top 3. Close one more deal to trigger the bonus.
        </p>
        <button class="btn btn-primary" style="background: var(--primary); padding: 1rem 3rem; gap: 1rem;">
            <span class="material-symbols-outlined">rocket_launch</span> BOOST PIPELINE
        </button>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
