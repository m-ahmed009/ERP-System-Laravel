<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP System - Landing Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background-image: url('{{ asset('images/hero.jpg') }}');
            background-size: cover;
            background-position: center center;
            color: white;
            padding: 100px 0px;
            text-align: center;
            position: relative;
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: bold;
        }

        .hero-section p {
            font-size: 1.25rem;
        }

        .hero-section .btn {
            font-size: 1.25rem;
            padding: 10px 20px;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }
        .hero-section .container {
            position: relative;
            z-index: 2;
        }
        .module-card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
        }

        .module-card:hover {
            transform: translateY(-10px);
        }

        .module-icon {
            font-size: 50px;
            color: #007bff;
        }

        .module-card .card-body {
            text-align: center;
        }

        .module-card .card-title {
            font-size: 1.25rem;
            margin-top: 20px;
        }

        .module-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            overflow: hidden;
        }

        .footer {
            background: #f8f9fa;
            padding: 30px 0;
            text-align: center;
            border-top: 1px solid #ddd;
        }

        .footer p {
            margin-bottom: 0;
        }
    </style>
</head>

<body>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1>Welcome to Our ERP System</h1>
            <p class="lead">Streamline your business operations with powerful modules for Products, Purchases, and Sales.</p>
            <a href="/login" class="btn btn-light btn-lg">Login Pannel</a>
        </div>
    </section>

    <!-- Modules Section -->
    <section class="modules-section py-5">
        <div class="container">
            <h2 class="text-center mb-4">Our ERP Modules</h2>
            <div class="row">
                <!-- Products Module -->
                <div class="col-md-4">
                    <div class="card module-card">
                        <img src="{{ asset('images/products.jpg') }}" class="card-img-top" alt="Products Module">
                        <div class="card-body">
                            <h5 class="card-title">Products Module</h5>
                        </div>
                    </div>
                </div>

                <!-- Purchase Module -->
                <div class="col-md-4">
                    <div class="card module-card">
                        <img src="{{ asset('images/purchase.webp') }}" class="card-img-top" alt="Purchase Module">
                        <div class="card-body">
                            <h5 class="card-title">Purchase Module</h5>
                        </div>
                    </div>
                </div>

                <!-- Sales Module -->
                <div class="col-md-4">
                    <div class="card module-card">
                        <img src="{{ asset('images/sales.jpg') }}" class="card-img-top" alt="Sales Module">
                        <div class="card-body">
                            <h5 class="card-title">Sales Module</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 ERP System. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.js"></script>
</body>

</html>
