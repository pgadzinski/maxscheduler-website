<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' | MaxScheduler' : 'MaxScheduler - Scheduling Software for Manufacturers & Printers'; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? htmlspecialchars($page_description) : 'Easy to use web-based scheduling software for manufacturing, job shops, printers and warehousing.'; ?>">
    <?php if (isset($canonical_url)): ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>" />
    <?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="./css/style.css" rel="stylesheet">
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-XXV1FS6XC4"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-XXV1FS6XC4');
    </script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark nav-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <span class="brand-max">Max</span><span class="brand-scheduler"> Scheduler</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto me-3">
                <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF'])=='index.php')?'active':''; ?>" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF'])=='benefits.php')?'active':''; ?>" href="benefits.php">Benefits</a></li>
                <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF'])=='features.php')?'active':''; ?>" href="features.php">Features</a></li>
                <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF'])=='videos.php')?'active':''; ?>" href="videos.php">Videos</a></li>
                <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF'])=='use-cases.php')?'active':''; ?>" href="use-cases.php">Use Cases</a></li>
                <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF'])=='pricing.php')?'active':''; ?>" href="pricing.php">Pricing</a></li>
                <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF'])=='about.php')?'active':''; ?>" href="about.php">About Us</a></li>
                <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF'])=='contact.php')?'active':''; ?>" href="contact.php">Contact</a></li>
            </ul>
            <a href="next-steps.php" class="btn btn-orange">Free Trial</a>
        </div>
    </div>
</nav>
