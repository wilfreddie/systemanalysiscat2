<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'lecturer') {
    header("Location: index.php");
    exit();
}
require_once 'config/db_connect.php';

$lecturer_id = $_SESSION['user_id'];
$lecturer_result = $conn->query("SELECT * FROM Lecturer WHERE lecturer_id = '$lecturer_id'");
$lecturer = $lecturer_result->fetch_assoc();

// Get courses for this lecturer
$courses = $conn->query("SELECT * FROM Course WHERE lecturer_id = '$lecturer_id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lecturer Dashboard - Gumite University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">🎓 Gumite University | Welcome, <?php echo $lecturer['first_name'] . ' ' . $lecturer['last_name']; ?></span>
            <a href="logout.php" class="btn btn-outline-light">Logout</a>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h2>📚 My Courses</h2>
        <div class="card mt-3">
            <div class="card-header bg-success text-white">
                <h5>Courses Assigned</h5>
            </div>
            <div class="card-body">
                <?php if($courses && $courses->num_rows > 0): ?>
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th>Credits</th>
                            <th>Fee (UGX)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($course = $courses->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $course['course_code']; ?></td>
                            <td><?php echo $course['course_name']; ?></td>
                            <td><?php echo $course['credits']; ?></td>
                            <td>UGX <?php echo number_format($course['fee_ugx']); ?></td>
                            <td><a href="upload_results.php?course=<?php echo $course['course_code']; ?>" class="btn btn-primary btn-sm">📤 Upload Results</a></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="alert alert-warning">No courses assigned to you yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="footer mt-4">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Gumite University Kampala</p>
        </div>
    </div>
</body>
</html>