<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();

$page_title = "Kinetic Pulse | isoftro";
include 'includes/header.php';
?>

<main style="padding-top: 2rem; margin-bottom: 6rem;">
    <header style="margin-bottom: 4rem;">
        <div class="font-label" style="color: var(--primary); margin-bottom: 1rem;">TARGET DASHBOARD</div>
        <h1 class="hud-title" style="font-size: 3.5rem;">Kinetic <span style="color: var(--primary);">Pulse.</span></h1>
        <p style="color: var(--text-variant); margin-top: 1.5rem; font-size: 0.9rem; max-width: 450px;">
            Track your momentum, hit your milestones, and outpace the market. Energy is your primary metric.
        </p>

        <button class="btn btn-primary" style="margin-top: 2.5rem; background: var(--primary-fixed); color: var(--on-primary-fixed); padding: 1rem 2.5rem;">
            RECALIBRATE GOALS
        </button>
    </header>

    <!-- Daily Target Circle -->
    <div class="bento-card" style="text-align: center; padding: 4rem 2rem; margin-bottom: 2.5rem;">
        <div style="position: relative; width: 200px; height: 200px; margin: 0 auto 3rem;">
            <svg viewBox="0 0 36 36" style="width: 100%; height: 100%; transform: rotate(-90deg);">
                <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="var(--surface-container-highest)" stroke-width="3" />
                <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="var(--primary)" stroke-width="3" stroke-dasharray="75, 100" stroke-linecap="round" />
            </svg>
            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                <div class="font-headline" style="font-size: 3rem; color: var(--text-high); line-height: 1;">15<span style="font-size: 1.25rem; color: var(--text-variant);">/20</span></div>
                <div class="font-label" style="font-size: 0.6rem; color: var(--text-variant); margin-top: 0.5rem;">LEADS</div>
            </div>
        </div>

        <h3 class="font-headline" style="font-size: 1.75rem; color: var(--text-high); margin-bottom: 0.5rem;">Daily Target</h3>
        <div style="color: var(--secondary); font-weight: 700; font-size: 0.9rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
            <span class="material-symbols-outlined" style="font-size: 1.2rem;">trending_up</span> 75% COMPLETE
        </div>
    </div>

    <!-- Weekly Close -->
    <div class="bento-card" style="padding: 3rem; margin-bottom: 2.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4rem;">
            <div>
                <h3 class="font-headline" style="font-size: 2.5rem; color: var(--text-high); line-height: 1.1; margin-bottom: 1rem;">Weekly<br>Close Goal</h3>
                <div class="font-label" style="color: var(--text-variant);">SALES VOLUME TARGET</div>
            </div>
            <div style="text-align: right;">
                <div class="font-headline" style="font-size: 2.5rem; color: var(--text-high);">Rs. 124.5k</div>
                <div class="font-label" style="color: var(--text-variant);">GOAL: Rs. 150K</div>
            </div>
        </div>

        <div style="position: relative; height: 50px; background: var(--surface-container-highest); border-radius: 12px; overflow: hidden; margin-bottom: 1.5rem;">
            <div style="width: 83%; height: 100%; background: linear-gradient(90deg, #cdcd00, #5ce065); display: flex; align-items: center; justify-content: flex-end; padding-right: 1.5rem;">
                <span class="font-label" style="color: var(--on-secondary); font-size: 0.6rem;">83% REACHED</span>
            </div>
        </div>
        <div style="display: flex; justify-content: space-between;" class="font-label">
            <span style="color: var(--text-variant);">CURRENT VELOCITY: <span style="color: var(--text-high);">HIGH</span></span>
            <span style="color: var(--text-variant);">4 DAYS REMAINING</span>
        </div>
    </div>

    <!-- Monthly Revenue Milestone -->
    <div class="bento-card" style="padding: 3rem; background: linear-gradient(135deg, var(--surface-container-low), #1a1b12); border: 1px solid rgba(205, 205, 0, 0.05);">
        <span class="font-label" style="background: var(--secondary); color: var(--on-secondary); padding: 0.4rem 1rem; border-radius: 2rem; font-size: 0.6rem;">MILESTONE ACTIVE</span>
        <h3 class="font-headline" style="font-size: 2.5rem; color: var(--text-high); margin: 2rem 0 3rem;">Monthly Revenue<br>Milestone</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
            <div style="background: var(--surface-container-lowest); padding: 1.5rem; border-radius: 0.75rem;">
                <div class="font-label" style="font-size: 0.5rem; color: var(--text-variant); margin-bottom: 0.5rem;">BASE</div>
                <div class="font-headline" style="font-size: 1.25rem; color: var(--text-high);">Rs. 400k</div>
            </div>
            <div style="background: var(--surface-container-lowest); padding: 1.5rem; border-radius: 0.75rem;">
                <div class="font-label" style="font-size: 0.5rem; color: var(--text-variant); margin-bottom: 0.5rem;">GROWTH</div>
                <div class="font-headline" style="font-size: 1.25rem; color: var(--secondary);">+Rs. 42k</div>
            </div>
            <div style="background: var(--surface-container-lowest); padding: 1.5rem; border-radius: 0.75rem; border: 1px solid var(--primary);">
                <div class="font-label" style="font-size: 0.5rem; color: var(--text-variant); margin-bottom: 0.5rem;">FINAL</div>
                <div class="font-headline" style="font-size: 1.25rem; color: var(--primary-fixed);">Rs. 500k</div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
