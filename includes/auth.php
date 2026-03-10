<?php
// Ayusin ang path para mahanap ang db.php sa loob ng config folder
require_once __DIR__ . "/../config/db.php";

// Siguraduhin na may session_start() para gumana ang checkAuth()
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        // Redirect pabalik sa login folder kung hindi naka-login
        header("Location: auth/login.php");
        exit();
    }
}

function calculateEmployabilityScore($user) {
    $score = 0;
    if (!empty($user['full_name']) && !empty($user['course'])) $score += 20;
    if (!empty($user['resume_url'])) $score += 15;
    
    // Siguraduhing array ang skills bago bilangin
    $skills = json_decode($user['skills'], true);
    if (!empty($skills) && is_array($skills)) $score += 15;
    
    if (isset($user['mock_interview_completed']) && $user['mock_interview_completed']) $score += 20;
    if (isset($user['has_verified_fresh_badge']) && $user['has_verified_fresh_badge']) $score += 30;
    
    return $score;
}
?>