<x-layouts.homepage title="Biodata Sekolah">

    <style>
        /* Efek hover card */
        .bio-card {
            transition: all 0.3s ease;
            border-radius: 14px;
        }

        .bio-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .visi-misi-card {
            border-radius: 16px;
            padding: 25px;
            background: white;
            transition: all 0.3s ease;
        }

        .visi-misi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .visi-misi-title {
            font-weight: 700;
            font-size: 1.7rem;
        }

        .visi-misi-text {
            text-align: justify;
            line-height: 1.7;
            font-size: 1.05rem;
        }

        ul.misi-list li {
            margin-bottom: 8px;
            line-height: 1.7;
        }
    </style>

    <div class="container py-2">
        <h2 class="text-center mb-4 fw-bold text-white">Identitas Sekolah</h2>

        <div class="row g-4">
            {{-- Nama Sekolah --}}
            <div class="col-md-6 col-lg-6">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">Nama Sekolah</h5>
                    <p class="mb-0">SMK Negeri 1 Jakarta</p>
                </div>
            </div>

            {{-- Alamat --}}
            <div class="col-md-6 col-lg-6">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">Alamat</h5>
                    <p class="mb-0">Jl. Budi Utomo No. 7 RT.004 RW.008, Kel. Pasar Baru Kec. Sawah Besar Jakarta Pusat Provinsi Daerah Khusus Ibukota Jakarta 10710</p>
                </div>
            </div>

            {{-- Akreditasi --}}
            <div class="col-md-6 col-lg-6">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">Akreditasi</h5>
                    <p class="mb-0">A</p>
                </div>
            </div>

            {{-- NPSN --}}
            <div class="col-md-6 col-lg-6">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">NPSN</h5>
                    <p class="mb-0">20100143</p>
                </div>
            </div>
        </div>

        {{-- Visi & Misi --}}
        <div class="row justify-content-center g-4 mt-4">
            {{-- Card Visi --}}
            <div class="col-lg-5">
                <div class="card shadow visi-misi-card h-100">
                    <h2 class="visi-misi-title mb-3 text-center">Visi</h2>
                    <p class="visi-misi-text">
                        Menjadikan SMK Negeri 1 Jakarta sebagai sekolah pilihan masyarakat dan sebagai pilar bagi dunia usaha dan dunia industri.
                    </p>
                </div>
            </div>

            {{-- Card Misi --}}
            <div class="col-lg-5">
                <div class="card shadow visi-misi-card h-100">
                    <h2 class="visi-misi-title mb-3 text-center">Misi</h2>
                    <ul class="misi-list">
                        <li>Menerapkan Keterbukaan, Kemitraan dan Pelayanan prima.</li>
                        <li>Mengembangkan Keunggulan Keterampilan, dan ketelitian dengan mengutamakan Kedisiplinan dan kejujuran yang dilandasi oleh jiwa dan semangat Keimanan, Kreatifitas, Kekeluargaan dan Kepedulian serta kasih sayang terhadap sesama dan lingkungan.</li>
                        <li>Membangun dan membina jaringan kerjasama dengan dunia usaha dan industri Nasional dan Internasional serta masyarakat luas dalam mengembangkan standar lulusan.</li>
                        <li>Mewujudkan SMK Negeri 1 Jakarta menjadi Sekolah Bertaraf Internasional.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

</x-layouts.homepage>