<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();

$page_title = "Intelligence Matrix | isoftro";
include 'includes/header.php';
?>

<main style="padding-top: 2rem; margin-bottom: 6rem;">
    <header style="margin-bottom: 3rem;">
        <div class="font-label" style="color: var(--primary); margin-bottom: 1rem;">INTELLIGENCE MATRIX</div>
        <h1 class="hud-title" style="font-size: 3.5rem; line-height: 1;">Kinetic<br><span style="color: var(--primary);">Pulse.</span></h1>
        
        <div style="display: flex; gap: 1rem; margin-top: 3rem;">
            <button class="btn btn-primary" style="flex: 1; justify-content: center; background: linear-gradient(135deg, var(--primary), #e6e600); color: var(--on-primary); padding: 1.5rem;">EXPORT DATA</button>
            <div style="flex: 1; background: var(--surface-container-low); padding: 1rem 1.5rem; border-radius: 1rem; display: flex; flex-direction: column; justify-content: center;">
                <div class="font-label" style="font-size: 0.6rem; color: var(--text-variant);">GLOBAL HEALTH</div>
                <div style="color: var(--secondary); font-weight: 900; font-size: 1.5rem;">+24.8%</div>
            </div>
        </div>
    </header>

    <!-- Revenue Trends -->
    <div class="bento-card" style="padding: 2.5rem; margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 class="font-headline" style="font-size: 1.5rem; color: var(--text-high);">Revenue Trends</h3>
            <span class="material-symbols-outlined" style="color: var(--primary);">trending_up</span>
        </div>
        <div style="color: var(--text-variant); font-size: 0.8rem; margin-bottom: 3rem;">Quarterly financial velocity tracking</div>
        
        <!-- SVG Line Chart Mockup -->
        <div style="height: 15rem; width: 100%; position: relative;">
            <svg viewBox="0 0 400 150" style="width: 100%; height: 100%;">
                <polyline points="0,120 80,90 160,110 240,40 320,80 400,20" fill="none" stroke="var(--primary)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M0,120 80,90 160,110 240,40 320,80 400,20 V150 H0 Z" fill="url(#grad1)" opacity="0.1" />
                <defs>
                    <linearGradient id="grad1" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" style="stop-color:var(--primary);stop-opacity:1" />
                        <stop offset="100%" style="stop-color:var(--primary);stop-opacity:0" />
                    </linearGradient>
                </defs>
            </svg>
            <div style="display: flex; justify-content: space-between; margin-top: 1rem;" class="font-label">
                <span>JAN</span><span>FEB</span><span>MAR</span><span>APR</span><span>MAY</span><span>JUN</span>
            </div>
        </div>
    </div>

    <!-- Quality Score -->
    <div class="bento-card" style="padding: 2.5rem; margin-bottom: 2rem;">
        <h3 class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-bottom: 0.5rem;">Quality Score</h3>
        <div style="color: var(--text-variant); font-size: 0.8rem; margin-bottom: 4rem;">Lead distribution by tier</div>
        
        <div style="display: flex; align-items: center; gap: 3rem; flex-direction: column;">
            <div style="position: relative; width: 180px; height: 180px;">
                <svg viewBox="0 0 36 36" style="width: 100%; height: 100%;">
                    <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="var(--surface-container-highest)" stroke-width="3" />
                    <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="var(--primary)" stroke-width="3" stroke-dasharray="82, 100" />
                </svg>
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
                    <div class="font-headline" style="font-size: 2.5rem; color: var(--text-high); line-height: 1;">82%</div>
                    <div class="font-label" style="font-size: 0.5rem; color: var(--text-variant);">PREMIUM GRADE</div>
                </div>
            </div>

            <div style="width: 100%; display: flex; flex-direction: column; gap: 1rem;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background: var(--primary);"></span>
                        <span style="color: var(--text-high); font-size: 0.9rem;">Tier 1: Hot</span>
                    </div>
                    <span style="font-weight: 900; color: var(--text-high);">642</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background: var(--secondary);"></span>
                        <span style="color: var(--text-high); font-size: 0.9rem;">Tier 2: Warm</span>
                    </div>
                    <span style="font-weight: 900; color: var(--text-high);">128</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Member Performance -->
    <div class="bento-card" style="padding: 2.5rem;">
        <h2 class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-bottom: 0.5rem;">Member Performance</h2>
        <div style="color: var(--text-variant); font-size: 0.8rem; margin-bottom: 2rem;">Individual conversion rate velocity</div>
        <span class="font-label" style="background: var(--secondary); color: var(--on-secondary); padding: 0.4rem 1rem; border-radius: 2rem; font-size: 0.5rem;">TOP PERFORMER: ALEX R.</span>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; margin-top: 4rem;">
            <div style="text-align: center;">
                <div class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-bottom: 0.25rem;">42%</div>
                <div class="font-label" style="font-size: 0.5rem; color: var(--text-variant);">ALEX R.</div>
            </div>
            <div style="text-align: center;">
                <div class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-bottom: 0.25rem;">34%</div>
                <div class="font-label" style="font-size: 0.5rem; color: var(--text-variant);">SARAH J.</div>
            </div>
            <div style="text-align: center;">
                <div class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-bottom: 0.25rem;">55%</div>
                <div class="font-label" style="font-size: 0.5rem; color: var(--text-variant);">M. CHEN</div>
            </div>
            <div style="text-align: center;">
                <div class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-bottom: 0.25rem;">29%</div>
                <div class="font-label" style="font-size: 0.5rem; color: var(--text-variant);">TOM H.</div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
