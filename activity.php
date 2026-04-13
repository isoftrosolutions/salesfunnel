<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();

$page_title = "Activity Log | isoftro";
include 'includes/header.php';
?>

<main style="padding-top: 2rem; margin-bottom: 6rem;">
    <header style="margin-bottom: 3rem;">
        <div class="font-label" style="color: var(--primary); margin-bottom: 1rem;">SYSTEM AUDIT</div>
        <h1 class="hud-title" style="font-size: 3.5rem;">Activity Log.</h1>
    </header>

    <div style="background: var(--surface-container-low); padding: 1.5rem; border-radius: 1rem; margin-bottom: 4rem; display: flex; gap: 1rem; align-items: center;">
        <span class="material-symbols-outlined" style="color: var(--text-variant);">search</span>
        <input type="text" placeholder="Filter actions..." style="background: none; border: none; color: var(--text-high); width: 100%; outline: none; font-family: 'Inter';">
        <button class="font-label" style="background: var(--surface-container-high); color: var(--text-high); border: none; padding: 0.5rem 1rem; border-radius: 0.5rem; cursor: pointer; display: flex; align-items: center; gap: 0.5rem;">
            <span class="material-symbols-outlined" style="font-size: 1.2rem;">tune</span> ALL ROLES
        </button>
    </div>

    <!-- Timeline Container -->
    <div style="position: relative; padding-left: 5rem;">
        <div style="position: absolute; left: 2.5rem; top: 0; bottom: 0; width: 2px; background: var(--surface-container-highest);"></div>

        <!-- Date Header -->
        <div style="position: relative; margin-bottom: 4rem;">
            <div style="position: absolute; left: -5rem; top: -0.5rem; width: 4rem; height: 4rem; background: var(--surface-container-highest); border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; z-index: 10;">
                <div class="font-headline" style="font-size: 1.25rem; color: var(--primary); font-weight: 900;">08</div>
                <div class="font-label" style="font-size: 0.5rem; color: var(--text-variant);">OCTOBER</div>
            </div>
            <h3 class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-left: 1rem;">Today's Pulse</h3>
        </div>

        <!-- Activity Card 1 -->
        <div style="position: relative; margin-bottom: 3rem;">
             <div style="position: absolute; left: -2.8rem; top: 1.5rem; width: 0.8rem; height: 0.8rem; border-radius: 50%; background: var(--surface-content); border: 2px solid var(--surface);"></div>
             
             <div class="bento-card" style="padding: 2rem;">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
                    <img src="https://i.pravatar.cc/100?u=4" style="width: 3rem; height: 3rem; border-radius: 50%;">
                    <div>
                        <div style="font-weight: 700; color: var(--text-high);">Alex Rivera</div>
                        <div class="font-label" style="font-size: 0.6rem; color: var(--text-variant);">09:42 AM</div>
                    </div>
                </div>

                <div style="color: var(--secondary); display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                    <span class="material-symbols-outlined" style="font-size: 1.2rem;">call</span>
                    <span class="font-label" style="letter-spacing: 0;">Calls Made</span>
                </div>

                <p style="color: var(--text-variant); font-style: italic; font-size: 1.1rem; line-height: 1.6; margin-bottom: 2rem;">
                    "Completed outbound discovery session with Enterprise Lead (TechFlow Corp). Discussed Q4 scaling options."
                </p>

                <div style="display: flex; gap: 0.5rem;">
                    <span class="font-label" style="background: var(--surface-container-highest); padding: 0.25rem 0.75rem; border-radius: 1rem; color: var(--text-variant);">ENTERPRISE</span>
                    <span class="font-label" style="background: var(--surface-container-highest); padding: 0.25rem 0.75rem; border-radius: 1rem; color: var(--text-variant);">HIGH INTENT</span>
                </div>
             </div>
        </div>

        <!-- Activity Card 2 -->
        <div style="position: relative; margin-bottom: 3rem;">
             <div style="position: absolute; left: -2.8rem; top: 1.5rem; width: 0.8rem; height: 0.8rem; border-radius: 50%; background: var(--primary); border: 2px solid var(--surface);"></div>
             
             <div class="bento-card" style="padding: 2rem;">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
                    <img src="https://i.pravatar.cc/100?u=5" style="width: 3rem; height: 3rem; border-radius: 50%;">
                    <div>
                        <div style="font-weight: 700; color: var(--text-high);">Sarah Chen</div>
                        <div class="font-label" style="font-size: 0.6rem; color: var(--text-variant);">08:15 AM</div>
                    </div>
                </div>

                <div style="color: var(--primary); display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                    <span class="material-symbols-outlined" style="font-size: 1.2rem;">description</span>
                    <span class="font-label" style="letter-spacing: 0;">Notes Added</span>
                </div>

                <p style="color: #cac8ac; font-size: 1rem; line-height: 1.6;">
                    System-wide update: Updated the regional outreach strategy for North America. Added new triggers for automated follow-ups.
                </p>
             </div>
        </div>
    </div>
</main>

<button style="position: fixed; bottom: 7rem; right: 1.5rem; width: 4rem; height: 4rem; border-radius: 50%; background: var(--text-high); color: var(--surface); border: none; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 40px rgba(0,0,0,0.5); z-index: 90;">
    <span class="material-symbols-outlined">search</span>
</button>

<?php include 'includes/footer.php'; ?>
