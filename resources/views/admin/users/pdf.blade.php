<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Users — OPPA EATS</title>
    <style>
        @page {
            margin: 20px 24px;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 12px;
            border-bottom: 2px solid #C8102E;
            padding-bottom: 8px;
        }
        .header .title {
            font-size: 16px;
            font-weight: bold;
            color: #C8102E;
            margin: 0;
        }
        .header .subtitle {
            font-size: 9.5px;
            color: #4b5563;
            margin-top: 3px;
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
            padding: 6px 8px;
            border: 1px solid #b00d27;
            font-size: 9px;
        }
        tbody td {
            padding: 6px 8px;
            border: 1px solid #e5e7eb;
            vertical-align: middle;
        }
        tbody tr:nth-child(even) td {
            background-color: #fff9fa;
        }
        .text-center {
            text-align: center;
        }
        .bold {
            font-weight: bold;
            color: #111827;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">LAPORAN DATA USERS — OPPA EATS</div>
        <div class="subtitle">
            Wedelia Eka Putri • NIM: 251011700508 • Kelas: 03SIFE004 • Dicetak pada {{ now()->format('d/m/Y H:i') }} WIB
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 6%;">No</th>
                <th style="width: 22%;">Name</th>
                <th style="width: 24%;">Email</th>
                <th style="width: 16%;">Phone</th>
                <th style="width: 20%;">Address</th>
                <th style="width: 12%;">Role</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $i => $user)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="bold">{{ $user->name ?? '-' }}</td>
                    <td>{{ $user->email ?? '-' }}</td>
                    <td>{{ $user->phone ?? '-' }}</td>
                    <td>{{ $user->address ?? '-' }}</td>
                    <td>{{ $user->role ?? 'admin' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 14px;">Belum ada data user.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
