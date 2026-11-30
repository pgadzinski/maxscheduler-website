<?php
$page_title = "Features";
$page_description = "Explore MaxScheduler features including drag-and-drop scheduling, graphical Gantt charts, data import, user profiles, color-coded jobs and more.";
$canonical_url = "https://maxscheduler.com/features.php";
include './snippets/header.php';
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="container">
        <h1>MaxScheduler <span class="text-orange">Features</span></h1>
        <p>Everything you need to schedule your operations — nothing you don't. Simple, powerful, and built for real businesses.</p>
    </div>
</section>

<!-- FEATURES GRID -->
<section class="section-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-grip-horizontal"></i></div>
                    <h4>Drag &amp; Drop Scheduling</h4>
                    <p>Schedule jobs by dragging them from the list view to their position on the schedule. Rescheduling is just as easy — drag to the new time slot.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-chart-gantt"></i></div>
                    <h4>Graphical Schedule</h4>
                    <p>A visual Gantt-style schedule gives you an intuitive overview of your entire operation. Spot bottlenecks and free capacity at a glance.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-list"></i></div>
                    <h4>List View</h4>
                    <p>Jobs to be scheduled are shown in the List View with Excel-like features: column sorting and data searching to find jobs quickly.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-palette"></i></div>
                    <h4>Color-Coded Jobs</h4>
                    <p>Assign colors to jobs based on any attribute — customer, priority, job type, status. Make your schedule visually intuitive at a glance.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-users"></i></div>
                    <h4>User Profiles</h4>
                    <p>Three user roles: <strong>Schedulers</strong> make any change, <strong>Editors</strong> update job details only, <strong>Viewers</strong> see the schedule. Control access with ease.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-file-import"></i></div>
                    <h4>Data Import</h4>
                    <p>Import job data from spreadsheets, ERP, MRP, WMS, QuickBooks and more. Works with Zapier for automatic data sync with hundreds of apps.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-cloud"></i></div>
                    <h4>Cloud-Based Access</h4>
                    <p>Access your schedule through any web browser on computer, laptop, tablet or smartphone. Your data is always available, always up to date.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-lock"></i></div>
                    <h4>Protected Schedule</h4>
                    <p>Your schedule is secured behind a login screen. Control exactly who sees what with user-level permissions and role-based access.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-info-circle"></i></div>
                    <h4>Job Status Tracking</h4>
                    <p>A job status screen lets you search and view all job details — whether a job is scheduled, in progress, or completed.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-clock"></i></div>
                    <h4>Job Duration</h4>
                    <p>Define how long each job takes on each resource. MaxScheduler uses this to help you plan capacity and meet delivery deadlines.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-layer-group"></i></div>
                    <h4>Job Queue Management</h4>
                    <p>Manage queues of work in front of each machine or resource. See what's coming up and plan ahead with confidence.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-tags"></i></div>
                    <h4>Job Attributes</h4>
                    <p>Track as many job attributes as you need. MaxScheduler is flexible — no mandatory fields to fill in, unlike rigid ERP and MRP systems.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-route"></i></div>
                    <h4>Job Routing</h4>
                    <p>Route scheduling support for jobs that break into multiple tasks across different resources. Ideal for print shops and complex manufacturing workflows.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-sliders"></i></div>
                    <h4>Customizable Layout</h4>
                    <p>Adjust the schedule display to match your workflow. Configure resources, columns, time scales and display attributes to suit your business.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-file-export"></i></div>
                    <h4>Export Schedule Data</h4>
                    <p>Export schedule data to spreadsheets and other formats. Share schedule information with team members who don't have a MaxScheduler login.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SCREENSHOT SECTION -->
<section class="section-dark">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="section-title">The Schedule Screen</h2>
                <p class="section-subtitle">The main screen shows a graphical schedule in the top portion and a List View at the bottom. Jobs are scheduled by dragging from the List View to the schedule — it's that simple.</p>
                <ul style="color:rgba(255,255,255,0.8); line-height:2.2; padding-left:1.2rem;">
                    <li>Resources displayed as columns (machines, people, etc.)</li>
                    <li>Jobs displayed as color-coded blocks</li>
                    <li>Scroll through time with ease</li>
                    <li>Adjust layout to match your workflow</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <img src="./images/SchedulingScreenCloseUp-web.png" alt="MaxScheduler web scheduling screen" class="img-fluid rounded-3 shadow">
            </div>
        </div>
    </div>
</section>

<!-- ZAPIER INTEGRATION -->
<section class="section-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="./images/Zapier.png" alt="MaxScheduler Zapier integration" class="img-fluid rounded-3 shadow">
            </div>
            <div class="col-lg-6">
                <div class="feature-icon mb-3"><i class="fas fa-bolt"></i></div>
                <h2 class="section-title">Easy Data Import with Zapier</h2>
                <p style="color:#475569; font-size:1.05rem; line-height:1.8;">MaxScheduler works with Zapier, connecting it to over 5,000 apps. Automatically import job data from your accounting system, ERP, CRM, or any other software — eliminating manual data entry and the errors that come with it.</p>
                <a href="use-cases.php" class="btn btn-orange mt-3">See Integration Examples</a>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <h2>See All Features in Action</h2>
        <p>Watch our video walkthroughs or start a free trial to explore MaxScheduler yourself.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="videos.php" class="btn btn-orange btn-orange-lg">Watch Videos</a>
            <a href="next-steps.php" class="btn-outline-light-custom btn-orange-lg">Start Free Trial</a>
        </div>
    </div>
</section>

<?php include './snippets/footer.php'; ?>
