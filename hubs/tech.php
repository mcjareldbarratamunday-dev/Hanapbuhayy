<?php
// hubs/tech.php
$job_id = $_GET['job_id'] ?? 0; 

$jobs = [
    0 => [
        'title' => 'Wordpress Web Developer',
        'type' => 'Full Time',
        'wage' => '280Php - 300Php Per Hour',
        'hours' => '40 Hours',
        'date' => 'Mar 6, 2026',
        'overview' => 'We are looking for a full-time web developer to build and maintain WordPress sites.'
    ],
    1 => [
        'title' => 'Web Developer (E-Commerce Experience)',
        'type' => 'Any',
        'wage' => '$6 - $10 (depending on exp)',
        'hours' => 'TBD',
        'date' => 'Mar 6, 2026',
        'overview' => 'Inner Fire was founded by Vish & Mae — partners in life and business. We are building intentionally small teams with high standards.'
    ],
    2 => [
        'title' => 'Web Developer - Woocommerce',
        'type' => 'Full Time',
        'wage' => '$4 - $8 Per Hour',
        'hours' => '40 Hours',
        'date' => 'Mar 6, 2026',
        'overview' => 'We are looking for a skilled WooCommerce Developer to take ownership of our eCommerce platforms.'
    ]
];

$selected_job = $jobs[$job_id] ?? $jobs[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $selected_job['title']; ?> | HanapBuhay</title>
    <link rel="stylesheet" href="../assets/tech.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <div class="logo"><span class="logo-text">HanapBuhay</span></div>
        <div class="nav-links">
            <button class="btn-find" onclick="window.location.href='../jobs.php'">FIND JOBS</button>
        </div>
    </div>
</nav>

<div class="header-blue">
    <h1><?php echo $selected_job['title']; ?></h1>
    <p>Please use the details below to apply for this position.</p>
</div>

<div class="meta-container">
    <div class="meta-box">
        <span>💼</span>
        <div class="meta-text"><small>TYPE OF WORK</small><strong><?php echo $selected_job['type']; ?></strong></div>
    </div>
    <div class="meta-box">
        <span>💰</span>
        <div class="meta-text"><small>WAGE / SALARY</small><strong><?php echo $selected_job['wage']; ?></strong></div>
    </div>
    <div class="meta-box">
        <span>🕒</span>
        <div class="meta-text"><small>HOURS PER WEEK</small><strong><?php echo $selected_job['hours']; ?></strong></div>
    </div>
    <div class="meta-box">
        <span>📅</span>
        <div class="meta-text"><small>DATE UPDATED</small><strong><?php echo $selected_job['date']; ?></strong></div>
    </div>
</div>

<div class="container">
    <div class="content-box">
        <div class="box-header"><h3>📝 JOB OVERVIEW</h3></div>
        <div class="section">
            <h4>Who We Are:</h4>
            <p><?php echo $selected_job['overview']; ?></p>
            <ul>
                <li>Small team</li><li>High standards</li><li>Real relationships</li>
            </ul>
        </div>

        <div class="section">
            <h4>How to Apply:</h4>
            <p>Subject line: <b><?php echo $selected_job['title']; ?> Application - Name</b></p>
            <p>Start your application with <b>INNERFIRE</b>.</p>
        </div>

        <div class="back-footer">
            <a href="../jobs.php" class="btn-back">Go Back to Jobs</a>
        </div>
    </div>
</div>
</body>
</html>