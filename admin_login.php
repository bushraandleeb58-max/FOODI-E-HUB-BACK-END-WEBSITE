<?php
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Aap yahan apna admin username aur password set kar rahi hain
    if ($username === "admin" && $password === "12345") {
        $_SESSION['admin_logged'] = true;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Ghalat Username ya Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="ur">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Foodie Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f1f2f6; 
            font-family: 'Poppins', sans-serif; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
            margin: 0;
        }
        .login-card { 
            background: #ffffff; 
            padding: 30px; 
            border-radius: 16px; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.05); 
            width: 100%; 
            max-width: 400px; 
        }
        .btn-custom { 
            background: #ff4757; 
            color: #fff; 
            font-weight: 600; 
            border: none; 
            width: 100%; 
            padding: 10px; 
            border-radius: 8px; 
        }
        .btn-custom:hover { 
            background: #ff2e43; 
            color: #fff; 
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center">
        <div class="login-card">
            <h3 class="text-center fw-bold mb-4" style="color: #ff4757;">Admin Login</h3>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger text-center py-2"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Enter admin username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>
                <button type="submit" class="btn btn-custom">Login</button>
            </form>
        </div>
    </div>
</body>
</html>