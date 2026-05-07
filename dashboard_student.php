<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit();
}
require_once 'Config/db_connect.php';  // Note: Capital 'C'

$student_id = $_SESSION['user_id'];
$student = $conn->query("SELECT * FROM Student WHERE student_id = '$student_id'")->fetch_assoc();

// Get statistics
$total_courses = $conn->query("SELECT COUNT(*) as total FROM Enrollment WHERE student_id = '$student_id'")->fetch_assoc()['total'];
$total_paid = $conn->query("SELECT SUM(amount_ugx) as total FROM Payment WHERE student_id = '$student_id'")->fetch_assoc()['total'];
$total_fees = 2100000;
$balance = $total_fees - ($total_paid ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard - Gumite University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { background: #f5f5f5; }
        .navbar-gumite { background: #1a472a; }
        .stat-card { border-radius: 10px; padding: 20px; text-align: center; color: white; }
        .bg-courses { background: linear-gradient(135deg, #3498db, #2980b9); }
        .bg-paid { background: linear-gradient(135deg, #27ae60, #229954); }
        .bg-balance { background: linear-gradient(135deg, #e74c3c, #c0392b); }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark navbar-gumite">
        <div class="container">
            <span class="navbar-brand">🎓 Gumite University | Welcome, <?php echo $student['first_name'] . ' ' . $student['last_name']; ?></span>
            <a href="logout.php" class="btn btn-outline-light">Logout</a>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h2>Student Dashboard</h2>
        
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="stat-card bg-courses">
                    <h3><?php echo $total_courses; ?></h3>
                    <p>Registered Courses</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card bg-paid">
                    <h3>UGX <?php echo number_format($total_paid ?? 0); ?></h3>
                    <p>Total Paid</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card bg-balance">
                    <h3>UGX <?php echo number_format($balance); ?></h3>
                    <p>Balance Due</p>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5>Student Profile</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr><th>Student ID:</th><td><?php echo $student['student_id']; ?></td></tr>
                    <tr><th>Name:</th><td><?php echo $student['first_name'] . ' ' . $student['last_name']; ?></td></tr>
                    <tr><th>Email:</th><td><?php echo $student['email']; ?></td></tr>
                    <tr><th>Phone:</th><td><?php echo $student['phone']; ?></td></tr>
                    <tr><th>Status:</th><td><span class="badge bg-success"><?php echo $student['status']; ?></span></td></tr>
                </table>
            </div>
        </div>
        
        <div class="row mt-3">
            <div class="col-md-3">
                <a href="register_course.php" class="btn btn-success w-100">📚 Register Courses</a>
            </div>
            <div class="col-md-3">
                <a href="view_fees.php" class="btn btn-info w-100">💰 View Fees</a>
            </div>
            <div class="col-md-3">
                <a href="view_results.php" class="btn btn-primary w-100">📖 View Results</a>
            </div>
            <div class="col-md-3">
                <a href="logout.php" class="btn btn-danger w-100">🚪 Logout</a>
            </div>
        </div>
    </div>
</body>
</html>