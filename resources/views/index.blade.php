<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plantify - Plant Detection</title>
    <!-- Custom fonts for this template-->
    <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <!-- Bootstrap core CSS-->
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom styles for this template-->
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        /* Smooth scrolling for About Us link */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow mb-4 sticky-top">
        <div class="container">
            <!-- Logo dan Brand -->
            <a class="navbar-brand d-flex align-items-center" href="/">
                <img src="../img/logo.png" alt="Plantify Logo" class="me-2" style="width: 40px; height: 40px;">
                <span class="text-success fw-bold fs-4">Plantify</span>
            </a>

            <!-- Toggle Button untuk Mobile -->
            <button class="navbar-toggler bg-success text-white" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Links (Registration & Login) -->
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item me-3">
                        <a class="nav-link text-success fw-bold" href="#about-us">About Us</a>
                    </li>
                    @if (!session()->has('access_token'))
                        <li class="nav-item me-2">
                            <a class="nav-link text-success fw-bold" href="/register">Registration</a>
                        </li>
                        <li class="nav-item">
                            <a href="/login" class="btn btn-success rounded-pill px-4">Login</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="/dashboard" class="btn btn-success rounded-pill px-4">Dashboard</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>


    <!-- Main Section -->
    <section class="container text-center my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="fw-bold display-4 text-success">App Plant Disease Detection</h1>
                @if (session()->has('access_token'))
                    <p class="lead">Welcome to Plantify, the app that helps you identify plants Disease with just a
                        photo!</p>
                @else
                    <p class="lead">Welcome to Plantify, the app that helps you identify plants Disease with just a
                        photo!</p>
                    <a href="/register" class="btn btn-success btn-lg">Get Started</a>
                @endif
            </div>
        </div>
        <div class="row justify-content-center mt-0">
            <div class="col-md-4">
                <img src="../img/iphone-kiri.png" alt="Phone Mockup 1" class="img-fluid ml-4">
            </div>
            <div class="col-md-4">
                <img src="../img/iphone-kanan.png" alt="Phone Mockup 2" class="img-fluid mr-4">
            </div>
        </div>
    </section>

    <!-- About Us Section -->
    <section id="about-us" class="container my-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">About Plantify Apps</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <img src="../img/banner.png" alt="Plantify Banner" class="img-fluid rounded">
                </div>
                <p class="text-justify">
                    <strong>Plantify Apps</strong> adalah aplikasi inovatif yang dirancang untuk mendeteksi dini
                    penyakit tanaman hias menggunakan teknologi pengolahan citra daun. Dengan menggunakan algoritma
                    berbasis kecerdasan buatan, Plantify mampu mengenali dan mengkategorikan penyakit tanaman dalam lima
                    kategori utama:
                </p>
                <ul>
                    <li><strong>Virus:</strong> Penyakit yang sering menyebabkan perubahan warna dan deformasi pada
                        daun.</li>
                    <li><strong>Jamur:</strong> Ditandai dengan bercak pada daun, pertumbuhan jamur, atau akar busuk.
                    </li>
                    <li><strong>Bakteri:</strong> Menyebabkan layu, bercak daun, dan pembusukan tanaman.</li>
                    <li><strong>Hama:</strong> Kerusakan tanaman akibat serangan kutu daun, ulat, dan serangga lainnya.
                    </li>
                    <li><strong>Sehat:</strong> Tanaman dalam kondisi optimal tanpa gejala penyakit.</li>
                </ul>
                <p class="text-justify">
                    Dengan Plantify, pengguna dapat dengan mudah mendeteksi kondisi tanaman, menampilkan riwayat deteksi
                    sebelumnya, dan mendapatkan informasi tentang ciri-ciri penyakit yang terdeteksi serta
                    langkah-langkah penanganan yang disarankan.
                </p>
            </div>
        </div>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Features of Plantify Apps</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-header bg-success text-white text-center">
                                <strong>Deteksi Penyakit</strong>
                            </div>
                            <div class="card-body">
                                <p class="text-justify">
                                    Plantify menggunakan citra daun untuk mendiagnosis penyakit tanaman secara akurat.
                                    Sistem kami mengidentifikasi kategori penyakit berdasarkan gejala yang terlihat pada
                                    daun.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-header bg-primary text-white text-center">
                                <strong>Riwayat Deteksi</strong>
                            </div>
                            <div class="card-body">
                                <p class="text-justify">
                                    Aplikasi ini menyimpan semua riwayat deteksi tanaman Anda, sehingga Anda dapat
                                    memantau kesehatan tanaman dari waktu ke waktu dan mengambil tindakan pencegahan
                                    jika diperlukan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-header bg-warning text-dark text-center">
                                <strong>Ciri-ciri Penyakit</strong>
                            </div>
                            <div class="card-body">
                                <p class="text-justify">
                                    Plantify memberikan informasi rinci tentang ciri-ciri penyakit yang terdeteksi,
                                    termasuk gejala spesifik pada tanaman yang terinfeksi.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-header bg-info text-white text-center">
                                <strong>Cara Penanganan</strong>
                            </div>
                            <div class="card-body">
                                <p class="text-justify">
                                    Selain mendeteksi penyakit, Plantify juga memberikan rekomendasi langkah-langkah
                                    perawatan dan pengobatan untuk setiap jenis penyakit yang terdeteksi.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <p class="text-muted">
                Plantify dirancang untuk membantu Anda merawat tanaman hias dengan lebih baik dan mendeteksi penyakit
                sejak dini. Nikmati pengalaman berkebun yang lebih mudah dan efektif dengan Plantify.
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-light py-4">
        <div class="container text-center">
            <p class="mb-0 text-muted">&copy; 2024 Plantify. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap core JavaScript-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
    <!-- Custom scripts for all pages-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.3/js/sb-admin-2.min.js"></script>

</body>

</html>
