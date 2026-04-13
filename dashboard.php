<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$role = $_SESSION['user_role'] ?? 'member';
$user_id = $_SESSION['user_id'];

// Data Fetching
$stats = $db->query("SELECT 
    (SELECT SUM(value) FROM projects) as total_revenue,
    (SELECT COUNT(*) FROM leads) as total_leads,
    (SELECT COUNT(*) FROM leads WHERE status='closed') as closed_leads
")->fetch();

$total_revenue = $stats['total_revenue'] ?? 0;
$total_leads = $stats['total_leads'] ?? 0;
$closed_leads = $stats['closed_leads'] ?? 0;
$conv_rate = $total_leads > 0 ? round(($closed_leads / $total_leads) * 100, 1) : 0;

$recent_leads = $db->query("SELECT l.*, u.name as added_by_name FROM leads l LEFT JOIN users u ON l.added_by = u.id ORDER BY l.created_at DESC LIMIT 3")->fetchAll();

$page_title = "Performance HUD | isoftro";
include 'includes/header.php';
?>

<main style="padding-top: 2rem;">
    <section>
        <header style="margin-bottom: 3rem;">
            <h1 class="hud-title">Performance<br>HUD</h1>
            <p style="color: var(--text-variant); max-width: 400px; font-size: 0.9rem;">
                Live telemetry of your agency's sales velocity and conversion metrics.
            </p>
        </header>

        <div class="bento-grid">
            <!-- Total Revenue -->
            <div class="bento-card" style="grid-column: span 2;">
                <div class="font-label" style="color: var(--text-variant);">Total Gross Revenue</div>
                <div style="display: flex; align-items: baseline; gap: 1rem;">
                    <div class="stat-value" style="color: var(--primary-fixed); font-size: 3.5rem;">Rs. <?= number_format($total_revenue) ?></div>
                    <div style="color: var(--secondary); font-weight: 700; font-size: 0.9rem; display: flex; align-items: center;">
                        <span class="material-symbols-outlined" style="font-size: 1.2rem;">trending_up</span> +12%
                    </div>
                </div>
                <div style="position: absolute; right: -2rem; bottom: -2rem; opacity: 0.05;">
                    <span class="material-symbols-outlined" style="font-size: 10rem;">payments</span>
                </div>
            </div>

            <!-- Total Leads -->
            <div class="bento-card">
                <div class="font-label" style="color: var(--text-variant);">Total Leads</div>
                <div class="stat-value"><?= number_format($total_leads) ?></div>
            </div>

            <!-- Conversion Rate -->
            <div class="bento-card" style="border-bottom: 2px solid var(--primary-fixed);">
                <div class="font-label" style="color: var(--text-variant);">Conversion Rate</div>
                <div class="stat-value"><?= $conv_rate ?>%</div>
            </div>
        </div>
    </section>

    <!-- Recent Leads -->
    <section style="margin-top: 4rem;">
        <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 2rem;">
            <h2 class="font-headline" style="font-size: 1.5rem; color: var(--text-high);">Recent Leads</h2>
            <a href="leads.php" class="font-label" style="color: var(--primary); text-decoration: none;">View Pipeline</a>
        </div>

        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php foreach ($recent_leads as $lead): ?>
            <div class="bento-card" style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 2rem; background: var(--surface-container-low); border-left: 2px solid <?= $lead['status'] == 'closed' ? 'var(--secondary)' : 'var(--primary)' ?>;">
                <div style="display: flex; align-items: center; gap: 1.5rem;">
                    <div style="width: 3rem; height: 3rem; border-radius: 50%; background: var(--surface-container-highest); display: flex; align-items: center; justify-content: center; font-weight: 900; color: var(--primary);">
                        <?= strtoupper(substr($lead['name'], 0, 1)) ?>
                    </div>
                    <div>
                        <div style="font-weight: 700; color: var(--text-high);"><?= htmlspecialchars($lead['name']) ?></div>
                        <div style="font-size: 0.75rem; color: var(--text-variant);"><?= htmlspecialchars($lead['business_type']) ?></div>
                    </div>
                </div>
                <div style="text-align: right;">
                    <div class="font-headline" style="font-weight: 700; color: var(--text-high);">Rs. <?= number_format(rand(50000, 200000)) ?></div>
                    <div class="font-label" style="font-size: 0.6rem; color: var(--text-variant);"><?= date('M d', strtotime($lead['created_at'])) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Top Performers HUD -->
    <section style="margin-top: 4rem; margin-bottom: 4rem;">
        <div style="background: var(--surface-container-low); padding: 2rem; border-radius: 1.25rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2 class="font-headline" style="font-size: 1.5rem; color: var(--text-high);">Top Performers</h2>
                <div style="display: flex; gap: 0.5rem;">
                    <span class="font-label" style="background: var(--surface-container-highest); padding: 0.25rem 0.75rem; border-radius: 1rem; color: var(--primary);">WEEKLY</span>
                    <span class="font-label" style="padding: 0.25rem 0.75rem; color: var(--text-variant);">MONTHLY</span>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                <!-- Performer Item -->
                <div style="display: flex; align-items: center; gap: 1rem; padding: 1.5rem; background: var(--surface-container); border-radius: 1rem;">
                    <div style="position: relative;">
                        <img src="https://i.pravatar.cc/100?u=1" style="width: 3.5rem; height: 3.5rem; border-radius: 0.5rem; filter: grayscale(1);">
                        <div style="position: absolute; top: -0.5rem; right: -0.5rem; width: 1.5rem; height: 1.5rem; background: var(--secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.6rem; font-weight: 900; color: var(--on-secondary);">1</div>
                    </div>
                    <div>
                        <div style="font-weight: 700; color: var(--text-high);">Marcus Reed</div>
                        <div style="font-size: 0.7rem; color: var(--text-variant); margin-bottom: 0.5rem;">128 Deals Closed</div>
                        <div style="width: 100px; height: 3px; background: var(--surface-container-lowest); border-radius: 10px; overflow: hidden;">
                            <div style="width: 92%; height: 100%; background: var(--secondary);"></div>
                        </div>
                    </div>
                </div>
                <!-- ... other performers ... -->
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
