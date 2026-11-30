<?php
$page_title = "Free Trial – Next Steps";
$page_description = "Request a free 4-week trial of MaxScheduler. Choose Basic or Routing and get started today.";
$canonical_url = "https://maxscheduler.com/next-steps.php";
include './snippets/header.php';
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="container">
        <h1>Next Steps to Better <span class="text-orange">Scheduling</span></h1>
        <p>Get a free 4-week trial or speak with a scheduling expert — no obligation.</p>
    </div>
</section>

<!-- MAIN CONTENT -->
<section class="section-light">
    <div class="container">
        <div class="row g-5 align-items-start">

            <!-- Left: Contact -->
            <div class="col-lg-5">
                <div class="feature-card h-100">
                    <div class="feature-icon mb-4"><i class="fas fa-phone-alt"></i></div>
                    <h3 style="color:var(--navy); font-weight:700; margin-bottom:16px;">Want to Chat?</h3>
                    <p style="color:#475569; line-height:1.8;">Get a free consultation from a scheduling expert. We're happy to walk you through MaxScheduler and answer any questions before you commit.</p>
                    <div class="mt-4" style="line-height:2.4;">
                        <div>
                            <i class="fas fa-phone" style="color:var(--orange); width:20px;"></i>
                            <a href="tel:4167027387" style="color:var(--navy); font-weight:600; text-decoration:none;">416-702-7387</a>
                        </div>
                        <div>
                            <i class="fas fa-envelope" style="color:var(--orange); width:20px;"></i>
                            <a href="mailto:support@MaxScheduler.com" style="color:var(--navy); font-weight:600; text-decoration:none;">support@MaxScheduler.com</a>
                        </div>
                    </div>

                    <hr style="margin:32px 0; border-color:#e2e8f0;">

                    <h5 style="color:var(--navy); font-weight:700; margin-bottom:12px;">About the Free Trial</h5>
                    <p style="color:#475569; line-height:1.8;">We offer a free trial that lasts 4 weeks. Choose from:</p>
                    <ul style="color:#475569; line-height:2.2; padding-left:1.2rem;">
                        <li><strong>Basic</strong> — for independent jobs at a single location</li>
                        <li><strong>Routing</strong> — for jobs that break out into multiple connected steps (e.g. a product requiring 5 connected production steps)</li>
                    </ul>
                    <p style="color:#475569;">Check out our <a href="videos.php" style="color:var(--orange); font-weight:600;">Videos page</a> for full explanations of each.</p>
                </div>
            </div>

            <!-- Right: Form -->
            <div class="col-lg-7">
                <div class="feature-card">
                    <h3 style="color:var(--navy); font-weight:700; margin-bottom:8px;">Free Trial Request</h3>
                    <p style="color:#64748b; margin-bottom:28px;">Fill in the form below and we'll get you set up. Fields marked * are required.</p>

                    <form action="https://formsubmit.co/pgadzinski23@gmail.com" method="POST">
                        <!-- formsubmit.co config -->
                        <input type="hidden" name="_subject" value="MaxScheduler Free Trial Request">
                        <input type="hidden" name="_captcha" value="false">
                        <input type="text" name="_honey" style="display:none">

                        <div class="mb-4">
                            <label class="form-label fw-bold" style="color:var(--navy);">Name *</label>
                            <input type="text" name="Name" class="form-control form-control-lg" placeholder="Your full name" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold" style="color:var(--navy);">Email *</label>
                            <input type="email" name="Email" class="form-control form-control-lg" placeholder="your@email.com" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold" style="color:var(--navy);">Company</label>
                            <input type="text" name="Company" class="form-control form-control-lg" placeholder="Your company name">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold" style="color:var(--navy);">Trial Type</label>
                            <div class="mt-2">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="Trial Type" value="Basic" id="trialBasic">
                                    <label class="form-check-label" for="trialBasic" style="color:#475569;">
                                        <strong>Basic</strong> — independent jobs ($200/month)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="Trial Type" value="Routing" id="trialRouting">
                                    <label class="form-check-label" for="trialRouting" style="color:#475569;">
                                        <strong>Routing</strong> — multi-step jobs ($500/month)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-4">
                            <button type="submit" class="btn btn-orange btn-orange-lg">Submit Trial Request</button>
                            <button type="reset" class="btn btn-outline-secondary btn-lg">Reset</button>
                        </div>

                        <p class="mt-3" style="color:#94a3b8; font-size:0.9rem;">
                            Or email us directly at <a href="mailto:support@MaxScheduler.com" style="color:var(--orange);">support@MaxScheduler.com</a>
                        </p>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <h2>Questions Before You Start?</h2>
        <p>We're happy to walk you through MaxScheduler before you commit to a trial.</p>
        <a href="contact.php" class="btn btn-orange btn-orange-lg">Contact Us &rarr;</a>
        <p class="mt-3" style="color:rgba(255,255,255,0.5); font-size:0.9rem;">416-702-7387 &bull; sales@maxscheduler.com</p>
    </div>
</section>

<?php include './snippets/footer.php'; ?>
