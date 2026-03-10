<?php
// 1. I-connect ang database gamit ang tamang path
require_once __DIR__ . "/../config/db.php";

// Simulan ang session sa pinakataas
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // 2. DAGDAG: Isinama natin ang 'full_name' sa SELECT query para makuha ito sa database
    $stmt = $conn->prepare("SELECT id, username, full_name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // 3. I-verify ang password
        if (password_verify($password, $user['password'])) {
            // I-save ang info sa session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            // DITO NA-SAVE ANG PANGALAN:
            // Siguraduhin na 'full_name' ang column name sa database mo.
            $_SESSION['full_name'] = $user['full_name']; 
            
            header("Location: ../dashboard.php");
            exit();
        } else {
            $message = "Maling password! Subukan muli.";
        }
    } else {
        $message = "Hindi mahanap ang email na iyan.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | HanapBuhay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; display: flex; align-items: center; height: 100vh; }
        .login-card { max-width: 400px; margin: auto; padding: 2rem; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); background: #fff; }
        .btn-login { background-color: #3B82F6; color: white; width: 100%; font-weight: bold; border-radius: 8px; padding: 10px; border: none; }
        .btn-login:hover { background-color: #2563eb; }
    </style>
</head>
<body>

<div class="container">
    <div class="login-card">
        <h2 class="text-center fw-bold text-primary">HanapBuhay</h2>
        <p class="text-center text-muted">Login to your account</p>

        <?php if ($message != ""): ?>
            <div class="alert alert-danger py-2 text-center" style="font-size: 0.9rem;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn btn-login mb-3">Login Now</button>
        </form>

        <p class="text-center small">
            Walang account? <a href="signup.php" class="text-decoration-none">Mag-register dito</a>
        </p>
    </div>
</div>

</body>
</html>