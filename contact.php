<?php
$page_title = "Contact Us";
$page_description = "Contact MaxScheduler - call 416-702-7387 or email sales@maxscheduler.com. Based in Toronto, Ontario, Canada.";
$canonical_url = "https://maxscheduler.com/contact.php";
include './snippets/header.php';
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="container">
        <h1>Contact <span class="text-orange">Us</span></h1>
        <p>We're open to helping you evaluate MaxScheduler for free. Reach out and we'll point you in the right direction.</p>
    </div>
</section>

<!-- CONTACT METHODS -->
<section class="section-light">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="contact-card">
                    <div class="contact-icon"><i class="fas fa-phone"></i></div>
                    <h4>Phone</h4>
                    <p>Call us directly to discuss your scheduling needs.</p>
                    <a href="tel:4167027387" style="color:var(--orange); font-weight:700; font-size:1.2rem; text-decoration:none;">416-702-7387</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-card">
                    <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                    <h4>Sales</h4>
                    <p>Questions about pricing, trials or purchasing.</p>
                    <a href="mailto:sales@maxscheduler.com" style="color:var(--orange); font-weight:700; text-decoration:none;">sales@maxscheduler.com</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-card">
                    <div class="contact-icon"><i class="fas fa-life-ring"></i></div>
                    <h4>Support</h4>
                    <p>Technical support for existing customers. 9am–5pm EST, weekdays.</p>
                    <a href="mailto:support@maxscheduler.com" style="color:var(--orange); font-weight:700; text-decoration:none;">support@maxscheduler.com</a>
                </div>
            </div>
        </div>

        <!-- CONTACT FORM + ADDRESS -->
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="feature-card" style="padding:40px;">
                    <h3 style="color:var(--navy); font-weight:700; margin-bottom:24px;">Send Us a Message</h3>
                    <form action="form_process.php" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color:var(--navy);">First Name</label>
                                <input type="text" name="first_name" class="form-control form-control-lg" placeholder="Your first name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color:var(--navy);">Last Name</label>
                                <input type="text" name="last_name" class="form-control form-control-lg" placeholder="Your last name" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold" style="color:var(--navy);">Email Address</label>
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="your@email.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold" style="color:var(--navy);">Phone (optional)</label>
                                <input type="tel" name="phone" class="form-control form-control-lg" placeholder="Your phone number">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold" style="color:var(--navy);">Company</label>
                                <input type="text" name="company" class="form-control form-control-lg" placeholder="Your company name">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold" style="color:var(--navy);">Industry</label>
                                <select name="industry" class="form-select form-select-lg">
                                    <option value="">Select your industry...</option>
                                    <option>Manufacturing</option>
                                    <option>Print Shop</option>
                                    <option>Job Shop</option>
                                    <option>Warehousing</option>
                                    <option>Delivery / Logistics</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold" style="color:var(--navy);">Message</label>
                                <textarea name="message" class="form-control" rows="5" placeholder="Tell us about your scheduling challenges..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-orange btn-orange-lg w-100">Send Message &rarr;</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <!-- Address -->
                <div class="feature-card mb-4" style="padding:32px;">
                    <div class="feature-icon mb-3"><i class="fas fa-map-marker-alt"></i></div>
                    <h4 style="color:var(--navy);">Our Office</h4>
                    <p style="color:#475569; line-height:1.9;">
                        MaxScheduler.com<br>
                        408 - 35 Walmer Rd.<br>
                        Toronto, Ontario, Canada<br>
                        M5R-2X3
                    </p>
                </div>

                <!-- Hours -->
                <div class="feature-card mb-4" style="padding:32px;">
                    <div class="feature-icon mb-3"><i class="fas fa-clock"></i></div>
                    <h4 style="color:var(--navy);">Support Hours</h4>
                    <p style="color:#475569; line-height:1.9;">
                        Monday – Friday<br>
                        9:00 AM – 5:00 PM (EST)<br>
                        <span style="color:var(--orange); font-weight:600;">Email support included with all plans</span>
                    </p>
                </div>

                <!-- Free Evaluation -->
                <div style="background:var(--navy); border-radius:16px; padding:32px; color:white;">
                    <i class="fas fa-handshake" style="font-size:2rem; color:var(--orange); margin-bottom:16px; display:block;"></i>
                    <h4 style="color:white; font-weight:700;">Free Evaluation Help</h4>
                    <p style="color:rgba(255,255,255,0.75); line-height:1.7;">If you're evaluating MaxScheduler, we're happy to help — for free. We'll listen to your scheduling challenges and point you in the right direction, even if MaxScheduler isn't the right fit.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <h2>Not Sure Where to Start?</h2>
        <p>Call us at 416-702-7387 and we'll walk you through everything.</p>
        <a href="tel:4167027387" class="btn btn-orange btn-orange-lg"><i class="fas fa-phone me-2"></i>416-702-7387</a>
    </div>
</section>

<?php include './snippets/footer.php'; ?>
