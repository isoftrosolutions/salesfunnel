<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();

$page_title = "Daily Agenda | isoftro";
include 'includes/header.php';
?>

<main style="padding-top: 2rem; margin-bottom: 6rem;">
    <header style="margin-bottom: 3rem;">
        <div class="font-label" style="color: var(--primary); margin-bottom: 1rem;">PERFORMANCE HUD</div>
        <h1 class="hud-title" style="font-size: 3.5rem;">Daily Agenda.</h1>
        <p style="color: var(--text-variant); margin-top: 1rem; font-size: 0.9rem;">
            You have <span style="color: var(--text-high); font-weight: 700;">14 pending items</span> today. Prioritize high-value leads and clear the overdue backlog.
        </p>
    </header>

    <!-- Immediate Attention Hero -->
    <div class="bento-card" style="padding: 3rem; background: var(--surface-container-low); border-left: 4px solid var(--secondary); margin-bottom: 4rem; position: relative; overflow: hidden;">
        <div style="position: absolute; right: -2rem; top: -2rem; opacity: 0.05;">
            <span class="material-symbols-outlined" style="font-size: 12rem;">call</span>
        </div>
        
        <div class="font-label" style="color: var(--secondary); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
            <span style="width: 8px; height: 8px; background: var(--secondary); border-radius: 50%;"></span>
            IMMEDIATE ATTENTION
        </div>

        <h2 class="font-headline" style="font-size: 3rem; color: var(--text-high); margin-bottom: 1rem;">Call Marcus S.</h2>
        <p style="color: var(--text-variant); font-style: italic; font-size: 1.1rem; line-height: 1.6; margin-bottom: 3rem; max-width: 500px;">
            "Discussing the enterprise expansion for Q4. Marcus mentioned a strict deadline for final approval."
        </p>

        <div style="display: flex; gap: 1rem;">
            <button class="btn btn-primary" style="background: var(--primary-fixed); color: var(--on-primary-fixed); padding: 1.25rem 2rem;">
                <span class="material-symbols-outlined">call</span> START CALL
            </button>
            <button class="btn btn-secondary" style="padding: 1.25rem 2rem;">MARK COMPLETE</button>
        </div>
    </div>

    <!-- Next in Queue -->
    <section>
        <div class="font-label" style="color: var(--text-variant); margin-bottom: 2rem; letter-spacing: 0.3em;">NEXT IN QUEUE</div>

        <div style="display: flex; flex-direction: column; gap: 1.5rem; margin-bottom: 4rem;">
            <!-- Task Item 1 -->
            <div class="bento-card" style="display: flex; gap: 2rem; align-items: flex-start; padding: 2rem;">
                <div style="text-align: center; width: 60px;">
                    <div class="font-headline" style="font-size: 1.5rem; color: var(--text-high);">11:00</div>
                    <div class="font-label" style="font-size: 0.6rem; color: var(--text-variant);">AM</div>
                </div>
                <div>
                    <h3 class="font-headline" style="font-size: 1.25rem; color: var(--text-high); margin-bottom: 0.5rem;">Follow-up with Elena Rodriguez</h3>
                    <p style="color: var(--text-variant); font-size: 0.9rem; line-height: 1.5;">Contract signature for the South-West region</p>
                </div>
                <div style="margin-left: auto; display: flex; align-items: center; gap: 1rem;">
                    <span class="font-label" style="background: var(--surface-container-highest); padding: 0.25rem 0.75rem; border-radius: 1rem; color: var(--text-variant);">TODAY</span>
                    <span class="material-symbols-outlined" style="color: var(--surface-container-highest);">check_circle</span>
                </div>
            </div>

            <!-- Task Item 2 -->
            <div class="bento-card" style="display: flex; gap: 2rem; align-items: flex-start; padding: 2rem;">
                <div style="text-align: center; width: 60px;">
                    <div class="font-headline" style="font-size: 1.5rem; color: var(--text-high);">01:30</div>
                    <div class="font-label" style="font-size: 0.6rem; color: var(--text-variant);">PM</div>
                </div>
                <div>
                    <h3 class="font-headline" style="font-size: 1.25rem; color: var(--text-high); margin-bottom: 0.5rem;">Lead Qualification: TechFlow</h3>
                    <p style="color: var(--text-variant); font-size: 0.9rem; line-height: 1.5;">Review pipeline data before initial demo</p>
                </div>
                <div style="margin-left: auto; display: flex; align-items: center; gap: 1rem;">
                    <span class="font-label" style="background: var(--surface-container-highest); padding: 0.25rem 0.75rem; border-radius: 1rem; color: var(--text-variant);">TODAY</span>
                    <span class="material-symbols-outlined" style="color: var(--surface-container-highest);">check_circle</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Pipeline Velocity -->
    <div class="bento-card" style="padding: 2.5rem; margin-bottom: 4rem;">
        <div class="font-label" style="color: var(--text-variant); margin-bottom: 1.5rem;">PIPELINE VELOCITY</div>
        <div style="display: flex; align-items: baseline; gap: 1rem; margin-bottom: 2rem;">
            <div class="font-headline" style="font-size: 5rem; color: var(--primary-fixed); line-height: 1;">84%</div>
            <span class="material-symbols-outlined" style="color: var(--secondary); font-size: 2rem;">trending_up</span>
        </div>
        
        <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem;">
            <div class="font-label" style="font-size: 0.6rem;">DAILY GOAL</div>
            <div class="font-label" style="font-size: 0.6rem;">12/15 COMPLETED</div>
        </div>
        <div style="width: 100%; height: 6px; background: var(--surface-container-highest); border-radius: 10px; overflow: hidden;">
            <div style="width: 80%; height: 100%; background: var(--primary-fixed);"></div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
