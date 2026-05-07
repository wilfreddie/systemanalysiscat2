<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit();
}
require_once 'Config/db_connect.php';

$student_id = $_SESSION['user_id'];
$student = $conn->query("SELECT * FROM Student WHERE student_id = '$student_id'")->fetch_assoc();

$results = $conn->query("
    SELECT c.course_code, c.course_name, r.marks, r.grade, r.semester 
    FROM Result r 
    JOIN Course c ON r.course_code = c.course_code 
    WHERE r.student_id = '$student_id'
");

// Calculate GPA
$total_points = 0;
$total_courses = 0;
$grade_points = ['A'=>4.0, 'A-'=>3.7, 'B+'=>3.3, 'B'=>3.0, 'B-'=>2.7, 'C+'=>2.3, 'C'=>2.0, 'D'=>1.0, 'F'=>0.0];

while($row = $results->fetch_assoc()) {
    if(isset($grade_points[$row['grade']])) {
        $total_points += $grade_points[$row['grade']];
        $total_courses++;
    }
}
$gpa = $total_courses > 0 ? $total_points / $total_courses : 0;
$results->data_seek(0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Results - Gumite University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .grade-a, .grade-a- { background: #27ae60; color: white; padding: 5px 10px; border-radius: 5px; display: inline-block; }
        .grade-b, .grade-b- { background: #3498db; color: white; padding: 5px 10px; border-radius: 5px; display: inline-block; }
        .grade-c, .grade-c- { background: #f39c12; color: white; padding: 5px 10px; border-radius: 5px; display: inline-block; }
        .grade-d { background: #e67e22; color: white; padding: 5px 10px; border-radius: 5px; display: inline-block; }
        .grade-f { background: #e74c3c; color: white; padding: 5px 10px; border-radius: 5px; display: inline-block; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <span class="navbar-brand">🎓 Gumite University - Academic Results</span>
            <a href="dashboard_student.php" class="btn btn-outline-light">← Back to Dashboard</a>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h2>📖 My Academic Results</h2>
        
        <div class="card mt-3">
            <div class="card-header bg-success text-white">
                <h5>Student Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Student ID:</strong> <?php echo $student['student_id']; ?></p>
                <p><strong>Name:</strong> <?php echo $student['first_name'] . ' ' . $student['last_name']; ?></p>
                <p><strong>Programme:</strong> Diploma in Information Technology</p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header bg-success text-white">
                <h5>Academic Summary</h5>
            </div>
            <div class="card-body">
                <h4>Current GPA: <span class="badge bg-success"><?php echo number_format($gpa, 2); ?></span></h4>
                <p>Total Courses Completed: <strong><?php echo $total_courses; ?></strong></p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header bg-success text-white">
                <h5>Course Results</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr><th>Course Code</th><th>Course Name</th><th>Semester</th><th>Marks (%)</th><th>Grade</th></tr>
                    </thead>
                    <tbody>
                        <?php while($row = $results->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['course_code']; ?></td>
                            <td><?php echo $row['course_name']; ?></td>
                            <td><?php echo $row['semester']; ?></td>
                            <td><?php echo $row['marks']; ?>%</td>
                            <td><span class="grade-<?php echo strtolower(str_replace('+', '', str_replace('-', '', $row['grade']))); ?>"><?php echo $row['grade']; ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if($results->num_rows == 0): ?>
                            <tr><td colspan="5" class="text-center">No results available yet</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="dashboard_student.php" class="btn btn-secondary">← Back to Dashboard</a>
        </div>
    </div>
</body>
</html>