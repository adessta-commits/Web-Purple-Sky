@extends('layouts.app')

@section('konten')
    <section id="beranda">

        <div id="heroCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('assets/img/carousel.png') }}" class="d-block w-100" alt="Welcome"
                        style="height: 500px; object-fit: cover; filter: brightness(0.6);">
                    <div class="carousel-caption d-none d-md-block text-start pb-5">
                        <h1 class="display-4 fw-bold">Selamat Datang di Portal Info</h1>
                        <p class="lead">Temukan berita terupdate dan informasi teknologi terbaru setiap hari.</p>
                        <a href="#info-section" class="btn btn-success btn-lg">Pelajari Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="container" id="info-section">
            <div class="row g-4 py-5">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-3">
                        <div class="card-body text-center">
                            <div class="feature-icon bg-success bg-gradient text-white mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
                                style="width: 60px; height: 60px;">
                                <i class="bi bi-newspaper"></i>
                            </div>
                            <h3 class="fs-4">Berita Terkini</h3>
                            <p>Update informasi harian mengenai perkembangan teknologi dan keamanan siber secara akurat.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-3">
                        <div class="card-body text-center">
                            <div class="feature-icon bg-primary bg-gradient text-white mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
                                style="width: 60px; height: 60px;">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            <h3 class="fs-4">Tips Keamanan</h3>
                            <p>Pelajari cara melindungi data pribadi kamu di dunia digital dengan panduan praktis kami.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-3">
                        <div class="card-body text-center">
                            <div class="feature-icon bg-info bg-gradient text-white mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
                                style="width: 60px; height: 60px;">
                                <i class="bi bi-code-slash"></i>
                            </div>
                            <h3 class="fs-4">Tutorial Web</h3>
                            <p>Kumpulan tutorial coding mulai dari HTML, CSS, hingga Laravel untuk pemula.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="container my-5">
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="card bg-purple-dark border-purple text-center p-4 hover-lift">
                        <i class="bi bi-cpu text-purple fs-1 mb-2"></i>
                        <h6 class="text-light">Hardware</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card bg-purple-dark border-purple text-center p-4 hover-lift">
                        <i class="bi bi-code-slash text-purple fs-1 mb-2"></i>
                        <h6 class="text-light">Software</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card bg-purple-dark border-purple text-center p-4 hover-lift">
                        <i class="bi bi-shield-lock text-purple fs-1 mb-2"></i>
                        <h6 class="text-light">Security</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card bg-purple-dark border-purple text-center p-4 hover-lift">
                        <i class="bi bi-controller text-purple fs-1 mb-2"></i>
                        <h6 class="text-light">Gaming</h6>
                    </div>
                </div>
            </div>
        </section>

        <section class="container my-5">
            <h4 class="text-light fw-bold mb-4">Mungkin Anda <span class="text-purple">Suka</span></h4>
            <div class="row">
                <div class="col-md-8">
                    @for ($i = 0; $i < 5; $i++)
                        <div class="d-flex gap-3 mb-4 align-items-start border-bottom border-secondary pb-3">
                            <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=2070" class="rounded"
                                width="180" height="110" style="object-fit: cover;">
                            <div>
                                <span class="badge bg-purple-dark text-purple mb-1">Edukasi</span>
                                <h5 class="text-light">Pentingnya Belajar Algoritma Sejak Dini</h5>
                                <p class="text-secondary small d-none d-md-block">Algoritma adalah pondasi utama bagi siapa
                                    saja yang ingin terjun ke dunia teknologi...</p>
                                <small class="text-muted">1 Jam yang lalu</small>
                            </div>
                        </div>
                    @endfor
                </div>

                <div class="col-md-4">
                    <div style="top: 80px;">
                        <div class="p-4 bg-dark rounded-3 border border-purple mb-4">
                            <h6 class="text-light fw-bold mb-3">Ikuti Newsletter Kami</h6>
                            <input type="email" class="form-control bg-black border-secondary text-light mb-2"
                                placeholder="Email Anda">
                            <button class="btn btn-purple w-100">Langganan</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </section>
@endsection
