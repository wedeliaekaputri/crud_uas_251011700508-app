@extends('layouts.app')

@section('title', 'Home — OPPA EATS')

@section('content')

<section class="py-5" style="background: linear-gradient(135deg, #fff1f3 0%, #fffdfb 65%, #ffe6ea 100%); border-bottom: 1px solid #f5d0d6;">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h1 class="display-5 fw-bold mb-3">
                    Jajanan &amp; Hidangan Korea <span style="color: var(--kr-red);">Ala Drakor</span> di OPPA EATS
                </h1>
                <p class="lead text-secondary mb-4">
                    Dari adegan makan tteokbokki pinggir jalan sepulang kerja, semangkuk jjajangmyeon hangat, sampai sup sundubu pedas saat hujan semua ada di sini.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('menu') }}" class="btn btn-kr-red btn-lg px-4">Lihat Menu</a>
                    <a href="{{ route('about') }}" class="btn btn-outline-kr-red btn-lg px-4">Info Outlet</a>
                </div>
            </div>

            <div class="col-lg-6">
                <div id="homeHeroCarousel" class="carousel slide shadow-sm rounded-4 overflow-hidden border border-danger-subtle" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#homeHeroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#homeHeroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#homeHeroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        <button type="button" data-bs-target="#homeHeroCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="{{ asset('images/Home 1.jpg') }}" class="d-block w-100" style="height: 360px; object-fit: cover;" alt="Suasana OPPA EATS 1">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/Home 2.jpg') }}" class="d-block w-100" style="height: 360px; object-fit: cover;" alt="Suasana OPPA EATS 2">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/Home 3.jpg') }}" class="d-block w-100" style="height: 360px; object-fit: cover;" alt="Suasana OPPA EATS 3">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/Home 4.jpg') }}" class="d-block w-100" style="height: 360px; object-fit: cover;" alt="Suasana OPPA EATS 4">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#homeHeroCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#homeHeroCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="py-5">
    <div class="container">
        <div class="mb-4">
            <h2 class="fw-bold section-title-accent mb-1">Funfact Kuliner Korea di Drakor</h2>
            <p class="text-muted mb-0 small">Fakta seru di balik menu ikonik yang sering muncul di berbagai judul drama Korea.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                    <img src="{{ asset('images/ic.jpg') }}" class="card-img-top" style="height: 170px; object-fit: cover;" alt="Itaewon Class">
                    <div class="card-body p-4">
                        <div class="fw-bold mb-2" style="color: var(--kr-red);">Tteokbokki di Itaewon Class</div>
                        <p class="small text-secondary mb-0">
                            Kue beras saus pedas manis jadi salah satu comfort food paling ikonik di kedai pocha ala <em>Itaewon Class</em> saat melepas lelah atau curhat bareng teman.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                    <img src="{{ asset('images/r1998.jpg') }}" class="card-img-top" style="height: 170px; object-fit: cover;" alt="Reply 1988">
                    <div class="card-body p-4">
                        <div class="fw-bold mb-2" style="color: var(--kr-red);">Jjajangmyeon di Reply 1988</div>
                        <p class="small text-secondary mb-0">
                            Mi saus kedelai hitam ini sering jadi momen spesial di <em>Reply 1988</em>, apalagi saat anak-anak komplek pesan makan bareng atau merayakan hari tertentu.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                    <img src="{{ asset('images/mq.jpg') }}" class="card-img-top" style="height: 170px; object-fit: cover;" alt="Mr. Queen">
                    <div class="card-body p-4">
                        <div class="fw-bold mb-2" style="color: var(--kr-red);">Bibimbap di Mr. Queen</div>
                        <p class="small text-secondary mb-0">
                            Perpaduan nasi hangat, sayur, daging, telur, dan saus gochujang melambangkan keseimbangan rasa yang diaduk rata sebelum disuap.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                    <img src="{{ asset('images/lr.png') }}" class="card-img-top" style="height: 170px; object-fit: cover;" alt="Lovely Runner">
                    <div class="card-body p-4">
                        <div class="fw-bold mb-2" style="color: var(--kr-red);">Sundubu Jigae di Lovely Runner</div>
                        <p class="small text-secondary mb-0">
                            Kuah pedas gurih tahu sutra yang mengepul hangat sering muncul di drakor <em>slice-of-life</em> seperti <em>Lovely Runner</em> sebagai teman makan malam penuh kehangatan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="py-3 pb-5">
    <div class="container">
        <div class="row g-3">
            @foreach (['Home 1.jpg', 'Home 2.jpg', 'Home 3.jpg', 'Home 4.jpg'] as $index => $img)
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-3 overflow-hidden h-100">
                        <img src="{{ asset('images/' . $img) }}" class="card-img-top" style="height: 170px; object-fit: cover;" alt="Foto OPPA EATS {{ $index + 1 }}">
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>


<section class="py-4 pb-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="fw-bold section-title-accent mb-1">Menu Best Seller</h2>
                <p class="text-muted mb-0 small">Terlaris di OPPA EATS • Total pesanan online bulan ini: <strong>1.840+ porsi</strong> (GoFood &amp; GrabFood).</p>
            </div>
            <a href="{{ route('menu') }}" class="btn btn-outline-kr-red">Lihat Semua &rarr;</a>
        </div>

        @php
            $onlineSoldMap = [
                'Bibimbap' => '420+ terjual online',
                'Bokkeumbap' => '310+ terjual online',
                'Bulgogi' => '285+ terjual online',
                'Japchae' => '195+ terjual online',
                'Jjajangmyeon' => '260+ terjual online',
                'Kimbap' => '240+ terjual online',
                'Korean Iced Latte' => '330+ terjual online',
                'Mandu' => '215+ terjual online',
                'Rapokki' => '370+ terjual online',
                'Strawberry Smoothies' => '290+ terjual online',
                'Sundubu Jigae' => '250+ terjual online',
                'Tteokbokki' => '460+ terjual online',
            ];
        @endphp

        <div class="row g-4">
            @forelse ($featuredMenus as $item)
                @php
                    $soldLabel = $onlineSoldMap[$item->nama_menu] ?? '200+ terjual online';
                @endphp
                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="{{ asset('images/' . ($item->gambar ?? 'Bibimbap.jpg')) }}" class="card-img-top" style="height: 210px; object-fit: cover;" alt="{{ $item->nama_menu }}">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge badge-kr-red">{{ $item->kategori }}</span>
                                <span class="small text-muted">{{ $item->level_pedas ?? 'Tanpa Level Pedas' }}</span>
                            </div>
                            <h5 class="card-title fw-bold mb-1">{{ $item->nama_menu }}</h5>
                            <div class="d-flex justify-content-between align-items-baseline mb-2">
                                <span class="fw-bold" style="color: var(--kr-red);">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                <span class="small fw-semibold text-secondary">{{ $soldLabel }}</span>
                            </div>
                            <p class="card-text text-secondary small flex-grow-1">{{ \Illuminate\Support\Str::limit($item->deskripsi, 85) }}</p>
                            <a href="{{ route('menu.detail', $item->id) }}" class="btn btn-sm btn-kr-red mt-2 w-100">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center">Belum ada data menu.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
