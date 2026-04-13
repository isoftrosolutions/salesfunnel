<?php
session_start();
$page_title = "Join isoftro | Stop Scrolling. Start Building.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Landing Page Specific Overrides */
        body {
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }
        
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 4rem 1.5rem;
            text-align: center;
            background: radial-gradient(circle at top right, var(--radial-1), transparent 50%),
                        radial-gradient(circle at bottom left, var(--radial-2), transparent 50%),
                        var(--surface);
        }

        .hero-headline {
            font-size: clamp(3rem, 8vw, 6rem);
            line-height: 0.9;
            letter-spacing: -0.05em;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
        }

        .hero-subheadline {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(1.2rem, 3vw, 1.5rem);
            color: var(--text-variant);
            max-width: 800px;
            margin: 0 auto 3rem auto;
            line-height: 1.6;
        }

        .pillars-section {
            padding: 8rem 1.5rem;
            background: var(--surface-container-low);
        }

        .pillar-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1280px;
            margin: 0 auto;
        }

        .pillar-card {
            background: var(--surface-container-lowest);
            padding: 3rem;
            border-radius: var(--card-radius, 1.25rem);
            border: 1px solid var(--outline-variant);
            transition: transform 0.3s ease;
        }

        .pillar-card:hover {
            transform: translateY(-5px);
        }

        .commission-banner {
            padding: 6rem 1.5rem;
            background: var(--primary);
            color: var(--on-primary);
            text-align: center;
        }

        .animated-text {
            background: linear-gradient(90deg, var(--text-high), var(--primary), var(--text-high));
            background-size: 200% auto;
            color: transparent;
            -webkit-background-clip: text;
            animation: shine 3s linear infinite;
        }

        @keyframes shine {
            to { background-position: 200% center; }
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <header class="app-container" style="padding: 2rem 1.5rem; display: flex; justify-content: space-between; align-items: center; position: absolute; width: 100%; top: 0; z-index: 100;">
        <span class="font-headline" style="color: var(--text-high); font-weight: 900; font-size: 1.25rem; letter-spacing: 0.1em; text-transform: uppercase;">isoftro</span>
        <nav style="display: none; md:display: flex; gap: 2.5rem;" class="desktop-nav">
            <a href="#mission" class="font-label" style="color: var(--text-variant); text-decoration: none;">MISSION</a>
            <a href="#vision" class="font-label" style="color: var(--text-variant); text-decoration: none;">VISION</a>
            <a href="#commission" class="font-label" style="color: var(--text-variant); text-decoration: none;">COMMISSION</a>
            <a href="#contact" class="font-label" style="color: var(--text-variant); text-decoration: none;">CONTACT</a>
        </nav>
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            <a href="login.php" class="font-label" style="color: var(--text-variant); text-decoration: none;">LOG IN</a>
            <a href="login.php" class="btn btn-primary" style="padding: 0.75rem 1.5rem; font-size: 0.7rem;">GET STARTED</a>
        </div>
    </header>

    <!-- Hero Section -->
    <section style="min-height: 100vh; display: flex; align-items: center; padding: 8rem 1.5rem 4rem; position: relative; overflow: hidden; background: linear-gradient(to bottom, #131313, #1a1a1c);">
        <!-- Background vertical lines effect -->
        <div style="position: absolute; top: 0; right: 10%; width: 40%; height: 100%; display: flex; gap: 2rem; opacity: 0.05; pointer-events: none;">
            <div style="width: 2px; height: 100%; background: linear-gradient(to bottom, transparent, var(--text-high), transparent);"></div>
            <div style="width: 2px; height: 100%; background: linear-gradient(to bottom, transparent, var(--text-high), transparent); transform: translateY(20%);"></div>
            <div style="width: 2px; height: 100%; background: linear-gradient(to bottom, transparent, var(--text-high), transparent); transform: translateY(-30%);"></div>
        </div>

        <div class="app-container" style="width: 100%; position: relative; z-index: 10;">
            <div class="font-label" style="background: var(--surface-container-highest); color: var(--text-variant); padding: 0.5rem 1rem; border-radius: 2rem; display: inline-block; margin-bottom: 2rem; font-size: 0.6rem; border: 1px solid var(--outline-variant);">ELITE PERFORMANCE FRAMEWORK</div>
            <h1 class="font-headline" style="font-size: clamp(3rem, 7vw, 5.5rem); font-weight: 900; line-height: 0.95; letter-spacing: -0.04em; color: var(--text-high); text-transform: uppercase;">
                STOP SCROLLING,<br>
                START BUILDING<br>
                <span style="color: var(--primary);">NETWORK, NET<br>WORTH, SKILL.</span>
            </h1>
            <p style="font-family: 'Manrope', sans-serif; font-size: clamp(1rem, 2vw, 1.25rem); color: var(--text-variant); max-width: 600px; margin: 2rem 0 3rem; line-height: 1.6;">
                Escape the digital noise. We provide the architectural blueprint for high-impact coaching and accelerated growth in the new economy.
            </p>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="login.php" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 0.8rem;">JOIN THE ELITE</a>
                <a href="#solutions" class="btn btn-secondary" style="padding: 1rem 2rem; font-size: 0.8rem; background: transparent; border: 1px solid var(--outline-variant);">EXPLORE SOLUTIONS</a>
            </div>

            <!-- Stats Bar -->
            <div style="margin-top: 4rem; display: flex; gap: 3rem; align-items: center; padding: 1.5rem 2.5rem; background: var(--surface-container-low); border-radius: 3rem; width: max-content; border: 1px solid var(--outline-variant);">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 8px; height: 8px; background: var(--secondary); border-radius: 50%;"></div>
                    <div>
                        <div class="font-label" style="color: var(--text-variant); font-size: 0.5rem;">NETWORK</div>
                        <div style="font-family: 'Space Grotesk'; font-weight: 700; color: var(--text-high); font-size: 0.8rem;">LIVE</div>
                    </div>
                </div>
                <div style="width: 1px; height: 20px; background: var(--outline-variant);"></div>
                <div>
                    <div class="font-label" style="color: var(--primary); font-size: 0.5rem;">COMMISSION 10%</div>
                    <div style="font-family: 'Space Grotesk'; font-weight: 700; color: var(--text-variant); font-size: 0.8rem;">UNCAPPED</div>
                </div>
                <div style="width: 1px; height: 20px; background: var(--outline-variant);"></div>
                <div>
                    <div class="font-label" style="color: var(--primary); font-size: 0.5rem;">ACTIVE NODES</div>
                    <div style="font-family: 'Space Grotesk'; font-weight: 700; color: var(--text-variant); font-size: 0.8rem;">1,348</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Intersection Section -->
    <section id="mission" style="padding: 8rem 1.5rem; background: var(--surface); border-top: 1px solid var(--outline-variant);">
        <div class="app-container flex flex-col lg:flex-row items-center gap-16">
            <div style="flex: 1;">
                <h2 class="font-headline" style="font-size: clamp(2rem, 4vw, 3rem); font-weight: 900; color: var(--text-high); text-transform: uppercase; line-height: 1; margin-bottom: 2rem;">
                    INTERSECTION OF<br>
                    <span style="color: var(--primary);">TECH & POTENTIAL</span>
                </h2>
                <p style="font-family: 'Manrope', sans-serif; color: var(--text-variant); line-height: 1.8; margin-bottom: 1.5rem;">
                    We exist at the bleeding edge where human capability meets exponential technology. Our mission is to dismantle the barriers to elite execution.
                </p>
                <p style="font-family: 'Manrope', sans-serif; color: var(--text-variant); line-height: 1.8;">
                    By leveraging proprietary digital ecosystems and high-stakes communication frameworks, we enable individuals to scale their personal and professional output beyond traditional limits.
                </p>
            </div>
            <div style="flex: 1; position: relative;">
                <div style="position: absolute; inset: -2rem; background: var(--surface-container-low); border-radius: 2rem; transform: rotate(-3deg);"></div>
                <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?auto=format&fit=crop&q=80&w=800" alt="Team collaborating" style="width: 100%; border-radius: 1.5rem; position: relative; z-index: 10; filter: grayscale(100%) contrast(1.2);">
            </div>
        </div>
    </section>

    <!-- Core Infrastructure Section -->
    <section id="solutions" style="padding: 8rem 1.5rem; background: var(--surface-container-lowest);">
        <div class="app-container">
            <div class="font-label" style="color: var(--primary); margin-bottom: 1rem;">CORE INFRASTRUCTURE</div>
            <h2 class="font-headline" style="font-size: clamp(2rem, 4vw, 3rem); font-weight: 900; color: var(--text-high); text-transform: uppercase; margin-bottom: 4rem;">
                CUTTING-EDGE DIGITAL ECOSYSTEMS
            </h2>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div class="bento-card" style="padding: 3rem; background: var(--surface-container-low); border: none;">
                    <span class="material-symbols-outlined" style="color: var(--primary); font-size: 2rem; margin-bottom: 2rem;">architecture</span>
                    <h3 class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-bottom: 1rem;">Structural Architecture</h3>
                    <p style="font-family: 'Manrope', sans-serif; color: var(--text-variant); line-height: 1.8; margin-bottom: 3rem;">
                        We build the invisible scaffolding that supports massive digital scale, ensuring your platform is robust, responsive, and ready for global impact.
                    </p>
                    <a href="#" class="font-label" style="color: var(--primary); text-decoration: none; display: flex; align-items: center; gap: 0.5rem;">VIEW BLUEPRINT <span class="material-symbols-outlined" style="font-size: 1rem;">arrow_forward</span></a>
                </div>

                <div class="bento-card" style="padding: 3rem; background: var(--surface-container-low); border: none;">
                    <span class="material-symbols-outlined" style="color: var(--primary); font-size: 2rem; margin-bottom: 2rem;">precision_manufacturing</span>
                    <h3 class="font-headline" style="font-size: 1.5rem; color: var(--text-high); margin-bottom: 1rem;">Precision Logic</h3>
                    <p style="font-family: 'Manrope', sans-serif; color: var(--text-variant); line-height: 1.8; margin-bottom: 3rem;">
                        Algorithmic workflow optimization designed for high-frequency decision making.
                    </p>
                    <div style="height: 100px; width: 100%; background: linear-gradient(180deg, rgba(205,205,0,0.1), transparent); border-radius: 0.5rem; border: 1px solid var(--outline-variant); position: relative; overflow: hidden;">
                        <!-- simple chart mockup -->
                        <svg viewBox="0 0 100 50" style="width: 100%; height: 100%; position: absolute; bottom: 0;">
                            <path d="M0,50 L5,40 L15,45 L25,20 L35,30 L45,10 L55,35 L65,15 L75,25 L85,5 L100,20 V50 Z" fill="rgba(205,205,0,0.2)"/>
                            <polyline points="0,50 5,40 15,45 25,20 35,30 45,10 55,35 65,15 75,25 85,5 100,20" fill="none" stroke="var(--primary)" stroke-width="1"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Communication Section -->
    <section id="vision" style="padding: 8rem 1.5rem; background: var(--surface);">
        <div class="app-container flex flex-col lg:flex-row items-center gap-16">
            <div style="flex: 1;">
                <h2 class="font-headline" style="font-size: clamp(2rem, 4vw, 3rem); font-weight: 900; color: var(--text-high); text-transform: uppercase; line-height: 1; margin-bottom: 3rem;">
                    HIGH-STAKES<br>
                    <span style="color: var(--secondary);">COMMUNICATION</span>
                </h2>
                
                <div style="display: flex; flex-direction: column; gap: 2rem;">
                    <div style="display: flex; gap: 1.5rem;">
                        <span class="font-headline" style="color: var(--secondary); font-size: 1.5rem; font-weight: 700;">01.</span>
                        <div>
                            <h4 class="font-headline" style="color: var(--text-high); font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">Executive Presence</h4>
                            <p style="font-family: 'Manrope', sans-serif; color: var(--text-variant); font-size: 0.9rem;">Master the art of silent authority and dominant non-verbal communication in high-pressure rooms.</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 1.5rem;">
                        <span class="font-headline" style="color: var(--secondary); font-size: 1.5rem; font-weight: 700;">02.</span>
                        <div>
                            <h4 class="font-headline" style="color: var(--text-high); font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">Psychological Negotiation</h4>
                            <p style="font-family: 'Manrope', sans-serif; color: var(--text-variant); font-size: 0.9rem;">Advanced frameworks for navigating complex human dynamics and securing uncapped value.</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 1.5rem;">
                        <span class="font-headline" style="color: var(--secondary); font-size: 1.5rem; font-weight: 700;">03.</span>
                        <div>
                            <h4 class="font-headline" style="color: var(--text-high); font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">Sales Architecture</h4>
                            <p style="font-family: 'Manrope', sans-serif; color: var(--text-variant); font-size: 0.9rem;">Building a repeatable, high-yield sales machine that operates with surgical precision.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div style="flex: 1;">
                <img src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&q=80&w=800" alt="Professional Suit" style="width: 100%; border-radius: 2rem; filter: brightness(0.8) contrast(1.2);">
            </div>
        </div>
    </section>

    <!-- Commission Model Section -->
    <section id="commission" style="padding: 8rem 1.5rem; background: var(--surface-container-lowest);">
        <div class="app-container">
            <div class="bento-card" style="padding: 4rem; background: var(--surface-container-low); border: 1px solid var(--outline-variant); position: relative; overflow: hidden;">
                <span class="material-symbols-outlined" style="position: absolute; right: -2rem; top: 2rem; font-size: 15rem; color: var(--primary); opacity: 0.05; font-variation-settings: 'wght' 700;">trending_up</span>
                
                <div class="font-label" style="color: var(--secondary); margin-bottom: 1rem;">WEALTH MULTIPLIER</div>
                <h2 class="font-headline" style="font-size: clamp(2rem, 5vw, 4rem); font-weight: 900; color: var(--text-high); text-transform: uppercase; line-height: 1; margin-bottom: 2rem;">
                    10% UNCAPPED<br>
                    <span style="color: var(--primary);">COMMISSION MODEL</span>
                </h2>
                <p style="font-family: 'Manrope', sans-serif; color: var(--text-high); font-size: 1.1rem; max-width: 600px; line-height: 1.6; margin-bottom: 4rem;">
                    We don't just teach growth; we share it. Our elite network participants gain access to a performance-based revenue engine built for scale.
                </p>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 3rem;">
                    <div>
                        <span class="material-symbols-outlined" style="color: var(--primary); margin-bottom: 1rem; font-variation-settings: 'FILL' 1;">payments</span>
                        <h4 class="font-headline" style="color: var(--text-high); font-size: 1rem; margin-bottom: 0.5rem; font-weight: 700;">Commission</h4>
                        <p style="font-family: 'Manrope', sans-serif; color: var(--text-variant); font-size: 0.8rem;">Direct profit sharing on all high-impact closings.</p>
                    </div>
                    <div>
                        <span class="material-symbols-outlined" style="color: var(--primary); margin-bottom: 1rem; font-variation-settings: 'FILL' 1;">all_inclusive</span>
                        <h4 class="font-headline" style="color: var(--text-high); font-size: 1rem; margin-bottom: 0.5rem; font-weight: 700;">Closed Network</h4>
                        <p style="font-family: 'Manrope', sans-serif; color: var(--text-variant); font-size: 0.8rem;">Exclusive deal flow shared only within the Kinetic Inner circle.</p>
                    </div>
                    <div>
                        <span class="material-symbols-outlined" style="color: var(--primary); margin-bottom: 1rem; font-variation-settings: 'FILL' 1;">military_tech</span>
                        <h4 class="font-headline" style="color: var(--text-high); font-size: 1rem; margin-bottom: 0.5rem; font-weight: 700;">Mentorship</h4>
                        <p style="font-family: 'Manrope', sans-serif; color: var(--text-variant); font-size: 0.8rem;">Direct access to practitioners operating at the 7-figure level.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer / Closing CTA -->
    <section id="contact" style="padding: 8rem 1.5rem; background: var(--surface); text-align: center; position: relative;">
        <!-- Faint mountain/abstract bg -->
        <div style="position: absolute; inset: 0; background: radial-gradient(circle at center, rgba(205,205,0,0.05) 0%, transparent 70%); pointer-events: none;"></div>
        
        <div class="app-container" style="position: relative; z-index: 10;">
            <h2 class="font-headline" style="font-size: clamp(3rem, 6vw, 5rem); font-weight: 900; color: var(--text-high); text-transform: uppercase; line-height: 1; margin-bottom: 3rem;">
                READY TO<br>
                <span style="color: var(--primary);">SCALE YOUR LIFE?</span>
            </h2>
            <a href="login.php" class="btn" style="background: var(--text-high); color: var(--surface); padding: 1.5rem 4rem; font-size: 1.25rem; font-weight: 900; border-radius: 0.5rem;">APPLY TO JOIN</a>
            <p class="font-label" style="color: var(--text-variant); margin-top: 2rem; font-size: 0.6rem;">LIMITED INTAKE. HIGH-PERFORMANCE ONLY.</p>
        </div>
    </section>

    <footer style="padding: 3rem 1.5rem; background: #0e0e0e; border-top: 1px solid var(--outline-variant);">
        <div class="app-container" style="display: flex; flex-direction: column; md:flex-direction: row; justify-content: space-between; align-items: center; gap: 2rem;">
            <div>
                <div class="font-headline" style="color: var(--text-high); font-weight: 900; letter-spacing: 0.1em; font-size: 1rem;">ISOFTRO AGENCY</div>
                <div class="font-label" style="color: var(--text-variant); font-size: 0.5rem; margin-top: 0.25rem;">PRECISION GROWTH ENGINE</div>
            </div>
            <div style="display: flex; gap: 2rem; flex-wrap: wrap; justify-content: center;">
                <a href="#" class="font-label" style="color: var(--text-variant); text-decoration: none; font-size: 0.6rem;">Privacy Policy</a>
                <a href="#" class="font-label" style="color: var(--text-variant); text-decoration: none; font-size: 0.6rem;">Terms of Service</a>
                <a href="#" class="font-label" style="color: var(--text-variant); text-decoration: none; font-size: 0.6rem;">Cookies</a>
                <a href="#" class="font-label" style="color: var(--text-variant); text-decoration: none; font-size: 0.6rem;">LinkedIn</a>
                <a href="#" class="font-label" style="color: var(--text-variant); text-decoration: none; font-size: 0.6rem;">Twitter</a>
            </div>
            <div class="font-label" style="color: var(--text-variant); font-size: 0.6rem;">&copy; <?= date('Y') ?> ISOFTRO EDITORIAL. ALL RIGHTS RESERVED.</div>
        </div>
    </footer>

    <script>
        // Minimal theme script since landing is highly stylized to dark mode inherently, 
        // but supports the variable system built earlier.
        const themeToggle = document.getElementById('theme-toggle');
        if(themeToggle) {
            const root = document.documentElement;
            const savedTheme = localStorage.getItem('theme') || 'dark';
            root.setAttribute('data-theme', savedTheme);
            
            themeToggle.addEventListener('click', () => {
                const currentTheme = root.getAttribute('data-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
            });
        }
    </script>
</body>
</html>
