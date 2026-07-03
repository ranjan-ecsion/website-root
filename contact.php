<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact · The Portfolio Dossier</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..700&family=Inter:opsz,wght@14..32,400..600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet" />

    <!-- Bootstrap Icons (optional but used in nav) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" type="text/css" href="initial_style.css">


</head>
<body>

<?php require 'componants/header.php'; ?>


    <!-- ==========================================================
    CONTACT HERO
    ========================================================== -->
    <section class="contact-hero">
        <div class="container">
            <div class="contact-badge">
                <span class="dot"></span>
                Open for commissions
            </div>

            <div class="eyebrow-doc">Connect</div>

            <h1 class="title-doc">
                Let’s shape<br />
                <span class="hl">something remarkable</span>
            </h1>

            <p class="desc-doc">
                Whether you have a project in mind, a collaboration proposal,
                or simply want to explore how we can bring your vision to life —
                reach out. We’ll respond within 24 hours.
            </p>
        </div>
    </section>

    <!-- ==========================================================
    CONTACT GRID
    ========================================================== -->
    <section class="section-padding" style="padding-top:0;">
        <div class="container">
            <div class="contact-grid">

                <!-- LEFT: Information -->
                <div class="contact-info-panel fade-up delay-1">

                    <div class="info-block">
                        <span class="info-label">Studio</span>
                        <div class="info-value">
                            47 Rue de l'Architecture<br />
                            75001 Paris, France
                        </div>
                    </div>

                    <div class="info-block">
                        <span class="info-label">Correspondence</span>
                        <div class="info-value">
                            <div class="icon-text">
                                <i class="bi bi-envelope"></i>
                                <a href="mailto:studio@dossier.co">studio@dossier.co</a>
                            </div>
                            <div class="icon-text" style="margin-top:8px;">
                                <i class="bi bi-telephone"></i>
                                <a href="tel:+33123456789">+33 1 23 45 67 89</a>
                            </div>
                        </div>
                    </div>

                    <div class="info-block">
                        <span class="info-label">Connect</span>
                        <div class="social-links">
                            <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                            <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                            <a href="#" aria-label="X"><i class="bi bi-twitter-x"></i></a>
                            <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                        </div>
                    </div>

                    <div class="contact-note">
                        <strong>📬 Priority response</strong><br />
                        For urgent inquiries, please mark your subject line with
                        <span style="font-family:var(--font-mono);font-size:13px;color:var(--brass);">[URGENT]</span>
                        and we’ll get back to you within 4 hours.
                    </div>

                    <div class="contact-divider"></div>

                    <div style="color:var(--text-muted);">
                        <span style="font-family:var(--font-mono);font-size:16px;letter-spacing:0.1em;text-transform:uppercase;color:var(--brass);display:block;margin-bottom:6px;">Office hours</span>
                        Monday – Friday · 09:00 – 18:00 CET
                    </div>
                </div>

                <!-- RIGHT: Form -->
                <div class="contact-form-panel fade-up delay-2">
                    <form class="form-doc" id="contactForm" novalidate>
                        <div class="form-group">
                            <label for="fullName" class="form-label">Full name</label>
                            <input type="text" class="form-control" id="fullName" placeholder="e.g. Amelia Laurent" required />
                        </div>

                        <div class="form-group">
                            <label for="emailAddress" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="emailAddress" placeholder="amelia@studio.com" required />
                        </div>

                        <div class="form-group">
                            <label for="subjectLine" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subjectLine" placeholder="Project inquiry · Brand collaboration" />
                        </div>

                        <div class="form-group">
                            <label for="messageContent" class="form-label">Message</label>
                            <textarea class="form-control" id="messageContent" rows="5" placeholder="Tell us about your vision, timeline, and any specific requirements…" required></textarea>
                        </div>

                        <button type="submit" class="btn-doc filled w-100">
                            <i class="bi bi-send"></i>
                            Send inquiry
                        </button>

                        <p style="color:var(--text-muted);margin-top:20px;text-align:center;opacity:0.7;">
                            By submitting, you agree to our <a href="#" style="color:var(--brass);text-decoration:underline;">Privacy Policy</a>.
                            We treat your data with the utmost care.
                        </p>
                    </form>
                </div>

            </div>

            <!-- ==========================================================
            MAP VISUAL
            ========================================================== -->
            <div class="contact-map-visual fade-up delay-3">
                <div class="map-frame">
                    <!-- Placeholder: unsplash image of a studio / city -->
                    <img
                    src="./assets/img/contactus.webp"
                    alt="Studio location map"
                    loading="lazy"
                    />
                    <div class="map-overlay">
                        <strong>47 Rue de l'Architecture</strong> &nbsp;·&nbsp; Atelier 3B
                    </div>
                </div>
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
        (() => {
            "use strict";

            // Premium Scraper-Friendly Structural Accordion Logic
            window.toggleFaq = (button) => {
                const expanded = button.getAttribute('aria-expanded') === 'true';
                button.setAttribute('aria-expanded', !expanded);
            };


            // Active Section Wayfinding Rail System
            const railMarks = document.querySelectorAll('.rail-mark');
            if (railMarks.length) {
                const railObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        const id = entry.target.getAttribute('id');
                        const mark = document.querySelector('.rail-mark[data-section="' + id + '"]');
                        if (mark && entry.isIntersecting) {
                            railMarks.forEach(m => m.classList.remove('is-active'));
                            mark.classList.add('is-active');
                        }
                    });
                }, { threshold: 0.3, rootMargin: '-20% 0px -40% 0px' });
                document.querySelectorAll('header[id], section[id]').forEach(s => railObserver.observe(s));
            }
        })();
    </script>
     <!-- Bootstrap Bundle JS Execution Context -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>