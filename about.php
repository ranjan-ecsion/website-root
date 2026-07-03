<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us — The Studio Dossier</title>
    
    <!-- Required Typography & Icon CDNs (From your CSS Specification) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;1,9..144,300;1,9..144,400&family=IBM+Plex+Mono:wght@400;500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Link to your consolidated stylesheet -->
   <link rel="stylesheet" type="text/css" href="style.css">
   <link rel="stylesheet" type="text/css" href="initial_style.css">

</head>
<body>

<?php require 'componants/header.php'; ?>


    <!-- 2. EDITORIAL HERO SPREAD -->
    <section class="hero-editorial">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 fade-up show">
                    <div class="hero-meta-badge">
                        <span class="mono-label" style=" font-size: 16px; color: var(--gold);">Establishment</span>
                        <span class="separator"></span>
                        <span class="mono-label" style=" font-size: 16px; color: var(--text-muted);">Volume MMXXVI</span>
                    </div>
                    <h1 class="hero-display-title">
                        Crafting perspectives <span class="serif-italic">with uncompromising</span> intent.
                    </h1>
                </div>
            </div>
            
            <div class="row hero-grid-content align-items-center mt-5">
                <div class="col-lg-5 fade-up show delay-1">
                    <p class="hero-lead-text">
                        We believe that true refinement isn't whispered or shouted—it is intentionally curated into the framework of every visual detail.
                    </p>
                    <p class="hero-secondary-text">
                        Operating at the intersection of structural minimalism and classic heritage silhouettes, our studio executes visual identities, spatial concepts, and digital experiences meant to endure.
                    </p>
                    <div class="hero-action-group">
                        <a href="#heritage" class="btn-premium filled">Our Heritage</a>
                    </div>
                </div>
                
                <div class="col-lg-6 offset-lg-1 fade-up show delay-2">
                    <div class="hero-architectural-frame mt-4 mt-lg-0">
                        <div class="frame-border-outer">
                            <!-- Custom premium soft-arched layout applied via extra CSS -->
                            <div class="image-viewport premium-arch-mask">
                                <img src="./assets/img/crafting-perspectives.webp" alt="Studio Architecture">
                                <div class="placement-status-tag">
                                    <span class="pulse-indicator"></span>
                                    <span class="tag-text">Studio Headquarters</span>
                                </div>
                            </div>
                        </div>
                        <div class="frame-caption">
                            <span>ARCHITECTURAL RECORD</span>
                            <span class="caption-num">// 001</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. LEDGER STAT STRIP -->
    <section class="ledger-strip">
        <div class="container">
            <div class="ledger-header">The Studio Manifest by the Numbers</div>
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="ledger-item">
                        <div class="ledger-figure">12+</div>
                        <div class="ledger-label">Global Design Laurels</div>
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="ledger-item">
                        <div class="ledger-figure">140k</div>
                        <div class="ledger-label">Curated Layout Assets</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="ledger-item">
                        <div class="ledger-figure">100%</div>
                        <div class="ledger-label">Bespoke Structural Execution</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. PHILOSOPHY & HERITAGE -->
    <section id="heritage" class="section-padding bg-stone">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="philosophy-image">
                        <img src="./assets/img/balancing-structural.webp" alt="Minimalist Interior Detail" style="box-shadow: var(--shadow-doc);">
                    </div>
                </div>
              <div class="col-lg-6 ps-5">
                    <div class="eyebrow-container">
                        <div class="eyebrow-line"></div>
                        <span class="mono-label" style=" font-size: 16px; color: var(--gold);">Our Philosophy</span>
                    </div>
                    <h2 class="title-doc mb-4">Balancing structural legacy with <em>modern poetry</em>.</h2>
                    <p class="desc-doc mb-5">
                        Every creative movement we initiate begins with a strict adherence to layout symmetry and classic architectural proportions. We dismantle standard grids.
                    </p>
                    
                    <div class="philosophy-panel mb-4">
                        <h4>Refined Textures</h4>
                        <p class="text-muted m-0">We favor premium, tactile compositions, rich watercolor depths, and soft neutral palettes.</p>
                    </div>
                    <div class="philosophy-panel">
                        <h4>Deliberate Silhouettes</h4>
                        <p class="text-muted m-0">Integrating regional aesthetics and smooth, custom frames that direct the eye purposefully.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. CORE PILLARS (MAGAZINE PANELS) -->
    <section class="section-padding bg-alabaster">
        <div class="container">
            <div class="text-center mb-5">
                <span class="eyebrow-doc mx-auto justify-content-center">Core Axioms</span>
                <h2 class="title-doc">The Pillars of Our Practice</h2>
            </div>
            
            <div class="benefits-grid-modern">
                <div class="benefit-card-modern">
                    <span class="number">I. ABSOLUTE TAILORING</span>
                    <h4>Identity Precision</h4>
                    <p>We reject generic outputs. Characters, portraits, and corporate frameworks maintain complete, unmistakable likeness and precise detail consistency.</p>
                    <a href="#" class="learn-more">Explore Matrix <i class="bi bi-arrow-right"></i></a>
                </div>
                
                <div class="benefit-card-modern">
                    <span class="number">II. VISUAL DISCIPLINE</span>
                    <h4>Premium Aesthetics</h4>
                    <p>Enforcing a meticulous design language using minimal lines, ivory elements, muted tones, and rich organic materials.</p>
                    <a href="#" class="learn-more">Explore Aesthetics <i class="bi bi-arrow-right"></i></a>
                </div>
                
                <div class="benefit-card-modern">
                    <span class="number">III. ENDURING RECORD</span>
                    <h4>Legacy Production</h4>
                    <p>Designed to be memorable. We structure layouts, invitations, and brand dossiers to act as beautiful, collectible artifacts.</p>
                    <a href="#" class="learn-more">Explore Archives <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. THE COUNCIL (LEADERSHIP TEAM) -->
    <section class="section-padding">
        <div class="container">
            <div class="row align-items-end mb-5">
                <div class="col-lg-6">
                    <span class="eyebrow-doc">The Advisory</span>
                    <h2 class="title-doc m-0">The minds shaping your <em>creative landscape</em></h2>
                </div>
                <div class="col-lg-6 text-lg-end mt-3 mt-lg-0">
                    <p class="text-muted max-width-md ms-auto m-0">A collective of visionaries specializing in fine art production, technical layout architectures, and luxury brand design.</p>
                </div>
            </div>
            
            <div class="row">
                <!-- Team Member 1 -->
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="council-card">
                        <div class="council-photo-box">
                            <img src="./assets/img/sarah-mitchell.webp" alt="Director Profile">
                        </div>
                        <span class="council-role">Creative Director</span>
                        <h4>Evelyn Vane-Arden</h4>
                        <div class="council-social">
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                            <a href="#"><i class="bi bi-journal-text"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 2 -->
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="council-card">
                        <div class="council-photo-box">
                            <img src="./assets/img/james-carter.webp" alt="Architect Profile">
                        </div>
                        <span class="council-role">Lead Layout Architect</span>
                        <h4>Julian Pierce-Gold</h4>
                        <div class="council-social">
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                            <a href="#"><i class="bi bi-twitter-x"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 3 -->
                <div class="col-md-4">
                    <div class="council-card">
                        <div class="council-photo-box">
                            <img src="./assets/img/emily_torres.webp" alt="Strategist Profile">
                        </div>
                        <span class="council-role">Visual Identity Strategist</span>
                        <h4>Seraphina Croft</h4>
                        <div class="council-social">
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                            <a href="#"><i class="bi bi-globe"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. SECURE ENGAGEMENT HUB (FORM) -->
    <section class="cta-analysis">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 block-lg-0">
                    <h2 class="title-doc">Initiate your <br><em>Dossier Assessment</em>.</h2>
                    <p style="color: var(--text-on-dark); font-size: 16px;">
                        Entrust us with your objectives. Our leadership team reviews all incoming commissions weekly to preserve absolute boutique attention.
                    </p>
                </div>
                <div class="col-lg-6 offset-lg-1">
                    <form class="form-doc">
                        <div class="mb-field">
                            <label class="form-label">Full Nomenclature</label>
                            <input type="text" class="form-control" placeholder="e.g., Alexander Mercer" required>
                        </div>
                        <div class="mb-field">
                            <label class="form-label">Secure Digital Mail</label>
                            <input type="email" class="form-control" placeholder="e.g., alexander@mercer.co" required>
                        </div>
                        <div class="mb-field">
                            <label class="form-label">Scope of Intended Project</label>
                            <input type="text" class="form-control" placeholder="Bespoke Illustration Campaign / Complete Identity Spread">
                        </div>
                        <button type="submit" class="btn-premium on-dark filled w-100 mt-4">Transmit Brief</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php require 'componants/footer.php'; ?>


</body>
</html>