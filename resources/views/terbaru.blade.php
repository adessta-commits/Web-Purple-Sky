@extends('layouts.app')

@section('konten')
    <section class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-light fw-bold">Berita <span style="color: #bb86fc;">Terbaru</span></h2>
            <a href="#" class="btn btn-sm btn-outline-purple">Lihat Semua</a>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card bg-dark border-0 shadow-lg overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=2070"
                        class="card-img-top main-news-img" alt="Cybersecurity">
                    <div class="card-body px-0">
                        <span class="badge bg-purple mb-2">Cybersecurity</span>
                        <h3 class="text-light">Cara Melindungi Database Laravel dari Serangan SQL Injection</h3>
                        <p class="text-secondary">Keamanan siber menjadi prioritas utama di tahun 2026. Berikut adalah
                            panduan lengkap mengamankan aplikasi web kamu...</p>
                        <small class="text-muted">5 Menit yang lalu • Oleh Admin</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="d-flex flex-column gap-3">

                    <div class="d-flex flex-column gap-3">
                        <a href="#" class="text-decoration-none d-flex gap-3 align-items-center news-list-item">
                            <div class="img-wrapper">
                                <img src="https://images.unsplash.com/photo-1614850523296-d8c1af93d400?q=80&w=2070"
                                    class="rounded" width="100" height="70">
                            </div>
                            <div>
                                <h6 class="text-light mb-1">Update Bootstrap 5.4: Apa yang Baru?</h6>
                                <small class="text-purple">Teknologi</small>
                            </div>
                        </a>

                        <a href="#" class="text-decoration-none d-flex gap-3 align-items-center news-list-item">
                            <div class="img-wrapper">
                                <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=2070"
                                    class="rounded" width="100" height="70">
                            </div>
                            <div>
                                <h6 class="text-light mb-1">Tips Coding Efektif di Laravel 12</h6>
                                <small class="text-purple">Web Dev</small>
                            </div>
                        </a>

                        <a href="#" class="text-decoration-none d-flex gap-3 align-items-center news-list-item">
                            <div class="img-wrapper">
                                <img src="https://images.unsplash.com/photo-1522252234503-e356532cafd5?q=80&w=2025"
                                    class="rounded" width="100" height="70">
                            </div>
                            <div>
                                <h6 class="text-light mb-1">Kenapa Cybersecurity Sangat Penting?</h6>
                                <small class="text-purple">Security</small>
                            </div>
                        </a>

                        <div class="ads-container mt-3">
                            <div class="card bg-purple-dark border-dashed text-center p-3">
                                <small class="text-secondary d-block mb-2"
                                    style="font-size: 10px; letter-spacing: 1px;">SPONSORED AD</small>
                                <img src="https://images.unsplash.com/photo-1614332287897-cdc485fa562d?q=80&w=2070"
                                    class="img-fluid rounded mb-2" alt="Iklan">
                                <h6 class="text-light small">Upgrade ke Hosting Super Cepat Purple Sky!</h6>
                                <a href="#" class="btn btn-sm btn-purple w-100 mt-2" style="font-size: 12px;">Cek
                                    Promo</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="border-bottom border-purple mb-4 pb-2">
            <h4 class="text-light fw-bold">Sedang <span class="text-purple">Ramai</span></h4>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 bg-dark border-0 shadow-sm custom-card-hover">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1574375927938-d5a98e8ffe85?q=80&w=2069"
                            class="card-img-top" alt="Netflix" style="height: 200px; object-fit: cover;">
                        <span class="badge bg-purple position-absolute top-0 start-0 m-3">Hiburan</span>
                    </div>
                    <div class="card-body">
                        <h5 class="text-light">5 Rekomendasi Anime Karya Makoto Shinkai yang Wajib Tonton</h5>
                        <p class="card-text text-secondary small">Dari Your Name hingga Suzume, inilah alasan kenapa
                            visualnya selalu memukau...</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 bg-dark border-0 shadow-sm custom-card-hover">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1512428559087-560fa5ceab42?q=80&w=2070"
                            class="card-img-top" alt="Smartphone" style="height: 200px; object-fit: cover;">
                        <span class="badge bg-purple position-absolute top-0 start-0 m-3">Gadget</span>
                    </div>
                    <div class="card-body">
                        <h5 class="text-light">Bocoran Spesifikasi Smartphone Flagship Terbaru 2026</h5>
                        <p class="card-text text-secondary small">Teknologi layar lipat kini semakin terjangkau dan
                            canggih...</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 bg-dark border-0 shadow-sm custom-card-hover">
                    <div class="position-relative">
                        <img src="https://plus.unsplash.com/premium_photo-1680985551009-05107cd2752c?q=80&w=1032&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                            class="card-img-top" alt="Smartphone" style="height: 200px; object-fit: cover;">
                        <span class="badge bg-purple position-absolute top-0 start-0 m-3">Gadget</span>
                    </div>
                    <div class="card-body">
                        <h5 class="text-light">Bocoran Spesifikasi Smartphone Flagship Terbaru 2026</h5>
                        <p class="card-text text-secondary small">Teknologi layar lipat kini semakin terjangkau dan
                            canggih...</p>
                    </div>
                </div>
            </div>


        </div>

    </section>
@endsection
