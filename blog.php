<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Journal · The Portfolio Dossier</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..700&family=Inter:opsz,wght@14..32,400..600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" type="text/css" href="initial_style.css">

</head>
<body>

<?php require 'componants/header.php'; ?>


    <!-- ==========================================================
    BLOG HERO
    ========================================================== -->
    <section class="dossier-blog-hero">
        <div class="container">
            <div class="eyebrow-doc">Journal</div>
            <h1 class="title-doc">
                Notes on<br />
                <span class="hl">design &amp; culture</span>
            </h1>
            <p class="desc-doc">
                Essays, case studies, and field notes from the atelier —
                exploring the intersection of craft, strategy, and meaning.
            </p>
            <div class="dossier-blog-stats">
                <div class="dossier-stat-item">
                    <span class="dossier-stat-number">84</span>
                    <span class="dossier-stat-label">Articles</span>
                </div>
                <div class="dossier-stat-item">
                    <span class="dossier-stat-number">12</span>
                    <span class="dossier-stat-label">Contributors</span>
                </div>
                <div class="dossier-stat-item">
                    <span class="dossier-stat-number">6</span>
                    <span class="dossier-stat-label">Series</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================
    FEATURED POST
    ========================================================== -->
    <section class="dossier-featured-post">
        <div class="container">
            <div class="dossier-featured-grid fade-up delay-1">
                <div class="dossier-featured-image">
                    <img src="./assets/img/crafting-perspectives.webp"
                    alt="Featured article"
                    loading="lazy"
                    />
                    <span class="dossier-featured-badge">Featured</span>
                </div>
                <div class="dossier-featured-content">
                    <div class="dossier-post-meta">
                        <span class="dossier-category">Strategy</span>
                        <span class="dossier-dot"></span>
                        <span>12 June 2026</span>
                        <span class="dossier-dot"></span>
                        <span>8 min read</span>
                    </div>
                    <h2><a href="#">The architecture of attention: designing for depth in a distracted age</a></h2>
                    <p class="dossier-excerpt">
                        How brands can reclaim meaning by shifting from frictionless
                        convenience to intentional, layered experiences that reward
                        slow engagement and cultivate lasting resonance.
                    </p>
                    <a href="#" class="dossier-read-link">
                        Read full essay
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================
    BLOG GRID
    ========================================================== -->
    <section class="dossier-blog-grid-section">
        <div class="container">
            <div class="dossier-grid-header">
                <h3>Latest dispatches</h3>
                <div class="dossier-filter-links">
                    <a href="#" class="dossier-active">All</a>
                    <a href="#">Strategy</a>
                    <a href="#">Design</a>
                    <a href="#">Culture</a>
                    <a href="#">Craft</a>
                </div>
            </div>

            <div class="dossier-blog-grid">

                <!-- Post 1 -->
                <article class="dossier-blog-card fade-up delay-1">
                    <div class="dossier-card-image">
                        <img
                        src="./assets/img/crafting-perspectives.webp"
                        alt="Post thumbnail"
                        loading="lazy"
                        />
                    </div>
                    <div class="dossier-card-meta">
                        <span class="dossier-category">Design</span>
                        <span class="dossier-dot"></span>
                        <span>8 June 2026</span>
                    </div>
                    <h4><a href="#">The geometry of feeling: how spatial composition shapes emotion</a></h4>
                    <p class="dossier-card-excerpt">
                        Exploring the subtle ways in which proportion, rhythm, and negative space influence perception and emotional response.
                    </p>
                    <div class="dossier-card-footer">
                        <div class="dossier-author">
                            <img src="./assets/img/emily_torres.webp" alt="Author" />
                            <span>Elena Voss</span>
                        </div>
                        <span class="dossier-read-time">5 min read</span>
                    </div>
                </article>

                <!-- Post 2 -->
                <article class="dossier-blog-card fade-up delay-2">
                    <div class="dossier-card-image">
                        <img
                       src="./assets/img/apartment-property.webp"
                        alt="Post thumbnail"
                        loading="lazy"
                        />
                    </div>
                    <div class="dossier-card-meta">
                        <span class="dossier-category">Culture</span>
                        <span class="dossier-dot"></span>
                        <span>4 June 2026</span>
                    </div>
                    <h4><a href="#">The return of the artisan: why craftsmanship is the new luxury</a></h4>
                    <p class="dossier-card-excerpt">
                        In an era of mass production, the human touch — imperfection, materiality, and time — emerges as the defining currency of value.
                    </p>
                    <div class="dossier-card-footer">
                        <div class="dossier-author">
                            <img src="./assets/img/sarah-mitchell.webp" alt="Author" />
                            <span>Marcus Hale</span>
                        </div>
                        <span class="dossier-read-time">7 min read</span>
                    </div>
                </article>

                <!-- Post 3 -->
                <article class="dossier-blog-card fade-up delay-3">
                    <div class="dossier-card-image">
                        <img
                        src="./assets/img/balancing-structural.webp"
                        alt="Post thumbnail"
                        loading="lazy"
                        />
                    </div>
                    <div class="dossier-card-meta">
                        <span class="dossier-category">Strategy</span>
                        <span class="dossier-dot"></span>
                        <span>30 May 2026</span>
                    </div>
                    <h4><a href="#">Beyond the grid: designing systems that adapt and evolve</a></h4>
                    <p class="dossier-card-excerpt">
                        Why static design systems are failing, and how flexible, generative frameworks create more resilient brand identities.
                    </p>
                    <div class="dossier-card-footer">
                        <div class="dossier-author">
                            <img src="./assets/img/david-reynolds.webp" alt="Author" />
                            <span>Clara Durand</span>
                        </div>
                        <span class="dossier-read-time">6 min read</span>
                    </div>
                </article>

                <!-- Post 4 -->
                <article class="dossier-blog-card fade-up delay-1">
                    <div class="dossier-card-image">
                        <img
                        src="./assets/img/hero-banner-01.webp"
                        alt="Post thumbnail"
                        loading="lazy"
                        />
                    </div>
                    <div class="dossier-card-meta">
                        <span class="dossier-category">Craft</span>
                        <span class="dossier-dot"></span>
                        <span>24 May 2026</span>
                    </div>
                    <h4><a href="#">The palette of restraint: working with limitation as a creative force</a></h4>
                    <p class="dossier-card-excerpt">
                        How constraint — in colour, form, and material — can unlock contemporary unexpected depth and clarity in design work.
                    </p>
                    <div class="dossier-card-footer">
                        <div class="dossier-author">
                            <img src="./assets/img/james-carter.webp" alt="Author" />
                            <span>Naomi Chen</span>
                        </div>
                        <span class="dossier-read-time">4 min read</span>
                    </div>
                </article>

                <!-- Post 5 -->
                <article class="dossier-blog-card fade-up delay-2">
                    <div class="dossier-card-image">
                        <img
                        src="./assets/img/place-the-right-tenant.webp"
                        alt="Post thumbnail"
                        loading="lazy"
                        />
                    </div>
                    <div class="dossier-card-meta">
                        <span class="dossier-category">Design</span>
                        <span class="dossier-dot"></span>
                        <span>18 May 2026</span>
                    </div>
                    <h4><a href="#">The narrative edge: storytelling as a strategic design tool</a></h4>
                    <p class="dossier-card-excerpt">
                        Moving beyond decoration: how narrative frameworks can guide user experience, brand identity, and product strategy.
                    </p>
                    <div class="dossier-card-footer">
                        <div class="dossier-author">
                            <img src="./assets/img/sarah-mitchell.webp" alt="Author" />
                            <span>David Okonkwo</span>
                        </div>
                        <span class="dossier-read-time">9 min read</span>
                    </div>
                </article>

                <!-- Post 6 -->
                <article class="dossier-blog-card fade-up delay-3">
                    <div class="dossier-card-image">
                        <img
                        src="./assets/img/balancing-structural.webp"
                        alt="Post thumbnail"
                        loading="lazy"
                        />
                    </div>
                    <div class="dossier-card-meta">
                        <span class="dossier-category">Culture</span>
                        <span class="dossier-dot"></span>
                        <span>12 May 2026</span>
                    </div>
                    <h4><a href="#">The archive as muse: how historical collections inform practice</a></h4>
                    <p class="dossier-card-excerpt">
                        On the value of looking backward to move forward — and the creative richness of engaging with design's material history.
                    </p>
                    <div class="dossier-card-footer">
                        <div class="dossier-author">
                            <img src="./assets/img/james-carter.webp" alt="Author" />
                            <span>Sophie Moreau</span>
                        </div>
                        <span class="dossier-read-time">6 min read</span>
                    </div>
                </article>

            </div>

            <!-- Pagination -->
            <div class="dossier-pagination">
                <a href="#" class="dossier-page-btn dossier-arrow"><i class="bi bi-chevron-left"></i></a>
                <a href="#" class="dossier-page-btn dossier-active">1</a>
                <a href="#" class="dossier-page-btn">2</a>
                <a href="#" class="dossier-page-btn">3</a>
                <a href="#" class="dossier-page-btn">4</a>
                <span style="color:var(--text-muted);font-size:13px;">…</span>
                <a href="#" class="dossier-page-btn">12</a>
                <a href="#" class="dossier-page-btn dossier-arrow"><i class="bi bi-chevron-right"></i></a>
            </div>
        </div>
    </section>

    <!-- ==========================================================
    SIDEBAR
    ========================================================== -->
    <section class="dossier-blog-sidebar">
        <div class="container">
            <div class="dossier-sidebar-grid">

                <div class="dossier-sidebar-block fade-up delay-1">
                    <h5>Categories</h5>
                    <ul>
                        <li><a href="#">Strategy <span class="dossier-count">18</span></a></li>
                        <li><a href="#">Design <span class="dossier-count">24</span></a></li>
                        <li><a href="#">Culture <span class="dossier-count">14</span></a></li>
                        <li><a href="#">Craft <span class="dossier-count">12</span></a></li>
                        <li><a href="#">Typography <span class="dossier-count">9</span></a></li>
                        <li><a href="#">Sustainability <span class="dossier-count">7</span></a></li>
                    </ul>
                </div>

                <div class="dossier-sidebar-block fade-up delay-2">
                    <h5>Recent reads</h5>
                    <div class="dossier-recent-item">
                        <img src="./assets/img/apartment-property.webp" alt="Recent post" />
                        <div class="dossier-recent-info">
                            <div class="dossier-recent-title"><a href="#">The palette of restraint</a></div>
                            <div class="dossier-recent-date">24 May 2026</div>
                        </div>
                    </div>
                    <div class="dossier-recent-item">
                        <img src="./assets/img/asset-exposure.webp" alt="Recent post" />
                        <div class="dossier-recent-info">
                            <div class="dossier-recent-title"><a href="#">The geometry of feeling</a></div>
                            <div class="dossier-recent-date">8 June 2026</div>
                        </div>
                    </div>
                    <div class="dossier-recent-item">
                        <img src="./assets/img/balancing-structural.webp" alt="Recent post" />
                        <div class="dossier-recent-info">
                            <div class="dossier-recent-title"><a href="#">The return of the artisan</a></div>
                            <div class="dossier-recent-date">4 June 2026</div>
                        </div>
                    </div>
                </div>

                <div class="dossier-sidebar-block fade-up delay-3">
                    <h5>Topics</h5>
                    <div class="dossier-tag-cloud">
                        <a href="#">Branding</a>
                        <a href="#">Editorial</a>
                        <a href="#">Typography</a>
                        <a href="#">Sustainability</a>
                        <a href="#">Craft</a>
                        <a href="#">Strategy</a>
                        <a href="#">Innovation</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="section-padding" id="faq">
        <div class="container">
            <!-- Heading -->
            <div class="row justify-content-center">
                <div class="col-12 text-center">
                    <div class="eyebrow-doc justify-content-center">Common Questions</div>
                    <h2 class="title-doc">Frequently asked, clearly <span class="hl">answered</span>.</h2>
                </div>
            </div>

            <!-- Two‑column FAQ row -->
            <div class="row mt-5">

                <!-- LEFT COLUMN -->
                <div class="col-sm-6">
                    <div class="accordion faq-doc" id="faqLeft">

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" aria-expanded="false" data-target="#faq1">
                                    <span class="faq-clause">01</span>
                                    <span class="faq-q">What property types do you take on?</span>
                                    <i class="fas fa-chevron-down toggle-icon"></i>
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse" data-parent="#faqLeft">
                                <div class="accordion-body">
                                    Single-family rentals, multifamily buildings, high-rise residential units, and select boutique commercial spaces. We're selective about scale, not asset type — if it needs active, hands-on management, we'll look at it.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" aria-expanded="false" data-target="#faq2">
                                    <span class="faq-clause">02</span>
                                    <span class="faq-q">How do you screen tenants?</span>
                                    <i class="fas fa-chevron-down toggle-icon"></i>
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse" data-parent="#faqLeft">
                                <div class="accordion-body">
                                    Every applicant clears a nationwide background and eviction check, income verification at three times rent minimum, and two direct reference calls before an offer goes out — no exceptions, regardless of how urgent the vacancy is.
                                </div>
                            </div>
                        </div>

                    </div> <!-- /faqLeft -->
                

                <!-- RIGHT COLUMN -->
               
                    <div class="accordion faq-doc" id="faqRight">

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" aria-expanded="false" data-target="#faq3">
                                    <span class="faq-clause">03</span>
                                    <span class="faq-q">How will I know what's happening with my property?</span>
                                    <i class="fas fa-chevron-down toggle-icon"></i>
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse" data-parent="#faqRight">
                                <div class="accordion-body">
                                    A one-page monthly statement, plus 24/7 access to an owner portal showing rent collected, expenses paid, and any open maintenance items — the same data we're looking at.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" aria-expanded="false" data-target="#faq4">
                                    <span class="faq-clause">04</span>
                                    <span class="faq-q">What do you charge?</span>
                                    <i class="fas fa-chevron-down toggle-icon"></i>
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse" data-parent="#faqRight">
                                <div class="accordion-body">
                                    A fixed percentage of collected rent, billed monthly — never a flat retainer. If a unit sits vacant, we don't get paid for it either.
                                </div>
                            </div>
                        </div>

                    </div> <!-- /faqRight -->
                </div> <!-- /col-sm-6 -->

            </div> <!-- /row -->
        </div> <!-- /container -->
    </section>


    <!-- ==========================================================
    NEWSLETTER
    ========================================================== -->
    <section class="dossier-blog-newsletter">
        <div class="container">
            <div class="dossier-newsletter-inner fade-up delay-2">
                <div class="dossier-newsletter-text">
                    <h4>Subscribe to the dossier</h4>
                    <p>Weekly insights on design, culture, and the art of craft.</p>
                </div>
                <form class="dossier-newsletter-form">
                    <input type="email" placeholder="Enter your email" required />
                    <button type="submit" class="btn-doc">Subscribe</button>
                </form>
            </div>
        </div>
    </section>



    <?php require 'componants/footer.php'; ?>


    <script>
        (() => {
            "use strict";

            // Global Performance Scroll Monitors
            const navbar = document.querySelector('.navbar-luxury');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 30) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }, { passive: true });

            // Element Intersection Inbound Observers (Fade-Up)
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.05, rootMargin: '0px 0px -40px 0px' });
            
            document.querySelectorAll('.fade-up').forEach(el => revealObserver.observe(el));

            // Run-time Wayfinding Index Rail Activation Logic
            const railMarks = document.querySelectorAll('.rail-mark');
            if (railMarks.length && window.matchMedia('(min-width: 1401px)').matches) {
                const railObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        const id = entry.target.getAttribute('id');
                        const mark = document.querySelector(`.rail-mark[data-section="${id}"]`);
                        if (mark && entry.isIntersecting) {
                            railMarks.forEach(m => m.classList.remove('is-active'));
                            mark.classList.add('is-active');
                        }
                    });
                }, { threshold: 0.2, rootMargin: '-25% 0px -45% 0px' });
                
                document.querySelectorAll('section[id]').forEach(s => railObserver.observe(s));
            }

            // Interactive List Media Overlay Tracking Mechanics
            const list = document.getElementById('capabilityList');
            const preview = document.getElementById('capabilityPreview');
            const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

            if (list && preview && finePointer) {
                const rows = list.querySelectorAll('.capability-row');
                
                rows.forEach(row => {
                    row.addEventListener('mouseenter', () => {
                        const imgSrc = row.getAttribute('data-preview');
                        preview.style.backgroundImage = `url('${imgSrc}')`;
                        preview.classList.add('is-visible');
                    });
                    
                    row.addEventListener('mouseleave', () => {
                        preview.classList.remove('is-visible');
                    });
                });

                list.addEventListener('mousemove', (e) => {
                    const bounds = list.getBoundingClientRect();
                    const xCoordinate = e.clientX - bounds.left;
                    const yCoordinate = e.clientY - bounds.top;
                    
                    preview.style.left = `${xCoordinate}px`;
                    preview.style.top = `${yCoordinate}px`;
                }, { passive: true });
            }
        })();
    </script>

