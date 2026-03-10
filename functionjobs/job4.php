<?php
// functionjobs/job4.php
$jobs = [
    [
        'title' => 'AI Engineer',
        'type' => 'Full Time',
        'posted' => '2026-03-06 22:59:45',
        'salary' => 'starting $3000',
        'desc' => 'Nectar AI is a decentralized platform for creating uncensored multimodal AI companions. We are well capitalized by top tier crypto VCs...',
        'tags' => ['PHP', 'REST API', 'AWS']
    ],
    [
        'title' => 'AI Image Prompt Specialist',
        'type' => 'Full Time',
        'posted' => '2026-03-06 22:59:45',
        'salary' => '$400-550',
        'desc' => 'Join a fast-growing platform focusing on AI chat and entertainment experiences. The platform across multiple apps collectively has over 3 million users...',
        'tags' => ['Stable Diffusion', 'Midjourney']
    ],
    [
        'title' => 'Senior Backend PHP Engineer - Remote',
        'type' => 'Full Time',
        'posted' => '2026-03-06 22:58:11',
        'salary' => 'PHP 115k - 156k',
        'desc' => 'We\'re looking for a Senior Backend PHP Engineer to design and build the scalable backbone of HelloPrint\'s e-commerce platforms...',
        'tags' => ['PHP', 'REST API', 'AWS']
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hanapbuhay - Engineering Hub</title>
    <link rel="stylesheet" href="../assets/jobs.css">
</head>
<body>
<div class="container">
    <header class="search-header">
        <div class="search-input-wrapper">
            <span class="search-icon">🔍</span>
            <input type="text" placeholder="engineering" value="engineering">
        </div>
        <button class="btn-search">SEARCH</button>
    </header>

    <div class="main-layout">
        <aside class="sidebar">
            <div class="filter-section">
                <h3>Filter by skills:</h3>
                <small>SELECT UP TO 3 SKILLS</small>
                <div class="search-skills">
                    <input type="text" placeholder="Search for skills">
                </div>
            </div>

            <div class="filter-section">
                <h3>EMPLOYMENT TYPE</h3>
                <label><input type="checkbox" checked> GIG</label>
                <label><input type="checkbox" checked> PART-TIME</label>
                <label><input type="checkbox" checked> FULL-TIME</label>
            </div>
            
            <button class="btn-refine">REFINE SEARCH RESULTS</button>
        </aside>

        <main class="job-feed">
            <p class="results-count">Displaying <?php echo count($jobs); ?> out of 298 jobs</p>

            <?php foreach ($jobs as $index => $job): ?>
            <div class="job-card">
                <div class="job-header">
                    <h2><?php echo $job['title']; ?></h2>
                    <span class="badge-type"><?php echo $job['type']; ?></span>
                </div>
                <p class="post-meta">Posted on <?php echo $job['posted']; ?></p>
                <p class="salary"><?php echo $job['salary']; ?></p>
                
                <div class="job-details">
                    <strong>Overview</strong>
                    <p class="description">
                        <?php echo $job['desc']; ?> 
                        <a href="../hubs/engineering.php?job_id=<?php echo $index; ?>" class="see-more">See More</a>
                    </p>
                </div>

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