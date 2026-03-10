<?php
$jobs = [
    ['title' => 'Junior Accountant', 'type' => 'Full Time', 'salary' => '₱25,000 - ₱30,000', 'desc' => 'Handle financial records and tax filings...', 'tags' => ['Accountancy', 'Excel', 'Quickbooks']],
    ['title' => 'Administrative Assistant', 'type' => 'Full Time', 'salary' => '₱16,000 - ₱20,000', 'desc' => 'Manage office schedules and documentation...', 'tags' => ['Admin', 'MS Office']]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Business & Admin Hub</title>
    <link rel="stylesheet" href="../assets/jobs.css"> <style> .search-header { border-bottom: 4px solid #198754; } .btn-search { background-color: #198754; color: white; } </style>
</head>
<body>
    <div class="container">
        <header class="search-header">
            <input type="text" placeholder="Search business jobs...">
            <button class="btn-search">SEARCH</button>
        </header>
        <main class="job-feed">
            <?php foreach ($jobs as $index => $job): ?>
            <div class="job-card">
                <h2><?php echo $job['title']; ?></h2>
                <p class="salary"><?php echo $job['salary']; ?></p>
                <p class="description"><?php echo $job['desc']; ?> 
                    <a href="../hubs/business.php?job_id=<?php echo $index; ?>">See More</a> </p>
                <div class="tags"><?php foreach ($job['tags'] as $tag): ?><span class="tag"><?php echo $tag; ?></span><?php endforeach; ?></div>
            </div>
            <?php endforeach; ?>
        </main>
    </div>
</body>
</html>