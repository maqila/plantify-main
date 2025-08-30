<x-dashboard>
    <x-slot:title>{{ $title }}</x-slot>
    <h3>Welcome to About US Plant Disease</h3>
    <!-- Begin Page Content -->
    <div class="container-fluid">
        <!-- User Info Card -->
        <div class="card shadow mb-4">
            <!-- Card Header -->
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Plant Disease</h6>
            </div>
            <!-- Card Body -->
            <div class="card-body text-justify">
                <img src="../img/banner.png" alt="plantify-apps" class="img-fluid">
            </div>
        </div>
        <!-- Bacteria -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-danger">Bacteria</h6>
            </div>
            <div class="card-body">
                <h6>Gejala:</h6>
                <ul>
                    <li>Daun menguning di sisi daun</li>
                    <li>Terdapat bercak atau berwarna gelap di sekitar area menguning</li>
                    <li>Lesi bermata hitam</li>
                    <li>Bintik-bintik cokelat dengan lingkaran cahaya kuning</li>
                    <li>Daun kering, layu, dan rontok</li>
                </ul>
                <h6>Penyebab:</h6>
                <ul>
                    <li>Kelembapan tanah tidak tepat, terlalu banyak air</li>
                    <li>Kekurangan nutrisi, salah satunya adalah nitrogen</li>
                    <li>Cahaya yang tidak sesuai (terlalu banyak atau kurang)</li>
                    <li>Infeksi bakteri</li>
                </ul>
                <h6>Penanganan:</h6>
                <ul>
                    <li>Menyiram tanaman ketika atas tanah sekitar 2-3 inci mulai kering</li>
                    <li>Berikan pupuk yang seimbang sesuai kebutuhan</li>
                    <li>Tempatkan tanaman di lokasi yang tidak langsung terkena cahaya matahari</li>
                    <li>Menyemprot daun dengan larutan air sabun atau obat pengusir serangga</li>
                    <li>Jaga kebersihan tanah dan sterilisasi alat yang digunakan</li>
                </ul>
            </div>
        </div>

        <!-- Fungus -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-warning">Fungus</h6>
            </div>
            <div class="card-body">
                <h6>Gejala:</h6>
                <ul>
                    <li>Daun menggulung</li>
                    <li>Muncul bercak berwarna coklat, kuning, hitam, atau abu-abu pada daun</li>
                    <li>Tanaman layu meskipun telah disiram cukup</li>
                </ul>
                <h6>Penyebab:</h6>
                <ul>
                    <li>Tanaman kekurangan nutrisi</li>
                    <li>Kelembapan tinggi karena seringnya menyiram tanaman</li>
                    <li>Kurangnya sirkulasi udara</li>
                    <li>Tanah atau media tanam terinfeksi jamur</li>
                    <li>Menyebar melalui serangga</li>
                </ul>
                <h6>Penanganan:</h6>
                <ul>
                    <li>Gunakan fungisida dengan dosis yang tepat</li>
                    <li>Siram tanaman pada pagi hari, hindari penyiraman berlebihan</li>
                    <li>Sterilisasi alat yang digunakan dalam merawat tanaman</li>
                    <li>Sediakan tempat dengan drainase baik dan sirkulasi udara yang cukup</li>
                </ul>
            </div>
        </div>

        <!-- Pests -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Pests</h6>
            </div>
            <div class="card-body">
                <h6>Gejala:</h6>
                <ul>
                    <li>Daun menguning atau terbakar</li>
                    <li>Muncul bercak cokelat pada daun</li>
                    <li>Daun menggulung atau berkerut</li>
                </ul>
                <h6>Penyebab:</h6>
                <ul>
                    <li>Penggunaan pestisida yang berlebihan</li>
                    <li>Jenis pestisida tidak sesuai dengan tanaman</li>
                    <li>Pencampuran pestisida yang tidak sesuai</li>
                </ul>
                <h6>Penanganan:</h6>
                <ul>
                    <li>Gunakan pestisida dengan dosis yang tepat</li>
                    <li>Hindari kontak langsung dengan bagian tanaman yang sensitif</li>
                    <li>Potong bagian tanaman yang rusak untuk mencegah penyebaran</li>
                </ul>
            </div>
        </div>

        <!-- Virus -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Virus</h6>
            </div>
            <div class="card-body">
                <h6>Gejala:</h6>
                <ul>
                    <li>Bintik-bintik atau pita kuning di sepanjang urat daun</li>
                    <li>Daun rontok</li>
                    <li>Muncul bercak atau cincin berwarna kuning, coklat, atau putih pada daun</li>
                </ul>
                <h6>Penyebab:</h6>
                <ul>
                    <li>Disebarkan oleh serangga</li>
                    <li>Hama kutu daun</li>
                    <li>Alat yang digunakan terkontaminasi virus</li>
                </ul>
                <h6>Penanganan:</h6>
                <ul>
                    <li>Pangkas bagian yang terinfeksi</li>
                    <li>Hindari menyentuh tanaman tanpa mencuci tangan</li>
                    <li>Gunakan insektisida yang tepat</li>
                    <li>Sterilisasi alat yang digunakan dalam merawat tanaman</li>
                </ul>
            </div>
        </div>

        <!-- Healthy -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-secondary">Healthy</h6>
            </div>
            <div class="card-body">
                <h6>Perawatan:</h6>
                <ul>
                    <li>Siram tanaman secara teratur, tetapi jangan berlebihan</li>
                    <li>Pastikan tanaman mendapatkan cahaya yang cukup</li>
                    <li>Bersihkan daun secara rutin dari debu dan kotoran</li>
                    <li>Pindahkan ke pot yang lebih besar jika diperlukan</li>
                </ul>
            </div>
        </div>
        {{-- <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">Virus</h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Symptoms:</strong> Bintik-bintik atau pita kuning di sepanjang urat
                            daun.;Daun rontok;Muncul bercak atau cincin berwarna kuning, coklat atau putih pada
                            daun.</p>
                        <p><strong>Cause:</strong> Disebarkan oleh serangga;Hama kutu daun;Alat yang digunakan
                            terkontaminasi virus</p>
                        <p><strong>Treatment:</strong> Pangkas bagian yang terinfeksi.;Hindari menyentuh tanaman
                            (selalu mencuci tangan sebelum dan sesudah merawat tanaman);Menggunakan insektisida
                            yang tepat untuk membasmi serangga;Sterilisasi alat yang digunakan dalam merawat
                            tanaman.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">Bakteri</h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Symptoms:</strong> Daun menguning di sisi daun;Terdapat bercak atau berwarna
                            gelap di sekitar area menguning;Lesi bermata hitam;Bintik-bintik cokelat dengan
                            lingkaran cahaya kuning;Daun kering, layu dan rontok</p>
                        <p><strong>Cause:</strong> Kelembapan Tanah tidak tepat, terlalu banyak air;Kekurangan
                            Nutrisi, salah satunya adalah nitrogen;Cahaya yang tidak sesuai (terlalu banyak
                            terkena cahaya matahari langsung atau kurang terkena matahari);Infeksi bakteri</p>
                        <p><strong>Treatment:</strong> Menyiram tanaman ketika atas tanah sekitar 2-3 inci mulai
                            kering.;Berikan bubuk yang seimbang sesuai dengan kebutuhan tanaman.;Tempatkan
                            tanaman di lokasi yang tidak langsung terkena cahaya matahari.;Menyemprot daun
                            dengan larutan air sabun atau obat pengusir serangga.;Jaga kebersihan tanah dan
                            sterilisasi alat yang digunakan.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">Hama</h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Symptoms:</strong> Daun menguning atau terbakar;Muncul bercak cokelat pada
                            daun;Daun menggulung atau berkerut</p>
                        <p><strong>Cause:</strong> Penggunaan pestisida yang berlebihan;Jenis pestisida tidak
                            sesuai dengan tanaman;Pencampuran pestisida yang tidak sesuai</p>
                        <p><strong>Treatment:</strong> Menggunakan pestisida dengan dosis yang tepat dan
                            sesuai.;Hindari kontak langsung dengan bagian tanaman yang sensitive seperti pucuk
                            daun.;Potong bagian tanaman yang rusak untuk mencegah penyebaran lebih lanjut.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">Jamur</h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Symptoms:</strong> Daun menggulung;Munculnya bercak berwarna coklat, kuning,
                            hitam atau abu-abu pada daun.;Tanaman layu meskipun telah disiram dengan cukup.</p>
                        <p><strong>Cause:</strong> Tanaman Kekurangan Nutrisi;Kelembaban tinggi dikarenakan
                            seringnya menyiram tanaman;Kurangnya sirkulasi udara;Tanah atau media tanam
                            terinfeksi jamur;Menyebar melalui serangga</p>
                        <p><strong>Treatment:</strong> Menggunakan fungisida dengan dosis yang tepat dan
                            sesuai;Siram tanaman pada pagi hari, hindari menyirami tanaman terlalu
                            sering.;Sterilisasi alat yang digunakan dalam merawat tanaman.;Sediakan tempat
                            penanaman yang terkena matahari, memiliki drainase yang baik serta memiliki
                            sirkulasi udara yang baik.</p>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>
</x-dashboard>
