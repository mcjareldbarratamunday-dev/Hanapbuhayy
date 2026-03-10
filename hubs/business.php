<?php 
require_once '../config/db.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Business & Admin | HanapBuhay</title>
    <link rel="stylesheet" href="../assets/tech.css">
    <style>
        .header-green { background: #198754; color: white; text-align: center; padding: 60px 20px; }
        .biz-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; }
        .biz-table th { background: #198754; color: white; padding: 15px; }
        .biz-table td { padding: 15px; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>
    <nav class="navbar"><div class="nav-container"><span class="logo-text">HanapBuhay</span></div></nav>

    <header class="header-green">
        <h1>📊 Business & Admin Hub</h1>
        <p>Corporate, Finance, and Administrative roles.</p>
    </header>

    <div class="container" style="margin-top:30px;">
        <table class="biz-table">
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Salary Range</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Junior Accountant</td>
                    <td>₱25,000 - ₱35,000</td>
                    <td><a href="#" style="color:#198754;">Details</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>