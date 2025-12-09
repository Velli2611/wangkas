<x-layouts.homepage title="Sejarah Sekolah">

    <style>
        .history-card {
            border-radius: 16px;
            padding: 25px;
            background: white;
            transition: all 0.3s ease;
        }

        .history-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .history-title {
            font-weight: 700;
            font-size: 1.7rem;
        }

        .history-text {
            text-align: justify;
            line-height: 1.7;
            font-size: 1.05rem;
        }
    </style>

    <div class="container py-5">
        {{-- Card Sejarah --}}
        <div class="row justify-content-center mb-3">
            <div class="col-lg-10">
                <div class="card shadow history-card">

                    <h2 class="history-title mb-4 text-center">
                        Sejarah SMKN 1 Jakarta
                    </h2>

                    <p class="history-text">
                        Sekolah Menengah Kejuruan Negeri 1 Jakarta adalah sekolah teknik yang tergolong paling tua diantara sekolah teknik yang ada di Jakarta. 
                        Menurut informasi para sesepuh, sekolah ini didirikan pada tahun <strong>1906</strong> oleh Belanda dengan nama 
                        <strong>“KONING KLIKE WILHELMINA SCHOOL” (KWS)</strong>. 
                        KWS tersebut didirikan Belanda dengan tujuan mendidik siswa-siswa Belanda dan siswi pribumi pilihan yang dipersiapkan sebagai tenaga teknik 
                        dalam rangka membangun negara Hindia Belanda. 
                        Konon, banyak lulusan KWS yang berhasil pada masa itu.
                    </p>

                    <p class="history-text mt-3">
                        Kemudian setelah Indonesia merdeka pada tanggal <strong>17 Agustus 1945</strong> dan kekuasaan pemerintah diambil alih oleh putra bangsa Indonesia, 
                        maka pada tahun <strong>1946</strong> Koning Klike Wilhelmina School (KWS) dirubah namanya menjadi 
                        <strong>Sekolah Teknik Menengah (STM)</strong>.
                    </p>

                </div>
            </div>
        </div>
    </div>

</x-layouts.homepage>