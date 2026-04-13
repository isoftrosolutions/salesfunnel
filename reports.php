<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();

$page_title = "Performance Reports | isoftro";
include 'includes/header.php';
?>

<main style="padding-top: 2rem; margin-bottom: 6rem;">
    <header style="margin-bottom: 3rem;">
        <div class="font-label" style="color: var(--primary); margin-bottom: 1rem;">ADMIN EXECUTIVE OVERVIEW</div>
        <h1 class="hud-title" style="font-size: 3.5rem;">Performance<br>Reports.</h1>
    </header>

    <!-- Period Switcher -->
    <div style="background: var(--surface-container-low); padding: 0.5rem; border-radius: 1rem; display: flex; gap: 0.5rem; margin-bottom: 3rem; width: fit-content;">
        <button class="font-label" style="background: var(--surface-container-highest); color: var(--text-high); border: none; padding: 0.75rem 1.5rem; border-radius: 0.75rem; cursor: pointer;">DAILY</button>
        <button class="font-label" style="background: transparent; color: var(--text-variant); border: none; padding: 0.75rem 1.5rem; border-radius: 0.75rem; cursor: pointer;">WEEKLY</button>
        <button class="font-label" style="background: transparent; color: var(--text-variant); border: none; padding: 0.75rem 1.5rem; border-radius: 0.75rem; cursor: pointer;">MONTHLY</button>
    </div>

    <!-- Quick Stats Grid -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 3rem;">
        <div class="bento-card" style="padding: 1.5rem;">
            <div class="font-label" style="color: var(--text-variant); margin-bottom: 1rem;">LEADS ADDED</div>
            <div style="display: flex; align-items: baseline; gap: 0.75rem; margin-bottom: 1rem;">
                <div class="font-headline" style="font-size: 2.5rem; color: var(--text-high);">142</div>
                <div style="color: var(--secondary); font-size: 0.75rem; font-weight: 700;">+12%</div>
            </div>
            <div style="width: 100%; height: 3px; background: var(--surface-container-highest); border-radius: 10px; overflow: hidden;">
                <div style="width: 65%; height: 100%; background: var(--primary);"></div>
            </div>
        </div>
        <div class="bento-card" style="padding: 1.5rem;">
            <div class="font-label" style="color: var(--text-variant); margin-bottom: 1rem;">LEADS CONTACTED</div>
            <div style="display: flex; align-items: baseline; gap: 0.75rem; margin-bottom: 1rem;">
                <div class="font-headline" style="font-size: 2.5rem; color: var(--text-high);">89</div>
                <div style="color: var(--error); font-size: 0.75rem; font-weight: 700;">-4%</div>
            </div>
            <div style="width: 100%; height: 3px; background: var(--surface-container-highest); border-radius: 10px; overflow: hidden;">
                <div style="width: 45%; height: 100%; background: var(--secondary);"></div>
            </div>
        </div>
        <div class="bento-card" style="padding: 1.5rem;">
            <div class="font-label" style="color: var(--text-variant); margin-bottom: 1rem;">DEALS CLOSED</div>
            <div style="display: flex; align-items: baseline; gap: 0.75rem; margin-bottom: 1rem;">
                <div class="font-headline" style="font-size: 2.5rem; color: var(--text-high);">24</div>
                <div style="color: var(--secondary); font-size: 0.75rem; font-weight: 700;">+18%</div>
            </div>
            <div style="width: 100%; height: 3px; background: var(--surface-container-highest); border-radius: 10px; overflow: hidden;">
                <div style="width: 55%; height: 100%; background: var(--primary);"></div>
            </div>
        </div>
        <div class="bento-card" style="padding: 1.5rem;">
            <div class="font-label" style="color: var(--text-variant); margin-bottom: 1rem;">TOTAL REVENUE</div>
            <div style="display: flex; align-items: baseline; gap: 0.75rem; margin-bottom: 1rem;">
                <div class="font-headline" style="font-size: 2.5rem; color: var(--text-high);">Rs. 42k</div>
                <div style="color: var(--secondary); font-size: 0.75rem; font-weight: 700;">+22%</div>
            </div>
            <div style="width: 100%; height: 3px; background: var(--surface-container-highest); border-radius: 10px; overflow: hidden;">
                <div style="width: 85%; height: 100%; background: var(--primary);"></div>
            </div>
        </div>
    </div>

    <!-- Revenue Velocity Chart -->
    <div class="bento-card" style="padding: 2.5rem; margin-bottom: 3rem;">
        <h2 class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-bottom: 3rem;">Revenue Velocity</h2>
        <div style="display: flex; justify-content: space-between; align-items: flex-end; height: 200px; padding-bottom: 2rem;">
            <?php 
            $days = ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'];
            $heights = [40, 50, 75, 60, 100, 45, 65];
            foreach ($days as $idx => $day): 
                $h = $heights[$idx];
            ?>
            <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; width: 30px;">
                <div style="width: 100%; height: <?= $h ?>%; background: <?= $h == 100 ? 'var(--primary)' : 'var(--surface-container-highest)' ?>; border-radius: 8px;"></div>
                <div class="font-label" style="font-size: 0.6rem; color: var(--text-variant);"><?= $day ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <section>
        <h2 class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-bottom: 2rem;">Top Closers</h2>
        <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 3rem;">
            <div class="bento-card" style="display: flex; align-items: center; gap: 1.5rem;">
                <img src="https://i.pravatar.cc/100?u=12" style="width: 3rem; height: 3rem; border-radius: 50%;">
                <div>
                    <div style="font-weight: 700; color: var(--text-high);">Marcus Thorne</div>
                    <div style="font-size: 0.75rem; color: var(--text-variant);">8 Deals</div>
                </div>
                <div style="margin-left: auto; color: var(--secondary); font-weight: 700;">Rs. 12,400</div>
            </div>
            <!-- ... -->
        </div>
        <button class="btn btn-secondary" style="width: 100%; justify-content: center;">VIEW FULL LEADERBOARD</button>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