<script>
        (function() {
            'use strict';

            // Wait for DOM to be ready
            document.addEventListener('DOMContentLoaded', function() {

                // Select all accordion buttons (with data-target)
                const buttons = document.querySelectorAll('.faq-doc .accordion-button');

                buttons.forEach(function(button) {
                    button.addEventListener('click', function(e) {
                        const targetId = this.getAttribute('data-target');
                        if (!targetId) return;

                        const target = document.querySelector(targetId);
                        if (!target) return;

                        // Get the parent accordion container (for exclusive accordion)
                        const parent = target.closest('.accordion');
                        const isCurrentlyOpen = target.classList.contains('show');

                        // If parent exists, close all siblings
                        if (parent) {
                            const allCollapses = parent.querySelectorAll('.accordion-collapse');
                            allCollapses.forEach(function(collapse) {
                                if (collapse !== target && collapse.classList.contains('show')) {
                                    // Close sibling
                                    collapse.classList.remove('show');
                                    collapse.style.height = '0px';
                                    const siblingBtn = collapse.closest('.accordion-item').querySelector('.accordion-button');
                                    if (siblingBtn) {
                                        siblingBtn.setAttribute('aria-expanded', 'false');
                                    }
                                }
                            });
                        }

                        // Toggle the clicked one
                        if (isCurrentlyOpen) {
                            // Close
                            target.classList.remove('show');
                            target.style.height = '0px';
                            this.setAttribute('aria-expanded', 'false');
                        } else {
                            // Open: set height to auto (we'll compute scrollHeight)
                            target.classList.add('show');
                            const height = target.scrollHeight + 'px';
                            target.style.height = height;
                            this.setAttribute('aria-expanded', 'true');
                        }
                    });
                });

                // On window resize, recalculate heights for open items
                window.addEventListener('resize', function() {
                    const openCollapses = document.querySelectorAll('.faq-doc .accordion-collapse.show');
                    openCollapses.forEach(function(collapse) {
                        collapse.style.height = collapse.scrollHeight + 'px';
                    });
                });

                // Initialize: set height for any already-open items (if any)
                // But all start collapsed, so nothing needed.
            });

        })();
    </script>

</body>
</html>