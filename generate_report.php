<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}
require_once 'config/db_connect.php';

$report_type = $_GET['type'] ?? 'fee';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Generate Reports - Gumite University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-dark navbar-gumite">
        <div class="container">
            <span class="navbar-brand">🎓 Gumite University - Reports</span>
            <a href="dashboard_admin.php" class="btn btn-outline-light">Back</a>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h2>📄 Generate Reports</h2>
        
        <div class="btn-group mb-3">
            <a href="?type=fee" class="btn btn-<?php echo $report_type=='fee'?'success':'secondary'; ?>">💰 Fee Report</a>
            <a href="?type=results" class="btn btn-<?php echo $report_type=='results'?'success':'secondary'; ?>">📖 Results Report</a>
            <a href="?type=enrollment" class="btn btn-<?php echo $report_type=='enrollment'?'success':'secondary'; ?>">📚 Enrollment Report</a>
        </div>
        
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5><?php echo ucfirst($report_type); ?> Report</h5>
            </div>
            <div class="card-body">
                <?php if($report_type == 'fee'): 
                    $data = $conn->query("
                        SELECT s.student_id, s.first_name, s.last_name, 
                               COALESCE(SUM(p.amount_ugx),0) as paid, 
                               1700000 - COALESCE(SUM(p.amount_ugx),0) as balance 
                        FROM Student s 
                        LEFT JOIN Payment p ON s.student_id = p.student_id 
                        GROUP BY s.student_id
                    ");
                ?>
                <table class="table table-bordered" id="reportTable">
                    <thead class="table-dark">
                        <tr><th>Student ID</th><th>Student Name</th><th>Total Paid (UGX)</th><th>Balance (UGX)</th></tr>
                    </thead>
                    <tbody>
                        <?php while($row = $data->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['student_id']; ?></td>
                            <td><?php echo $row['first_name'].' '.$row['last_name']; ?></td>
                            <td>UGX <?php echo number_format($row['paid'],2); ?></td>
                            <td class="<?php echo $row['balance'] > 0 ? 'text-danger' : 'text-success'; ?>">
                                UGX <?php echo number_format($row['balance'],2); ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <?php elseif($report_type == 'results'):
                    $data = $conn->query("
                        SELECT s.student_id, s.first_name, s.last_name, c.course_code, r.marks, r.grade 
                        FROM Student s 
                        JOIN Result r ON s.student_id = r.student_id 
                        JOIN Course c ON r.course_code = c.course_code
                        ORDER BY s.student_id
                    ");
                ?>
                <table class="table table-bordered" id="reportTable">
                    <thead class="table-dark">
                        <tr><th>Student ID</th><th>Student Name</th><th>Course</th><th>Marks (%)</th><th>Grade</th></tr>
                    </thead>
                    <tbody>
                        <?php while($row = $data->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['student_id']; ?></td>
                            <td><?php echo $row['first_name'].' '.$row['last_name']; ?></td>
                            <td><?php echo $row['course_code']; ?></td>
                            <td><?php echo $row['marks']; ?>%</td>
                            <td><span class="grade-<?php echo strtolower($row['grade'][0]); ?>"><?php echo $row['grade']; ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <?php else:
                    $data = $conn->query("
                        SELECT c.course_code, c.course_name, COUNT(e.student_id) as enrolled 
                        FROM Course c 
                        LEFT JOIN Enrollment e ON c.course_code = e.course_code 
                        GROUP BY c.course_code
                    ");
                ?>
                <table class="table table-bordered" id="reportTable">
                    <thead class="table-dark">
                        <tr><th>Course Code</th><th>Course Name</th><th>Enrolled Students</th></tr>
                    </thead>
                    <tbody>
                        <?php while($row = $data->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['course_code']; ?></td>
                            <td><?php echo $row['course_name']; ?></td>
                            <td class="text-center"><?php echo $row['enrolled']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php endif; ?>
                
                <div class="mt-3">
                    <button class="btn btn-success" onclick="window.print()">🖨️ Print Report</button>
                    <button class="btn btn-info" onclick="exportToExcel()">📊 Export to Excel</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    function exportToExcel() {
        var table = document.getElementById('reportTable');
        var html = table.outerHTML;
        var url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
        var link = document.createElement('a');
        link.href = url;
        link.download = 'gumite_university_report.xls';
        link.click();
    }
    </script>
</body>
</html>