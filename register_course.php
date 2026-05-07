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
$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['course_code'])) {
    $course_code = $_POST['course_code'];
    $semester = "Year 2 Semester 1";
    
    $check = $conn->query("SELECT * FROM Enrollment WHERE student_id='$student_id' AND course_code='$course_code'");
    
    if($check->num_rows == 0) {
        $insert = "INSERT INTO Enrollment (student_id, course_code, semester, academic_year, enrollment_date, status) 
                   VALUES ('$student_id', '$course_code', '$semester', '2024-2025', CURDATE(), 'Enrolled')";
        if($conn->query($insert)) {
            $message = "<div class='alert alert-success'>✅ Successfully registered for $course_code</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>⚠️ Already registered for this course</div>";
    }
}

$courses = $conn->query("SELECT * FROM Course");
$registered = $conn->query("SELECT c.* FROM Course c JOIN Enrollment e ON c.course_code=e.course_code WHERE e.student_id='$student_id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Registration - Gumite University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <span class="navbar-brand">🎓 Gumite University - Course Registration</span>
            <a href="dashboard_student.php" class="btn btn-outline-light">← Back to Dashboard</a>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h2>📚 Course Registration</h2>
        <?php echo $message; ?>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5>Available Courses</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <select name="course_code" class="form-control mb-3" required>
                                <option value="">Select a course...</option>
                                <?php while($course = $courses->fetch_assoc()): ?>
                                    <option value="<?php echo $course['course_code']; ?>">
                                        <?php echo $course['course_code'] . " - " . $course['course_name'] . " (UGX " . number_format($course['fee_ugx']) . ")"; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <button type="submit" class="btn btn-success">Register Course</button>
                            <a href="dashboard_student.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5>My Registered Courses</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <?php while($reg = $registered->fetch_assoc()): ?>
                                <li class="list-group-item">
                                    <strong><?php echo $reg['course_code']; ?></strong> - <?php echo $reg['course_name']; ?>
                                </li>
                            <?php endwhile; ?>
                            <?php if($registered->num_rows == 0): ?>
                                <li class="list-group-item text-center">No courses registered yet</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>