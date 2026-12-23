<?php
// Database Connection
$host     = "localhost";
$username = "root";
$password = "";
$database = "foodiehub";

$conn = @mysqli_connect($host, $username, $password, $database);

$success_msg = "";

// Form Submit Handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";
        if (mysqli_query($conn, $sql)) {
            $success_msg = "Aap ka paigham kamiyabi se bhej diya gaya hai! Shukriya.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ur">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Foodie Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
            font-weight: 700;
            color: var(--text-dark);
        }

        .section-subtitle {
            text-align: center;
            color: var(--primary-color);
            font-size: 1.1rem;
            margin-bottom: 40px;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .contact-box {
            background: var(--white);
            border-radius: 16px;
            padding: 30px;
            box-shadow: var(--shadow);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(255, 71, 87, 0.25);
        }

        .btn-custom {
            background: var(--primary-color);
            color: var(--white);
            font-weight: 600;
            border: none;
            padding: 12px;
            transition: var(--transition);
        }

        .btn-custom:hover {
            background: #ff2e43;
            color: var(--white);
        }

        .social-links a {
            display: inline-flex;
            width: 45px;
            height: 45px;
            background: #ffeae8;
            color: var(--primary-color);
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-right: 12px;
            font-size: 1.2rem;
            transition: var(--transition);
            text-decoration: none;
        }

        .social-links a:hover {
            background: var(--primary-color);
            color: var(--white);
            transform: translateY(-3px);
        }

        footer {
            background: var(--white);
            padding: 20px 0;
            text-align: center;
            margin-top: 50px;
            box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.03);
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">Foodie Hub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTACT PAGE HERO HEADER -->
    <header class="sub-hero text-white text-center py-5"
        style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('uploads/services6.jpg') center/cover no-repeat;">
        <div class="container py-4">
            <h1 class="fw-bold display-4" style="color: #ff4757;">Contact Us</h1>
            <p class="lead text-light mb-0">"We’d Love to Hear From You—Let's Connect!"</p>
        </div>
    </header>

    <div class="container-content">
        <h2 class="section-title">Contact Us</h2>
        <p class="section-subtitle">"Get in Touch with Us for Reservations, Orders, or Inquiries."</p>

        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success text-center fw-bold mb-4"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <div class="row g-4 mb-5">
            <div class="col-lg-7">
                <div class="contact-box">
                    <h3 class="fw-bold mb-4">Send Us a Message</h3>
                    <form action="contact.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Aap Ka Naam</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Paigham / Message</label>
                            <textarea name="message" class="form-control" rows="4" placeholder="Write your message..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-custom w-100 rounded-3">Send Message</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="contact-box h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h3 class="fw-bold mb-4">Get In Touch</h3>
                        <p class="text-muted mb-4">Kohi sawal ho ya order detail darkar ho, aap hum se direct raabta kar sakte hain[cite: 2].</p>

                        <div class="d-flex align-items-center mb-3">
                            <div class="fs-4 text-danger me-3"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <h6 class="mb-0 fw-bold">Address</h6><small class="text-muted">Auto Bhan Road, Hyderabad, Pakistan</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="fs-4 text-danger me-3"><i class="fas fa-phone-alt"></i></div>
                            <div>
                                <h6 class="mb-0 fw-bold">Phone</h6><small class="text-muted">+92 300 1234567</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-4">
                            <div class="fs-4 text-danger me-3"><i class="fas fa-envelope"></i></div>
                            <div>
                                <h6 class="mb-0 fw-bold">Email</h6><small class="text-muted">info@foodiehub.com</small>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h6 class="fw-bold mb-3">Connect With Us:</h6>
                        <div class="social-links">
                            <a href="https://whatsapp.com" target="_blank"><i class="fab fa-whatsapp"></i></a>
                            <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="contact-box p-3">
            <h4 class="fw-bold mb-3 text-center">Our Location</h4>
            <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14479.824795748!2d68.3578!3d25.3960!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x394c70f6d634cf15%3A0x6b10706213768b92!2sAuto%20Bhan%20Rd%2C%20Hyderabad%2C%20Sindh%2C%20Pakistan!5e0!3m2!1sen!2s!4v1650000000000!5m2!1sen!2s"
                    style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>

    <footer>
        <p class="mb-0 text-muted">&copy; 2026 Foodie Hub. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
if ($conn) {
    mysqli_close($conn);
}
?>