<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();

$page_title = "Strategic Proposal | isoftro";
include 'includes/header.php';
?>

<main style="padding-top: 2rem; margin-bottom: 6rem;">
    <header style="margin-bottom: 3rem;">
        <div class="font-label" style="color: var(--primary); margin-bottom: 1rem;">ENGINE / DRAFT</div>
        <h1 class="hud-title" style="font-size: 3.5rem;">Strategic<br>Proposal.</h1>
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button class="btn btn-secondary" style="flex: 1; justify-content: center;">SAVE DRAFT</button>
            <button class="btn btn-primary" style="flex: 2; justify-content: center; background: var(--primary-fixed); color: var(--on-primary-fixed);">GENERATE PROPOSAL</button>
        </div>
    </header>

    <!-- Lead Identity Section -->
    <section class="bento-card" style="margin-bottom: 2rem; position: relative; overflow: hidden;">
        <div style="position: absolute; right: -2rem; top: -1rem; opacity: 0.05;">
            <span class="material-symbols-outlined" style="font-size: 8rem;">person_search</span>
        </div>
        <h3 class="font-headline" style="font-size: 1.25rem; color: var(--text-high); margin-bottom: 2.5rem;">Lead Identity</h3>
        
        <div class="form-group">
            <label class="font-label" style="font-size: 0.6rem; color: var(--text-variant);">RECIPIENT NAME</label>
            <input type="text" class="form-input" value="Alexander Vance">
        </div>
        <div class="form-group">
            <label class="font-label" style="font-size: 0.6rem; color: var(--text-variant);">COMPANY / ENTITY</label>
            <input type="text" class="form-input" value="Vortex Dynamics">
        </div>
        <div class="form-group">
            <label class="font-label" style="font-size: 0.6rem; color: var(--text-variant);">OPPORTUNITY SCOPE</label>
            <select class="form-input" style="border: none; border-bottom: 1px solid var(--surface-container-highest); background: transparent; color: var(--text-high);">
                <option>Enterprise Scaling</option>
                <option>MVP Development</option>
                <option>Digital Transformation</option>
            </select>
        </div>
    </section>

    <!-- Services Section -->
    <section>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
            <h3 class="font-headline" style="font-size: 1.5rem; color: var(--text-high);">Kinetic Services</h3>
            <span class="font-label" style="background: var(--secondary); color: var(--on-secondary); padding: 0.4rem 1rem; border-radius: 2rem; font-size: 0.5rem;">PREMIUM CATALOG</span>
        </div>

        <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 4rem;">
            <!-- Service item 1 -->
            <div class="bento-card" style="display: flex; gap: 1.5rem; align-items: center; background: rgba(205, 205, 0, 0.03); border: 1px solid rgba(205, 205, 0, 0.1);">
                 <div style="width: 3.5rem; height: 3.5rem; background: var(--surface-container-highest); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center;">
                    <span class="material-symbols-outlined" style="color: var(--primary);">edit_square</span>
                 </div>
                 <div style="flex: 1;">
                    <div style="font-weight: 700; color: var(--text-high); margin-bottom: 0.25rem;">UI/UX STRATEGY</div>
                    <div style="font-size: 0.75rem; color: var(--text-variant);">High-fidelity editorial layouts and visual architecture.</div>
                 </div>
                 <input type="checkbox" checked style="width: 1.5rem; height: 1.5rem; accent-color: var(--primary);">
            </div>
            <!-- Service item 2 -->
             <div class="bento-card" style="display: flex; gap: 1.5rem; align-items: center;">
                 <div style="width: 3.5rem; height: 3.5rem; background: var(--surface-container-highest); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center;">
                    <span class="material-symbols-outlined" style="color: var(--primary);">code</span>
                 </div>
                 <div style="flex: 1;">
                    <div style="font-weight: 700; color: var(--text-high); margin-bottom: 0.25rem;">CORE ENGINEERING</div>
                    <div style="font-size: 0.75rem; color: var(--text-variant);">Performance-first React/Tailwind integration systems.</div>
                 </div>
                 <input type="checkbox" checked style="width: 1.5rem; height: 1.5rem; accent-color: var(--primary);">
            </div>
        </div>
    </section>

    <!-- Value Architecture Section -->
    <section class="bento-card" style="background: linear-gradient(180deg, var(--surface-container-low), #1a1a1b); padding: 3rem;">
        <h3 class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-bottom: 3rem;">Value Architecture</h3>
        
        <div style="margin-bottom: 3rem;">
            <div class="font-label" style="font-size: 0.6rem; color: var(--text-variant); margin-bottom: 1.5rem;">BASE INVESTMENT</div>
            <div style="display: flex; align-items: baseline; gap: 1rem;">
                <span style="color: var(--primary); font-weight: 900; font-size: 1.5rem;">Rs.</span>
                <span style="font-family: 'Space Grotesk'; font-size: 3.5rem; color: var(--text-high); font-weight: 700;">1,250,000</span>
            </div>
        </div>

        <div style="margin-bottom: 4rem;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                <div class="font-label" style="font-size: 0.6rem; color: var(--text-variant);">MAINTENANCE RETAINER (%)</div>
                <div class="font-headline" style="color: var(--primary);">15%</div>
            </div>
            <input type="range" min="0" max="25" value="15" style="width: 100%; accent-color: var(--primary-fixed); height: 6px; background: var(--surface-container-highest); border-radius: 10px; cursor: pointer;">
            <div style="display: flex; justify-content: space-between; margin-top: 1rem;" class="font-label">
                <span style="font-size: 0.5rem; color: var(--text-variant);">0%</span>
                <span style="font-size: 0.5rem; color: var(--text-variant);">15%</span>
                <span style="font-size: 0.5rem; color: var(--text-variant);">25%</span>
            </div>
        </div>

        <div style="border-top: 1px solid var(--surface-container-highest); padding-top: 3rem; text-align: center;">
            <div class="font-label" style="color: var(--secondary); margin-bottom: 1rem;">PROJECTED TOTAL VALUE</div>
            <div class="font-headline" style="font-size: 5rem; color: var(--text-high); line-height: 1;">Rs. 1.43M</div>
            <p style="color: var(--text-variant); font-style: italic; font-size: 0.8rem; margin-top: 1.5rem;">Estimated timeline: 6-8 Kinetic Sprints</p>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
