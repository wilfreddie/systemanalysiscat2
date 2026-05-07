<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard_".$_SESSION['role'].".php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gumite University - Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a472a 0%, #0d2818 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo h1 {
            color: #1a472a;
            font-weight: bold;
        }
        .btn-gumite {
            background: #1a472a;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            width: 100%;
        }
        .btn-gumite:hover {
            background: #0d2818;
            color: #FFD700;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo">
                <h1>🎓 GUMITE UNIVERSITY</h1>
                <p>Kampala, Uganda</p>
                <p class="text-muted">Student Records Management System</p>
            </div>
            
            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger">Invalid credentials. Please try again.</div>
            <?php endif; ?>
            
            <form method="POST" action="authenticate.php">
                <div class="mb-3">
                    <label class="form-label">Student / Staff ID</label>
                    <input type="text" name="user_id" class="form-control" placeholder="e.g., 256-122" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Login As</label>
                    <select name="role" class="form-control" required>
                        <option value="student">📚 Student</option>
                        <option value="lecturer">👨‍🏫 Lecturer</option>
                        <option value="admin">👑 Administrator</option>
                    </select>
                </div>
                <button type="submit" class="btn-gumite">Login to Portal</button>
            </form>
            
            <div class="text-center mt-3">
                <small class="text-muted">"Excellence in Knowledge & Innovation"</small>
            </div>
        </div>
    </div>
</body>
</html>