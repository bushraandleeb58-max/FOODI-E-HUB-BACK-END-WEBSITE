<!DOCTYPE html>
<html lang="ur">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Foodie Hub</title>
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

        .service-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            height: 100%;
            border: none;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .payment-box {
            background: var(--white);
            border-radius: 16px;
            padding: 25px;
            box-shadow: var(--shadow);
            text-align: center;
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
                    <li class="nav-item"><a class="nav-link active" href="services.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- SERVICES PAGE HERO HEADER -->
    <header class="sub-hero text-white text-center py-5"
        style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('uploads/service8.jpg') center/cover no-repeat;">
        <div class="container py-4">
            <h1 class="fw-bold display-4" style="color: #ff4757;">Our Services</h1>
            <p class="lead text-light mb-0">Behtareen Khidmat aur Aasan Payment Tareeqay</p>
        </div>
    </header>

    <div class="container-content">
        <h2 class="section-title">Our Services</h2>
        <p class="section-subtitle">Behtareen Khidmat Aap Ke Liye</p>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card service-card">
                    <img src="uploads/service 9 - Copy.jpg" class="card-img-top" alt="Delivery"
                        style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-2">Fast Home Delivery</h4>
                        <p class="text-muted small">Ghar baite garam khana waqt par hasil karein. Hamari delivery
                            service 24/7 active hai.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card service-card">
                    <img src="uploads/services2.jpg" class="card-img-top" alt="Dine In"
                        style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-2">Dine-In Ambiance</h4>
                        <p class="text-muted small">Family aur friends ke sath shandar aur pur-sukoon mahol mein khane
                            ka lutf uthayein.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card service-card">
                    <img src="uploads/service3.jpg" class="card-img-top" alt="Catering"
                        style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-2">Party Catering</h4>
                        <p class="text-muted small">Shaadi, birthday ya kisi bhi event ke liye special order book
                            karwayein.</p>
                    </div>
                </div>
            </div>
        </div>

        <h3 class="fw-bold text-center mb-4">Accepted Payment Methods</h3>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="payment-box">
                    <i class="fas fa-money-bill-wave fa-2x text-danger mb-3"></i>
                    <h5 class="fw-bold">Cash On Delivery (COD)</h5>
                    <p class="text-muted small mb-0">Order ghar par milne ke baad cash payment karein.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="payment-box">
                    <i class="fas fa-credit-card fa-2x text-danger mb-3"></i>
                    <h5 class="fw-bold">Online Cards & Wallets</h5>
                    <p class="text-muted small mb-0">Visa/MasterCard, Debit Cards, aur Online Bank Transfer
                        qabil-e-qubool hain.</p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p class="mb-0 text-muted">&copy; 2026 Foodie Hub. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>