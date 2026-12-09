<?php
// "Related topics" block shown near the bottom of each subject page.
// The page being viewed is left out of the list automatically.
$mx_topics = array(
    'production-scheduling-software.php'    => array('fa-industry',        'Production Scheduling Software'),
    'manufacturing-scheduling-software.php' => array('fa-gears',           'Manufacturing Scheduling Software'),
    'manufacturing-scheduling.php'          => array('fa-book-open',       'Manufacturing Scheduling Guide'),
    'machine-scheduling.php'                => array('fa-gear',            'Machine Scheduling'),
    'print-scheduling-software.php'         => array('fa-print',           'Print Scheduling Software'),
    'planning-software.php'                 => array('fa-clipboard-list',  'Planning Software'),
    'capacity-planning-software.php'        => array('fa-chart-column',    'Capacity Planning Software'),
    'wallboard-scheduling.php'              => array('fa-chalkboard',      'Wallboard Scheduling'),
    'spreadsheet-scheduling.php'            => array('fa-table',           'Spreadsheet Scheduling'),
    'quickbooks-scheduling.php'             => array('fa-file-invoice-dollar', 'QuickBooks Scheduling'),
);
$mx_current = basename($_SERVER['PHP_SELF']);
?>
<section class="section-white">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">Related Topics</h2>
        </div>
        <div class="text-center">
            <?php foreach ($mx_topics as $mx_file => $mx_topic): if ($mx_file == $mx_current) continue; ?>
            <a href="<?php echo $mx_file; ?>" class="industry-pill text-decoration-none"><i class="fas <?php echo $mx_topic[0]; ?> me-2"></i><?php echo $mx_topic[1]; ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
