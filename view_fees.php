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
$total_paid = $conn->query("SELECT SUM(amount_ugx) as total FROM Payment WHERE student_id = '$student_id'")->fetch_assoc()['total'];
$total_fees = 2100000;
$balance = $total_fees - ($total_paid ?? 0);
$payments = $conn->query("SELECT * FROM Payment WHERE student_id = '$student_id' ORDER BY payment_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fee Statement - Gumite University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .fee-card { border-radius: 10px; padding: 20px; text-align: center; color: white; }
        .fee-total { background: linear-gradient(135deg, #3498db, #2980b9); }
        .fee-paid { background: linear-gradient(135deg, #27ae60, #229954); }
        .fee-balance { background: linear-gradient(135deg, #e74c3c, #c0392b); }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <span class="navbar-brand">🎓 Gumite University - Fee Management</span>
            <a href="dashboard_student.php" class="btn btn-outline-light">← Back to Dashboard</a>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h2>💰 Fee Statement (Uganda Shillings)</h2>
        
        <div class="row">
            <div class="col-md-4">
                <div class="fee-card fee-total">
                    <h5>Total Tuition Fee</h5>
                    <h3>UGX <?php echo number_format($total_fees); ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fee-card fee-paid">
                    <h5>Total Paid</h5>
                    <h3>UGX <?php echo number_format($total_paid ?? 0); ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fee-card fee-balance">
                    <h5>Balance Due</h5>
                    <h3>UGX <?php echo number_format($balance); ?></h3>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header bg-success text-white">
                <h5>Payment History</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr><th>Receipt</th><th>Amount (UGX)</th><th>Date</th><th>Semester</th><th>Method</th></tr>
                    </thead>
                    <tbody>
                        <?php while($payment = $payments->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $payment['receipt_number']; ?></td>
                            <td>UGX <?php echo number_format($payment['amount_ugx'], 2); ?></td>
                            <td><?php echo $payment['payment_date']; ?></td>
                            <td><?php echo $payment['semester']; ?></td>
                            <td><?php echo $payment['payment_method']; ?></td>
                        </tr>
                        <?php endwhile; ?>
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