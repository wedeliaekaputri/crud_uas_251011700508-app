@extends('layouts.app')

@section('title', 'About — OPPA EATS')

@push('styles')
<style>
    .about-editorial-photo {
        width: 100%;
        height: 440px;
        object-fit: cover;
        border-radius: 18px;
        box-shadow: 0 18px 40px rgba(30, 27, 24, 0.12);
    }

    .about-stat-strip {
        border-top: 1px solid rgba(200, 16, 46, 0.22);
        border-bottom: 1px solid rgba(200, 16, 46, 0.22);
        padding: 1.15rem 0;
    }

    .about-stat-divider {
        border-left: 1px solid rgba(30, 27, 24, 0.14);
    }

    .outlet-editorial-band {
        background: linear-gradient(180deg, rgba(200, 16, 46, 0.045) 0%, rgba(200, 16, 46, 0.015) 100%);
        border-top: 2px solid var(--kr-red);
        border-radius: 20px;
    }

    .outlet-row-item {
        padding: 1rem 0;
        border-bottom: 1px dashed rgba(30, 27, 24, 0.16);
    }

    .outlet-row-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    @media (max-width: 767.98px) {
        .about-editorial-photo {
            height: 290px;
        }

        .about-stat-divider {
            border-left: none;
            border-top: 1px solid rgba(30, 27, 24, 0.12);
            padding-top: 0.9rem;
            margin-top: 0.9rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    
    <div class="row align-items-center g-5 mb-5">
        <div class="col-lg-6">
            <img src="{{ asset('images/About.jpeg') }}" class="about-editorial-photo" alt="Hidangan & Suasana OPPA EATS">
        </div>

        <div class="col-lg-6">
            <p class="text-uppercase fw-bold small mb-2" style="color: var(--kr-red); letter-spacing: 1.4px;">
                Tentang Kami
            </p>
            <h1 class="display-6 fw-bold mb-3" style="line-height: 1.2;">
                Rasa Korea Hangat di <span style="color: var(--kr-red);">OPPA EATS</span>
            </h1>
            <p class="text-secondary mb-3" style="line-height: 1.75;">
                OPPA EATS merupakan tempat kuliner yang menghadirkan ragam menu khas Korea dengan cita rasa yang akrab di lidah, meliputi hidangan nasi mangkuk, mie, sajian pedas manis, serta minuman penyegar.
            </p>
            <p class="text-secondary mb-4" style="line-height: 1.75;">
                Setiap sajian diolah dengan menjaga kualitas bahan dan konsistensi rasa sehingga dapat dinikmati dengan nyaman baik untuk bersantap langsung maupun dibawa pulang bersama orang terdekat.
            </p>

           
            <div class="row about-stat-strip text-center text-md-start">
                <div class="col-md-4">
                    <div class="fs-3 fw-bold" style="color: var(--kr-red);">12+</div>
                    <div class="small text-muted">Menu Utama &amp; Minuman</div>
                </div>
                <div class="col-md-4 about-stat-divider">
                    <div class="fs-3 fw-bold" style="color: var(--kr-red);">0–3</div>
                    <div class="small text-muted">Pilihan Level Pedas</div>
                </div>
                <div class="col-md-4 about-stat-divider">
                    <div class="fs-3 fw-bold" style="color: var(--kr-red);">10.00–22.00</div>
                    <div class="small text-muted">Buka Tiap Hari (WIB)</div>
                </div>
            </div>
        </div>
    </div>

   
    <div class="outlet-editorial-band p-4 p-md-5 mt-4">
        <div class="row g-4 align-items-start">
            <div class="col-lg-4">
                <h2 class="fw-bold section-title-accent mb-2">Informasi Outlet</h2>
                <p class="small text-secondary mb-0" style="line-height: 1.7;">
                    Kunjungi outlet OPPA EATS untuk menikmati hidangan hangat atau lakukan pemesanan melalui layanan antar yang tersedia.
                </p>
            </div>

            <div class="col-lg-8">
                <div class="outlet-row-item row g-2">
                    <div class="col-sm-4 fw-bold" style="color: var(--kr-red);">Lokasi &amp; Jam Buka</div>
                    <div class="col-sm-8 small text-secondary">
                        <div class="fw-semibold text-dark">Jl. Raya Puspitek No. 88, Pamulang, Tangerang Selatan, Banten</div>
                        <div>Buka setiap hari pukul <strong>10.00 – 22.00 WIB</strong>.</div>
                    </div>
                </div>

                <div class="outlet-row-item row g-2">
                    <div class="col-sm-4 fw-bold" style="color: var(--kr-red);">Layanan Outlet</div>
                    <div class="col-sm-8 small text-secondary">
                        Dine-in area kasual, takeaway, pesanan rombongan, serta delivery via GoFood &amp; GrabFood.
                    </div>
                </div>

                <div class="outlet-row-item row g-2">
                    <div class="col-sm-4 fw-bold" style="color: var(--kr-red);">Kontak Resmi</div>
                    <div class="col-sm-8 small text-secondary">
                        Email: <a href="mailto:halo@oppaeats.id" class="text-dark fw-semibold text-decoration-none">halo@oppaeats.id</a>
                        &nbsp;&bull;&nbsp;
                        Instagram: <span class="text-dark fw-semibold">@oppaeats.id</span>
                        &nbsp;&bull;&nbsp;
                        Telepon: <span class="text-dark fw-semibold">(021) 741-8890</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
