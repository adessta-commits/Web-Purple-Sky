@extends('layouts.app')

@section('konten')
    <section class="container my-5">
        <div class="mb-5">
            <h1 class="text-light fw-bold">Kategori: <span class="text-purple">Teknologi</span></h1>
            <p class="text-secondary">Menyajikan perkembangan inovasi, gadget, dan software terbaru.</p>
            <hr class="border-purple opacity-50" style="width: 100px; border-width: 3px;">
        </div>

        <div class="row">
            <div class="col-lg-9">
                <div class="card bg-dark border-0 mb-4 overflow-hidden tech-card">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <div class="img-wrapper h-100">
                                <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=2070"
                                    class="img-fluid h-100" style="object-fit: cover;" alt="Processor">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-4">
                                <h4 class="text-light fw-bold mb-2">Generasi Baru Prosesor 2026: Lebih Dingin & Cepat</h4>
                                <p class="text-secondary small">Arsitektur terbaru menjanjikan penghematan daya hingga 40%
                                    untuk laptop gaming generasi mendatang...</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <small class="text-muted">12 April 2026</small>
                                    <a href="#" class="btn btn-sm btn-outline-purple">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card bg-dark border-0 mb-4 overflow-hidden tech-card">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <div class="img-wrapper h-100">
                                <img src="https://images.unsplash.com/photo-1562408590-e32931084e23?q=80&w=870&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                                    class="img-fluid h-100" style="object-fit: cover;" alt="Hardware">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-4">
                                <h4 class="text-light fw-bold mb-2">Masa Depan Web Development dengan Laravel 13</h4>
                                <p class="text-secondary small">Eksplorasi fitur-fitur terbaru yang akan mempermudah
                                    developer dalam membangun aplikasi skala besar...</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <small class="text-muted">10 April 2026</small>
                                    <a href="#" class="btn btn-sm btn-outline-purple">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="bg-purple-dark p-4 rounded-3 border-dashed">
                    <h5 class="text-light mb-3">Topik Populer</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge border border-purple text-purple">AI</span>
                        <span class="badge border border-purple text-purple">Cloud</span>
                        <span class="badge border border-purple text-purple">Cybersecurity</span>
                        <span class="badge border border-purple text-purple">Hardware</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="container my-5">
            <div class="text-center mb-5">
                <h1 class="display-4 text-light fw-bold">TECH<span class="text-purple">INSIDER</span></h1>
                <p class="text-secondary mx-auto" style="max-width: 600px;">
                    Eksplorasi inovasi terbaru, dari kecerdasan buatan hingga perangkat keras masa depan.
                </p>
                <div class="d-flex justify-content-center gap-2 mt-3">
                    <span class="badge rounded-pill bg-purple-dark border border-purple px-3 py-2">#AI</span>
                    <span class="badge rounded-pill bg-purple-dark border border-purple px-3 py-2">#Robotics</span>
                    <span class="badge rounded-pill bg-purple-dark border border-purple px-3 py-2">#WebDev</span>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card bg-dark border-0 overflow-hidden h-100 glow-card shadow-lg">
                        <div class="position-relative h-100">
                            <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?q=80&w=2070"
                                class="card-img h-100" style="object-fit: cover;" alt="AI Tech">
                            <div class="card-img-overlay d-flex flex-column justify-content-end bg-gradient-dark">
                                <span class="badge bg-purple w-fit mb-2">Terpopuler</span>
                                <h2 class="text-white fw-bold">Masa Depan AI: Bagaimana Neural Networks Mengubah Cara Kita
                                    Coding</h2>
                                <p class="text-light opacity-75 small">Eksplorasi mendalam tentang integrasi LLM dalam alur
                                    kerja developer modern 2026.</p>
                                <a href="#" class="btn btn-purple btn-sm w-fit">Baca Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="card bg-dark border-0 hover-lift">
                                <div class="card-body d-flex gap-3">
                                    <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=2070"
                                        class="rounded" width="120" height="90" style="object-fit: cover;">
                                    <div>
                                        <h6 class="text-light fw-bold mb-1">Setup Minimalis 2026: Fokus pada Produktivitas
                                        </h6>
                                        <small class="text-purple">Hardware</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card bg-dark border-0 hover-lift">
                                <div class="card-body d-flex gap-3">
                                    <img src="https://images.unsplash.com/photo-1639762681485-074b7f938ba0?q=80&w=2070"
                                        class="rounded" width="120" height="90" style="object-fit: cover;">
                                    <div>
                                        <h6 class="text-light fw-bold mb-1">Web 3.0: Keamanan Data di Era Desentralisasi
                                        </h6>
                                        <small class="text-purple">Cybersecurity</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card bg-purple-dark border border-purple p-4 text-center">
                                <h5 class="text-light mb-2">Langganan Newsletter</h5>
                                <p class="text-secondary small">Dapatkan update teknologi mingguan langsung di emailmu.</p>
                                <div class="input-group input-group-sm">
                                    <input type="email" class="form-control bg-dark border-purple text-light"
                                        placeholder="Email kamu">
                                    <button class="btn btn-purple">Join</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
@endsection
