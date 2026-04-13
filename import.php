<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();

$page_title = "Bulk Lead Ingestion | isoftro";
include 'includes/header.php';
?>

<main style="padding-top: 2rem; margin-bottom: 6rem;">
    <header style="margin-bottom: 4rem;">
        <div class="font-label" style="background: rgba(92, 224, 101, 0.1); color: var(--secondary); padding: 0.25rem 0.75rem; border-radius: 2rem; width: fit-content; margin-bottom: 1.5rem; font-size: 0.6rem;">HIGH PERFORMANCE IMPORT</div>
        <h1 class="hud-title" style="font-size: 3.5rem; line-height: 1;">Bulk_Lead<br><span style="color: var(--primary);">Ingestion.</span></h1>
        <p style="color: var(--text-variant); margin-top: 1.5rem; font-size: 0.9rem; max-width: 450px;">
            Scale your reach. Import thousands of leads instantly with our editorial-grade mapping engine.
        </p>
    </header>

    <!-- Upload Zone -->
    <div style="border: 2px dashed var(--surface-container-highest); border-radius: 1.5rem; padding: 5rem 2rem; text-align: center; margin-bottom: 3rem; background: rgba(255, 255, 255, 0.01);">
        <div style="width: 4rem; height: 4rem; background: var(--surface-container-highest); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem;">
            <span class="material-symbols-outlined" style="color: var(--primary);">upload_file</span>
        </div>
        <h3 class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-bottom: 1rem;">Drag & Drop Dataset</h3>
        <p style="color: var(--text-variant); font-size: 0.8rem; margin-bottom: 2.5rem;">CSV, XLSX, or Google Sheets export (Max 50MB)</p>
        <button class="btn btn-primary" style="background: var(--primary-fixed); color: var(--on-primary-fixed); padding: 1rem 3rem;">SELECT_FILE</button>
    </div>

    <!-- Active Upload -->
    <div class="bento-card" style="padding: 2.5rem; margin-bottom: 3rem; border: 1px solid rgba(255, 255, 255, 0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div style="font-weight: 700; color: var(--text-high);">ACTIVE_UPLOAD</div>
            <span class="font-label" style="border: 1px solid var(--secondary); color: var(--secondary); padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.5rem;">PROCESSING</span>
        </div>
        
        <div style="display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 1rem;">
            <div class="font-headline" style="font-size: 3rem; color: var(--text-high);">64<span style="font-size: 1.25rem;">%</span></div>
            <div class="font-label" style="font-size: 0.6rem; color: var(--text-variant);">3,200 / 5,000 LEADS</div>
        </div>
        
        <div style="width: 100%; height: 8px; background: var(--surface-container-highest); border-radius: 10px; overflow: hidden; margin-bottom: 1.5rem;">
            <div style="width: 64%; height: 100%; background: var(--primary);"></div>
        </div>
        
        <p style="color: var(--text-variant); font-size: 0.75rem;">
            Estimated completion: <span style="color: var(--text-high); font-weight: 700;">12 seconds</span>. Ensuring data integrity and checking for duplicates in real-time.
        </p>
    </div>

    <!-- Cleansing Notice -->
    <div style="padding: 1.5rem; background: var(--surface-container-low); border-left: 4px solid var(--secondary); border-radius: 0.5rem; display: flex; gap: 1rem; align-items: flex-start; margin-bottom: 4rem;">
        <span class="material-symbols-outlined" style="color: var(--secondary);">verified</span>
        <div>
            <div class="font-label" style="font-size: 0.6rem; color: var(--text-high); margin-bottom: 0.5rem;">KINETIC CLEANSE ENABLED</div>
            <p style="color: var(--text-variant); font-size: 0.75rem; line-height: 1.5;">Our AI is automatically formatting phone numbers and validating email syntax to maximize your conversion rates.</p>
        </div>
    </div>

    <!-- Field Mapping -->
    <section>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
            <div>
                <h3 class="font-headline" style="font-size: 1.75rem; color: var(--text-high);">Field Mapping Preview</h3>
                <div style="color: var(--text-variant); font-size: 0.8rem; margin-top: 0.5rem;">Align your source columns to Sales Pulse entities.</div>
            </div>
            <button style="background: none; border: none; color: var(--text-high); display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                <span class="material-symbols-outlined" style="font-size: 1.2rem;">auto_fix_high</span>
                <span class="font-label" style="font-size: 0.6rem;">AUTO_MATCH</span>
            </button>
        </div>

        <div style="background: var(--surface-container-low); border-radius: 1rem; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--surface-container-highest);">
                        <th style="padding: 1.5rem; text-align: left;" class="font-label">SOURCE COLUMN</th>
                        <th style="padding: 1.5rem; text-align: left;" class="font-label">SALES_CORE FIELD</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid var(--surface-container-highest);">
                        <td style="padding: 1.5rem; color: var(--text-high);">Full_Name</td>
                        <td style="padding: 1.5rem;">
                            <div style="background: var(--surface-container-highest); padding: 0.5rem 1rem; border-radius: 0.5rem; color: var(--text-high); display: inline-block;">Lead Name</div>
                        </td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--surface-container-highest);">
                        <td style="padding: 1.5rem; color: var(--text-high);">Email_Address</td>
                        <td style="padding: 1.5rem;">
                             <div style="background: var(--surface-container-highest); padding: 0.5rem 1rem; border-radius: 0.5rem; color: var(--text-high); display: inline-block;">Primary Email</div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <div style="margin-top: 4rem; display: flex; gap: 1rem;">
        <button class="btn btn-secondary" style="flex: 1; justify-content: center;">CANCEL_IMPORT</button>
        <button class="btn btn-primary" style="flex: 2; justify-content: center; background: var(--primary-fixed); color: var(--on-primary-fixed);">FINALIZE_INGESTION</button>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
