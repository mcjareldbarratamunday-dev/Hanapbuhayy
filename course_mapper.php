<?php 
// 1. I-connect ang database gamit ang tamang path
require_once 'config/db.php'; 

// 2. Isama ang auth check para siguradong naka-login ang user
require_once 'includes/auth.php'; 
checkAuth(); 

include 'includes/header.php';

$courses = [
    "BS IT" => [
        "skills" => "Programming, Web Dev, Networking",
        "direct" => ["Software Developer", "IT Support"],
        "hidden" => ["Data Analyst", "UX Researcher", "Technical Writer"]
    ],
    "BS Nursing" => [
        "skills" => "Patient Care, Critical Thinking",
        "direct" => ["Staff Nurse"],
        "hidden" => ["Medical Writer", "Insurance Claims Analyst"]
    ],
    "BS Psychology" => [
        "skills" => "Research, Human Behavior",
        "direct" => ["HR Officer", "Counselor"],
        "hidden" => ["UX Researcher", "Market Analyst"]
    ],
    "BS HRM" => [
        "skills" => "Customer Service, Food Safety, Management",
        "direct" => ["Hotel Staff", "Chef", "Front Office"],
        "hidden" => ["Events Coordinator", "Flight Attendant"]
    ]
];

$selectedCourse = $_GET['course'] ?? '';
?>

<style>
    .card-hb { border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    .text-hb-blue { color: #0d6efd; }
    .btn-hb-yellow { background-color: #ffc107; color: #000; font-weight: bold; border-radius: 10px; }
    .btn-hb-yellow:hover { background-color: #e0a800; }
    .max-width-600 { max-width: 600px; }
</style>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Course-to-Career Mapper 🗺️</h2>
        <p class="text-muted">Alamin ang mga career path na swak sa tinapos mo.</p>
    </div>

    <div class="card card-hb p-4 max-width-600 mx-auto">
        <form method="GET">
            <div class="mb-3">
                <label class="form-label fw-bold">Select Your Course</label>
                <select name="course" class="form-select form-select-lg" onchange="this.form.submit()">
                    <option value="">-- Choose Course --</option>
                    <?php foreach($courses as $name => $data): ?>
                        <option value="<?= $name ?>" <?= $selectedCourse == $name ? 'selected' : '' ?>><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>

        <?php if($selectedCourse && isset($courses[$selectedCourse])): 
            $data = $courses[$selectedCourse]; ?>
            <hr>
            <div class="mt-4 animate__animated animate__fadeIn">
                <h5 class="text-hb-blue fw-bold">🛠️ Skills Acquired:</h5>
                <p><?= $data['skills'] ?></p>

                <h5 class="text-success fw-bold">🎯 Direct Career Paths:</h5>
                <div class="mb-3">
                    <?php foreach($data['direct'] as $job): ?>
                        <span class="badge bg-success p-2 me-1 mb-1" style="font-size: 0.9rem;"><?= $job ?></span>
                    <?php endforeach; ?>
                </div>

                <h5 class="text-primary fw-bold">✨ Hidden Opportunities:</h5>
                <div class="mb-3">
                    <?php foreach($data['hidden'] as $job): ?>
                        <span class="badge bg-info text-dark p-2 me-1 mb-1" style="font-size: 0.9rem;"><?= $job ?></span>
                    <?php endforeach; ?>
                </div>
                
                <div class="mt-4">
                    <a href="jobs.php?q=<?= urlencode($selectedCourse) ?>" class="btn btn-hb-yellow w-100 py-3">Find Jobs Now</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>