<?php include_once '../includes/index_header.php'; ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap');

    :root {
        --gold: #FFB400;
        --gold-dim: rgba(255, 180, 0, 0.15);
        --dark: #0a0a0f;
        --card-bg: #111118;
        --text-dim: rgba(255, 255, 255, 0.45);
    }

    body {
        background: var(--dark);
    }

    /* ── HERO ── */
    .about-hero {
        position: relative;
        min-height: 520px;
        display: flex;
        align-items: center;
        overflow: hidden;
        background: var(--dark);
    }

    .about-hero::before {
        content: 'CINEMA';
        position: absolute;
        font-family: 'Bebas Neue', sans-serif;
        font-size: clamp(120px, 20vw, 260px);
        color: rgba(255, 180, 0, 0.04);
        letter-spacing: 20px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        white-space: nowrap;
        pointer-events: none;
        z-index: 0;
    }

    .hero-line {
        width: 1px;
        height: 80px;
        background: linear-gradient(to bottom, transparent, var(--gold), transparent);
        margin: 0 auto 32px;
        animation: pulse-line 2s ease-in-out infinite;
    }

    @keyframes pulse-line {

        0%,
        100% {
            opacity: 0.4;
        }

        50% {
            opacity: 1;
        }
    }

    .about-hero-title {
        font-family: 'Bebas Neue', sans-serif;
        font-size: clamp(60px, 10vw, 110px);
        letter-spacing: 8px;
        line-height: 0.9;
        color: #fff;
        position: relative;
        z-index: 1;
    }

    .about-hero-title span {
        -webkit-text-stroke: 2px var(--gold);
        color: transparent;
    }

    .about-hero-sub {
        font-family: 'Outfit', sans-serif;
        font-weight: 300;
        font-size: 1rem;
        letter-spacing: 3px;
        color: var(--text-dim);
        text-transform: uppercase;
        margin-top: 20px;
        position: relative;
        z-index: 1;
    }

    /* ── STATS BAR ── */
    .stats-bar {
        background: var(--card-bg);
        border-top: 1px solid rgba(255, 180, 0, 0.12);
        border-bottom: 1px solid rgba(255, 180, 0, 0.12);
        padding: 32px 0;
    }

    .stat-item {
        text-align: center;
        position: relative;
    }

    .stat-item:not(:last-child)::after {
        content: '';
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        height: 40px;
        width: 1px;
        background: rgba(255, 255, 255, 0.08);
    }

    .stat-number {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 3rem;
        color: var(--gold);
        line-height: 1;
        letter-spacing: 2px;
    }

    .stat-label {
        font-family: 'Outfit', sans-serif;
        font-size: 0.7rem;
        letter-spacing: 2.5px;
        color: var(--text-dim);
        text-transform: uppercase;
        margin-top: 4px;
    }

    /* ── STORY SECTION ── */
    .section-tag {
        font-family: 'Outfit', sans-serif;
        font-size: 0.68rem;
        font-weight: 600;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-tag::before {
        content: '';
        width: 30px;
        height: 1px;
        background: var(--gold);
    }

    .story-heading {
        font-family: 'Bebas Neue', sans-serif;
        font-size: clamp(40px, 5vw, 64px);
        letter-spacing: 3px;
        line-height: 1;
        color: #fff;
    }

    .story-body {
        font-family: 'Outfit', sans-serif;
        font-weight: 300;
        font-size: 1rem;
        line-height: 1.9;
        color: rgba(255, 255, 255, 0.5);
    }

    .feature-row {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 20px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .feature-row:last-child {
        border-bottom: none;
    }

    .feature-icon {
        width: 44px;
        height: 44px;
        min-width: 44px;
        background: var(--gold-dim);
        border: 1px solid rgba(255, 180, 0, 0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gold);
        font-size: 1rem;
    }

    .feature-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        color: #fff;
        margin-bottom: 3px;
    }

    .feature-desc {
        font-family: 'Outfit', sans-serif;
        font-weight: 300;
        font-size: 0.82rem;
        color: var(--text-dim);
    }

    /* ── IMAGE COLLAGE ── */
    .img-collage {
        position: relative;
        height: 480px;
    }

    .img-collage .img-a {
        position: absolute;
        top: 0;
        left: 0;
        width: 62%;
        height: 70%;
        object-fit: cover;
        border-radius: 12px;
        filter: grayscale(20%);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    }

    .img-collage .img-b {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 55%;
        height: 65%;
        object-fit: cover;
        border-radius: 12px;
        filter: grayscale(20%);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        border: 3px solid var(--dark);
    }

    .img-collage .img-badge {
        position: absolute;
        bottom: 60px;
        left: 0;
        background: var(--gold);
        color: #000;
        font-family: 'Bebas Neue', sans-serif;
        font-size: 1rem;
        letter-spacing: 2px;
        padding: 10px 20px;
        border-radius: 0 8px 8px 0;
        z-index: 3;
        box-shadow: 4px 4px 20px rgba(255, 180, 0, 0.3);
    }

    /* ── VISION / MISSION ── */
    .vm-card {
        background: var(--card-bg);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 16px;
        padding: 40px 36px;
        position: relative;
        overflow: hidden;
        transition: border-color 0.3s, transform 0.3s;
    }

    .vm-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(to right, var(--gold), transparent);
        opacity: 0;
        transition: opacity 0.3s;
    }

    .vm-card:hover {
        border-color: rgba(255, 180, 0, 0.2);
        transform: translateY(-6px);
    }

    .vm-card:hover::before {
        opacity: 1;
    }

    .vm-icon {
        width: 56px;
        height: 56px;
        background: var(--gold-dim);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gold);
        font-size: 1.3rem;
        margin-bottom: 24px;
    }

    .vm-title {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 2rem;
        letter-spacing: 3px;
        color: #fff;
        margin-bottom: 14px;
    }

    .vm-text {
        font-family: 'Outfit', sans-serif;
        font-weight: 300;
        font-size: 0.92rem;
        line-height: 1.8;
        color: var(--text-dim);
    }

    /* ── TEAM ── */
    .team-card {
        text-align: center;
        position: relative;
    }

    .team-img-wrap {
        width: 140px;
        height: 140px;
        margin: 0 auto 20px;
        position: relative;
    }

    .team-img-wrap::before {
        content: '';
        position: absolute;
        inset: -3px;
        border-radius: 50%;
        background: conic-gradient(var(--gold), transparent, var(--gold));
        animation: spin 6s linear infinite;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .team-card:hover .team-img-wrap::before {
        opacity: 1;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .team-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        position: relative;
        z-index: 1;
        border: 3px solid var(--dark);
    }

    .team-name {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 1.4rem;
        letter-spacing: 2px;
        color: #fff;
        margin-bottom: 4px;
    }

    .team-role {
        font-family: 'Outfit', sans-serif;
        font-size: 0.68rem;
        font-weight: 600;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--gold);
    }

    /* ── SECTION DIVIDER ── */
    .section-divider {
        height: 1px;
        background: linear-gradient(to right, transparent, rgba(255, 180, 0, 0.2), transparent);
        margin: 80px 0;
    }

    /* ── FADE IN ── */
    .fade-up {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.7s ease, transform 0.7s ease;
    }

    .fade-up.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .team-img-initials {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: linear-gradient(135deg, #1F3864, #2E5090);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Bebas Neue', sans-serif;
        font-size: 2.5rem;
        letter-spacing: 3px;
        color: #FFB400;
        border: 3px solid var(--dark);
        position: relative;
        z-index: 1;
    }
</style>

<!-- ═══════════════ HERO ═══════════════ -->
<div class="about-hero text-center">
    <div class="container position-relative" style="z-index:1;">
        <div class="hero-line"></div>
        <h1 class="about-hero-title">ABOUT <span>US</span></h1>
        <p class="about-hero-sub">Redefining cinema — one ticket at a time</p>
    </div>
</div>

<!-- ═══════════════ STORY ═══════════════ -->
<div class="container py-5 my-4">
    <div class="row align-items-center g-5">
        <div class="col-lg-6 fade-up">
            <div class="section-tag">Our Story</div>
            <h2 class="story-heading mb-4">BORN FROM A<br>LOVE OF FILM</h2>
            <p class="story-body mb-3">
                Founded in 2023, MovieBook Pro started with a simple mission — make movie-going accessible, luxurious, and completely hassle-free. We believe cinema is not just about watching a film; it's about the immersive experience, the sound that shakes you, the picture that captivates you.
            </p>
            <p class="story-body mb-4">
                Today, we partner with top-tier theaters to bring you the latest blockbusters in IMAX, Dolby Atmos, and 4DX.
            </p>

            <div class="mt-3">
                <div class="feature-row">
                    <div class="feature-icon"><i class="fas fa-crown"></i></div>
                    <div>
                        <div class="feature-title">Premium Partnerships</div>
                        <div class="feature-desc">Exclusive access to the best seats in the house</div>
                    </div>
                </div>
                <div class="feature-row">
                    <div class="feature-icon"><i class="fas fa-headset"></i></div>
                    <div>
                        <div class="feature-title">24/7 Support</div>
                        <div class="feature-desc">Always here whenever you need us</div>
                    </div>
                </div>
                <div class="feature-row">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <div>
                        <div class="feature-title">Secure Booking</div>
                        <div class="feature-desc">Your payment and data are always protected</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 fade-up" style="transition-delay:0.2s">
            <div class="img-collage">
                <img class="img-a" src="https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&q=80&w=600" alt="Cinema">
                <img class="img-b" src="https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&q=80&w=600" alt="Theater">
                <div class="img-badge">EST. 2023</div>
            </div>
        </div>
    </div>
</div>

<div class="section-divider"></div>

<!-- ═══════════════ VISION / MISSION ═══════════════ -->
<div class="container pb-5">
    <div class="text-center mb-5 fade-up">
        <div class="section-tag justify-content-center">What Drives Us</div>
        <h2 class="story-heading">VISION &amp; MISSION</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-6 fade-up" style="transition-delay:0.1s">
            <div class="vm-card h-100">
                <div class="vm-icon"><i class="fas fa-eye"></i></div>
                <div class="vm-title">Our Vision</div>
                <p class="vm-text">To revolutionize the global entertainment industry by integrating cutting-edge technology with a user-centric design that feels effortless.</p>
            </div>
        </div>
        <div class="col-md-6 fade-up" style="transition-delay:0.2s">
            <div class="vm-card h-100">
                <div class="vm-icon"><i class="fas fa-bullseye"></i></div>
                <div class="vm-title">Our Mission</div>
                <p class="vm-text">To provide a seamless, secure, and delightful booking platform that connects audiences with the stories that move them.</p>
            </div>
        </div>
    </div>
</div>

<div class="section-divider"></div>

<!-- ═══════════════ TEAM ═══════════════ -->
<div class="container pb-5 mb-4">
    <div class="text-center mb-5 fade-up">
        <div class="section-tag justify-content-center">The People</div>
        <h2 class="story-heading">MEET THE TEAM</h2>
    </div>
    <div class="row g-4 justify-content-center">

        <div class="col-6 col-md-3 fade-up" style="transition-delay:0.2s">
            <div class="team-card">
                <div class="team-img-wrap">
                    <div class="team-img-wrap">
                        <div class="team-img-initials">M</div>
                    </div>
                </div>
                <div class="team-name">Marvi</div>
                <div class="team-role">Team Lead</div>
            </div>
        </div>

        <div class="col-6 col-md-3 fade-up" style="transition-delay:0.15s">
            <div class="team-card">
                <div class="team-img-wrap">
                    <div class="team-img-wrap">
                        <div class="team-img-initials">AH</div>
                    </div>
                </div>
                <div class="team-name">Asif Hussain</div>
                <div class="team-role">Team Member</div>
            </div>
        </div>

        
		<div class="col-6 col-md-3 fade-up" style="transition-delay:0.1s">
            <div class="team-card">
                <div class="team-img-wrap">
                    <a href="https://zaryab-soomro.web.app/">
                        <div class="team-img-wrap">
                            <div class="team-img-initials">ZS</div>
                        </div>
                    </a>
                </div>
                <div class="team-name">Zaryab Soomro</div>
                <div class="team-role">Team Member</div>
            </div>
        </div>
        <div class="col-6 col-md-3 fade-up" style="transition-delay:0.25s">
            <div class="team-card">
                <div class="team-img-wrap">
                    <div class="team-img-wrap">
                        <div class="team-img-initials">AH</div>
                    </div>
                </div>
                <div class="team-name">Syeda Ayesha Hassan</div>
                <div class="team-role">Team Member</div>
            </div>
        </div>

        <div class="col-6 col-md-3 fade-up" style="transition-delay:0.3s">
            <div class="team-card">
                <div class="team-img-wrap">
                    <div class="team-img-wrap">
                        <div class="team-img-initials">AW</div>
                    </div>
                </div>
                <div class="team-name">Abdul Wahid</div>
                <div class="team-role">Team Member</div>
            </div>
        </div>

        <div class="col-6 col-md-3 fade-up" style="transition-delay:0.35s">
            <div class="team-card">
                <div class="team-img-wrap">
                    <div class="team-img-wrap">
                        <div class="team-img-initials">MA</div>
                    </div>
                </div>
                <div class="team-name">Syed Moonis Afzal</div>
                <div class="team-role">Team Member</div>
            </div>
        </div>

        <div class="col-6 col-md-3 fade-up" style="transition-delay:0.4s">
            <div class="team-card">
                <div class="team-img-wrap">
                    <div class="team-img-wrap">
                        <div class="team-img-initials">IH</div>
                    </div>
                </div>
                <div class="team-name">Imdad Hussain</div>
                <div class="team-role">Team Member</div>
            </div>
        </div>

    </div>
</div>
<script>
    // Scroll fade-in
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) e.target.classList.add('visible');
        });
    }, {
        threshold: 0.15
    });
    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
</script>

<?php include_once '../includes/footer.php'; ?>