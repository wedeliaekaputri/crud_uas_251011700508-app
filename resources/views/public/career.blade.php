@extends('layouts.app')

@section('title', 'Career — OPPA EATS')

@push('styles')
<style>
    .career-hero-band {
        background: linear-gradient(135deg, #fff1f3 0%, #fffdfb 65%, #ffe6ea 100%);
        border-bottom: 1px solid #f5d0d6;
    }

    .role-editorial-item {
        background-color: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(30, 27, 24, 0.08);
        border-top: 4px solid var(--kr-red);
        box-shadow: 0 10px 28px rgba(30, 27, 24, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .role-editorial-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 34px rgba(200, 16, 46, 0.1);
    }

    .role-number {
        font-size: 1.75rem;
        font-weight: 800;
        line-height: 1;
        color: rgba(200, 16, 46, 0.22);
    }

    .role-tag-text {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--kr-red);
    }

    .benefit-band {
        background-color: #ffffff;
        border-top: 1px solid rgba(30, 27, 24, 0.08);
        border-bottom: 1px solid rgba(30, 27, 24, 0.08);
    }

    .benefit-item {
        padding: 1rem 1.1rem;
        border-left: 3px solid var(--kr-red);
        background-color: #fffafb;
        border-radius: 0 12px 12px 0;
        height: 100%;
    }

    .career-apply-panel {
        background: linear-gradient(120deg, #191516 0%, #2d1419 100%);
        color: #ffffff;
        border-radius: 20px;
        border-left: 6px solid var(--kr-red);
    }
</style>
@endpush

@section('content')

<section class="career-hero-band py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="role-tag-text mb-2">Join Our Team</div>
                <h1 class="display-6 fw-bold mb-2">Career di <span style="color: var(--kr-red);">OPPA EATS</span></h1>
                <p class="lead text-secondary mb-0">
                    Kesempatan bergabung bersama tim dapur, pelayanan outlet, maupun konten kreatif OPPA EATS di area Pamulang, Tangerang Selatan.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="#cara-melamar" class="btn btn-kr-red px-4 py-2">Lamar Sekarang</a>
            </div>
        </div>
    </div>
</section>


<section class="py-5">
    <div class="container">
        <div class="mb-4">
            <h2 class="fw-bold section-title-accent mb-1">Posisi Tersedia</h2>
            <p class="text-muted small mb-0">Pilih peran yang paling sesuai dengan pengalaman, jam kerja, dan minat kamu.</p>
        </div>

        <div class="row g-4">
            @forelse ($careers as $career)
                <div class="col-md-6 col-lg-4">
                    <div class="role-editorial-item h-100 p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="role-tag-text">{{ $career->divisi }}</span>
                            <span class="role-number">{{ $career->nomor }}</span>
                        </div>
                        <h4 class="fw-bold mb-2">{{ $career->posisi }}</h4>
                        <p class="small text-secondary mb-3" style="line-height: 1.65;">
                            {{ $career->deskripsi }}
                        </p>
                        <ul class="list-unstyled small text-dark mb-4 d-grid gap-2 mt-auto">
                            @foreach (array_filter([$career->poin_1, $career->poin_2, $career->poin_3]) as $poin)
                                <li><span class="fw-bold me-1" style="color: var(--kr-red);">&bull;</span> {{ $poin }}</li>
                            @endforeach
                        </ul>
                        <a href="mailto:halo@oppaeats.id?subject={{ rawurlencode('Lamaran ' . $career->posisi . ' - OPPA EATS') }}"
                           class="btn btn-sm btn-outline-kr-red w-100">
                            Lamar Posisi Ini
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-4 mb-0">
                        Belum ada posisi lowongan aktif saat ini.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>


<section class="benefit-band py-5 mb-5">
    <div class="container">
        <div class="mb-4">
            <h2 class="fw-bold section-title-accent mb-1">Benefit &amp; Tunjangan</h2>
            <p class="text-muted small mb-0">Fasilitas dan tunjangan yang disiapkan untuk mendukung kenyamanan serta kesejahteraan tim OPPA EATS.</p>
        </div>

        <div class="row g-3">
            <div class="col-sm-6 col-lg-4">
                <div class="benefit-item">
                    <div class="fw-bold mb-1" style="color: var(--kr-red);">Tunjangan Makan / Crew Meal</div>
                    <p class="small text-secondary mb-0">
                        Jatah makan hidangan OPPA EATS setiap shift kerja dan diskon khusus menu untuk keluarga inti.
                    </p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="benefit-item">
                    <div class="fw-bold mb-1" style="color: var(--kr-red);">Tunjangan Transport &amp; Kehadiran</div>
                    <p class="small text-secondary mb-0">
                        Dukungan uang transport harian serta tunjangan kerajinan/kehadiran penuh setiap bulan.
                    </p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="benefit-item">
                    <div class="fw-bold mb-1" style="color: var(--kr-red);">BPJS Kesehatan &amp; Ketenagakerjaan</div>
                    <p class="small text-secondary mb-0">
                        Perlindungan jaminan sosial ketenagakerjaan dan kesehatan sesuai ketentuan yang berlaku.
                    </p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="benefit-item">
                    <div class="fw-bold mb-1" style="color: var(--kr-red);">Bonus Performa &amp; THR</div>
                    <p class="small text-secondary mb-0">
                        Apresiasi bonus target penjualan outlet/kampanye serta Tunjangan Hari Raya (THR) keagamaan.
                    </p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="benefit-item">
                    <div class="fw-bold mb-1" style="color: var(--kr-red);">Seragam &amp; Perlengkapan Kerja</div>
                    <p class="small text-secondary mb-0">
                        Fasilitas seragam tim OPPA EATS, apron/perlengkapan dapur, serta jadwal libur mingguan teratur.
                    </p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="benefit-item">
                    <div class="fw-bold mb-1" style="color: var(--kr-red);">Ruang Belajar &amp; Jenjang Karier</div>
                    <p class="small text-secondary mb-0">
                        Pelatihan standar operasional, pengembangan skill kuliner atau konten kreatif, dan peluang naik peran.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>


<section id="cara-melamar" class="pb-5">
    <div class="container">
        <div class="career-apply-panel p-4 p-md-5 shadow-sm">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="role-tag-text mb-1" style="color: #ff9aa9;">Proses Pendaftaran</div>
                    <h3 class="fw-bold text-white mb-2">Cara Melamar</h3>
                    <p class="text-light opacity-75 mb-0" style="line-height: 1.7;">
                        Kirimkan CV terbaru serta tautan portofolio (khusus posisi kreatif) ke email
                        <a href="mailto:halo@oppaeats.id" class="text-white fw-semibold text-decoration-underline">halo@oppaeats.id</a>
                        atau kirim pesan langsung ke Instagram <strong class="text-white">@oppaeats.id</strong> dengan mencantumkan posisi yang dilamar.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="mailto:halo@oppaeats.id?subject=Lamaran%20Kerja%20-%20OPPA%20EATS" class="btn btn-kr-red px-4 py-2">
                        Kirim Lamaran via Email
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
