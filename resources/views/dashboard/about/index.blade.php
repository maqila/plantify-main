<x-dashboard>
    <x-slot:title>{{ $title }}</x-slot>
    <h3>Welcome to About Us - Plantify Apps</h3>
    <div class="container-fluid">
        <!-- Plantify Information Card -->
        <div class="card shadow mb-4">
            <!-- Card Header -->
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">About Plantify Apps</h6>
            </div>
            <!-- Card Body -->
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

        <!-- Features Card -->
        <div class="card shadow mb-4">
            <!-- Card Header -->
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Features of Plantify Apps</h6>
            </div>
            <!-- Card Body -->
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

        <!-- Footer Note -->
        <div class="text-center mt-4">
            <p class="text-muted">
                Plantify dirancang untuk membantu Anda merawat tanaman hias dengan lebih baik dan mendeteksi penyakit
                sejak dini. Nikmati pengalaman berkebun yang lebih mudah dan efektif dengan Plantify.
            </p>
        </div>
    </div>
</x-dashboard>
