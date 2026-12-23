<?php
// Database Connection
$host     = "localhost";
$username = "root";
$password = "";
$database = "foodiehub";

$conn = @mysqli_connect($host, $username, $password, $database);
?>
<!DOCTYPE html>
<html lang="ur">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodie Hub - Home</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary-color: #ff4757;
            --text-dark: #2f3542;
            --bg-light: #f1f2f6;
            --white: #ffffff;
            --shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            --transition: all 0.3s ease;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        .custom-navbar {
            background-color: var(--white) !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.5rem;
        }

        .nav-link {
            font-weight: 600;
            color: var(--text-dark) !important;
            transition: var(--transition);
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary-color) !important;
        }

        .container-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: var(--text-dark);
            font-weight: 700;
            margin-top: 40px;
        }

        .section-title:first-of-type {
            margin-top: 0;
        }

        .big-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .small-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .small-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            padding: 20px;
            text-align: center;
        }

        .small-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .small-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            margin: 10px 0;
        }

        .small-card a {
            display: inline-block;
            margin-top: 10px;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .big-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }

        .big-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .big-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-body {
            padding: 20px;
        }

        .badge-custom {
            background-color: #ffeae8;
            color: var(--primary-color);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .btn-custom {
            background: var(--primary-color);
            color: var(--white);
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-custom:hover {
            background: #ff2e43;
            color: var(--white);
        }

        footer {
            background: var(--white);
            padding: 20px 0;
            text-align: center;
            margin-top: 50px;
            box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.03);
        }

        @media (max-width: 768px) {
            .big-cards-grid,
            .small-cards-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">Foodie Hub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- MAIN HOME HERO SECTION -->
    <header class="hero-section text-white text-center d-flex align-items-center justify-content-center"
        style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('uploads/home hero section.jpg') center/cover no-repeat; height: 75vh;">
        <div class="container">
            <h1 class="display-3 fw-bold mb-3" style="color: #ff4757;">Welcome To Foodie Hub</h1>
            <p class="lead mb-4" style="font-size: 1.25rem;">"Great food, amazing flavors, and lightning-fast delivery—anytime you need!"</p>
            <a href="services.php" class="btn btn-danger btn-lg px-4 py-2 fw-bold rounded-pill"
                style="background-color: #ff4757; border: none;">Explore Our Services</a>
        </div>
    </header>

    <!-- CONTENT -->
    <div class="container-content">
        <!-- SMALL CARDS -->
        <h2 class="section-title">Small Cards (6)</h2>
        <div class="small-cards-grid">
            <?php
            $icons = ['⚡', '⭐', '🚀', '🎯', '💡', '🔥'];
            $i = 0;
            
            $quick_query = "SELECT * FROM quick_bites";
            $quick_result = $conn ? mysqli_query($conn, $quick_query) : false;

            if ($quick_result && mysqli_num_rows($quick_result) > 0) {
                while ($row = mysqli_fetch_assoc($quick_result)) {
                    $icon = $icons[$i % count($icons)];
                    // Direct uploads folder path mapping with database image column
                    $img_path = "uploads/" . $row['image'];
                    $dish_name = htmlspecialchars($row['name']);
                    $i++;
            ?>
                <div class="small-card">
                    <div class="fs-2"><?php echo $icon; ?></div>
                    <img src="<?php echo htmlspecialchars($img_path); ?>" alt="<?php echo $dish_name; ?>">
                    <h3><?php echo $dish_name; ?></h3>
                    <a href="services.php">Read More</a>
                </div>
            <?php 
                }
            }
            ?>
        </div>

        <!-- BIG CARDS -->
        <h2 class="section-title">Big Cards (6)</h2>
        <div class="big-cards-grid">
            <?php
            $featured_query = "SELECT * FROM featured_dishes";
            $featured_result = $conn ? mysqli_query($conn, $featured_query) : false;

            if ($featured_result && mysqli_num_rows($featured_result) > 0) {
                while ($row = mysqli_fetch_assoc($featured_result)) {
                    $badge = htmlspecialchars($row['category']);
                    // Direct uploads folder path mapping with database image column
                    $img_path = "uploads/" . $row['image'];
                    $dish_name = htmlspecialchars($row['name']);
            ?>
                <div class="big-card">
                    <img src="<?php echo htmlspecialchars($img_path); ?>" alt="<?php echo $dish_name; ?>">
                    <div class="card-body">
                        <span class="badge-custom"><?php echo $badge; ?></span>
                        <h3 class="mt-2"><?php echo $dish_name; ?></h3>
                        <a href="services.php" class="btn-custom">Read More</a>
                    </div>
                </div>
            <?php 
                }
            }
            ?>
        </div>
    </div>

    <footer>
        <p class="mb-0 text-muted">&copy; 2026 Foodie Hub. All Rights Reserved.</p>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
if ($conn) {
    mysqli_close($conn);
}
?>