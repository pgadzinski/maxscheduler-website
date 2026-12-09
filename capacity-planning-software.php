<?php
$page_title = "Capacity Planning Software";
$page_description = "Visual capacity planning software for manufacturers and printers. See free capacity and bottlenecks on every resource, and quote delivery dates with confidence.";
$canonical_url = "https://maxscheduler.com/capacity-planning-software.php";
include './snippets/header.php';
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="container">
        <h1>Capacity <span class="text-orange">Planning Software</span></h1>
        <p>See where you have room for more work, and where you don't, before you promise a delivery date.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap mt-4">
            <a href="next-steps.php" class="btn btn-orange btn-orange-lg">Start Free Trial &rarr;</a>
        </div>
    </div>
</section>

<!-- INTRO -->
<section class="section-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="section-title">Capacity You Can See</h2>
                <p class="topic-text">Capacity planning answers a simple question: can we do this work by this date with the resources we have? Reports and percentages can answer it, but most planners understand capacity faster when they can see it.</p>
                <p class="topic-text">MaxScheduler shows every resource as a column on a graphical schedule. Each job is a block sized to how long it takes on that resource. Gaps are free capacity. Long stacks are bottlenecks. When sales asks whether you can take a new order, you can look and answer.</p>
            </div>
            <div class="col-lg-6">
                <img src="./images/Adjust-Schedule-Display-Attributes.gif" alt="Visual capacity on the MaxScheduler schedule" class="img-fluid rounded-3 shadow">
            </div>
        </div>
    </div>
</section>

<!-- HOW -->
<section class="section-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">How MaxScheduler Helps You Plan Capacity</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-clock"></i></div>
                    <h4>Durations per Resource</h4>
                    <p>A job can take longer on an older machine than a newer one. Set durations per resource so the load you see is the load you have.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-magnifying-glass-chart"></i></div>
                    <h4>Spot Bottlenecks</h4>
                    <p>The resource with the longest queue limits your whole operation. The graphical schedule shows you which one it is.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-arrows-left-right"></i></div>
                    <h4>Rebalance the Load</h4>
                    <p>Move jobs from overloaded resources to ones with free capacity by dragging, and see the new finish times right away.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-calendar-check"></i></div>
                    <h4>Quote Realistic Dates</h4>
                    <p>Check the schedule before you commit, so sales promises dates production can actually meet.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-list"></i></div>
                    <h4>See the Backlog</h4>
                    <p>Unscheduled jobs wait in the List View, sortable by due date, so you know what still needs a slot.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-file-export"></i></div>
                    <h4>Export for Analysis</h4>
                    <p>Export schedule data to a spreadsheet when you want to total hours or share the load with management.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TIPS -->
<section class="section-white">
    <div class="container" style="max-width:900px;">
        <h2 class="section-title">Three Capacity Planning Tips</h2>
        <ol class="topic-list">
            <li><strong>Plan around the bottleneck.</strong> An hour lost there is an hour lost for the whole plant.</li>
            <li><strong>Use real run times.</strong> Update durations when you learn a job takes longer than quoted.</li>
            <li><strong>Leave a buffer.</strong> A schedule filled to 100% has no room for rush orders or breakdowns.</li>
        </ol>
    </div>
</section>

<!-- TESTIMONIAL -->
<section class="section-dark">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="testimonial-card">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <p>"We've been using MaxScheduler for several years now. It is the quickest, simplest way for us to schedule our small manufacturing plant. It's been a game changer for us."</p>
                    <div class="testimonial-author">Chris J. &mdash; Consumer Display Industry</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MORE -->
<section class="section-light">
    <div class="container" style="max-width:900px;">
        <h2 class="section-title">Capacity Planning for Smaller Shops</h2>
        <p class="topic-text">Formal capacity requirements planning, as found in MRP systems, depends on accurate routings, bills of materials and standard times for every part. Many small and mid-sized shops don't have that data, and building it can take years.</p>
        <p class="topic-text">A visual approach lets you start with what you know today. Put your resources on the schedule, give jobs your best estimate of run time, and you already have a useful picture of your load. Refine the durations as you go, and the picture gets sharper every week.</p>

    </div>
</section>

<?php include './snippets/topic-links.php'; ?>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <h2>See Your Capacity at a Glance</h2>
        <p>Start a free 4-week trial, or call 416-702-7387 and we'll walk you through it.</p>
        <a href="next-steps.php" class="btn btn-orange btn-orange-lg">Start Free Trial &rarr;</a>
    </div>
</section>

<?php include './snippets/footer.php'; ?>
