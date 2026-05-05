<?php include_once '../includes/index_header.php'; ?>

<?php
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $subject && $message) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            try {
                // Make sure $pdo or $conn is available from your includes
                // Using PDO example — adjust to match your DB connection variable
                $stmt = $pdo->prepare(
                    "INSERT INTO contact_messages (name, email, subject, message, created_at)
                     VALUES (:name, :email, :subject, :message, NOW())"
                );
                $stmt->execute([
                    ':name'    => htmlspecialchars($name),
                    ':email'   => htmlspecialchars($email),
                    ':subject' => htmlspecialchars($subject),
                    ':message' => htmlspecialchars($message),
                ]);
                $success_message = 'Your message has been sent successfully!';
            } catch (Exception $e) {
                $error_message = 'Something went wrong. Please try again later.';
            }
        } else {
            $error_message = 'Please enter a valid email address.';
        }
    } else {
        $error_message = 'All fields are required.';
    }
}
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap');

    :root {
        --gold: #FFB400;
        --gold-dim: rgba(255, 180, 0, 0.15);
        --dark: #0a0a0f;
        --card-bg: #111118;
        --text-dim: rgba(255, 255, 255, 0.45);
    }

    body { background: var(--dark); }

    /* ── HERO ── */
    .contact-hero {
        position: relative;
        min-height: 520px;
        display: flex;
        align-items: center;
        overflow: hidden;
        background: var(--dark);
    }

    .contact-hero::before {
        content: 'CONTACT';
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
        0%, 100% { opacity: 0.4; }
        50%       { opacity: 1; }
    }

    .contact-hero-title {
        font-family: 'Bebas Neue', sans-serif;
        font-size: clamp(60px, 10vw, 110px);
        letter-spacing: 8px;
        line-height: 0.9;
        color: #fff;
        position: relative;
        z-index: 1;
    }

    .contact-hero-title span {
        -webkit-text-stroke: 2px var(--gold);
        color: transparent;
    }

    .contact-hero-sub {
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

    /* ── SECTION TAG ── */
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

    /* ── CONTACT INFO CARDS ── */
    .info-card {
        background: var(--card-bg);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 16px;
        padding: 28px 24px;
        display: flex;
        align-items: flex-start;
        gap: 18px;
        transition: border-color 0.3s, transform 0.3s;
        position: relative;
        overflow: hidden;
    }

    .info-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 3px;
        background: linear-gradient(to right, var(--gold), transparent);
        opacity: 0;
        transition: opacity 0.3s;
    }

    .info-card:hover {
        border-color: rgba(255, 180, 0, 0.2);
        transform: translateY(-4px);
    }

    .info-card:hover::before { opacity: 1; }

    .info-icon {
        width: 50px;
        height: 50px;
        min-width: 50px;
        background: var(--gold-dim);
        border: 1px solid rgba(255, 180, 0, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gold);
        font-size: 1.1rem;
    }

    .info-label {
        font-family: 'Outfit', sans-serif;
        font-size: 0.68rem;
        font-weight: 600;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 6px;
    }

    .info-value {
        font-family: 'Outfit', sans-serif;
        font-weight: 400;
        font-size: 0.95rem;
        color: rgba(255, 255, 255, 0.75);
        line-height: 1.6;
    }

    /* ── FORM CARD ── */
    .form-card {
        background: var(--card-bg);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 20px;
        padding: 44px 40px;
        position: relative;
        overflow: hidden;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 3px;
        background: linear-gradient(to right, var(--gold), transparent 60%);
    }

    .form-label {
        font-family: 'Outfit', sans-serif;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--text-dim);
        margin-bottom: 8px;
        display: block;
    }

    .form-control-cinema {
        width: 100%;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 10px;
        padding: 14px 18px;
        font-family: 'Outfit', sans-serif;
        font-size: 0.92rem;
        font-weight: 300;
        color: #fff;
        outline: none;
        transition: border-color 0.3s, background 0.3s;
        box-sizing: border-box;
    }

    .form-control-cinema::placeholder {
        color: rgba(255, 255, 255, 0.2);
    }

    .form-control-cinema:focus {
        border-color: rgba(255, 180, 0, 0.45);
        background: rgba(255, 180, 0, 0.04);
    }

    textarea.form-control-cinema {
        resize: vertical;
        min-height: 140px;
    }

    .btn-cinema {
        background: var(--gold);
        color: #000;
        font-family: 'Bebas Neue', sans-serif;
        font-size: 1.1rem;
        letter-spacing: 3px;
        border: none;
        border-radius: 10px;
        padding: 16px 48px;
        cursor: pointer;
        transition: background 0.3s, transform 0.2s, box-shadow 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-cinema:hover {
        background: #ffc933;
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(255, 180, 0, 0.3);
    }

    .btn-cinema:active { transform: translateY(0); }

    /* ── MAP ── */
    .map-wrapper {
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(255, 180, 0, 0.15);
        position: relative;
    }

    .map-wrapper iframe {
        display: block;
        width: 100%;
        height: 380px;
        border: none;
        filter: grayscale(30%) invert(5%);
    }

    /* ── ALERTS ── */
    .alert-cinema {
        border-radius: 10px;
        padding: 14px 20px;
        font-family: 'Outfit', sans-serif;
        font-size: 0.88rem;
        font-weight: 400;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .alert-cinema.success {
        background: rgba(34, 197, 94, 0.1);
        border: 1px solid rgba(34, 197, 94, 0.25);
        color: #4ade80;
    }

    .alert-cinema.error {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.25);
        color: #f87171;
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
</style>

<!-- ═══════════════ HERO ═══════════════ -->
<div class="contact-hero text-center">
    <div class="container position-relative" style="z-index:1;">
        <div class="hero-line"></div>
        <h1 class="contact-hero-title">CONTACT <span>US</span></h1>
        <p class="contact-hero-sub">We'd love to hear from you — anytime</p>
    </div>
</div>

<!-- ═══════════════ INFO CARDS ═══════════════ -->
<div class="container py-5 fade-up">
    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div>
                    <div class="info-label">Our Location</div>
                    <div class="info-value">Cineplex Tower, Block 5<br>Clifton, Karachi, Pakistan</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon"><i class="fas fa-envelope"></i></div>
                <div>
                    <div class="info-label">Email Us</div>
                    <div class="info-value">support@moviebookpro.com<br>info@moviebookpro.com</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                <div>
                    <div class="info-label">Call Us</div>
                    <div class="info-value">+92 21 3456 7890<br>Mon–Sat, 9 AM – 9 PM</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section-divider"></div>

<!-- ═══════════════ FORM + MAP ═══════════════ -->
<div class="container pb-5 mb-4">
    <div class="row g-5 align-items-start">

        <!-- FORM -->
        <div class="col-lg-7 fade-up">
            <div class="section-tag">Get In Touch</div>
            <h2 class="story-heading mb-4">SEND US A<br>MESSAGE</h2>

            <div class="form-card">

                <?php if ($success_message): ?>
                <div class="alert-cinema success">
                    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success_message) ?>
                </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                <div class="alert-cinema error">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error_message) ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="name" class="form-control-cinema"
                                   placeholder="e.g. Zaryab Soomro"
                                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control-cinema"
                                   placeholder="you@example.com"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                   required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control-cinema"
                                   placeholder="What's this about?"
                                   value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>"
                                   required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Your Message</label>
                            <textarea name="message" class="form-control-cinema"
                                      placeholder="Write your message here..."
                                      required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="btn-cinema">
                                <i class="fas fa-paper-plane" style="font-size:0.9rem;"></i>
                                SEND MESSAGE
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- MAP -->
        <div class="col-lg-5 fade-up" style="transition-delay:0.2s;">
            <div class="section-tag">Find Us</div>
            <h2 class="story-heading mb-4">OUR<br>LOCATION</h2>

            <div class="map-wrapper mb-4">
                <!-- Replace the src URL with your actual address embed from Google Maps -->
                <!-- Go to maps.google.com → search address → Share → Embed a map → copy src -->
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3619.9182555882!2d67.02996!3d24.8260!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e06651d4bbf%3A0x9cf92f44555a0c23!2sClifton%2C%20Karachi%2C%20Karachi%20City%2C%20Sindh%2C%20Pakistan!5e0!3m2!1sen!2s!4v1700000000000"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <!-- Quick contact note -->
            <div class="info-card">
                <div class="info-icon"><i class="fas fa-clock"></i></div>
                <div>
                    <div class="info-label">Working Hours</div>
                    <div class="info-value">
                        Monday – Friday: 9:00 AM – 9:00 PM<br>
                        Saturday: 10:00 AM – 7:00 PM<br>
                        Sunday: Closed
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) e.target.classList.add('visible');
        });
    }, { threshold: 0.1 });
    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
</script>

<?php include_once '../includes/footer.php'; ?>
