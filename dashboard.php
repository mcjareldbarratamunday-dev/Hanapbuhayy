<?php 
require_once 'includes/auth.php'; 
checkAuth(); 
require_once 'config/db.php'; 
include 'includes/header.php';

// I-fetch ang data para sa Progress Tracker
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_data = $stmt->get_result()->fetch_assoc();

// Industry Hubs Data - Siguraduhing kumpleto ang bawat line
$hubs = [
    ['id' => 'tech', 'title' => 'Tech & Digital Hub', 'desc' => 'Innovation at Your Fingertips', 'tags' => ['BS IT', 'Computer Science', 'Animation'], 'icon' => '💻', 'color' => 'primary'],
    ['id' => 'service', 'title' => 'Service & Hospitality Hub', 'desc' => 'Creating Memorable Experiences', 'tags' => ['HRM', 'Tourism', 'Culinary Arts'], 'icon' => '🏨', 'color' => 'warning'],
    ['id' => 'business', 'title' => 'Business & Admin Hub', 'desc' => 'Leading Tomorrow\'s Enterprises', 'tags' => ['Accountancy', 'Business Admin', 'Marketing'], 'icon' => '📊', 'color' => 'success'],
    ['id' => 'engineering', 'title' => 'Engineering & Industrial Hub', 'desc' => 'Building the Future', 'tags' => ['Civil Engineering', 'Electrical'], 'icon' => '🔧', 'color' => 'secondary'],
    ['id' => 'healthcare', 'title' => 'Healthcare & Wellness Hub', 'desc' => 'Caring for Lives', 'tags' => ['Nursing', 'MedTech', 'Pharmacy'], 'icon' => '🩺', 'color' => 'danger'],
    ['id' => 'creative', 'title' => 'Creative & Communication Hub', 'desc' => 'Express. Inspire. Create.', 'tags' => ['Arts', 'Comm Arts', 'Design'], 'icon' => '🎨', 'color' => 'info'],
];

// Feature Cards (Galing sa Image 3)
$features = [
    ['name' => 'Course-to-Career Mapper', 'desc' => 'Alamin ang mga trabahong akma sa kurso mo.', 'icon' => '✨', 'bg' => 'linear-gradient(45deg, #f093fb 0%, #f5576c 100%)', 'link' => 'course_mapper.php'],
    ['name' => 'International Jobs 🌍', 'desc' => 'Trabaho sa abroad! Canada, Singapore, at iba pa.', 'icon' => '✈️', 'bg' => 'linear-gradient(45deg, #5ee7df 0%, #b490d2 100%)', 'link' => 'international_jobs.php'],
    ['name' => 'Level Up Profile 🎮', 'desc' => 'Kumpletuhin ang profile at tingnan ang Score mo!', 'icon' => '👤', 'bg' => 'linear-gradient(45deg, #667eea 0%, #764ba2 100%)', 'link' => 'profile.php'],
    ['name' => 'Verified Fresh Badge 🏆', 'desc' => 'Patunayan na kasing-galing mo ang may experience!', 'icon' => '🥇', 'bg' => 'linear-gradient(45deg, #f6d365 0%, #fda085 100%)', 'link' => 'skills_center.php'],
    ['name' => 'Application Tracker 📋', 'desc' => 'Track lahat ng applications mo at feedback.', 'icon' => '📄', 'bg' => 'linear-gradient(45deg, #2af598 0%, #009efd 100%)', 'link' => 'tracker.php'],
    ['name' => 'AI Mock Interview 🎤', 'desc' => 'Practice interview at kumuha ng instant feedback!', 'icon' => '🎙️', 'bg' => 'linear-gradient(45deg, #ff0844 0%, #ffb199 100%)', 'link' => 'mock_interview.php'],
];
?>

<div class="container py-5">
    <div class="text-center mb-5 p-5 text-white rounded-4" style="background: linear-gradient(rgba(0,0,150,0.7), rgba(0,0,150,0.7)), url('assets/hero-bg.jpg'); background-size: cover;">
    <span class="badge rounded-pill bg-light text-primary mb-3">● SDG 8.6 Aligned Platform</span>
    <h1 class="display-4 fw-bold">Hanap<span class="text-warning">Buhay</span></h1>
    <p class="lead">Trabaho para sa Kabataang Pilipino</p>
    
    <a href="course_mapper.php" class="btn btn-warning btn-lg fw-bold px-4 rounded-pill mt-3 shadow"> 
        🎓 Ano ang Tinapos Mo? Simulan Dito!
    </a>
</div>

    <div class="text-center mb-4">
        <h2 class="fw-bold">Piliin ang iyong Industry Hub</h2>
        <p class="text-muted">Explore career clusters that match your course.</p>
    </div>
   <div class="row g-4 mb-5">
    <?php foreach($hubs as $hub): 
        // Logic para makuha ang tamang listing file
        // jobs.php para sa Tech, job2.php para sa Service, etc.
        $listing_page = ($hub['id'] === 'tech') ? 'jobs.php' : 'job' . (array_search($hub['id'], array_column($hubs, 'id')) + 1) . '.php';
        
        // Manual override kung hindi sunod-sunod ang ID mo:
        if($hub['id'] === 'tech') $listing_page = 'functionjobs/jobs.php';
        if($hub['id'] === 'service') $listing_page = 'functionjobs/job2.php';
        if($hub['id'] === 'business') $listing_page = 'functionjobs/job3.php';
        if($hub['id'] === 'engineering') $listing_page = 'functionjobs/job4.php';
        if($hub['id'] === 'healthcare') $listing_page = 'functionjobs/job5.php';
        if($hub['id'] === 'creative') $listing_page = 'functionjobs/job6.php';
    ?>
    <div class="col-md-4">
        <a href="<?= $listing_page ?>" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm p-4 rounded-4 position-relative overflow-hidden card-hb">
                <div class="bg-<?= $hub['color'] ?> text-white rounded-3 d-inline-block px-3 py-2 mb-3 fs-4">
                    <?= $hub['icon'] ?>
                </div>
                <h5 class="fw-bold text-<?= $hub['color'] ?>"><?= $hub['title'] ?></h5>
                <p class="small text-muted mb-3"><?= $hub['desc'] ?></p>
                <div>
                    <?php foreach($hub['tags'] as $tag): ?>
                        <span class="badge border text-primary rounded-pill fw-normal mb-1"><?= $tag ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

    <div class="row g-4">
    <?php foreach($features as $f): ?>
    <div class="col-md-4">
        <a href="<?= $f['link'] ?>" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm p-4 rounded-4 text-white" style="background: <?= $f['bg'] ?>;">
                <div class="fs-2 mb-2"><?= $f['icon'] ?></div>
                <h5 class="fw-bold"><?= $f['name'] ?></h5>
                <p class="small opacity-75"><?= $f['desc'] ?></p>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

    <div class="mt-5 p-5 text-center bg-dark text-white rounded-4">
        <h2 class="fw-bold">Ready to Find Your Dream Job?</h2>
        <p class="opacity-75">Join thousands of Filipino youth who have found meaningful careers.</p>
        <div class="mt-4">
            <button class="btn btn-primary px-4 me-2">Join Now</button>
            <button class="btn btn-outline-light px-4">Learn More</button>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>