<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}
require_once 'Config/db_connect.php';

$student_count = $conn->query("SELECT COUNT(*) as count FROM Student")->fetch_assoc()['count'];
$lecturer_count = $conn->query("SELECT COUNT(*) as count FROM Lecturer")->fetch_assoc()['count'];
$course_count = $conn->query("SELECT COUNT(*) as count FROM Course")->fetch_assoc()['count'];
$payment_total = $conn->query("SELECT SUM(amount_ugx) as total FROM Payment")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Gumite University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .stat-card {
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            color: white;
        }
        .bg-students { background: linear-gradient(135deg, #3498db, #2980b9); }
        .bg-lecturers { background: linear-gradient(135deg, #27ae60, #229954); }
        .bg-courses { background: linear-gradient(135deg, #f39c12, #e67e22); }
        .bg-fees { background: linear-gradient(135deg, #e74c3c, #c0392b); }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark navbar-gumite">
        <div class="container">
            <div class="logo-container">
                <img src="images/logo.png" alt="Logo" class="logo-img" onerror="this.style.display='none'">
                <div class="logo-text">
                    <h1>🎓 GUMITE UNIVERSITY</h1>
                    <p>Student Records Management System - Admin Portal</p>
                </div>
            </div>
            <a href="logout.php" class="btn btn-outline-light">Logout</a>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="page-title">
            <h2>Administrator Dashboard</h2>
            <p>Gumite University Student Records Management System</p>
        </div>
        
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="list-group">
                    <a href="dashboard_admin.php" class="list-group-item active bg-success">📊 Dashboard</a>
                    <a href="generate_report.php" class="list-group-item">📄 Generate Reports</a>
                    <a href="db_manager.php" class="list-group-item">🗄️ Database Manager</a>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="stat-card bg-students">
                            <h3><?php echo $student_count; ?></h3>
                            <p>Total Students</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card bg-lecturers">
                            <h3><?php echo $lecturer_count; ?></h3>
                            <p>Total Lecturers</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card bg-courses">
                            <h3><?php echo $course_count; ?></h3>
                            <p>Total Courses</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card bg-fees">
                            <h3>UGX <?php echo number_format($payment_total ?? 0); ?></h3>
                            <p>Total Fees Collected</p>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5>System Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr><th>System Name:</th><td>Gumite University Student Records Management System</td></tr>
                            <tr><th>Location:</th><td>Kampala, Uganda</td></tr>
                            <tr><th>Academic Year:</th><td>2024-2025</td></tr>
                            <tr><th>Database Status:</th><td><span class="badge bg-success">Connected</span></td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <div class="container">
            <p>© <?php echo date('Y'); ?> Gumite University - Student Records Management System | Kampala, Uganda</p>
        </div>
    </div>
</body>
</html>