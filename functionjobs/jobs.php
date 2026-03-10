<?php
// jobs.php - Tech & Digital Hub Listing
$jobs = [
    [
        'title' => 'Wordpress Web Developer',
        'type' => 'Full Time',
        'posted' => '2026-03-06 20:43:45',
        'salary' => '280Php - 300Php Per Hour',
        'desc' => 'We are looking for a full-time web developer. If you love to build web sites and web applications...',
        'tags' => ['Laravel', 'Wordpress', 'MySQL']
    ],
    [
        'title' => 'Web Developer (E-Commerce Experience)',
        'type' => 'Any',
        'posted' => '2026-03-06 14:44:59',
        'salary' => '$6 - $10 (depending on exp)',
        'desc' => 'Inner Fire was founded by Vish & Mae — partners in life and business. We are building intentionally...',
        'tags' => ['Shopify', 'PHP', 'E-commerce']
    ],
    [
        'title' => 'Web Developer - Woocommerce',
        'type' => 'Full Time',
        'posted' => '2026-03-06 11:40:58',
        'salary' => '$4 - $8 Per Hour',
        'desc' => 'We are looking for a skilled WooCommerce Developer to join our team full-time and take ownership...',
        'tags' => ['Email Marketing', 'Web Design', 'Woocommerce']
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hanapbuhay - Tech Hub</title>
    <link rel="stylesheet" href="../assets/jobs.css">
</head>
<body>
<div class="container">
    <header class="search-header">
        <div class="search-input-wrapper">
            <input type="text" placeholder="Search tech jobs..." value="<?php echo $_GET['hub'] ?? ''; ?>">
        </div>
        <button class="btn-search">SEARCH</button>
    </header>

    <div class="main-layout">
        <aside class="sidebar">
            <h3>EMPLOYMENT TYPE</h3>
            <label><input type="checkbox" checked> GIG</label>
            <label><input type="checkbox" checked> PART-TIME</label>
            <label><input type="checkbox" checked> FULL-TIME</label>
        </aside>

        <main class="job-feed">
            <p>Displaying <?php echo count($jobs); ?> Tech & Digital roles</p>

            <?php foreach ($jobs as $index => $job): ?>
            <div class="job-card">
                <div class="job-header">
                    <h2><?php echo $job['title']; ?></h2>
                    <span class="badge"><?php echo $job['type']; ?></span>
                </div>
                <p class="salary"><?php echo $job['salary']; ?></p>
                <p class="description">
                    <?php echo $job['desc']; ?> 
                    <a href="../hubs/tech.php?job_id=<?php echo $index; ?>" class="see-more">See More</a>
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