<?php
$page_title = "Machine Scheduling Software";
$page_description = "Schedule jobs on every machine with a visual, drag-and-drop machine schedule. See each machine's queue, balance the load, and keep operators informed.";
$canonical_url = "https://maxscheduler.com/machine-scheduling.php";
include './snippets/header.php';
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="container">
        <h1>Machine <span class="text-orange">Scheduling</span></h1>
        <p>Know what every machine is running now, what it runs next, and where there's room for one more job.</p>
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
                <h2 class="section-title">One Column per Machine</h2>
                <p class="topic-text">In MaxScheduler, each machine is a column on the schedule and each job is a colored block sized to its run time. One look tells you which machines are loaded, which are idle, and which jobs are at risk of finishing late.</p>
                <p class="topic-text">Moving work from a busy machine to an idle one is a drag and drop. Changing the order of a machine's queue is the same. Your operators, supervisors and sales team all see the change the moment you make it.</p>
                <ul class="topic-list">
                    <li>CNC mills and lathes, presses, saws, molders</li>
                    <li>Printing presses and finishing equipment</li>
                    <li>Lines, ovens, tanks and test stations</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <img src="./images/Adjust-Schedule-Layout.gif" alt="Machine columns on the MaxScheduler schedule" class="img-fluid rounded-3 shadow">
            </div>
        </div>
    </div>
</section>

<!-- PROBLEMS SOLVED -->
<section class="section-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Machine Scheduling Problems It Solves</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-scale-unbalanced"></i></div>
                    <h4>Unbalanced Load</h4>
                    <p>One machine is buried while another sits idle. The graphical view makes the imbalance obvious, and fixing it takes seconds.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-rotate"></i></div>
                    <h4>Too Many Changeovers</h4>
                    <p>Color jobs by material, tooling or color and group them together on each machine to cut setup time.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-person-running"></i></div>
                    <h4>Rush Orders</h4>
                    <p>See exactly which jobs a rush order would push back before you promise a date to the customer.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-question"></i></div>
                    <h4>"What's Next?"</h4>
                    <p>Operators check their machine's queue on a tablet or a shop floor screen instead of hunting down the supervisor.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-clock"></i></div>
                    <h4>Unknown Finish Times</h4>
                    <p>Set each job's duration per machine, and the schedule shows when it will really be done.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-route"></i></div>
                    <h4>Jobs on Several Machines</h4>
                    <p>MaxScheduler Routing schedules each step of a job on the machine that does it, in order.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIAL -->
<section class="section-dark">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="testimonial-card">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <p>"It's been a game changer for us. We've found nothing like MaxScheduler. It is the perfect tool for scheduling our production floor. It's robust and flexible."</p>
                    <div class="testimonial-author">Chris J. &mdash; Consumer Display Industry</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section-light">
    <div class="container" style="max-width:900px;">
        <div class="text-center mb-5">
            <h2 class="section-title">Machine Scheduling Questions</h2>
        </div>
        <div class="faq-item">
            <h5>Can I schedule people as well as machines?</h5>
            <p>Yes. A resource can be a machine, a person, a work centre or a door. Many customers mix them on one schedule.</p>
        </div>
        <div class="faq-item">
            <h5>How is it priced?</h5>
            <p>Pricing is based on sites and users, starting at $200 USD per month with 4 users. <a href="contact.php">Tell us</a> about your floor and we'll help you set it up.</p>
        </div>
    </div>
</section>

<!-- MORE -->
<section class="section-white">
    <div class="container" style="max-width:900px;">
        <h2 class="section-title">Getting Started With Machine Scheduling</h2>
        <p class="topic-text">Start by listing your machines in the order they sit on the floor, so the schedule reads like a walk through the shop. Next, add run times for your common jobs on each machine. Estimates are fine at first; you can refine them as you learn.</p>
        <p class="topic-text">Then choose what the colors mean. Customer, material and priority are popular choices. Finally, decide who schedules and who only views. Many shops put the schedule on a TV near the machines, so operators always know what is coming without asking.</p>

    </div>
</section>

<?php include './snippets/topic-links.php'; ?>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <h2>Put Every Machine on One Screen</h2>
        <p>Free 4-week trial. Bring your machine list and a few jobs, and we'll help you get started.</p>
        <a href="next-steps.php" class="btn btn-orange btn-orange-lg">Start Free Trial &rarr;</a>
    </div>
</section>

<?php include './snippets/footer.php'; ?>
