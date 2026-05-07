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
$message = "";
$selected_course = $_GET['course'] ?? '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_code = $_POST['course_code'];
    $student_id = $_POST['student_id'];
    $marks = $_POST['marks'];
    
    if($marks >= 80) $grade = 'A';
    elseif($marks >= 75) $grade = 'A-';
    elseif($marks >= 70) $grade = 'B+';
    elseif($marks >= 65) $grade = 'B';
    elseif($marks >= 60) $grade = 'B-';
    elseif($marks >= 55) $grade = 'C+';
    elseif($marks >= 50) $grade = 'C';
    elseif($marks >= 40) $grade = 'D';
    else $grade = 'F';
    
    $check = $conn->query("SELECT * FROM Result WHERE student_id='$student_id' AND course_code='$course_code'");
    
    if($check->num_rows > 0) {
        $conn->query("UPDATE Result SET marks=$marks, grade='$grade' WHERE student_id='$student_id' AND course_code='$course_code'");
        $message = "<div class='alert alert-success'>✅ Result updated successfully!</div>";
    } else {
        $conn->query("INSERT INTO Result (student_id, course_code, marks, grade, semester, academic_year) 
                      VALUES ('$student_id', '$course_code', $marks, '$grade', 'Year 2 Semester 1', '2024-2025')");
        $message = "<div class='alert alert-success'>✅ Result uploaded successfully!</div>";
    }
}

$courses = $conn->query("SELECT * FROM Course WHERE lecturer_id='$lecturer_id'");
$students = ($selected_course) ? $conn->query("
    SELECT s.* FROM Student s 
    JOIN Enrollment e ON s.student_id = e.student_id 
    WHERE e.course_code='$selected_course'
") : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Results - Gumite University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .navbar-gumite { background: #1a472a; }
        .btn-back { background: #6c757d; color: white; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark navbar-gumite">
        <div class="container">
            <span class="navbar-brand">🎓 Gumite University - Upload Results</span>
            <a href="dashboard_lecturer.php" class="btn btn-back">← Back to Dashboard</a>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h2>📤 Upload Student Results</h2>
        <?php echo $message; ?>
        
        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5>Select Course</h5>
                    </div>
                    <div class="card-body">
                        <select class="form-control" onchange="location.href='?course='+this.value">
                            <option value="">Choose a course...</option>
                            <?php while($course = $courses->fetch_assoc()): ?>
                                <option value="<?php echo $course['course_code']; ?>" <?php echo $selected_course==$course['course_code']?'selected':''; ?>>
                                    <?php echo $course['course_name']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <?php if($selected_course && $students && $students->num_rows > 0): ?>
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5>Enter Marks for <?php echo $selected_course; ?></h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="course_code" value="<?php echo $selected_course; ?>">
                            <table class="table table-bordered">
                                <thead class="table-dark">
                                    <tr><th>Student ID</th><th>Student Name</th><th>Marks (0-100)</th><th>Action</th></tr>
                                </thead>
                                <tbody>
                                    <?php while($student = $students->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $student['student_id']; ?></td>
                                        <td><?php echo $student['first_name'] . ' ' . $student['last_name']; ?></td>
                                        <td>
                                            <input type="number" name="marks" class="form-control" required min="0" max="100">
                                            <input type="hidden" name="student_id" value="<?php echo $student['student_id']; ?>">
                                        </td>
                                        <td><button type="submit" class="btn btn-success btn-sm">Submit</button></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </form>
                    </div>
                </div>
                <?php elseif($selected_course): ?>
                <div class="alert alert-warning">No students enrolled in this course.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>