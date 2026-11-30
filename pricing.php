<?php
$page_title = "Pricing";
$page_description = "MaxScheduler pricing starts at $200/month. Simple, transparent pricing for scheduling software. Start your free trial today.";
$canonical_url = "https://maxscheduler.com/pricing.php";
include './snippets/header.php';
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="container">
        <h1>Simple, Transparent <span class="text-orange">Pricing</span></h1>
        <p>Choose the package that fits your operation. All prices in USD &bull; Cancel anytime &bull; Email support included.</p>
    </div>
</section>

<!-- MAIN PACKAGES -->
<section class="section-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Choose Your <span class="text-orange">Package</span></h2>
            <p style="color:#64748b; font-size:1.05rem;">Each package includes 4 users: 1 Scheduler + 3 Viewer/Editor users. Add more users as your team grows.</p>
        </div>
        <div class="row g-4 justify-content-center align-items-stretch">

            <!-- Basic -->
            <div class="col-md-6 col-lg-4">
                <div class="pricing-card h-100">
                    <h3 style="color:var(--navy); font-weight:700; margin-bottom:4px;">MaxScheduler Basic</h3>
                    <p style="color:#64748b; font-size:0.95rem; margin-bottom:24px;">Web-based scheduling for a single location</p>
                    <div class="price-amount">$200</div>
                    <div class="price-period">per month</div>
                    <ul class="pricing-features mt-4">
                        <li>Includes 4 users</li>
                        <li>1 Scheduler + 3 Viewer/Editor users</li>
                        <li>Access from desktops, tablets &amp; phones</li>
                        <li>Weekday email support (9am–5pm EST)</li>
                        <li>Per-site pricing for multiple locations</li>
                    </ul>
                    <a href="contact.php" class="btn btn-orange w-100 mt-auto">Get Started</a>
                </div>
            </div>

            <!-- Routing -->
            <div class="col-md-6 col-lg-4">
                <div class="pricing-card featured h-100">
                    <div class="featured-badge">Advanced</div>
                    <h3 style="color:var(--navy); font-weight:700; margin-bottom:4px;">MaxScheduler Routing</h3>
                    <p style="color:#64748b; font-size:0.95rem; margin-bottom:24px;">For complex jobs requiring multiple steps</p>
                    <div class="price-amount">$500</div>
                    <div class="price-period">per month</div>
                    <ul class="pricing-features mt-4">
                        <li>Includes 4 users</li>
                        <li>1 Scheduler + 3 Viewer/Editor users</li>
                        <li>Multi-step job routing &amp; tracking</li>
                        <li>Access from desktops, tablets &amp; phones</li>
                        <li>Weekday email support (9am–5pm EST)</li>
                        <li>Per-site pricing for multiple locations</li>
                    </ul>
                    <a href="contact.php" class="btn btn-orange w-100 mt-auto">Get Started</a>
                </div>
            </div>

            <!-- Custom -->
            <div class="col-md-6 col-lg-4">
                <div class="pricing-card h-100">
                    <h3 style="color:var(--navy); font-weight:700; margin-bottom:4px;">MaxScheduler Custom</h3>
                    <p style="color:#64748b; font-size:0.95rem; margin-bottom:24px;">Tailored to your specific requirements</p>
                    <div class="price-amount" style="font-size:2rem;">Contact Us</div>
                    <div class="price-period">custom pricing</div>
                    <ul class="pricing-features mt-4">
                        <li>Custom data bridges &amp; integrations</li>
                        <li>Specialized scheduling logic</li>
                        <li>On-premise / locally installed versions</li>
                        <li>Dedicated support &amp; implementation</li>
                        <li>Higher monthly subscription for custom support</li>
                    </ul>
                    <a href="contact.php" class="btn btn-orange w-100 mt-auto">Contact Us</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- PER-USER PRICING -->
<section class="section-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Per-User <span class="text-orange">Add-Ons</span></h2>
            <p style="color:#64748b; font-size:1.05rem;">Need more users? Add them to any package at the rates below.</p>
        </div>
        <div class="row g-4 justify-content-center">

            <div class="col-md-4 col-lg-3">
                <div class="pricing-card text-center">
                    <div class="feature-icon mx-auto mb-3"><i class="fas fa-eye"></i></div>
                    <h5 style="color:var(--navy); font-weight:700;">Viewer</h5>
                    <div class="price-amount" style="font-size:2.2rem;">$12</div>
                    <div class="price-period">per user / month</div>
                    <p style="color:#64748b; font-size:0.9rem; margin-top:12px;">Read-only access to the full schedule</p>
                </div>
            </div>

            <div class="col-md-4 col-lg-3">
                <div class="pricing-card text-center">
                    <div class="feature-icon mx-auto mb-3"><i class="fas fa-edit"></i></div>
                    <h5 style="color:var(--navy); font-weight:700;">Editor</h5>
                    <div class="price-amount" style="font-size:2.2rem;">$12</div>
                    <div class="price-period">per user / month</div>
                    <p style="color:#64748b; font-size:0.9rem; margin-top:12px;">Update job details &amp; status on the floor</p>
                </div>
            </div>

            <div class="col-md-4 col-lg-3">
                <div class="pricing-card text-center">
                    <div class="feature-icon mx-auto mb-3"><i class="fas fa-calendar-alt"></i></div>
                    <h5 style="color:var(--navy); font-weight:700;">Scheduler</h5>
                    <div class="price-amount" style="font-size:2.2rem;">$24</div>
                    <div class="price-period">per user / month</div>
                    <p style="color:#64748b; font-size:0.9rem; margin-top:12px;">Full drag-and-drop scheduling control</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Frequently Asked Questions</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item border-0 mb-3 rounded-3 shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button rounded-3 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" style="color:var(--navy);">
                                Is there a free trial?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color:#64748b;">Yes. Contact us and we'll set you up with a trial so you can evaluate MaxScheduler before committing. We're also happy to help you through the evaluation process for free.</div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 mb-3 rounded-3 shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-3 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" style="color:var(--navy);">
                                Can I add more users later?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color:#64748b;">Yes. You can add Scheduler, Editor, or Viewer users at any time as your team grows.</div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 mb-3 rounded-3 shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-3 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" style="color:var(--navy);">
                                Is there an installed/local version?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color:#64748b;">Yes. We offer an installed local version of MaxScheduler in case you don't want to rely on a hosted version. Contact us to learn more.</div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 mb-3 rounded-3 shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-3 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" style="color:var(--navy);">
                                What support is included?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color:#64748b;">Email support is included 9am–5pm EST, weekdays. We're knowledgeable about business scheduling and are happy to help you get set up and evaluate if MaxScheduler is the right fit.</div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 mb-3 rounded-3 shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-3 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" style="color:var(--navy);">
                                What if I just need desktop software?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color:#64748b;">If a subscription service isn't what you're looking for, we also offer a desktop version of MaxScheduler. Contact us to learn about desktop licensing options.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <h2>Ready to Get Started?</h2>
        <p>Contact us to start your free trial or ask any questions about pricing.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="contact.php" class="btn btn-orange btn-orange-lg">Contact Us &rarr;</a>
        </div>
        <p class="mt-3" style="color:rgba(255,255,255,0.5); font-size:0.9rem;">416-702-7387 &bull; sales@maxscheduler.com</p>
    </div>
</section>

<?php include './snippets/footer.php'; ?>
