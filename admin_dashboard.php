<?php
session_start();
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Database Connection
$conn = mysqli_connect("localhost", "root", "", "foodiehub");

// Fetch Data
$messages_result = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC");
$dishes_result = mysqli_query($conn, "SELECT * FROM featured_dishes ORDER BY id DESC");
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'messages';
?>
<!DOCTYPE html>
<html lang="ur">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Foodie Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f1f2f6; font-family: 'Poppins', sans-serif; }
        .sidebar { background: #ffffff; min-height: 100vh; box-shadow: 4px 0 15px rgba(0,0,0,0.03); padding: 20px; }
        .content { padding: 30px; }
        .card-box { background: #ffffff; border-radius: 16px; padding: 25px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar d-flex flex-column justify-content-between">
                <div>
                    <h3 class="fw-bold text-danger mb-4">Foodie Admin</h3>
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2">
                            <a href="admin_dashboard.php?tab=messages" class="nav-link text-dark fw-semibold <?php echo ($active_tab == 'messages') ? 'active bg-light rounded' : ''; ?>">
                                <i class="fas fa-envelope me-2"></i> Messages
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a href="admin_dashboard.php?tab=dishes" class="nav-link text-dark fw-semibold <?php echo ($active_tab == 'dishes') ? 'active bg-light rounded' : ''; ?>">
                                <i class="fas fa-utensils me-2"></i> Manage Dishes
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a href="index.php" class="nav-link text-muted" target="_blank">
                                <i class="fas fa-globe me-2"></i> View Website
                            </a>
                        </li>
                    </ul>
                </div>
                <div>
                    <a href="admin_logout.php" class="btn btn-danger w-100 fw-semibold"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">Admin Dashboard</h2>
                    <span class="text-muted">Welcome, Admin</span>
                </div>

                <?php if ($active_tab == 'messages'): ?>
                    <!-- Messages Section -->
                    <div class="card-box">
                        <h4 class="fw-bold mb-3">User Contact Messages</h4>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Naam</th>
                                        <th>Email</th>
                                        <th>Message</th>
                                        <th>Waqt</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($messages_result && mysqli_num_rows($messages_result) > 0): ?>
                                        <?php while ($row = mysqli_fetch_assoc($messages_result)): ?>
                                            <tr>
                                                <td><?php echo $row['id']; ?></td>
                                                <td class="fw-semibold"><?php echo htmlspecialchars($row['name']); ?></td>
                                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                                <td><?php echo htmlspecialchars($row['message']); ?></td>
                                                <td><small class="text-muted"><?php echo $row['created_at']; ?></small></td>
                                                <td>
                                                    <a href="delete.php?id=<?php echo $row['id']; ?>&type=message" class="btn btn-sm btn-outline-danger" onclick="return confirm('Kya aap waqai is message ko delete karna chahti hain?');">
                                                        <i class="fas fa-trash-alt"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">Abhi tak koi message موصول nahi hua.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- Dishes Section -->
                    <div class="card-box">
                        <h4 class="fw-bold mb-3">Manage Featured Dishes</h4>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Dish Name</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($dishes_result && mysqli_num_rows($dishes_result) > 0): ?>
                                        <?php while ($row = mysqli_fetch_assoc($dishes_result)): ?>
                                            <tr>
                                                <td><?php echo $row['id']; ?></td>
                                                <td><img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" width="50" height="50" style="object-fit:cover; border-radius:8px;" alt=""></td>
                                                <td class="fw-semibold"><?php echo htmlspecialchars($row['name']); ?></td>
                                                <td><span class="badge bg-danger"><?php echo htmlspecialchars($row['category']); ?></span></td>
                                                <td>$<?php echo htmlspecialchars($row['price']); ?></td>
                                                <td>
                                                    <a href="delete.php?id=<?php echo $row['id']; ?>&type=dish" class="btn btn-sm btn-outline-danger" onclick="return confirm('Kya aap waqai is dish ko delete karna chahti hain?');">
                                                        <i class="fas fa-trash-alt"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">Koi dish mojood nahi hai.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</body>
</html>