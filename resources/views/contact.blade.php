<x-layouts.homepage title="Kontak Sekolah">

    <style>
        .contact-card {
            border-radius: 16px;
            padding: 25px;
            background: white;
            transition: all 0.3s ease;
            text-align: center;
        }

        .contact-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .contact-icon {
            font-size: 2.8rem;
            margin-bottom: 10px;
            color: #0d6efd;
        }
    </style>

    <div class="container py-5">
        <h2 class="mb-3 text-center fw-bold text-white">Kontak Sekolah</h2>

        <div class="row g-4 justify-content-center">

            {{-- Alamat --}}
            <div class="col-md-6 col-lg-6">
                <div class="card shadow contact-card">
                    <i class="bi bi-geo-alt-fill contact-icon"></i>
                    <h5 class="fw-bold">Alamat</h5>
                    <p class="mb-0">Jl. Budi Utomo No. 7 RT.004 RW.008, Kel. Pasar Baru Kec. Sawah Besar Jakarta Pusat Provinsi Daerah Khusus Ibukota Jakarta 10710</p>
                </div>
            </div>

            {{-- Telepon --}}
            <div class="col-md-6 col-lg-6">
                <div class="card shadow contact-card">
                    <i class="bi bi-telephone-fill contact-icon"></i>
                    <h5 class="fw-bold">Telepon / Fax</h5>
                    <p class="mb-0">021-3813630 / (021) 350 4091</p>
                </div>
            </div>

            {{-- Email --}}
            <div class="col-md-6 col-lg-6">
                <div class="card shadow contact-card">
                    <i class="bi bi-envelope-fill contact-icon"></i>
                    <h5 class="fw-bold">Email</h5>
                    <p class="mb-0">smkn1jakarta@gmail.com</p>
                </div>
            </div>

            {{-- Website --}}
            <div class="col-md-6 col-lg-6">
                <div class="card shadow contact-card">
                    <i class="bi bi-globe2 contact-icon"></i>
                    <h5 class="fw-bold">Website</h5>
                    <a href="https:https://smkn1jakarta.sch.id/" target="_blank">
                        https://smkn1jakarta.sch.id/
                    </a>
                </div>
            </div>

        </div>
        {{-- Google Maps --}}
            <div class="mt-5">
                <h3 class="text-center fw-bold mb-3 text-white">Lokasi Sekolah</h3>

                <div class="map-container shadow rounded" style="overflow:hidden; height:400px;">
                    <iframe 
                        width="100%" 
                        height="100%" 
                        frameborder="0" 
                        style="border:0;"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126.999999999!2d106.832!3d-6.169!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6a1f3b7b6c1bfb%3A0x123456789abcdef!2sSMKN%201%20Jakarta!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid">
                    </iframe>
                </div>
            </div>

    </div>

</x-layouts.homepage>
