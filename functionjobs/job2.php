<?php
// job2.php - Service & Hospitality Hub Listing
$jobs = [
    [
        'title' => 'Hotel Front Desk Officer',
        'type' => 'Full Time',
        'posted' => '2026-03-06 10:00:00',
        'salary' => '₱18,000 - ₱22,000 Per Month',
        'desc' => 'We are looking for a professional Front Desk Officer to manage our reception area. You will be the first point of contact for our guests...',
        'tags' => ['Customer Service', 'Hotel Management', 'Reception']
    ],
    [
        'title' => 'Line Cook (Fine Dining)',
        'type' => 'Full Time',
        'posted' => '2026-03-06 09:30:00',
        'salary' => '₱20,000 - ₱25,000 Per Month',
        'desc' => 'Join our culinary team! We need a skilled Line Cook experienced in high-volume fine dining environments...',
        'tags' => ['Culinary Arts', 'Kitchen Operations', 'Food Safety']
    ],
    [
        'title' => 'Travel Consultant',
        'type' => 'Full Time',
        'posted' => '2026-03-06 08:45:00',
        'salary' => '₱16,000 - ₱20,000 + Commission',
        'desc' => 'Help our clients plan their dream vacations! We are looking for an enthusiastic Travel Consultant...',
        'tags' => ['Tourism', 'Sales', 'Ticketing']
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hanapbuhay - Service Hub</title>
    <link rel="stylesheet" href="../assets/jobs.css">
    <style>
        /* Yellow accent para sa Service Hub */
        .search-header { border-bottom: 4px solid #ffc107; }
        .btn-search { background-color: #ffc107; color: #333; }
        .badge { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
    </style>
</head>
<body>
<div class="container">
    <header class="search-header">
        <div class="search-input-wrapper">
            <input type="text" placeholder="Search service jobs..." value="">
        </div>
        <button class="btn-search">SEARCH</button>
    </header>

    <div class="main-layout">
        <aside class="sidebar">
            <h3>EMPLOYMENT TYPE</h3>
            <label><input type="checkbox" checked> FULL-TIME</label>
            <label><input type="checkbox" checked> PART-TIME</label>
            <label><input type="checkbox" checked> SEASONAL</label>
        </aside>

        <main class="job-feed">
            <p>Displaying <?php echo count($jobs); ?> Service & Hospitality roles</p>

            <?php foreach ($jobs as $index => $job): ?>
            <div class="job-card">
                <div class="job-header">
                    <h2><?php echo $job['title']; ?></h2>
                    <span class="badge"><?php echo $job['type']; ?></span>
                </div>
                <p class="salary"><?php echo $job['salary']; ?></p>
                <p class="description">
                    <?php echo $job['desc']; ?> 
                    <a href="../hubs/service.php?job_id=<?php echo $index; ?>" class="see-more">See More</a>
                </p>
                <div class="tags">
                    <?php foreach ($job['tags'] as $tag): ?>
                        <span class="tag"><?php echo $tag; ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?> 
        </main>
    </div>
</div>
</body>
</html>