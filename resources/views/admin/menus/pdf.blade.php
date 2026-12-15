<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Menu — OPPA EATS</title>
    <style>
        @page {
            margin: 20px 24px;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
            border-bottom: 2px solid #C8102E;
            padding-bottom: 6px;
        }
        .header .title {
            font-size: 15px;
            font-weight: bold;
            color: #C8102E;
            margin: 0;
        }
        .header .subtitle {
            font-size: 9px;
            color: #4b5563;
            margin-top: 2px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead th {
            background-color: #C8102E;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 5px 6px;
            border: 1px solid #b00d27;
            font-size: 8.5px;
        }
        tbody td {
            padding: 5px 6px;
            border: 1px solid #e5e7eb;
            vertical-align: middle;
        }
        tbody tr:nth-child(even) td {
            background-color: #fff9fa;
        }
        .menu-thumb {
            width: 44px;
            height: 32px;
            object-fit: cover;
            border-radius: 3px;
            display: block;
            margin: 0 auto;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .bold {
            font-weight: bold;
            color: #111827;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">LAPORAN DATA MENU — OPPA EATS</div>
        <div class="subtitle">
            Wedelia Eka Putri • NIM: 251011700508 • Kelas: 03SIFE004 • Dicetak pada {{ now()->format('d/m/Y H:i') }} WIB
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 4%;">No</th>
                <th style="width: 9%;">Kode</th>
                <th class="text-center" style="width: 8%;">Gambar</th>
                <th style="width: 16%;">Nama Menu</th>
                <th style="width: 12%;">Kategori</th>
                <th class="text-right" style="width: 11%;">Harga</th>
                <th style="width: 14%;">Level Pedas</th>
                <th style="width: 26%;">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menus as $i => $menu)
                @php
                    $imgName = $menu->gambar ?? 'Bibimbap.jpg';
                    $imgPath = public_path('images/' . $imgName);
                    if (!file_exists($imgPath)) {
                        $imgPath = public_path('images/Bibimbap.jpg');
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="bold">{{ $menu->kode_menu }}</td>
                    <td class="text-center">
                        @if (file_exists($imgPath))
                            <img src="{{ $imgPath }}" alt="{{ $menu->nama_menu }}" class="menu-thumb">
                        @else
                            <span>-</span>
                        @endif
                    </td>
                    <td class="bold">{{ $menu->nama_menu }}</td>
                    <td>{{ $menu->kategori }}</td>
                    <td class="text-right">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                    <td>{{ $menu->level_pedas ?? 'Tanpa Level Pedas' }}</td>
                    <td>{{ $menu->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 14px;">Belum ada data menu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>