<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();

$page_title = "Commander Pulse | isoftro";
include 'includes/header.php';
?>

<main style="padding-top: 2rem; margin-bottom: 6rem;">
    <header style="margin-bottom: 3.5rem;">
        <div class="font-label" style="color: var(--primary); margin-bottom: 1rem;">PERSONAL PERFORMANCE HUB</div>
        <h1 class="hud-title" style="font-size: 3.5rem; line-height: 1;">Commander<br><span style="color: var(--primary);">Pulse.</span></h1>
    </header>

    <!-- Global Standing -->
    <div class="bento-card card-accent-border" style="margin-bottom: 2rem; padding: 2.5rem;">
        <div class="font-label" style="color: var(--text-variant); margin-bottom: 1.5rem;">GLOBAL STANDING</div>
        <div class="font-headline" style="font-size: 3rem; color: var(--text-high); line-height: 1;">#04<span style="font-size: 1.25rem; color: var(--text-variant);">/150</span></div>
        <div style="color: var(--secondary); font-size: 0.75rem; font-weight: 700; margin-top: 1rem; display: flex; align-items: center; gap: 0.5rem;">
            <span class="material-symbols-outlined" style="font-size: 1.2rem;">trending_up</span> +2 RANKS THIS WEEK
        </div>
    </div>

    <!-- Total Earnings -->
    <div class="bento-card" style="margin-bottom: 2rem; padding: 2.5rem; position: relative; overflow: hidden;">
        <div style="position: absolute; right: -1rem; top: -1rem; width: 6rem; height: 6rem; background: var(--primary); opacity: 0.1; border-radius: 50%;"></div>
        <span class="material-symbols-outlined" style="color: var(--primary); font-size: 2.5rem; margin-bottom: 2rem;">wallet</span>
        <div class="font-label" style="color: var(--text-variant); margin-bottom: 1rem;">TOTAL EARNINGS</div>
        <div class="font-headline" style="font-size: 3rem; color: var(--text-high);">Rs. 142,850</div>
        <div style="color: var(--secondary); font-size: 0.75rem; font-weight: 700; margin-top: 1rem;">↑ 14.2% INCREASE VS LAST MONTH</div>
    </div>

    <!-- Deals Closed -->
    <div class="bento-card" style="margin-bottom: 2rem; padding: 2.5rem;">
        <span class="material-symbols-outlined" style="color: var(--secondary); font-size: 2.5rem; margin-bottom: 2rem;">handshake</span>
        <div class="font-label" style="color: var(--text-variant); margin-bottom: 1rem;">DEALS CLOSED</div>
        <div class="font-headline" style="font-size: 3rem; color: var(--text-high); line-height: 1;">42<span style="font-size: 1.25rem; color: var(--text-variant);">/50 Goal</span></div>
        
        <div style="margin-top: 2rem;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;" class="font-label">
                <span style="font-size: 0.5rem;">PIPELINE VELOCITY</span>
                <span style="font-size: 0.5rem;">HIGH</span>
            </div>
            <div style="width: 100%; height: 4px; background: var(--surface-container-highest); border-radius: 10px; overflow: hidden;">
                <div style="width: 84%; height: 100%; background: var(--secondary);"></div>
            </div>
        </div>
    </div>

    <!-- Activity Pulse Heatmap -->
    <div class="bento-card" style="padding: 2.5rem; margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 3rem;">
            <div>
                <h3 class="font-headline" style="font-size: 1.5rem; color: var(--text-high);">Activity Pulse</h3>
                <div class="font-label" style="font-size: 0.5rem; color: var(--text-variant);">ENGAGEMENT HEATMAP ACROSS 30 DAYS</div>
            </div>
            <div style="display: flex; gap: 0.25rem;">
                <div style="width: 8px; height: 8px; background: var(--surface-container-highest); border-radius: 2px;"></div>
                <div style="width: 8px; height: 8px; background: var(--surface-container-high); border-radius: 2px;"></div>
                <div style="width: 8px; height: 8px; background: var(--primary); border-radius: 2px;"></div>
                <div style="width: 8px; height: 8px; background: var(--primary-fixed); border-radius: 2px;"></div>
            </div>
        </div>
        
        <!-- Grid of heatmap blocks -->
        <div style="display: grid; grid-template-columns: repeat(15, 1fr); gap: 4px;">
            <?php for($i=0; $i<60; $i++): 
                $opacity = [0.1, 0.3, 0.6, 1.0][rand(0,3)];
            ?>
                <div style="aspect-ratio: 1; background: var(--primary); opacity: <?= $opacity ?>; border-radius: 2px;"></div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Achievement Badge -->
    <div class="bento-card" style="text-align: center; padding: 4rem 2rem; background: radial-gradient(circle at center, rgba(205, 205, 0, 0.05), transparent);">
        <div style="width: 5rem; height: 5rem; background: var(--surface-container-highest); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; border: 1px solid var(--primary);">
            <span class="material-symbols-outlined" style="color: var(--primary); font-size: 2.5rem;">military_tech</span>
        </div>
        <h3 class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-bottom: 0.5rem;">Elite Closer</h3>
        <div class="font-label" style="font-size: 0.6rem; color: var(--text-variant); margin-bottom: 2rem;">UNLOCKED OCT 2023</div>
        <p style="color: var(--text-variant); font-size: 0.9rem; line-height: 1.5; max-width: 250px; margin: 0 auto;">Top 1% of agents in closing velocity for 3 consecutive months.</p>
    </div>
</main>

<div style="position: fixed; bottom: 7rem; left: 1rem; right: 1rem; background: rgba(30, 30, 31, 0.95); backdrop-filter: blur(20px); padding: 1rem 1.5rem; border-radius: 1rem; display: flex; align-items: center; justify-content: space-between; border: 1px solid rgba(255, 255, 255, 0.05); z-index: 90;">
    <div style="display: flex; align-items: center; gap: 1rem;">
        <span class="material-symbols-outlined" style="color: var(--primary); font-size: 2rem;">rocket_launch</span>
        <div>
            <div style="font-weight: 700; color: var(--text-high); font-size: 0.9rem;">Momentum Bonus</div>
            <div class="font-label" style="font-size: 0.5rem; color: var(--secondary);">ACTIVE X1.5 MULTIPLIER</div>
        </div>
    </div>
    <button style="width: 3rem; height: 3rem; border-radius: 50%; background: var(--primary); color: var(--on-primary); border: none; display: flex; align-items: center; justify-content: center;">
        <span class="material-symbols-outlined">add</span>
    </button>
</div>

<?php include 'includes/footer.php'; ?>
